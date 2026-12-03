@extends('layouts.app')

@section('title', 'Sales Order - Meditech System')
@section('page_title', 'Sales Order')
@section('page_breadcrumb', 'Sales & finance / Sales Order')

@section('content')
    @php
        $totalOrders = $orders->total();
        $pageItems = $orders->getCollection();
        $activePageCount = $pageItems->whereIn('status', ['Open', 'Processing'])->count();
        $completedPageCount = $pageItems->where('status', 'Completed')->count();
        $csvExportRoute = \Illuminate\Support\Facades\Route::has('sales-orders.export.csv')
            ? route('sales-orders.export.csv', request()->only(['search', 'status']))
            : (\Illuminate\Support\Facades\Route::has('sales-orders.export')
                ? route('sales-orders.export', array_merge(request()->only(['search', 'status']), ['format' => 'csv']))
                : null);
        $pdfExportRoute = \Illuminate\Support\Facades\Route::has('sales-orders.export.pdf')
            ? route('sales-orders.export.pdf', request()->only(['search', 'status']))
            : (\Illuminate\Support\Facades\Route::has('sales-orders.print-list')
                ? route('sales-orders.print-list', array_merge(request()->only(['search', 'status']), ['autoprint' => 1]))
                : null);
    @endphp

    {{-- Page Header (tanpa tombol "+ Tambah Sales Order" langsung sesuai aturan bisnis) --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <div class="mb-1.5 text-[12px] font-bold text-[#0d21a1]">Sales workspace</div>
            <h1 class="font-heading text-[24px] font-bold leading-tight tracking-[-0.6px] text-[#171717] sm:text-[25px]">
                Sales Order
            </h1>
            <p class="mt-1.5 max-w-[72ch] text-[12px] leading-relaxed text-[#737373]">
                Pesanan dari quotation yang disetujui dan Customer PO. Produk tersimpan sebagai snapshot permanen; penyerahan barang dicatat melalui Delivery Note.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @can('customer_pos.read')
                @if (\Illuminate\Support\Facades\Route::has('customer-pos.index'))
                    <a href="{{ route('customer-pos.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#dedfe6] bg-white px-3.5 py-2.5 text-[12px] font-bold text-[#404040] transition hover:border-[#b4bae2] hover:bg-[#fafafa]">
                        Customer PO
                    </a>
                @endif
            @endcan

            @can('quotations.read')
                @if (\Illuminate\Support\Facades\Route::has('quotations.index'))
                    <a href="{{ route('quotations.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#dedfe6] bg-white px-3.5 py-2.5 text-[12px] font-bold text-[#404040] transition hover:border-[#b4bae2] hover:bg-[#fafafa]">
                        Lihat quotation
                    </a>
                @endif
            @endcan
        </div>
    </div>

    {{-- Summary Cards (Atomic Stat Cards) --}}
    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="min-h-[116px] rounded-[12px] border border-[#e8eaf0] bg-white px-[18px] pb-4 pt-[18px] shadow-[0_1px_2px_rgba(20,27,55,0.02)]">
            <div class="flex items-center justify-between text-[11px] font-semibold text-[#737373]">
                <span>Total Sales Order</span>
                <span class="grid h-[31px] w-[31px] place-items-center rounded-lg bg-[#e7e9f6] text-[#0d21a1]">
                    <svg class="h-[17px] w-[17px] fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                        <use href="#i-order"></use>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-[24px] font-bold tracking-[-0.7px] text-[#171717]" data-so-stat-total>
                {{ number_format($totalOrders, 0, ',', '.') }}
            </div>
            <div class="mt-1 text-[10px] text-[#737373]">Dokumen pesanan terdaftar</div>
        </div>

        <div class="min-h-[116px] rounded-[12px] border border-[#e8eaf0] bg-white px-[18px] pb-4 pt-[18px] shadow-[0_1px_2px_rgba(20,27,55,0.02)]">
            <div class="flex items-center justify-between text-[11px] font-semibold text-[#737373]">
                <span>Open / Processing (halaman ini)</span>
                <span class="grid h-[31px] w-[31px] place-items-center rounded-lg bg-[#fdf9ec] text-[#92721a]">
                    <svg class="h-[17px] w-[17px] fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                        <use href="#i-clock"></use>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-[24px] font-bold tracking-[-0.7px] text-[#171717]">
                {{ number_format($activePageCount, 0, ',', '.') }}
            </div>
            <div class="mt-1 text-[10px] text-[#737373]">Menunggu atau dalam proses pengiriman</div>
        </div>

        <div class="min-h-[116px] rounded-[12px] border border-[#e8eaf0] bg-white px-[18px] pb-4 pt-[18px] shadow-[0_1px_2px_rgba(20,27,55,0.02)]">
            <div class="flex items-center justify-between text-[11px] font-semibold text-[#737373]">
                <span>Completed (halaman ini)</span>
                <span class="grid h-[31px] w-[31px] place-items-center rounded-lg bg-[#eaf7f0] text-[#16805d]">
                    <svg class="h-[17px] w-[17px] fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                        <use href="#i-trend"></use>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-[24px] font-bold tracking-[-0.7px] text-[#171717]">
                {{ number_format($completedPageCount, 0, ',', '.') }}
            </div>
            <div class="mt-1 text-[10px] text-[#737373]">Seluruh item telah diserahkan</div>
        </div>
    </div>

    {{-- Main Data Panel --}}
    <section class="overflow-hidden rounded-[12px] border border-[#e8eaf0] bg-white shadow-[0_1px_2px_rgba(20,27,55,0.02)]">
        <div class="flex flex-col justify-between gap-3 border-b border-[#f0f1f5] px-[18px] py-[14px] lg:flex-row lg:items-center">
            <form method="GET" action="{{ route('sales-orders.index') }}" data-so-filter-form
                class="flex flex-1 flex-wrap items-center gap-2.5">
                <input type="hidden" name="per_page" value="{{ (int) ($perPage ?? request('per_page', 10)) }}" data-so-per-page-input>

                <div class="w-full sm:w-[250px]">
                    <label for="so-search" class="sr-only">Cari Sales Order</label>
                    <input id="so-search" type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari SO / customer / quotation / PO…"
                        data-so-search-input
                        class="w-full rounded-[7px] border border-[#dedfe6] bg-white px-[11px] py-[9px] text-[12px] text-[#404040] outline-none transition placeholder:text-[#a1a1a1] focus:border-[#5d6ac0] focus:ring-[3px] focus:ring-[#e7e9f6]">
                </div>

                <div class="w-full sm:w-[175px]">
                    <label for="so-status" class="sr-only">Filter status</label>
                    <select id="so-status" name="status" data-so-status-select
                        class="w-full rounded-[7px] border border-[#dedfe6] bg-white px-[11px] py-[9px] text-[12px] text-[#404040] outline-none transition focus:border-[#5d6ac0] focus:ring-[3px] focus:ring-[#e7e9f6]">
                        <option value="">Semua status</option>
                        @foreach ($statuses as $statusOption)
                            @php($statusValue = is_object($statusOption) ? $statusOption->value : $statusOption)
                            <option value="{{ $statusValue }}" @selected(request('status') === $statusValue)>
                                {{ $statusValue }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if (request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('sales-orders.index', ['per_page' => (int) ($perPage ?? request('per_page', 10))]) }}"
                        data-so-reset-filter
                        class="inline-flex items-center rounded-[7px] border border-[#dedfe6] bg-white px-3 py-[9px] text-[11px] font-bold text-[#525252] transition hover:bg-[#fafafa]">
                        Reset
                    </a>
                @endif
            </form>

            {{-- Export CSV & Export PDF --}}
            <div class="flex flex-wrap items-center gap-2">
                @if ($csvExportRoute)
                    <a href="{{ $csvExportRoute }}"
                        data-so-export-csv
                        data-base-url="{{ \Illuminate\Support\Facades\Route::has('sales-orders.export.csv') ? route('sales-orders.export.csv') : route('sales-orders.export') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-[8px] border border-[#dedfe6] bg-white px-3 py-2 text-[11px] font-bold text-[#404040] transition hover:border-[#b4bae2] hover:bg-[#fafafa]">
                        <svg class="h-3.5 w-3.5 fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                            <use href="#i-download"></use>
                        </svg>
                        Export CSV
                    </a>
                @endif

                @if ($pdfExportRoute)
                    <a href="{{ $pdfExportRoute }}" target="_blank" rel="noopener"
                        data-so-export-pdf
                        data-base-url="{{ \Illuminate\Support\Facades\Route::has('sales-orders.export.pdf') ? route('sales-orders.export.pdf') : route('sales-orders.print-list') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-[8px] border border-[#dedfe6] bg-white px-3 py-2 text-[11px] font-bold text-[#404040] transition hover:border-[#b4bae2] hover:bg-[#fafafa]">
                        <svg class="h-3.5 w-3.5 fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                            <use href="#i-download"></use>
                        </svg>
                        Export PDF
                    </a>
                @else
                    <button type="button" onclick="window.print()"
                        class="inline-flex items-center justify-center gap-1.5 rounded-[8px] border border-[#dedfe6] bg-white px-3 py-2 text-[11px] font-bold text-[#404040] transition hover:border-[#b4bae2] hover:bg-[#fafafa]">
                        <svg class="h-3.5 w-3.5 fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                            <use href="#i-download"></use>
                        </svg>
                        Export PDF
                    </button>
                @endif
            </div>
        </div>

        <div id="so-results" data-so-results>
            @include('sales.sales-orders._results')
        </div>
    </section>

    {{-- Aturan Bisnis Handover PM --}}
    <div class="mt-3.5 rounded-[8px] border border-[#e7e9f6] bg-[#f5f6fb] px-3.5 py-3 text-[11px] leading-relaxed text-[#525252]">
        <b class="text-[#0d21a1]">Aturan bisnis:</b> Sales Order hanya dibuat dari Quotation berstatus Approved atau Customer PO yang telah diregistrasi. Seluruh identitas customer, harga satuan, PPN, dan item tersimpan sebagai snapshot permanen. Pembatalan SO mewajibkan alasan dan diblokir apabila sudah memiliki Delivery Note, Invoice, atau Payment tervalidasi.
    </div>

    {{-- Modal Detail Sales Order (AJAX _modal_detail) --}}
    <div data-so-detail-modal aria-hidden="true"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0c122e]/45 p-4 backdrop-blur-[1px] sm:p-6">
        <div role="dialog" aria-modal="true" aria-labelledby="so-detail-modal-title"
            class="flex max-h-[90vh] w-full max-w-[880px] flex-col overflow-hidden rounded-[14px] bg-white shadow-[0_24px_80px_rgba(0,0,0,0.22)]">
            <div class="flex items-start justify-between gap-4 border-b border-[#eee] px-6 py-5">
                <div>
                    <h2 id="so-detail-modal-title" class="text-[17px] font-bold text-[#171717]">Detail Sales Order</h2>
                    <p class="mt-1 text-[11px] text-[#737373]">Rincian snapshot dokumen, status pengiriman, dan riwayat aktivitas.</p>
                </div>
                <button type="button" data-so-modal-close aria-label="Tutup detail"
                    class="grid h-[30px] w-[30px] shrink-0 place-items-center rounded-[7px] bg-[#f5f5f5] text-[#525252] transition hover:bg-[#e5e5e5] hover:text-[#171717]">
                    ×
                </button>
            </div>

            <div data-so-detail-body class="flex-1 overflow-y-auto px-6 py-5">
                <div class="py-12 text-center text-[12px] text-[#737373]">Memuat detail Sales Order…</div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-[#eee] px-6 py-3.5">
                <button type="button" data-so-modal-close
                    class="inline-flex items-center justify-center rounded-[8px] border border-[#dedfe6] bg-white px-4 py-2 text-[12px] font-bold text-[#404040] transition hover:bg-[#fafafa]">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Pembatalan Sales Order (Alasan Wajib) --}}
    <div data-so-cancel-modal aria-hidden="true"
        class="fixed inset-0 z-[60] hidden items-center justify-center bg-[#0c122e]/45 p-4 backdrop-blur-[1px] sm:p-6">
        <div role="dialog" aria-modal="true" aria-labelledby="so-cancel-modal-title"
            class="w-full max-w-[520px] overflow-hidden rounded-[14px] bg-white shadow-[0_24px_80px_rgba(0,0,0,0.22)]">
            <div class="flex items-start justify-between gap-4 border-b border-[#eee] px-6 py-5">
                <div>
                    <h2 id="so-cancel-modal-title" class="text-[17px] font-bold text-[#171717]">
                        Batalkan Sales Order <span class="text-[#0d21a1]" data-so-cancel-number></span>
                    </h2>
                    <p class="mt-1 text-[11px] text-[#737373]">
                        Tindakan ini bersifat permanen. Masukkan alasan pembatalan untuk pencatatan Audit Log.
                    </p>
                </div>
                <button type="button" data-so-modal-close aria-label="Tutup modal pembatalan"
                    class="grid h-[30px] w-[30px] shrink-0 place-items-center rounded-[7px] bg-[#f5f5f5] text-[#525252] transition hover:bg-[#e5e5e5] hover:text-[#171717]">
                    ×
                </button>
            </div>

            <form method="POST" action="" data-so-cancel-form>
                @csrf
                <div class="space-y-4 px-6 py-5">
                    <div class="rounded-[8px] border border-[#f5c2bf] bg-[#fff0ef] px-3.5 py-2.5 text-[11px] leading-relaxed text-[#b54740]">
                        Sales Order yang dibatalkan tidak dapat dipulihkan dan tidak dapat diproses ke Delivery Note maupun Invoice.
                    </div>

                    <div>
                        <label for="so-cancel-reason" class="mb-1.5 block text-[11px] font-bold text-[#525252]">
                            Alasan pembatalan <span class="text-[#b54740]">*</span>
                        </label>
                        <textarea id="so-cancel-reason" name="reason" rows="3" required
                            placeholder="Jelaskan alasan pembatalan Sales Order ini…"
                            class="w-full rounded-[7px] border border-[#dedfe6] bg-white px-3 py-2 text-[12px] text-[#404040] outline-none transition placeholder:text-[#a1a1a1] focus:border-[#5d6ac0] focus:ring-[3px] focus:ring-[#e7e9f6]"></textarea>
                        <p data-so-cancel-error class="mt-1.5 hidden text-[11px] font-semibold text-[#b54740]"></p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-[#eee] px-6 py-3.5">
                    <button type="button" data-so-modal-close
                        class="inline-flex items-center justify-center rounded-[8px] border border-[#dedfe6] bg-white px-4 py-2 text-[12px] font-bold text-[#404040] transition hover:bg-[#fafafa]">
                        Batal
                    </button>
                    <button type="submit" data-so-cancel-submit
                        class="inline-flex items-center justify-center rounded-[8px] bg-[#b54740] px-4 py-2 text-[12px] font-bold text-white transition hover:bg-[#9a3a34] disabled:cursor-not-allowed disabled:opacity-50">
                        Konfirmasi Pembatalan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection