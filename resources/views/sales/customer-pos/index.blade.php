@extends('layouts.app')

@section('title', 'Customer Purchase Order - Meditech System')
@section('page_title', 'Customer Purchase Order')
@section('page_breadcrumb', 'Sales & finance / Customer PO')

@section('content')
    @php
        $poCollection = $customerPos ?? $orders ?? collect();
        $totalPoCount = method_exists($poCollection, 'total') ? $poCollection->total() : $poCollection->count();
        $itemsList = method_exists($poCollection, 'getCollection') ? $poCollection->getCollection() : $poCollection;
        $receivedCount = $itemsList->where('status', 'Received')->count();
        $linkedCount = $itemsList->where('status', 'Linked to SO')->count();
        $poStatuses = $statuses ?? ['Received', 'Linked to SO'];
    @endphp

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <div class="mb-1.5 text-[12px] font-bold text-[#0d21a1]">Sales workspace</div>
            <h1 class="font-heading text-[24px] font-bold leading-tight tracking-[-0.6px] text-[#171717] sm:text-[25px]">
                Customer Purchase Order
            </h1>
            <p class="mt-1.5 max-w-[72ch] text-[12px] leading-relaxed text-[#737373]">
                Catat dokumen PO yang diterima dari customer sebagai bukti persetujuan dan referensi pembuatan Sales Order.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @can('sales_orders.read')
                @if (\Illuminate\Support\Facades\Route::has('sales-orders.index'))
                    <a href="{{ route('sales-orders.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#dedfe6] bg-white px-3.5 py-2.5 text-[12px] font-bold text-[#404040] transition hover:border-[#b4bae2] hover:bg-[#fafafa]">
                        Lihat Sales Order
                    </a>
                @endif
            @endcan

            @can('customer_pos.create')
                @if (\Illuminate\Support\Facades\Route::has('customer-pos.create'))
                    <a href="{{ route('customer-pos.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0d21a1] px-3.5 py-2.5 text-[12px] font-bold text-white transition hover:bg-[#091772]">
                        <svg class="h-4 w-4 fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                            <use href="#i-plus"></use>
                        </svg>
                        Catat Customer PO
                    </a>
                @endif
            @endcan
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="min-h-[116px] rounded-[12px] border border-[#e8eaf0] bg-white px-[18px] pb-4 pt-[18px] shadow-[0_1px_2px_rgba(20,27,55,0.02)]">
            <div class="flex items-center justify-between text-[11px] font-semibold text-[#737373]">
                <span>PO diterima</span>
                <span class="grid h-[31px] w-[31px] place-items-center rounded-lg bg-[#e7e9f6] text-[#0d21a1]">
                    <svg class="h-[17px] w-[17px] fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                        <use href="#i-order"></use>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-[24px] font-bold tracking-[-0.7px] text-[#171717]">
                {{ number_format($totalPoCount, 0, ',', '.') }}
            </div>
            <div class="mt-1 text-[10px] text-[#737373]">Dokumen customer terdaftar</div>
        </div>

        <div class="min-h-[116px] rounded-[12px] border border-[#e8eaf0] bg-white px-[18px] pb-4 pt-[18px] shadow-[0_1px_2px_rgba(20,27,55,0.02)]">
            <div class="flex items-center justify-between text-[11px] font-semibold text-[#737373]">
                <span>Menunggu Sales Order</span>
                <span class="grid h-[31px] w-[31px] place-items-center rounded-lg bg-[#fdf9ec] text-[#92721a]">
                    <svg class="h-[17px] w-[17px] fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                        <use href="#i-clock"></use>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-[24px] font-bold tracking-[-0.7px] text-[#171717]">
                {{ number_format($receivedCount, 0, ',', '.') }}
            </div>
            <div class="mt-1 text-[10px] text-[#737373]">Quotation sudah disetujui</div>
        </div>

        <div class="min-h-[116px] rounded-[12px] border border-[#e8eaf0] bg-white px-[18px] pb-4 pt-[18px] shadow-[0_1px_2px_rgba(20,27,55,0.02)]">
            <div class="flex items-center justify-between text-[11px] font-semibold text-[#737373]">
                <span>Terhubung ke SO</span>
                <span class="grid h-[31px] w-[31px] place-items-center rounded-lg bg-[#eaf7f0] text-[#16805d]">
                    <svg class="h-[17px] w-[17px] fill-none stroke-current [stroke-width:1.7] [stroke-linecap:round] [stroke-linejoin:round]">
                        <use href="#i-trend"></use>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-[24px] font-bold tracking-[-0.7px] text-[#171717]">
                {{ number_format($linkedCount, 0, ',', '.') }}
            </div>
            <div class="mt-1 text-[10px] text-[#737373]">Referensi transaksi tersedia</div>
        </div>
    </div>

    {{-- Data Panel --}}
    <section class="overflow-hidden rounded-[12px] border border-[#e8eaf0] bg-white shadow-[0_1px_2px_rgba(20,27,55,0.02)]">
        <div class="flex flex-wrap items-center gap-2.5 border-b border-[#f0f1f5] px-[18px] py-[14px]">
            <form method="GET" action="{{ \Illuminate\Support\Facades\Route::has('customer-pos.index') ? route('customer-pos.index') : '#' }}"
                class="flex flex-1 flex-wrap items-center gap-2.5">
                <div class="w-full sm:w-[260px]">
                    <label for="cpo-search" class="sr-only">Cari Customer PO</label>
                    <input id="cpo-search" type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nomor PO / customer / quotation…"
                        class="w-full rounded-[7px] border border-[#dedfe6] bg-white px-[11px] py-[9px] text-[12px] text-[#404040] outline-none transition placeholder:text-[#a1a1a1] focus:border-[#5d6ac0] focus:ring-[3px] focus:ring-[#e7e9f6]">
                </div>

                <div class="w-full sm:w-[190px]">
                    <label for="cpo-status" class="sr-only">Filter status Customer PO</label>
                    <select id="cpo-status" name="status"
                        class="w-full rounded-[7px] border border-[#dedfe6] bg-white px-[11px] py-[9px] text-[12px] text-[#404040] outline-none transition focus:border-[#5d6ac0] focus:ring-[3px] focus:ring-[#e7e9f6]">
                        <option value="">Semua status</option>
                        @foreach ($poStatuses as $statusItem)
                            @php($stVal = is_object($statusItem) ? $statusItem->value : $statusItem)
                            <option value="{{ $stVal }}" @selected(request('status') === $stVal)>{{ $stVal }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="inline-flex items-center rounded-[7px] border border-[#dedfe6] bg-white px-3.5 py-[9px] text-[12px] font-bold text-[#404040] transition hover:border-[#b4bae2] hover:bg-[#fafafa]">
                    Filter
                </button>
            </form>
        </div>

        <div id="cpo-results">
            @include('sales.customer-pos._results')
        </div>
    </section>

    <div class="mt-3.5 rounded-[8px] border border-[#e7e9f6] bg-[#f5f6fb] px-3.5 py-3 text-[11px] leading-relaxed text-[#525252]">
        <b class="text-[#0d21a1]">Alur:</b> Quotation disetujui → Customer PO diterima dan diregistrasi → Sales membuat Sales Order dari referensi Quotation Approved / Customer PO.
    </div>
@endsection