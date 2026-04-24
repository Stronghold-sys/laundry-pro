<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kwitansi - {{ $order->order_code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #333; padding: 15px; }
        
        /* Header */
        .header { text-align: center; border-bottom: 2px solid #1E6FDB; margin-bottom: 10px; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 16px; color: #1E6FDB; letter-spacing: 1px; }
        .header .address { margin: 2px 0 1px; font-size: 8px; color: #666; }
        .header .contact { font-size: 8px; color: #888; }
        
        /* Title */
        .doc-title { text-align: center; margin: 10px 0; }
        .doc-title h2 { font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: #333; margin-bottom: 3px; }
        .doc-title .order-code { font-size: 14px; font-weight: bold; color: #1E6FDB; }
        .doc-title .order-date { font-size: 8px; color: #999; margin-top: 2px; }
        
        /* Dividers */
        .divider-dashed { border-top: 1px dashed #ccc; margin: 8px 0; }
        
        /* Info Grid */
        .info-grid { width: 100%; margin-bottom: 10px; }
        .info-grid td { padding: 2px 0; vertical-align: top; }
        .info-grid .label { color: #888; font-size: 8px; width: 90px; text-transform: uppercase; }
        .info-grid .value { font-weight: bold; font-size: 9px; color: #222; }
        .info-grid .colon { width: 10px; color: #888; text-align: center; }
        
        /* Items Table */
        .items-table { width: 100%; border-collapse: collapse; margin: 8px 0; }
        .items-table th { border-bottom: 1px solid #1E6FDB; text-align: left; padding: 4px 2px; color: #555; font-size: 8px; text-transform: uppercase; }
        .items-table th.right { text-align: right; }
        .items-table th.center { text-align: center; }
        .items-table td { padding: 6px 2px; vertical-align: top; border-bottom: 1px solid #f0f0f0; font-size: 9px; }
        .items-table td.right { text-align: right; }
        .items-table td.center { text-align: center; }
        .items-table .item-name { font-weight: bold; color: #222; }
        
        /* Totals */
        .totals { width: 100%; margin-top: 5px; }
        .totals td { padding: 3px 2px; }
        .totals .label-col { text-align: right; color: #666; font-size: 9px; }
        .totals .value-col { text-align: right; font-weight: bold; font-size: 9px; width: 90px; }
        .totals .grand-total-label { font-size: 10px; font-weight: bold; color: #222; padding-top: 5px; border-top: 1px solid #333; }
        .totals .grand-total-value { font-size: 12px; font-weight: bold; color: #1E6FDB; padding-top: 5px; border-top: 1px solid #333; }
        .totals .discount { color: #16a34a; }
        
        /* Layout Two Col for Signature */
        .signature-box { width: 100%; margin-top: 15px; page-break-inside: avoid; }
        .signature-box td { width: 50%; vertical-align: bottom; text-align: center; }
        
        /* QR Code */
        .qr-section { text-align: center; }
        .qr-section img { width: 60px; height: 60px; }
        .qr-section .qr-label { font-size: 7px; color: #aaa; margin-top: 2px; }
        
        /* Signature/Stamp */
        .officer-sign { text-align: center; position: relative; height: 80px; }
        .stamp-img { position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 70px; height: auto; opacity: 0.8; z-index: -1; }
        .officer-name { position: absolute; bottom: 0; width: 100%; font-size: 9px; font-weight: bold; border-top: 1px solid #ccc; padding-top: 3px; }
        .officer-title { position: absolute; bottom: -12px; width: 100%; font-size: 7px; color: #888; }
        
        /* Status Badge */
        .status-paid { color: #16a34a; font-weight: bold; }
        
        /* Two Column Layout Top */
        .top-col { width: 100%; }
        .top-col td { width: 50%; vertical-align: top; }
        
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ strtoupper($settings['business_name'] ?? 'LAUNDRY PRO') }}</h1>
        <p class="address">{{ $settings['business_address'] ?? 'Alamat tidak tersedia' }}</p>
        <p class="contact">Telp: {{ $settings['business_whatsapp'] ?? '-' }}</p>
    </div>

    <!-- Document Title -->
    <div class="doc-title">
        <h2>Kwitansi Pembayaran</h2>
        <div class="order-code">{{ $order->order_code }}</div>
        <div class="order-date">Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}</div>
    </div>

    <!-- Info -->
    <table class="top-col">
        <tr>
            <td>
                <table class="info-grid">
                    <tr>
                        <td class="label">Nama</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $order->customer_name }}</td>
                    </tr>
                    <tr>
                        <td class="label">No. HP</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $order->customer_phone }}</td>
                    </tr>
                </table>
            </td>
            <td>
                <table class="info-grid">
                    <tr>
                        <td class="label">Tipe Order</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $order->order_type === 'pickup_delivery' ? 'Antar Jemput' : 'Drop-off' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Pembayaran</td>
                        <td class="colon">:</td>
                        <td class="value">
                            {{ $order->payment_method === 'COD' ? 'Tunai' : 'QRIS' }} 
                            @if($order->payment_status === 'paid')
                                (<span class="status-paid">LUNAS</span>)
                            @elseif($order->payment_status === 'waiting_verification')
                                (<span style="color: #d97706; font-weight: bold; text-transform: uppercase;">VERIFIKASI</span>)
                            @else
                                (<span style="color: #dc2626; font-weight: bold; text-transform: uppercase;">BELUM BAYAR</span>)
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="divider-dashed"></div>

    <!-- Items -->
    <table class="items-table">
        <thead>
            <tr>
                <th>Layanan</th>
                <th class="center">Berat</th>
                <th class="right">Harga/kg</th>
                <th class="center">Durasi</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="item-name">{{ $order->service->name }}</div>
                </td>
                <td class="center">{{ $order->weight_kg }} kg</td>
                <td class="right">Rp {{ number_format($order->service->price_per_kg ?? 0) }}</td>
                <td class="center">{{ $order->duration_option }}</td>
                <td class="right" style="font-weight: bold;">Rp {{ number_format($order->subtotal) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Totals -->
    <table class="totals">
        <tr>
            <td class="label-col">Subtotal Layanan</td>
            <td class="value-col">Rp {{ number_format($order->subtotal) }}</td>
        </tr>
        @if($order->delivery_fee > 0)
        <tr>
            <td class="label-col">Biaya Antar-Jemput</td>
            <td class="value-col">Rp {{ number_format($order->delivery_fee) }}</td>
        </tr>
        @endif
        @if($order->discount_amount > 0)
        <tr>
            <td class="label-col">Diskon ({{ $order->voucher_code }})</td>
            <td class="value-col discount">- Rp {{ number_format($order->discount_amount) }}</td>
        </tr>
        @endif
        @if($order->payment_method === 'COD')
            @php
                $displayAmountPaid = $order->amount_paid > 0 ? $order->amount_paid : ($order->payment_status === 'paid' ? $order->total_price : 0);
                $displayChange = $order->change_amount > 0 ? $order->change_amount : 0;
            @endphp
            
            @if($displayAmountPaid > 0)
            <tr>
                <td class="label-col" style="padding-top: 5px; font-style: italic;">Uang Tunai</td>
                <td class="value-col" style="padding-top: 5px; font-style: italic;">Rp {{ number_format($displayAmountPaid) }}</td>
            </tr>
            <tr>
                <td class="label-col" style="font-style: italic; padding-bottom: 5px;">Kembalian</td>
                <td class="value-col" style="font-style: italic; padding-bottom: 5px;">Rp {{ number_format($displayChange) }}</td>
            </tr>
            @endif
        @endif
        <tr>
            <td class="grand-total-label">TOTAL</td>
            <td class="grand-total-value">Rp {{ number_format($order->total_price) }}</td>
        </tr>
    </table>

    <div class="divider-dashed"></div>

    <div style="font-size: 8px; color: #555; text-align: center; margin-bottom: 5px; font-style: italic;">
        * Pakaian dapat diambil selama jam operasional toko: 
        <strong>{{ $settings['store_open_time'] ?? '08:00' }} WIB s/d {{ $settings['store_close_time'] ?? '20:00' }} WIB</strong>
        <br>
        <strong>PERINGATAN:</strong> Pakaian yang tidak diambil lebih dari 1 bulan atau hilang/rusak setelah diambil di luar tanggung jawab kami.
    </div>

    <!-- Signatures & QR -->
    <table class="signature-box">
        <tr>
            <!-- QR Code on Left -->
            <td>
                <div class="qr-section">
                    <img src="data:image/svg+xml;base64,{{ $qrcode }}" alt="QR Lacak">
                    <p class="qr-label">Scan untuk lacak pesanan</p>
                </div>
            </td>
            <!-- Signature on Right -->
            <td style="padding-left: 40px; padding-right: 10px;">
                <div class="officer-sign">
                    @if(isset($stampBase64) && $order->payment_status === 'paid')
                        <img src="{{ $stampBase64 }}" class="stamp-img" alt="Stempel">
                    @endif
                    <div class="officer-name">{{ strtoupper($settings['receipt_officer'] ?? 'PETUGAS KASIR') }}</div>
                    <div class="officer-title">Petugas</div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
