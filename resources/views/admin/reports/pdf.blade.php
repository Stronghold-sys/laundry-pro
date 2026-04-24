<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pendapatan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; padding: 25px 0 15px; border-bottom: 3px solid #1E6FDB; margin-bottom: 15px; }
        .header h1 { font-size: 20px; color: #1E6FDB; margin-bottom: 3px; }
        .header p { font-size: 10px; color: #666; }
        .meta table { width: 100%; }
        .meta td { padding: 3px 0; }
        .meta .label { color: #888; width: 140px; }
        .meta .value { font-weight: bold; }
        .summary { margin-bottom: 20px; }
        .summary-box { display: inline-block; width: 32%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; text-align: center; vertical-align: top; }
        .summary-box h3 { font-size: 8px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 5px; }
        .summary-box p { font-size: 18px; font-weight: bold; color: #1E6FDB; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data th { background-color: #1E6FDB; color: #fff; padding: 8px 6px; text-align: left; font-size: 8px; text-transform: uppercase; letter-spacing: 1px; }
        table.data td { padding: 7px 6px; border-bottom: 1px solid #f1f5f9; font-size: 9px; }
        table.data tr:nth-child(even) { background-color: #f8fafc; }
        table.data .number { text-align: right; font-weight: bold; }
        table.data .center { text-align: center; }
        .total-row { background-color: #f8fafc !important; }
        .total-row td { font-weight: bold; font-size: 11px; border-top: 2px solid #1E6FDB; padding: 10px 6px; }
        .footer { text-align: center; margin-top: 20px; padding-top: 10px; border-top: 1px solid #e2e8f0; color: #94a3b8; font-size: 8px; }
        .status-badge { display: inline-block; padding: 2px 6px; border-radius: 3px; font-size: 8px; font-weight: bold; }
        .status-paid { background: #dcfce7; color: #16a34a; }
        .status-waiting { background: #fef3c7; color: #d97706; }
        .status-unpaid { background: #fef2f2; color: #dc2626; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ \App\Models\Setting::get('business_name', 'LAUNDRY PRO') }}</h1>
        <p>{{ \App\Models\Setting::get('business_address', '') }}</p>
        <p>Telp: {{ \App\Models\Setting::get('business_whatsapp', '-') }}</p>
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="font-size: 14px; margin-bottom: 4px;">LAPORAN PENDAPATAN</h2>
        <p style="color: #666;">Periode: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
    </div>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 32%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; text-align: center;">
                <p style="font-size: 8px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 4px;">Total Pendapatan</p>
                <p style="font-size: 18px; font-weight: bold; color: #1E6FDB;">Rp {{ number_format($totalRevenue) }}</p>
            </td>
            <td style="width: 2%;"></td>
            <td style="width: 32%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; text-align: center;">
                <p style="font-size: 8px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 4px;">Total Pesanan</p>
                <p style="font-size: 18px; font-weight: bold; color: #1E6FDB;">{{ $orders->count() }}</p>
            </td>
            <td style="width: 2%;"></td>
            <td style="width: 32%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; text-align: center;">
                <p style="font-size: 8px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 4px;">Rata-rata per Order</p>
                <p style="font-size: 18px; font-weight: bold; color: #1E6FDB;">Rp {{ $orders->count() > 0 ? number_format($totalRevenue / $orders->count()) : 0 }}</p>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th>No. Resi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>No. HP</th>
                <th>Layanan</th>
                <th style="text-align: center;">Berat</th>
                <th>Durasi</th>
                <th style="text-align: center;">Metode</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $i => $order)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="font-weight: bold;">{{ $order->order_code }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->customer_phone }}</td>
                <td>{{ $order->service->name ?? '-' }}</td>
                <td class="center">{{ $order->weight_kg }} kg</td>
                <td>{{ $order->duration_option }}</td>
                <td class="center">{{ $order->payment_method }}</td>
                <td class="center">
                    @if($order->payment_status === 'paid')
                        <span class="status-badge status-paid">LUNAS</span>
                    @elseif($order->payment_status === 'waiting_verification')
                        <span class="status-badge status-waiting">VERIFIKASI</span>
                    @else
                        <span class="status-badge status-unpaid">BELUM</span>
                    @endif
                </td>
                <td class="number">Rp {{ number_format($order->total_price) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="10" style="text-align: right;">TOTAL PENDAPATAN:</td>
                <td class="number" style="color: #1E6FDB;">Rp {{ number_format($totalRevenue) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</p>
        <p>Laporan ini dibuat secara otomatis oleh sistem {{ \App\Models\Setting::get('business_name', 'Laundry Pro') }}.</p>
    </div>
</body>
</html>
