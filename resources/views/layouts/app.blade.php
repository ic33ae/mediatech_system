<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Meditech System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-[#f7f8fb] font-sans text-[#262626] antialiased">
    {{-- SVG Icon Sprite --}}
    <svg width="0" height="0" class="pointer-events-none absolute" aria-hidden="true">
        <defs>
            <symbol id="i-dashboard" viewBox="0 0 24 24">
                <rect x="3" y="3" width="8" height="10" rx="2.5" fill="currentColor" fill-opacity=".14" />
                <rect x="13" y="3" width="8" height="6" rx="2.5" />
                <rect x="13" y="11" width="8" height="10" rx="2.5" fill="currentColor" fill-opacity=".14" />
                <rect x="3" y="15" width="8" height="6" rx="2.5" />
            </symbol>
            <symbol id="i-quotation" viewBox="0 0 24 24">
                <path d="M6 3h8l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" fill="currentColor" fill-opacity=".14" />
                <path d="M14 3v5h5M8 13h8M8 17h5" />
            </symbol>
            <symbol id="i-order" viewBox="0 0 24 24">
                <rect x="5" y="4.5" width="14" height="16.5" rx="3" fill="currentColor" fill-opacity=".14" />
                <rect x="8.5" y="2.5" width="7" height="4" rx="1.5" fill="#fff" />
                <path d="m9 14 2 2 4-4" />
            </symbol>
            <symbol id="i-invoice" viewBox="0 0 24 24">
                <path d="M6 3h12v18l-3-2-3 2-3-2-3 2z" fill="currentColor" fill-opacity=".14" />
                <path d="M9 8h6M9 12h6" />
            </symbol>
            <symbol id="i-payment" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="3" fill="currentColor" fill-opacity=".14" />
                <path d="M3 10h18M7 15h3" />
            </symbol>
            <symbol id="i-swap" viewBox="0 0 24 24">
                <path d="M7 8h12l-3-3M17 16H5l3 3" />
            </symbol>
            <symbol id="i-inventory" viewBox="0 0 24 24">
                <path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z" fill="currentColor" fill-opacity=".14" />
                <path d="m3.5 7.5 8.5 4.5 8.5-4.5M12 12v9" />
            </symbol>
            <symbol id="i-database" viewBox="0 0 24 24">
                <ellipse cx="12" cy="6" rx="8" ry="3" fill="currentColor" fill-opacity=".14" />
                <path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6" />
            </symbol>
            <symbol id="i-users" viewBox="0 0 24 24">
                <circle cx="9" cy="8" r="3.5" fill="currentColor" fill-opacity=".14" />
                <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.4c2 .7 3.5 2.6 3.5 5.6" />
            </symbol>
            <symbol id="i-cms" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="16" rx="3" fill="currentColor" fill-opacity=".14" />
                <path d="M3 9h18" />
                <circle cx="8" cy="14.5" r="1.5" />
                <path d="m11 18 3-3.5 3 3.5" />
            </symbol>
            <symbol id="i-audit" viewBox="0 0 24 24">
                <path d="M12 3 4.5 6v5.5c0 4.4 3 8 7.5 9.5 4.5-1.5 7.5-5.1 7.5-9.5V6z" fill="currentColor" fill-opacity=".14" />
                <path d="m9 12 2.2 2.2L15.5 10" />
            </symbol>
            <symbol id="i-gin" viewBox="0 0 24 24">
                <path d="M4 15v4h16v-4M12 4v11m0 0-4-4m4 4 4-4" />
            </symbol>
            <symbol id="i-gout" viewBox="0 0 24 24">
                <path d="M4 15v4h16v-4M12 15V4m0 0-4 4m4-4 4 4" />
            </symbol>
            <symbol id="i-trend" viewBox="0 0 24 24">
                <path d="M3 17 9 11l4 4 8-9" />
                <path d="M15 6h6v6" />
            </symbol>
            <symbol id="i-clock" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9" fill="currentColor" fill-opacity=".14" />
                <path d="M12 7v5l3 2" />
            </symbol>
            <symbol id="i-alert" viewBox="0 0 24 24">
                <path d="M12 3.5 21.5 20h-19z" fill="currentColor" fill-opacity=".14" />
                <path d="M12 10v4.5M12 17.5h.01" />
            </symbol>
            <symbol id="i-chev" viewBox="0 0 24 24">
                <path d="m6 9 6 6 6-6" />
            </symbol>
            <symbol id="i-plus" viewBox="0 0 24 24">
                <path d="M12 5v14M5 12h14" />
            </symbol>
            <symbol id="i-download" viewBox="0 0 24 24">
                <path d="M12 4v11m0 0 4-4m-4 4-4-4M5 20h14" />
            </symbol>
            <symbol id="i-eye" viewBox="0 0 24 24">
                <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                <circle cx="12" cy="12" r="2.8" fill="currentColor" fill-opacity=".14" />
            </symbol>
            <symbol id="i-x" viewBox="0 0 24 24">
                <path d="m6 6 12 12M18 6 6 18" />
            </symbol>
        </defs>
    </svg>

    <div class="flex min-h-screen">
        <input type="checkbox" id="sidebar-toggle" class="peer/sidebar-toggle hidden" aria-hidden="true">

        <x-admin.sidebar-admin />

        <label for="sidebar-toggle"
            class="fixed inset-0 z-30 hidden bg-[#0c122e]/40 backdrop-blur-[1px] peer-checked/sidebar-toggle:block min-[768px]:hidden"
            aria-label="Tutup navigasi"></label>

        <div class="flex min-w-0 flex-1 flex-col min-[768px]:pl-[248px]">
            <x-admin.navbar-admin />

            <main class="mx-auto w-full max-w-[1600px] flex-1 px-[15px] py-[22px] sm:px-[22px] xl:px-[30px] xl:py-[27px]">
                @if (session('success'))
                    <div role="status"
                        class="mb-5 flex items-center justify-between gap-3 rounded-[10px] border border-[#b7e4cc] bg-[#eaf7f0] px-4 py-3 text-[12px] font-semibold text-[#16805d]">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert"
                        class="mb-5 flex items-center justify-between gap-3 rounded-[10px] border border-[#f5c2bf] bg-[#fff0ef] px-4 py-3 text-[12px] font-semibold text-[#b54740]">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert"
                        class="mb-5 rounded-[10px] border border-[#f5c2bf] bg-[#fff0ef] px-4 py-3 text-[12px] text-[#b54740]">
                        <p class="font-bold">Periksa kembali input berikut:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <div id="app-toast" role="status" aria-live="polite"
        class="pointer-events-none fixed bottom-6 right-6 z-[100] translate-y-2 rounded-[9px] bg-[#171717] px-4 py-3 text-[12px] font-semibold text-white opacity-0 shadow-[0_8px_28px_rgba(0,0,0,0.2)] transition-all duration-200">
    </div>

    @stack('scripts')
</body>

</html>