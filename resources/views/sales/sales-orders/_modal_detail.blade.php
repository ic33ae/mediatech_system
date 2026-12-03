@use('App\Support\Sales\QuotationFormat')
@use('App\Support\Sales\SalesOrderFormat')
@use('App\Enums\SalesOrderStatus')

@php
    $isCancelled = $order->status === 'Cancelled' || $order->status === SalesOrderStatus::Cancelled->value;
    $delivery = $order->deliverySummary();
    $canSeeProfit = auth()->user()?->can('profit.read') && !$isCancelled;
    $hasMissingUnitCost = $order->items->contains(fn($item) => $item->unit_cost_snapshot === null);
    $finArray = is_array($financials ?? null) ? $financials : (is_object($financials ?? null) ? (array) $financials : []);
    $finRevenue = $finArray['revenue'] ?? $finArray['net_revenue'] ?? $order->subtotal;
    $finCost = $finArray['cost'] ?? $finArray['total_cost'] ?? null;
    $finProfit = $finArray['profit'] ?? $finArray['gross_profit'] ?? null;
    $finMargin = $finArray['margin'] ?? $finArray['gross_margin'] ?? null;
    $costUnavailable = $hasMissingUnitCost || $finCost === null;
@endphp

<div class="space-y-5 text-[12px] text-[#404040]">
    {{-- Header Ringkasan Dokumen --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-[10px] border border-[#e8eaf0] bg-[#f7f8fc] px-4 py-3.5">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-[16px] font-extrabold tracking-[-0.3px] text-[#0d21a1]">{{ $order->so_number }}</span>
            <span class="inline-flex items-center gap-[5px] whitespace-nowrap rounded-[5px] px-2 py-1 text-[10px] font-bold before:h-[5px] before:w-[5px] before:rounded-full before:bg-current {{ SalesOrderStatus::badgeClasses($order->status) }}">
                {{ $order->status }}
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('sales-orders.print', ['salesOrder' => $order, 'autoprint' => 1]) }}"
                target="_blank" rel="noopener"
                class="inline-flex items-center gap-1.5 rounded-[7px] border border-[#dedfe6] bg-white px-3 py-1.5 text-[11px] font-bold text-[#0d21a1] transition hover:border-[#b4bae2] hover:bg-[#fafafa]">
                Print SO
            </a>

            @if ($canCancel)
                <button type="button"
                    data-so-cancel-url="{{ route('sales-orders.cancel', $order) }}"
                    data-so-number="{{ $order->so_number }}"
                    class="inline-flex items-center gap-1.5 rounded-[7px] bg-[#b54740] px-3 py-1.5 text-[11px] font-bold text-white transition hover:bg-[#9a3a34]">
                    Batalkan Sales Order
                </button>
            @endif
        </div>
    </div>

    {{-- Status Pembatalan atau Alasan Pemblokiran Pembatalan --}}
    @if ($isCancelled)
        <div class="rounded-[10px] border border-[#f5c2bf] bg-[#fff0ef] p-3.5 text-[11px] text-[#b54740]">
            <div class="font-bold">Sales Order Dibatalkan</div>
            <p class="mt-1">
                Alasan: <strong class="font-bold">{{ $order->cancellation_reason ?: '—' }}</strong>
            </p>
            <p class="mt-0.5 text-[10px] opacity-90">
                Oleh: {{ $order->canceller?->name ?? $order->cancelled_by_name ?? '—' }}
                @if ($order->cancelled_at)
                    · {{ $order->cancelled_at->translatedFormat('d M Y H:i') }}
                @endif
            </p>
        </div>
    @elseif (!$canCancel && !empty($blockedReason))
        <div class="rounded-[8px] border border-[#e7e9f6] bg-[#f5f6fb] px-3.5 py-2.5 text-[11px] text-[#525252]">
            <b class="text-[#0d21a1]">Info pembatalan:</b> {{ $blockedReason }}
        </div>
    @endif

    {{-- Metadata Dokumen (Snapshot) --}}
    <div class="grid grid-cols-2 gap-3 rounded-[10px] border border-[#eceef4] bg-white p-4 sm:grid-cols-4">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Tanggal Order</div>
            <div class="mt-1 font-bold text-[#171717]">{{ $order->order_date?->translatedFormat('d M Y') ?? '—' }}</div>
        </div>
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Basis Quotation</div>
            <div class="mt-1 font-bold text-[#171717]">{{ $order->reference_number ?: '—' }}</div>
        </div>
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Customer PO</div>
            <div class="mt-1 font-bold text-[#171717]">{{ $order->customerPurchaseOrder?->po_number ?? '—' }}</div>
        </div>
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Sales</div>
            <div class="mt-1 font-bold text-[#171717]">{{ $order->sales_name_snapshot ?: '—' }}</div>
        </div>
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Termin Pembayaran</div>
            <div class="mt-1 font-semibold text-[#262626]">{{ $order->payment_terms_snapshot ?: 'Sesuai kesepakatan' }}</div>
        </div>
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Target Kirim</div>
            <div class="mt-1 font-semibold text-[#262626]">{{ $order->delivery_date?->translatedFormat('d M Y') ?? 'Sesuai kesepakatan' }}</div>
        </div>
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Metode Pengiriman</div>
            <div class="mt-1 font-semibold text-[#262626]">{{ $order->shipment_method ?: '—' }}</div>
        </div>
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Progres Pengiriman</div>
            <div class="mt-1 font-bold text-[#0d21a1]">
                @if(\Brick\Math\BigDecimal::of($delivery['ordered'])->isPositive())
                    {{ SalesOrderFormat::quantity($delivery['delivered']) }} / {{ SalesOrderFormat::quantity($delivery['ordered']) }} unit
                @else
                    —
                @endif
            </div>
        </div>
    </div>

    {{-- Snapshot Pihak Terkait (Sold To & Ship To) --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <div class="rounded-[10px] border border-[#eceef4] bg-[#fafafa] p-3.5">
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Kepada (Sold To · Snapshot)</div>
            <div class="mt-1.5 text-[13px] font-bold text-[#171717]">{{ $order->sold_to_name_snapshot }}</div>
            <div class="mt-1 whitespace-pre-line text-[11px] leading-relaxed text-[#525252]">
                {{ $order->sold_to_address_snapshot ?: '—' }}
            </div>
            @if ($order->contact_phone_snapshot)
                <div class="mt-1 text-[11px] text-[#525252]">Tel. {{ $order->contact_phone_snapshot }}</div>
            @endif
            @if ($order->attention_snapshot)
                <div class="mt-0.5 text-[11px] text-[#525252]">Attn. {{ $order->attention_snapshot }}</div>
            @endif
        </div>

        <div class="rounded-[10px] border border-[#eceef4] bg-[#fafafa] p-3.5">
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Kirim Ke (Ship To · Snapshot)</div>
            <div class="mt-1.5 text-[13px] font-bold text-[#171717]">
                {{ $order->ship_to_name_snapshot ?: $order->sold_to_name_snapshot }}
            </div>
            <div class="mt-1 whitespace-pre-line text-[11px] leading-relaxed text-[#525252]">
                {{ $order->ship_to_address_snapshot ?: '—' }}
            </div>
        </div>
    </div>

    {{-- Daftar Item Snapshot --}}
    <div>
        <h3 class="mb-2 text-[12px] font-bold text-[#262626]">Rincian Item Pesanan (Snapshot)</h3>
        <div class="overflow-x-auto rounded-[10px] border border-[#eceef4]">
            <table class="w-full border-collapse text-left text-[12px]">
                <thead>
                    <tr class="border-b border-[#eee] bg-[#fafafa] text-[10px] font-bold uppercase tracking-wide text-[#737373]">
                        <th class="px-3 py-2.5">No.</th>
                        <th class="px-3 py-2.5">Kode</th>
                        <th class="px-3 py-2.5">Nama Barang / Jasa</th>
                        <th class="px-3 py-2.5 text-right">Qty</th>
                        <th class="px-3 py-2.5 text-right">Harga Satuan</th>
                        @if ($canSeeProfit)
                            <th class="px-3 py-2.5 text-right">HPP Snapshot</th>
                        @endif
                        <th class="px-3 py-2.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0f1f5]">
                    @forelse ($order->items as $index => $item)
                        @php($rawQty = (string) ($item->getRawOriginal('quantity_ordered') ?? $item->quantity_ordered))
                        <tr>
                            <td class="px-3 py-2.5 text-[#737373]">{{ $index + 1 }}</td>
                            <td class="whitespace-nowrap px-3 py-2.5 font-semibold text-[#0d21a1]">
                                {{ $item->product_code_snapshot ?: '—' }}
                            </td>
                            <td class="px-3 py-2.5 font-medium text-[#262626]">
                                {{ $item->product_name_snapshot }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-2.5 text-right text-[#404040]">
                                {{ SalesOrderFormat::quantity($rawQty) }} {{ $item->unit_snapshot }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-2.5 text-right text-[#404040]">
                                {{ QuotationFormat::rupiah($item->unit_price) }}
                            </td>
                            @if ($canSeeProfit)
                                <td class="whitespace-nowrap px-3 py-2.5 text-right text-[#525252]">
                                    @if ($item->unit_cost_snapshot === null)
                                        <span class="rounded bg-[#fdf5dc] px-1.5 py-0.5 text-[10px] font-bold text-[#92721a]">Belum tersedia</span>
                                    @else
                                        {{ QuotationFormat::rupiah($item->unit_cost_snapshot) }}
                                    @endif
                                </td>
                            @endif
                            <td class="whitespace-nowrap px-3 py-2.5 text-right font-bold text-[#171717]">
                                {{ QuotationFormat::rupiah($item->subtotal) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canSeeProfit ? 7 : 6 }}" class="px-3 py-6 text-center text-[#737373]">
                                Tidak ada item pada Sales Order ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Catatan & Ringkasan Nominal Snapshot --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-[1fr_290px]">
        <div class="rounded-[10px] border border-[#eceef4] bg-[#fafafa] p-3.5">
            <div class="text-[10px] font-bold uppercase tracking-wide text-[#737373]">Keterangan</div>
            <p class="mt-1.5 whitespace-pre-line text-[11px] leading-relaxed text-[#404040]">
                {{ $order->peripheral_notes ?: 'Tidak ada catatan tambahan.' }}
            </p>
        </div>

        <div class="rounded-[10px] bg-[#f7f8fc] p-3.5">
            <div class="flex justify-between py-1 text-[11px] text-[#525252]">
                <span>Subtotal</span>
                <strong class="text-[#262626]">{{ QuotationFormat::rupiah($order->subtotal) }}</strong>
            </div>
            @if ((float) $order->discount_amount > 0)
                <div class="flex justify-between py-1 text-[11px] text-[#525252]">
                    <span>Diskon</span>
                    <strong class="text-[#262626]">− {{ QuotationFormat::rupiah($order->discount_amount) }}</strong>
                </div>
            @endif
            <div class="flex justify-between py-1 text-[11px] text-[#525252]">
                <span>PPN ({{ QuotationFormat::percent($order->tax_rate) }})</span>
                <strong class="text-[#262626]">{{ QuotationFormat::rupiah($order->tax_amount) }}</strong>
            </div>
            @if ((float) $order->other_charges > 0)
                <div class="flex justify-between py-1 text-[11px] text-[#525252]">
                    <span>Biaya Lain-lain</span>
                    <strong class="text-[#262626]">{{ QuotationFormat::rupiah($order->other_charges) }}</strong>
                </div>
            @endif
            <div class="mt-2 flex items-baseline justify-between border-t border-[#dfe2ee] pt-2.5 text-[12px] font-bold text-[#171717]">
                <span>Total Sales Order</span>
                <span class="text-[15px] font-extrabold text-[#0d21a1]">{{ QuotationFormat::rupiah($order->grand_total) }}</span>
            </div>
        </div>
    </div>

    {{-- Blok Ringkasan Finansial & Profit (Hanya izin profit.read & status bukan Cancelled) --}}
    @if ($canSeeProfit)
        <div class="rounded-[10px] border border-[#b4bae2] bg-[#f5f6fb] p-4">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-[12px] font-bold text-[#0d21a1]">Ringkasan Finansial & Estimasi Profit (Internal)</h3>
                <span class="rounded bg-[#e7e9f6] px-2 py-0.5 text-[10px] font-bold text-[#0d21a1]">profit.read</span>
            </div>

            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-lg border border-[#e8eaf0] bg-white p-2.5">
                    <div class="text-[10px] font-semibold text-[#737373]">Nilai Penjualan (DPP)</div>
                    <div class="mt-1 text-[13px] font-bold text-[#171717]">
                        {{ QuotationFormat::rupiah($finRevenue) }}
                    </div>
                </div>

                <div class="rounded-lg border border-[#e8eaf0] bg-white p-2.5">
                    <div class="text-[10px] font-semibold text-[#737373]">Total HPP Snapshot</div>
                    <div class="mt-1 text-[13px] font-bold {{ $costUnavailable ? 'text-[#92721a]' : 'text-[#171717]' }}">
                        {{ $costUnavailable ? 'Belum tersedia' : QuotationFormat::rupiah($finCost) }}
                    </div>
                </div>

                <div class="rounded-lg border border-[#e8eaf0] bg-white p-2.5">
                    <div class="text-[10px] font-semibold text-[#737373]">Estimasi Profit</div>
                    <div class="mt-1 text-[13px] font-bold {{ $costUnavailable || $finProfit === null ? 'text-[#92721a]' : 'text-[#16805d]' }}">
                        {{ $costUnavailable || $finProfit === null ? 'Belum tersedia' : QuotationFormat::rupiah($finProfit) }}
                    </div>
                </div>

                <div class="rounded-lg border border-[#e8eaf0] bg-white p-2.5">
                    <div class="text-[10px] font-semibold text-[#737373]">Margin</div>
                    <div class="mt-1 text-[13px] font-bold {{ $costUnavailable || $finMargin === null ? 'text-[#92721a]' : 'text-[#0d21a1]' }}">
                        {{ $costUnavailable || $finMargin === null ? 'Belum tersedia' : QuotationFormat::percent($finMargin) }}
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Daftar Delivery Note (Read-Only) --}}
    <div>
        <div class="mb-2 flex items-center justify-between">
            <h3 class="text-[12px] font-bold text-[#262626]">Delivery Note Terkait (Read-Only)</h3>
            <span class="text-[10px] font-semibold text-[#737373]">{{ collect($deliveryNotes)->count() }} dokumen</span>
        </div>

        <div class="overflow-x-auto rounded-[10px] border border-[#eceef4]">
            <table class="w-full border-collapse text-left text-[11px]">
                <thead>
                    <tr class="border-b border-[#eee] bg-[#fafafa] text-[10px] font-bold uppercase tracking-wide text-[#737373]">
                        <th class="px-3 py-2">No. Delivery Note</th>
                        <th class="px-3 py-2">Tanggal Kirim</th>
                        <th class="px-3 py-2">Gudang / Referensi</th>
                        <th class="px-3 py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0f1f5]">
                    @forelse ($deliveryNotes as $dn)
                        @php
                            $dnNumber = is_array($dn) ? ($dn['dn_number'] ?? $dn['issue_number'] ?? '—') : ($dn->dn_number ?? $dn->issue_number ?? '—');
                            $dnDate = is_array($dn) ? ($dn['delivery_date'] ?? $dn['issued_at'] ?? '—') : ($dn->delivery_date?->format('d M Y') ?? $dn->issued_at?->format('d M Y') ?? '—');
                            $dnRef = is_array($dn) ? ($dn['warehouse_name'] ?? $dn['notes'] ?? '—') : ($dn->warehouse?->name ?? $dn->notes ?? '—');
                            $dnStatus = is_array($dn) ? ($dn['status'] ?? 'Posted') : ($dn->status ?? 'Posted');
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap px-3 py-2 font-bold text-[#0d21a1]">{{ $dnNumber }}</td>
                            <td class="whitespace-nowrap px-3 py-2 text-[#525252]">{{ $dnDate }}</td>
                            <td class="px-3 py-2 text-[#404040]">{{ $dnRef }}</td>
                            <td class="whitespace-nowrap px-3 py-2">
                                <span class="inline-flex items-center gap-[5px] rounded-[5px] bg-[#eaf7f0] px-2 py-0.5 text-[10px] font-bold text-[#16805d] before:h-[5px] before:w-[5px] before:rounded-full before:bg-current">
                                    {{ $dnStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3 py-5 text-center text-[#737373]">
                                Belum ada Delivery Note untuk Sales Order ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Riwayat Aktivitas ($history) --}}
    <div>
        <h3 class="mb-2 text-[12px] font-bold text-[#262626]">Riwayat Dokumen</h3>
        <div class="divide-y divide-[#f0f1f5] rounded-[10px] border border-[#eceef4] bg-white px-3.5">
            @forelse ($history as $entry)
                @php
                    $hTitle = is_array($entry) ? ($entry['description'] ?? $entry['action'] ?? 'Aktivitas') : ($entry->description ?? $entry->action ?? 'Aktivitas');
                    $hActor = is_array($entry) ? ($entry['user'] ?? $entry['actor_name'] ?? '') : ($entry->user?->name ?? $entry->actor_name ?? '');
                    $hTime = is_array($entry) ? ($entry['time'] ?? $entry['created_at'] ?? '') : ($entry->created_at?->translatedFormat('d M Y H:i') ?? '');
                @endphp
                <div class="flex items-start gap-2.5 py-2.5">
                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#0d21a1]"></span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[11px] font-semibold text-[#404040]">{{ $hTitle }}</div>
                        <div class="mt-0.5 text-[10px] text-[#a1a1a1]">
                            {{ $hActor ?: 'Sistem' }} @if ($hTime) · {{ $hTime }} @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-4 text-center text-[11px] text-[#737373]">Belum ada catatan riwayat tambahan.</div>
            @endforelse
        </div>
    </div>
</div>