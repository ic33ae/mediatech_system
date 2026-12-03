@use('App\Support\Sales\QuotationFormat')
@use('App\Support\Sales\SalesOrderFormat')
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Sales Order - Meditech</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        * { box-sizing: border-box; }
        body { font: 10pt Arial, sans-serif; color: #20252b; }
        h1 { margin: 0 0 5px; font-size: 20pt; color: #0d21a1; }
        .muted { color: #69727b; font-size: 9pt; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #0d21a1; padding-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        thead { display: table-header-group; }
        th { background: #0d21a1; color: #fff; text-align: left; padding: 9px 7px; font-size: 9pt; }
        td { border-bottom: 1px solid #d9dee3; padding: 8px 7px; font-size: 9.5pt; }
        tr { break-inside: avoid; page-break-inside: avoid; }
        .right { text-align: right; }
        .toolbar { margin-bottom: 15px; text-align: right; }
        button { border: 0; border-radius: 5px; padding: 9px 15px; background: #0d21a1; color: #fff; font-weight: bold; cursor: pointer; }
        @media print { .toolbar { display: none; } body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
    </style>
</head>
<body>
    <div class="toolbar"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <header class="header">
        <div>
            <h1>Laporan Sales Order</h1>
            <div class="muted">PT Meditech Cipta Inovasi · Meditech System</div>
        </div>
        <div class="muted" style="text-align:right">
            Dicetak: {{ ($printedAt ?? now())->translatedFormat('d M Y H:i') }}<br>
            @if(!empty($filters['search'] ?? request('search'))) Pencarian: {{ $filters['search'] ?? request('search') }}<br>@endif
            @if(!empty($filters['status'] ?? request('status'))) Status: {{ $filters['status'] ?? request('status') }}@else Status: Semua status @endif
        </div>
    </header>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>No. Sales Order</th>
                <th>Customer</th>
                <th>Basis Quotation</th>
                <th>Customer PO</th>
                <th>Tanggal</th>
                <th>Pengiriman</th>
                <th class="right">Total (termasuk PPN)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
                @php($delivery = $order->deliverySummary())
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->so_number }}</td>
                    <td>{{ $order->sold_to_name_snapshot }}</td>
                    <td>{{ $order->reference_number ?: '-' }}</td>
                    <td>{{ $order->customerPurchaseOrder?->po_number ?? '-' }}</td>
                    <td>{{ $order->order_date?->format('d-m-Y') }}</td>
                    <td>
                        @if(\Brick\Math\BigDecimal::of($delivery['ordered'])->isPositive())
                            {{ SalesOrderFormat::quantity($delivery['delivered']) }} / {{ SalesOrderFormat::quantity($delivery['ordered']) }} unit
                        @else
                            -
                        @endif
                    </td>
                    <td class="right">{{ QuotationFormat::rupiah($order->grand_total) }}</td>
                    <td>{{ $order->status }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;padding:20px">Tidak ada data Sales Order.</td></tr>
            @endforelse
        </tbody>
    </table>

    @php($totalValue = $reportTotal ?? collect($orders)->sum(fn($o) => (float) $o->grand_total))
    <p class="muted">Jumlah Sales Order: {{ collect($orders)->count() }} · Total nilai pesanan: {{ QuotationFormat::rupiah($totalValue) }}</p>

    <script>
        (() => {
            const params = new URLSearchParams(window.location.search);
            if (!params.has('autoprint')) return;
            window.addEventListener('load', () => {
                window.setTimeout(() => window.print(), 300);
            });
        })();
    </script>
</body>
</html>