@use('App\Support\Sales\QuotationFormat')
@use('App\Support\Sales\SalesOrderFormat')
@use('App\Enums\SalesOrderStatus')

<div class="overflow-hidden">
    <div class="overflow-x-auto" style="scrollbar-gutter: stable;">
        <table class="w-full min-w-[1150px] border-collapse text-left">
            <thead>
                <tr class="border-b border-[#eee] bg-[#fafafa] text-[11px] font-bold text-[#737373]">
                    <th class="whitespace-nowrap px-4 py-3">No. Sales Order</th>
                    <th class="whitespace-nowrap px-4 py-3">Customer</th>
                    <th class="whitespace-nowrap px-4 py-3">Basis quotation</th>
                    <th class="whitespace-nowrap px-4 py-3">Customer PO</th>
                    <th class="whitespace-nowrap px-4 py-3">Produk</th>
                    <th class="whitespace-nowrap px-4 py-3">Tanggal</th>
                    <th class="whitespace-nowrap px-4 py-3">Total</th>
                    <th class="whitespace-nowrap px-4 py-3">Pengiriman</th>
                    <th class="whitespace-nowrap px-4 py-3">Status</th>
                    <th class="whitespace-nowrap px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0f1f5] text-[12px] text-[#404040]">
                @forelse($orders as $order)
                    @php
                        $delivery = $order->deliverySummary();

                        $dnUrl = null;
                        if (\Illuminate\Support\Facades\Route::has('delivery-notes.create')) {
                            $dnUrl = route('delivery-notes.create', ['sales_order_id' => $order->sales_order_id]);
                        } elseif (\Illuminate\Support\Facades\Route::has('delivery-notes.index')) {
                            $dnUrl = route('delivery-notes.index', ['sales_order_id' => $order->sales_order_id]);
                        } elseif (\Illuminate\Support\Facades\Route::has('goods-issues.create')) {
                            $dnUrl = route('goods-issues.create', ['sales_order_id' => $order->sales_order_id]);
                        }

                        $canShowDn = in_array($order->status, ['Open', 'Processing'], true)
                            && (
                                auth()->user()?->can('delivery_notes.create') ||
                                auth()->user()?->can('delivery_notes.read') ||
                                auth()->user()?->can('goods_issues.create') ||
                                auth()->user()?->can('inventory.read')
                            );
                    @endphp
                    <tr class="transition-colors hover:bg-[#fcfcfe]">
                        <td class="whitespace-nowrap px-4 py-3.5 font-bold text-[#0d21a1]">
                            {{ $order->so_number }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium text-[#262626]">
                            {{ $order->sold_to_name_snapshot }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#525252]">
                            {{ $order->reference_number ?: '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#525252]">
                            {{ $order->customerPurchaseOrder?->po_number ?? '—' }}
                        </td>
                        <td class="min-w-[220px] max-w-[320px] px-4 py-3.5 leading-snug text-[#404040]">
                            {{ $order->productSummary() ?: 'Item belum tersedia' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#525252]">
                            {{ $order->order_date?->format('d M Y') ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-bold text-[#171717]">
                            {{ QuotationFormat::rupiah($order->grand_total) }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#525252]">
                            @if(\Brick\Math\BigDecimal::of($delivery['ordered'])->isPositive())
                                {{ SalesOrderFormat::quantity($delivery['delivered']) }} / {{ SalesOrderFormat::quantity($delivery['ordered']) }} unit
                            @else
                                —
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <span class="inline-flex items-center gap-[5px] whitespace-nowrap rounded-[5px] px-2 py-1 text-[10px] font-bold before:h-[5px] before:w-[5px] before:rounded-full before:bg-current {{ SalesOrderStatus::badgeClasses($order->status) }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <button type="button"
                                    data-so-detail-url="{{ route('sales-orders.show', $order) }}"
                                    class="cursor-pointer bg-transparent p-1 text-[11px] font-bold text-[#0d21a1] hover:underline">
                                    Detail
                                </button>

                                <a href="{{ route('sales-orders.print', ['salesOrder' => $order, 'autoprint' => 1]) }}"
                                    target="_blank" rel="noopener"
                                    class="p-1 text-[11px] font-bold text-[#0d21a1] hover:underline">
                                    Print
                                </a>

                                @if ($canShowDn)
                                    @if ($dnUrl)
                                        <a href="{{ $dnUrl }}"
                                            class="p-1 text-[11px] font-bold text-[#0d21a1] hover:underline">
                                            Delivery Note
                                        </a>
                                    @else
                                        <button type="button"
                                            data-so-toast="Modul Delivery Note akan aktif setelah branch Warehouse/Inventory di-merge."
                                            class="cursor-pointer bg-transparent p-1 text-[11px] font-bold text-[#0d21a1] hover:underline">
                                            Delivery Note
                                        </button>
                                    @endif
                                @endif

                                @if($cancelable[$order->sales_order_id] ?? false)
                                    <button type="button"
                                        data-so-cancel-url="{{ route('sales-orders.cancel', $order) }}"
                                        data-so-number="{{ $order->so_number }}"
                                        class="cursor-pointer bg-transparent p-1 text-[11px] font-bold text-[#b54740] hover:underline">
                                        Batalkan
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-4 py-12 text-center text-[12px] text-[#737373]">
                            Tidak ada Sales Order.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-[#f0f1f5] bg-white px-4 py-3 text-[11px] text-[#737373]">
        <span>
            Menampilkan <strong class="font-bold text-[#404040]">{{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }}</strong>
            dari <strong class="font-bold text-[#404040]">{{ $orders->total() }}</strong>
        </span>

        <label for="so-per-page" class="whitespace-nowrap">Tampilkan</label>
        <select id="so-per-page" data-so-per-page-select
            class="rounded-[6px] border border-[#dedfe6] bg-white px-2 py-1 text-[11px] text-[#404040] outline-none focus:border-[#5d6ac0] focus:ring-2 focus:ring-[#e7e9f6]">
            @foreach([10, 25, 50, 100] as $size)
                <option value="{{ $size }}" @selected((int) ($perPage ?? request('per_page', 10)) === $size)>{{ $size }}</option>
            @endforeach
        </select>

        <button type="button" data-so-page-url="{{ $orders->previousPageUrl() }}"
            class="rounded-[6px] border border-[#dedfe6] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#404040] transition hover:bg-[#fafafa] disabled:cursor-not-allowed disabled:opacity-40"
            {{ $orders->onFirstPage() ? 'disabled' : '' }}>
            Sebelumnya
        </button>

        <span class="whitespace-nowrap">
            Halaman <strong class="font-bold text-[#404040]">{{ $orders->currentPage() }}</strong>/{{ max(1, $orders->lastPage()) }}
        </span>

        <button type="button" data-so-page-url="{{ $orders->nextPageUrl() }}"
            class="rounded-[6px] border border-[#dedfe6] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#404040] transition hover:bg-[#fafafa] disabled:cursor-not-allowed disabled:opacity-40"
            {{ !$orders->hasMorePages() ? 'disabled' : '' }}>
            Berikutnya
        </button>
    </div>
</div>