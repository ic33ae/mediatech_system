@php
    $poCollection = $customerPos ?? $orders ?? collect();
@endphp

<div class="overflow-hidden">
    <div class="overflow-x-auto" style="scrollbar-gutter: stable;">
        <table class="w-full min-w-[1000px] border-collapse text-left">
            <thead>
                <tr class="border-b border-[#eee] bg-[#fafafa] text-[11px] font-bold text-[#737373]">
                    <th class="whitespace-nowrap px-4 py-3">No. Customer PO</th>
                    <th class="whitespace-nowrap px-4 py-3">Customer</th>
                    <th class="whitespace-nowrap px-4 py-3">Quotation</th>
                    <th class="whitespace-nowrap px-4 py-3">Tanggal diterima</th>
                    <th class="whitespace-nowrap px-4 py-3">Lampiran</th>
                    <th class="whitespace-nowrap px-4 py-3">Sales Order</th>
                    <th class="whitespace-nowrap px-4 py-3">Status</th>
                    <th class="whitespace-nowrap px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0f1f5] text-[12px] text-[#404040]">
                @forelse ($poCollection as $po)
                    @php
                        $isLinked = ($po->status === 'Linked to SO') || ($po->salesOrder !== null);
                        $badgeStyle = $isLinked
                            ? 'bg-[#eaf7f0] text-[#16805d]'
                            : 'bg-[#fdf5dc] text-[#92721a]';
                    @endphp
                    <tr class="transition-colors hover:bg-[#fcfcfe]">
                        <td class="whitespace-nowrap px-4 py-3.5 font-bold text-[#0d21a1]">
                            {{ $po->po_number }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium text-[#262626]">
                            {{ $po->quotation?->bill_to_name_snapshot ?? $po->customer?->name ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#525252]">
                            {{ $po->quotation?->quotation_number ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#525252]">
                            {{ $po->received_date?->format('d M Y') ?? $po->po_date?->format('d M Y') ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#525252]">
                            {{ $po->attachment_name ?? $po->file_name ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#0d21a1]">
                            {{ $po->salesOrder?->so_number ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <span class="inline-flex items-center gap-[5px] whitespace-nowrap rounded-[5px] px-2 py-1 text-[10px] font-bold before:h-[5px] before:w-[5px] before:rounded-full before:bg-current {{ $badgeStyle }}">
                                {{ $po->status ?? ($isLinked ? 'Linked to SO' : 'Received') }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                @if (\Illuminate\Support\Facades\Route::has('customer-pos.show'))
                                    <a href="{{ route('customer-pos.show', $po) }}"
                                        class="p-1 text-[11px] font-bold text-[#0d21a1] hover:underline">
                                        Detail
                                    </a>
                                @endif

                                @if (!$isLinked && auth()->user()?->can('sales_orders.create') && \Illuminate\Support\Facades\Route::has('sales-orders.create'))
                                    <a href="{{ route('sales-orders.create', ['customer_po_id' => $po->getKey()]) }}"
                                        class="p-1 text-[11px] font-bold text-[#0d21a1] hover:underline">
                                        Buat SO
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-[12px] text-[#737373]">
                            Tidak ada data Customer Purchase Order.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($poCollection, 'links'))
        <div class="border-t border-[#f0f1f5] bg-white px-4 py-3 text-[11px] text-[#737373]">
            {{ $poCollection->withQueryString()->links() }}
        </div>
    @endif
</div>