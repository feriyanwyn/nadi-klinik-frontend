<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pasien {{ $visit->visit_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #13233d; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #111e34; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { font-size: 16px; margin: 0 0 4px; color: #111e34; }
        .header p { margin: 0; font-size: 10px; color: #536780; }
        .meta { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
        .meta td { padding: 3px 0; }
        .table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .table th { background: #f6f8fc; border-bottom: 1px solid #cbd5e1; text-align: left; padding: 6px; font-size: 10px; }
        .table td { border-bottom: 1px solid #eef2f8; padding: 6px; }
        .right { text-align: right; }
        .totals { width: 100%; margin-top: 12px; }
        .totals td { padding: 3px 0; }
        .grand { font-size: 13px; font-weight: bold; border-top: 1px solid #111e34; padding-top: 6px; }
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
            <td><strong>No. Invoice:</strong> {{ $visit->payment?->invoice_number ?? '-' }}</td>
            <td class="right"><strong>Tanggal:</strong> {{ $visit->visited_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Pasien:</strong> {{ $visit->patient->name }} ({{ $visit->patient->medical_record_number }})</td>
            <td class="right"><strong>Layanan:</strong> {{ ucfirst($visit->type) }}</td>
        </tr>
        <tr>
            <td><strong>Dokter:</strong> {{ $visit->doctor?->name ?? '-' }}</td>
            <td class="right"><strong>Status:</strong> {{ strtoupper($visit->payment?->status ?? 'SELESAI') }}</td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th>Uraian Layanan / Obat</th>
                <th class="right">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($visit->treatments as $t)
                <tr>
                    <td>{{ $t->action_name }}</td>
                    <td class="right">1</td>
                    <td class="right">{{ format_rupiah($t->fee) }}</td>
                </tr>
            @endforeach
            @if ($visit->prescription)
                @foreach ($visit->prescription->items as $item)
                    <tr>
                        <td>{{ $item->medicine->name }} ({{ $item->dosage }})</td>
                        <td class="right">{{ $item->quantity }}</td>
                        <td class="right">{{ format_rupiah($item->subtotal) }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="right">{{ format_rupiah($visit->payment?->subtotal ?? 0) }}</td>
        </tr>
        <tr>
            <td>Diskon / Promo</td>
            <td class="right">- {{ format_rupiah($visit->payment?->discount_amount ?? 0) }}</td>
        </tr>
        <tr>
            <td class="grand">Total Tagihan ({{ strtoupper($visit->payment?->method ?? '-') }})</td>
            <td class="right grand">{{ format_rupiah($visit->payment?->total_amount ?? 0) }}</td>
        </tr>
        <tr>
            <td>Dibayar</td>
            <td class="right">{{ format_rupiah($visit->payment?->paid_amount ?? 0) }}</td>
        </tr>
    </table>

    <div class="footer">
        {{ $clinic->receipt_footer }}
    </div>
</body>
</html>
