<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Obat {{ $purchase->purchase_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #13233d; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #111e34; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { font-size: 16px; margin: 0 0 4px; }
        .header p { margin: 0; font-size: 10px; color: #536780; }
        .meta { width: 100%; margin-bottom: 12px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .table th { background: #f6f8fc; border-bottom: 1px solid #cbd5e1; text-align: left; padding: 6px; font-size: 10px; }
        .table td { border-bottom: 1px solid #eef2f8; padding: 6px; }
        .right { text-align: right; }
        .grand { font-size: 13px; font-weight: bold; margin-top: 10px; text-align: right; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #536780; border-top: 1px dashed #cbd5e1; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $clinic->name }}</h1>
        <p>{{ $clinic->address }} • Telp: {{ $clinic->phone }}</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Kode Transaksi:</strong> {{ $purchase->purchase_code }}</td>
            <td class="right"><strong>Tanggal:</strong> {{ $purchase->purchased_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Pembeli:</strong> {{ $purchase->buyer_name }} ({{ $purchase->buyer_id_number }})</td>
            <td class="right"><strong>Metode:</strong> {{ strtoupper($purchase->payment?->method ?? 'CASH') }}</td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th class="right">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchase->items as $item)
                <tr>
                    <td>{{ $item->medicine->name }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ format_rupiah($item->unit_price) }}</td>
                    <td class="right">{{ format_rupiah($item->subtotal) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="grand">Total Pembayaran: {{ format_rupiah($purchase->total_amount) }} (LUNAS)</p>

    <div class="footer">{{ $clinic->receipt_footer }}</div>
</body>
</html>
