const resultsSelector = '[data-so-results]';
const filterFormSelector = '[data-so-filter-form]';
const detailModalSelector = '[data-so-detail-modal]';
const cancelModalSelector = '[data-so-cancel-modal]';

let searchDebounceTimer = null;
let lastFocusedElement = null;

function showToast(message) {
    const toast = document.getElementById('app-toast');
    if (!toast || !message) return;

    toast.textContent = message;
    toast.classList.remove('opacity-0', 'translate-y-2');
    toast.classList.add('opacity-100', 'translate-y-0');

    window.clearTimeout(toast._hideTimer);
    toast._hideTimer = window.setTimeout(() => {
        toast.classList.remove('opacity-100', 'translate-y-0');
        toast.classList.add('opacity-0', 'translate-y-2');
    }, 2800);
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

function openModal(modal) {
    if (!modal) return;
    lastFocusedElement = document.activeElement instanceof HTMLElement ? document.activeElement : null;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.setAttribute('aria-hidden', 'false');
    modal.querySelector('[data-so-modal-close]')?.focus();
}

function closeModal(modal) {
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    modal.setAttribute('aria-hidden', 'true');
    if (lastFocusedElement && document.contains(lastFocusedElement)) {
        lastFocusedElement.focus();
    }
}

function closeAllModals() {
    document.querySelectorAll(`${detailModalSelector}, ${cancelModalSelector}`).forEach(closeModal);
}

function syncExportLinks(params) {
    const query = params.toString();
    const suffix = query ? `?${query}` : '';

    document.querySelectorAll('[data-so-export-csv], [data-so-export-pdf]').forEach((link) => {
        const baseUrl = link.dataset.baseUrl;
        if (baseUrl) {
            link.setAttribute('href', `${baseUrl}${suffix}`);
        }
    });
}

function currentFilterUrl(overrides = {}) {
    const form = document.querySelector(filterFormSelector);
    const baseUrl = form ? form.getAttribute('action') : window.location.pathname;
    const url = new URL(baseUrl, window.location.origin);

    if (form) {
        const formData = new FormData(form);
        for (const [key, value] of formData.entries()) {
            const trimmed = String(value ?? '').trim();
            if (trimmed !== '') {
                url.searchParams.set(key, trimmed);
            }
        }
    }

    for (const [key, value] of Object.entries(overrides)) {
        if (value === null || value === undefined || value === '') {
            url.searchParams.delete(key);
        } else {
            url.searchParams.set(key, String(value));
        }
    }

    return url;
}

async function fetchResults(targetUrl, pushState = true) {
    const container = document.querySelector(resultsSelector);
    if (!container) return;

    const url = targetUrl instanceof URL ? targetUrl : new URL(targetUrl, window.location.origin);
    container.classList.add('opacity-60', 'pointer-events-none');

    try {
        const response = await fetch(url.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'text/html, application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const contentType = response.headers.get('content-type') ?? '';
        if (contentType.includes('application/json')) {
            const payload = await response.json();
            if (typeof payload.html === 'string') {
                container.innerHTML = payload.html;
            }
        } else {
            container.innerHTML = await response.text();
        }

        const exportParams = new URLSearchParams();
        if (url.searchParams.get('search')) exportParams.set('search', url.searchParams.get('search'));
        if (url.searchParams.get('status')) exportParams.set('status', url.searchParams.get('status'));
        syncExportLinks(exportParams);

        if (pushState) {
            window.history.replaceState({}, '', url.toString());
        }
    } catch {
        window.location.assign(url.toString());
    } finally {
        container.classList.remove('opacity-60', 'pointer-events-none');
    }
}

async function openDetailModal(detailUrl) {
    const modal = document.querySelector(detailModalSelector);
    const body = modal?.querySelector('[data-so-detail-body]');
    if (!modal || !body) return;

    body.innerHTML = '<div class="py-12 text-center text-[12px] text-[#737373]">Memuat detail Sales Order…</div>';
    openModal(modal);

    try {
        const response = await fetch(detailUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'text/html, application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const contentType = response.headers.get('content-type') ?? '';
        if (contentType.includes('application/json')) {
            const payload = await response.json();
            body.innerHTML = payload.html ?? '<div class="py-8 text-center text-[#b54740]">Gagal memuat detail.</div>';
        } else {
            body.innerHTML = await response.text();
        }
    } catch {
        body.innerHTML = '<div class="py-8 text-center text-[12px] text-[#b54740]">Gagal memuat detail Sales Order. Silakan coba lagi.</div>';
    }
}

function openCancelModal(cancelUrl, soNumber) {
    const detailModal = document.querySelector(detailModalSelector);
    if (detailModal && !detailModal.classList.contains('hidden')) {
        closeModal(detailModal);
    }

    const modal = document.querySelector(cancelModalSelector);
    const form = modal?.querySelector('[data-so-cancel-form]');
    const numberEl = modal?.querySelector('[data-so-cancel-number]');
    const errorEl = modal?.querySelector('[data-so-cancel-error]');
    const reasonInput = form?.querySelector('[name="reason"]');
    if (!modal || !form) return;

    form.setAttribute('action', cancelUrl);
    if (numberEl) numberEl.textContent = soNumber ? `(${soNumber})` : '';
    if (reasonInput) reasonInput.value = '';
    if (errorEl) {
        errorEl.textContent = '';
        errorEl.classList.add('hidden');
    }

    openModal(modal);
    reasonInput?.focus();
}

document.addEventListener('submit', async (event) => {
    const filterForm = event.target instanceof Element ? event.target.closest(filterFormSelector) : null;
    if (filterForm) {
        event.preventDefault();
        window.clearTimeout(searchDebounceTimer);
        await fetchResults(currentFilterUrl({ page: null }));
        return;
    }

    const cancelForm = event.target instanceof Element ? event.target.closest('[data-so-cancel-form]') : null;
    if (!cancelForm) return;

    event.preventDefault();
    const submitBtn = cancelForm.querySelector('[data-so-cancel-submit]');
    const errorEl = cancelForm.querySelector('[data-so-cancel-error]');
    const reasonInput = cancelForm.querySelector('[name="reason"]');
    const reason = String(reasonInput?.value ?? '').trim();

    if (!reason) {
        if (errorEl) {
            errorEl.textContent = 'Alasan pembatalan wajib diisi.';
            errorEl.classList.remove('hidden');
        }
        reasonInput?.focus();
        return;
    }

    if (errorEl) {
        errorEl.textContent = '';
        errorEl.classList.add('hidden');
    }

    if (submitBtn) submitBtn.disabled = true;

    try {
        const response = await fetch(cancelForm.getAttribute('action'), {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken(),
                Accept: 'application/json',
            },
            body: new FormData(cancelForm),
        });

        const contentType = response.headers.get('content-type') ?? '';
        const payload = contentType.includes('application/json') ? await response.json() : {};

        if (!response.ok) {
            const validationMessage =
                payload?.errors?.reason?.[0] ??
                payload?.message ??
                'Gagal membatalkan Sales Order.';
            if (errorEl) {
                errorEl.textContent = validationMessage;
                errorEl.classList.remove('hidden');
            }
            return;
        }

        closeAllModals();
        showToast(payload?.message ?? 'Sales Order berhasil dibatalkan.');
        await fetchResults(new URL(window.location.href), false);
    } catch {
        cancelForm.submit();
    } finally {
        if (submitBtn) submitBtn.disabled = false;
    }
});

document.addEventListener('input', (event) => {
    const target = event.target;
    if (!(target instanceof Element) || !target.matches('[data-so-search-input]')) return;

    window.clearTimeout(searchDebounceTimer);
    searchDebounceTimer = window.setTimeout(() => {
        fetchResults(currentFilterUrl({ page: null }));
    }, 300);
});

document.addEventListener('change', (event) => {
    const target = event.target;
    if (!(target instanceof Element)) return;

    if (target.matches('[data-so-status-select]')) {
        fetchResults(currentFilterUrl({ page: null }));
        return;
    }

    if (target.matches('[data-so-per-page-select]')) {
        const perPage = target.value;
        const hiddenPerPage = document.querySelector('[data-so-per-page-input]');
        if (hiddenPerPage) hiddenPerPage.value = perPage;
        fetchResults(currentFilterUrl({ per_page: perPage, page: 1 }));
    }
});

document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;

    const detailBtn = target.closest('[data-so-detail-url]');
    if (detailBtn) {
        event.preventDefault();
        openDetailModal(detailBtn.dataset.soDetailUrl);
        return;
    }

    const cancelBtn = target.closest('[data-so-cancel-url]');
    if (cancelBtn) {
        event.preventDefault();
        openCancelModal(cancelBtn.dataset.soCancelUrl, cancelBtn.dataset.soNumber ?? '');
        return;
    }

    const toastBtn = target.closest('[data-so-toast]');
    if (toastBtn) {
        event.preventDefault();
        showToast(toastBtn.dataset.soToast);
        return;
    }

    const pageBtn = target.closest('[data-so-page-url]');
    if (pageBtn && !pageBtn.hasAttribute('disabled') && pageBtn.dataset.soPageUrl) {
        event.preventDefault();
        fetchResults(pageBtn.dataset.soPageUrl);
        return;
    }

    const resetLink = target.closest('[data-so-reset-filter]');
    if (resetLink) {
        event.preventDefault();
        const form = document.querySelector(filterFormSelector);
        if (form) {
            const searchInput = form.querySelector('[data-so-search-input]');
            const statusSelect = form.querySelector('[data-so-status-select]');
            if (searchInput) searchInput.value = '';
            if (statusSelect) statusSelect.value = '';
        }
        fetchResults(resetLink.getAttribute('href'));
        return;
    }

    if (target.closest('[data-so-modal-close]')) {
        event.preventDefault();
        closeAllModals();
        return;
    }

    if (target.matches(`${detailModalSelector}, ${cancelModalSelector}`)) {
        closeModal(target);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeAllModals();
    }
});