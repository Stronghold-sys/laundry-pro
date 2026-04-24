@extends('layouts.public')

@php
    $openTimeStr = \App\Models\Setting::where('key', 'store_open_time')->value('value') ?? '08:00';
    $closeTimeStr = \App\Models\Setting::where('key', 'store_close_time')->value('value') ?? '20:00';
    $isClosed = \App\Models\Setting::where('key', 'is_store_closed')->value('value') == '1';
    $closedReason = \App\Models\Setting::where('key', 'store_closed_reason')->value('value') ?? 'Toko sedang libur.';
    
    try {
        $tz = 'Asia/Jakarta';
        $openTime = \Carbon\Carbon::createFromFormat('H:i', $openTimeStr, $tz);
        $closeTime = \Carbon\Carbon::createFromFormat('H:i', $closeTimeStr, $tz);
        $now = \Carbon\Carbon::now($tz);
        
        $nowTimeStr = $now->format('H:i');
        $isOpenTime = false;
        
        if ($openTimeStr < $closeTimeStr) {
            $isOpenTime = ($nowTimeStr >= $openTimeStr && $nowTimeStr <= $closeTimeStr);
        } elseif ($openTimeStr > $closeTimeStr) {
            $isOpenTime = ($nowTimeStr >= $openTimeStr || $nowTimeStr <= $closeTimeStr);
        } else {
            $isOpenTime = true; // 24 hours if open == close
        }
        
        $statusType = 'open';
        $statusMessage = '';
        $isTakingOrders = true;
        $secondsUntilOpen = 0;
        
        if ($isClosed) {
            $statusType = 'holiday';
            $statusMessage = 'TUTUP SEMENTARA: ' . $closedReason;
            $isTakingOrders = false;
        } elseif (!$isOpenTime) {
            $statusType = 'closed';
            $statusMessage = 'TUTUP - Di luar jam operasional (' . $openTimeStr . ' - ' . $closeTimeStr . ' WIB)';
            $isTakingOrders = false;
            
            if ($nowTimeStr < $openTimeStr) {
                $secondsUntilOpen = $now->diffInSeconds($openTime);
            } else {
                $nextOpenTime = $openTime->copy()->addDay();
                $secondsUntilOpen = $now->diffInSeconds($nextOpenTime);
            }
        } else {
            $actualCloseTime = $closeTime->copy();
            if ($openTimeStr > $closeTimeStr && $nowTimeStr >= $openTimeStr) {
                $actualCloseTime->addDay();
            }
            
            $secondsUntilClose = $now->diffInSeconds($actualCloseTime);
            $diffMinutes = floor($secondsUntilClose / 60);
            
            if ($diffMinutes <= 60 && $diffMinutes > 0) {
                $statusType = 'closing_soon';
                $statusMessage = 'Segera Tutup';
            } else {
                $statusType = 'open';
                $statusMessage = 'BUKA (' . $openTimeStr . ' - ' . $closeTimeStr . ' WIB)';
            }
        }
    } catch (\Exception $e) {
        $statusType = 'open';
        $statusMessage = 'BUKA (' . $openTimeStr . ' - ' . $closeTimeStr . ' WIB)';
        $isTakingOrders = true;
    }
@endphp

@section('content')
<section class="py-16 bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 animate__animated animate__fadeInDown gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold font-heading">Buat Pesanan Baru</h1>
                    <div class="mt-2 flex items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $isTakingOrders ? ($statusType == 'closing_soon' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700') : 'bg-red-100 text-red-700' }}">
                            @if(!$isTakingOrders || $statusType == 'holiday')
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            @else
                                <span class="w-2 h-2 rounded-full {{ $statusType == 'closing_soon' ? 'bg-amber-500' : 'bg-green-500' }} mr-2 animate-pulse"></span>
                            @endif
                            {{ $statusMessage }}
                            @if(isset($secondsUntilClose) && $secondsUntilClose > 0)
                                &nbsp;- <span id="order-close-countdown" class="ml-1 opacity-80">Tutup dalam...</span>
                            @endif
                        </span>
                        @if($isTakingOrders && $statusType != 'closing_soon')
                        <span class="text-slate-500 text-sm">Jam Normal: {{ $openTimeStr }} - {{ $closeTimeStr }} WIB</span>
                        @endif
                    </div>
                </div>
            </div>
            
            @if(!$isTakingOrders)
            <div class="bg-white rounded-[2rem] shadow-xl p-8 md:p-12 text-center transform transition duration-500 hover:scale-[1.02] border border-red-100">
                <div class="w-24 h-24 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="text-3xl font-black font-heading mb-4 text-slate-900">Mohon Maaf, Toko Sedang Tutup</h2>
                <p class="text-base md:text-lg text-slate-500 mb-8 max-w-2xl mx-auto leading-relaxed">
                    Saat ini kami tidak dapat menerima pesanan baru karena <span class="font-bold text-slate-700">{{ $statusType == 'holiday' ? 'sedang ' . strtolower($closedReason) : 'berada di luar jam operasional (' . $openTimeStr . ' - ' . $closeTimeStr . ' WIB)' }}</span>. 
                    <br><br>
                    @if(isset($secondsUntilOpen) && $secondsUntilOpen > 0)
                        <span class="inline-block bg-slate-100 px-4 py-2 rounded-xl font-bold text-slate-700 mt-2 border border-slate-200">
                            Toko akan buka kembali dalam: <span id="order-countdown-timer" class="text-primary ml-1">Menghitung...</span>
                        </span>
                        <br><br>
                    @endif
                    Silakan kembali lagi nanti atau hubungi kami via WhatsApp untuk informasi lebih lanjut.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('home') }}" class="px-8 py-4 bg-slate-900 text-white font-bold rounded-2xl hover:bg-slate-800 transition">Kembali ke Beranda</a>
                    <a href="https://wa.me/6285383876822" target="_blank" class="px-8 py-4 bg-green-500 text-white font-bold rounded-2xl hover:bg-green-600 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.888-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>
            @else
            <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data" id="orderForm">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Form Utama -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm space-y-6 border border-transparent hover:border-primary/10 transition-all duration-500" data-aos="fade-right">
                            <h2 class="text-xl font-bold font-heading border-b pb-4 flex items-center gap-2">
                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Informasi Pelanggan
                            </h2>
                            
                            <div class="space-y-4">
                                <div class="group">
                                    <label class="block text-sm font-bold mb-2 group-focus-within:text-primary transition">Nama Lengkap</label>
                                    <input type="text" name="customer_name" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-4 focus:ring-primary/10 transition outline-none" placeholder="Masukkan nama Anda">
                                </div>
                                
                                <div class="group">
                                    <label class="block text-sm font-bold mb-2 group-focus-within:text-primary transition">Nomor WhatsApp (HP)</label>
                                    <input type="text" name="customer_phone" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-4 focus:ring-primary/10 transition outline-none" placeholder="Contoh: 08123456789">
                                    <p class="text-xs text-slate-400 mt-2">Struk dan update status akan dikirim ke nomor ini.</p>
                                </div>
                                
                                <div class="group">
                                    <label class="block text-sm font-bold mb-2 group-focus-within:text-primary transition">Alamat Penjemputan (Opsional)</label>
                                    <textarea name="customer_address" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-4 focus:ring-primary/10 transition outline-none" placeholder="Kosongkan jika ingin datang langsung ke toko"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm space-y-6 border border-transparent hover:border-primary/10 transition-all duration-500" data-aos="fade-right" data-aos-delay="200">
                            <h2 class="text-xl font-bold font-heading border-b pb-4 flex items-center gap-2">
                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 002 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                Detail Layanan & Pengiriman
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold mb-4">Tipe Layanan</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <label class="relative flex flex-col p-4 bg-slate-50 rounded-2xl border-2 border-transparent cursor-pointer hover:border-primary/20 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                            <input type="radio" name="order_type" value="drop_off" checked class="hidden" onchange="calculateTotal()">
                                            <span class="font-bold text-slate-900">Drop-off</span>
                                            <span class="text-xs text-slate-500">Antar sendiri ke toko</span>
                                        </label>
                                        <label class="relative flex flex-col p-4 bg-slate-50 rounded-2xl border-2 border-transparent cursor-pointer hover:border-primary/20 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                            <input type="radio" name="order_type" value="pickup_delivery" class="hidden" onchange="calculateTotal()">
                                            <span class="font-bold text-slate-900">Antar Jemput</span>
                                            <span class="text-xs text-slate-500">Kurir kami menjemput</span>
                                        </label>
                                    </div>
                                </div>

                                <div id="pickup_time_container" class="hidden md:col-span-2">
                                    <label class="block text-sm font-bold mb-2">Jadwal Penjemputan</label>
                                    <input type="datetime-local" name="pickup_time" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-4 focus:ring-primary/10 transition outline-none">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-bold mb-2 group-focus-within:text-primary transition">Pilih Layanan</label>
                                    <select name="service_id" id="service_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-4 focus:ring-primary/10 transition outline-none" onchange="calculateTotal()">
                                        <option value="" data-price="0">-- Pilih Layanan --</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" data-price="{{ $service->price_per_kg }}">{{ $service->name }} (Rp {{ number_format($service->price_per_kg) }}/kg)</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="group">
                                    <label class="block text-sm font-bold mb-2 group-focus-within:text-primary transition">Estimasi Berat (kg)</label>
                                    <input type="number" name="weight_kg" id="weight_kg" step="0.1" min="0.1" value="1.0" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-4 focus:ring-primary/10 transition outline-none" oninput="calculateTotal()">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-bold mb-2 group-focus-within:text-primary transition">Pilihan Durasi</label>
                                    <select name="duration_id" id="duration_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-4 focus:ring-primary/10 transition outline-none" onchange="calculate()">
                                        @foreach($durations as $duration)
                                            <option value="{{ $duration->id }}" data-multiplier="{{ $duration->multiplier_price }}">{{ $duration->name }} ({{ $duration->label }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-bold mb-4 group-focus-within:text-primary transition">Metode Pembayaran</label>
                                    <div class="grid grid-cols-2 gap-4" id="paymentMethodGroup">
                                        <label class="relative cursor-pointer payment-option" data-value="COD">
                                            <input type="radio" name="payment_method" value="COD" class="sr-only" required>
                                            <div class="payment-card p-4 rounded-2xl border-2 border-slate-100 bg-white transition-all flex flex-col items-center gap-2 hover:border-slate-200">
                                                <div class="payment-icon w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 transition-all">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                                </div>
                                                <span class="payment-label text-xs font-bold text-slate-600">Tunai</span>
                                            </div>
                                        </label>
                                        <label class="relative cursor-pointer payment-option" data-value="QRIS">
                                            <input type="radio" name="payment_method" value="QRIS" class="sr-only" required>
                                            <div class="payment-card p-4 rounded-2xl border-2 border-slate-100 bg-white transition-all flex flex-col items-center gap-2 hover:border-slate-200">
                                                <div class="payment-icon w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 transition-all">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m0 11v1m5-4h-1m-7 0H7m11-8v1m-10 0v1m4 0v1m4 0v1m-4 8v1m-4-10a4 4 0 00-4 4v4a4 4 0 004 4h4a4 4 0 004-4v-4a4 4 0 00-4-4h-4z"/></svg>
                                                </div>
                                                <span class="payment-label text-xs font-bold text-slate-600">QRIS</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Instruksi QRIS -->
                            <div id="qris_instructions" class="hidden p-6 bg-primary/5 rounded-3xl border-2 border-primary/20 space-y-6 animate__animated animate__fadeIn">
                                <div class="flex items-center gap-3 border-b border-primary/10 pb-4">
                                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white shadow-lg shadow-primary/20">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-900">Tata Cara Bayar QRIS</h4>
                                        <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Ikuti langkah di bawah ini</p>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center text-[10px] font-bold">1</div>
                                        <p class="text-xs text-slate-600 leading-relaxed">Scan kode QRIS di bawah ini menggunakan aplikasi (Gopay, OVO, Dana, ShopeePay, atau Mobile Banking).</p>
                                    </div>
                                    
                                    <div class="max-w-[200px] mx-auto">
                                        <div class="bg-white p-3 rounded-2xl shadow-xl border border-slate-100">
                                            @php 
                                                $adminQr = \App\Models\Setting::get('payment_qr'); 
                                                $adminQrUrl = null;
                                                if ($adminQr) {
                                                    if (str_starts_with($adminQr, 'http')) {
                                                        $adminQrUrl = $adminQr;
                                                    } elseif (str_contains($adminQr, 'uploads/')) {
                                                        $adminQrUrl = asset($adminQr);
                                                    } else {
                                                        $adminQrUrl = asset('storage/' . $adminQr);
                                                    }
                                                }
                                            @endphp
                                            @if($adminQrUrl)
                                                <div class="relative group cursor-zoom-in" onclick="zoomQR('{{ $adminQrUrl }}')">
                                                    <img src="{{ $adminQrUrl }}" class="w-full aspect-square object-contain rounded-xl" alt="QRIS Resmi">
                                                    <div class="absolute inset-0 bg-primary/10 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center rounded-xl">
                                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="w-full aspect-square bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 text-[10px] text-center px-4 italic border-2 border-dashed border-slate-200">QRIS belum tersedia</div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center text-[10px] font-bold">2</div>
                                        <p class="text-xs text-slate-600 leading-relaxed">Masukkan nominal sesuai <b>Total Akhir</b> dan pastikan nama tujuan adalah <b>{{ \App\Models\Setting::get('business_name') }}</b>.</p>
                                    </div>

                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center text-[10px] font-bold">3</div>
                                        <div class="space-y-3 flex-1">
                                            <p class="text-xs text-slate-600 leading-relaxed">Screenshot bukti berhasil dan unggah pada kolom di bawah ini:</p>
                                            <input type="file" name="payment_proof" id="payment_proof" class="w-full text-[10px] text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-primary file:text-white transition-all cursor-pointer">
                                        </div>
                                    </div>

                                    <div class="p-3 bg-amber-50 rounded-xl border border-amber-100">
                                        <p class="text-[10px] text-amber-700 leading-relaxed"><b>Catatan:</b> Pesanan akan diproses setelah Admin melakukan verifikasi pembayaran Anda.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Instruksi COD -->
                            <div id="cod_instructions" class="hidden p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6 animate__animated animate__fadeIn">
                                <div class="flex items-center gap-3 border-b border-slate-200 pb-4">
                                    <div class="w-10 h-10 bg-slate-700 rounded-xl flex items-center justify-center text-white shadow-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-900">Tata Cara Bayar Tunai</h4>
                                        <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Bayar saat pakaian dijemput/diantar</p>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-6 h-6 bg-slate-700 text-white rounded-full flex items-center justify-center text-[10px] font-bold">1</div>
                                        <p class="text-xs text-slate-600 leading-relaxed">Siapkan uang tunai sesuai dengan <b>Total Akhir</b> pesanan Anda.</p>
                                    </div>
                                    
                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-6 h-6 bg-slate-700 text-white rounded-full flex items-center justify-center text-[10px] font-bold">2</div>
                                        <p class="text-xs text-slate-600 leading-relaxed">Serahkan pembayaran kepada kurir kami (jika Antar-Jemput) atau kepada petugas kasir (jika Drop-off).</p>
                                    </div>

                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-6 h-6 bg-slate-700 text-white rounded-full flex items-center justify-center text-[10px] font-bold">3</div>
                                        <p class="text-xs text-slate-600 leading-relaxed">Pastikan Anda menerima konfirmasi pembayaran di aplikasi/WhatsApp setelah transaksi selesai.</p>
                                    </div>

                                    <div class="p-3 bg-blue-50 rounded-xl border border-blue-100">
                                        <p class="text-[10px] text-blue-700 leading-relaxed"><b>Info:</b> Pembayaran tunai lebih praktis jika Anda berada di lokasi saat tim kami datang.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Order -->
                    <div class="space-y-6">
                        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm sticky top-24 border border-transparent hover:border-primary/10 transition-all duration-500" data-aos="fade-left">
                            <h2 class="text-xl font-bold font-heading border-b pb-4 mb-6">Ringkasan Pesanan</h2>
                            
                            <!-- Detail Items -->
                            <div class="space-y-4 text-sm">
                                <!-- Layanan Info -->
                                <div class="bg-slate-50 p-4 rounded-2xl space-y-3">
                                    <div class="flex justify-between items-start">
                                        <span class="text-slate-500 text-xs font-bold uppercase tracking-wider">Layanan</span>
                                        <span id="display_service_name" class="font-bold text-right text-slate-800">-</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-500 text-xs">Berat</span>
                                        <span id="display_weight" class="font-semibold text-slate-700">1.0 kg</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-500 text-xs">Harga per kg</span>
                                        <span id="display_price_per_kg" class="font-semibold text-slate-700">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-500 text-xs">Durasi</span>
                                        <span id="display_duration_name" class="font-semibold text-slate-700">-</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-500 text-xs">Pengali Durasi</span>
                                        <span id="display_multiplier" class="font-semibold text-slate-700">1x</span>
                                    </div>
                                </div>

                                <!-- Tipe Order -->
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-slate-500 text-xs font-bold uppercase tracking-wider">Tipe Order</span>
                                    <span id="display_order_type" class="font-bold text-sm text-slate-800">Drop-off</span>
                                </div>
                                
                                <div class="border-t border-dashed pt-3"></div>

                                <!-- Subtotal -->
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Subtotal Layanan</span>
                                    <span id="display_subtotal" class="font-bold">Rp 0</span>
                                </div>

                                <!-- Delivery Fee -->
                                <div class="flex justify-between text-slate-500 hidden" id="delivery_row">
                                    <span>Biaya Antar-Jemput</span>
                                    <span id="display_delivery">Rp 10.000</span>
                                </div>
                                
                                <!-- Voucher -->
                                <div class="flex justify-between items-center py-2 border-y border-dashed">
                                    <div class="flex-1 mr-2">
                                        <input type="text" id="voucher_code" name="voucher_code" placeholder="Kode Voucher" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs outline-none">
                                    </div>
                                    <button type="button" id="apply_voucher" class="bg-slate-900 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-primary transition">Pakai</button>
                                </div>
                                <div id="voucher_message" class="text-xs hidden"></div>

                                <!-- Discount -->
                                <div class="flex justify-between text-green-600 hidden" id="discount_row">
                                    <span>Diskon Voucher</span>
                                    <span id="display_discount">- Rp 0</span>
                                </div>

                                <!-- Metode Bayar -->
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-slate-500 text-xs">Metode Bayar</span>
                                    <span id="display_payment_method" class="font-bold text-xs px-2 py-1 bg-slate-100 rounded-lg text-slate-600">Belum dipilih</span>
                                </div>
                                
                                <div class="border-t-2 border-slate-200 pt-3"></div>

                                <!-- Total Akhir -->
                                <div class="flex justify-between text-lg font-extrabold text-primary">
                                    <span>Total Akhir</span>
                                    <span id="display_total">Rp 0</span>
                                </div>

                                <!-- Calculation Detail -->
                                <div class="text-[10px] text-slate-400 bg-slate-50 p-3 rounded-xl leading-relaxed" id="calc_detail">
                                    <span class="font-bold text-slate-500 block mb-1">Rumus Perhitungan:</span>
                                    <span id="calc_formula">Harga/kg x Berat x Pengali Durasi</span>
                                </div>
                            </div>

                            <button type="submit" id="submitBtn" class="w-full bg-primary text-white py-4 rounded-2xl font-bold text-lg mt-8 hover:bg-primary/90 shadow-lg shadow-primary/20 transition transform hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0" disabled>
                                Buat Pesanan
                            </button>
                            <p id="submitHint" class="text-[10px] text-amber-500 mt-2 text-center font-bold hidden">
                                ⚠️ Pilih metode pembayaran untuk mengaktifkan tombol pesanan.
                            </p>
                            
                            <p class="text-[10px] text-slate-400 mt-4 text-center">
                                Dengan memesan, Anda menyetujui syarat & ketentuan layanan kami.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
            @endif
        </div>
    </div>
</section>

@if(isset($secondsUntilOpen) && $secondsUntilOpen > 0)
<script>
    let orderSecondsLeft = {{ $secondsUntilOpen }};
    const orderCountdownElement = document.getElementById('order-countdown-timer');
    
    if (orderCountdownElement) {
        const orderInterval = setInterval(() => {
            orderSecondsLeft--;
            if (orderSecondsLeft <= 0) {
                clearInterval(orderInterval);
                orderCountdownElement.innerText = "Sekarang!";
                window.location.reload();
            } else {
                let h = Math.floor(orderSecondsLeft / 3600);
                let m = Math.floor((orderSecondsLeft % 3600) / 60);
                let s = Math.floor(orderSecondsLeft % 60);
                
                let timeStr = "";
                if (h > 0) timeStr += h + "j ";
                if (m > 0 || h > 0) timeStr += m + "m ";
                timeStr += s + "d";
                
                orderCountdownElement.innerText = timeStr;
            }
        }, 1000);
    }
</script>
@endif

@if(isset($secondsUntilClose) && $secondsUntilClose > 0)
<script>
    let closeSecondsLeft = {{ $secondsUntilClose }};
    const closeCountdownElement = document.getElementById('order-close-countdown');
    
    if (closeCountdownElement) {
        const intervalClose = setInterval(() => {
            closeSecondsLeft--;
            if (closeSecondsLeft <= 0) {
                clearInterval(intervalClose);
                closeCountdownElement.innerText = "Waktu Habis!";
                window.location.reload();
            } else {
                let h = Math.floor(closeSecondsLeft / 3600);
                let m = Math.floor((closeSecondsLeft % 3600) / 60);
                let s = Math.floor(closeSecondsLeft % 60);
                
                let timeStr = "";
                if (h > 0) timeStr += h + "j ";
                if (m > 0 || h > 0) timeStr += m + "m ";
                timeStr += s + "d";
                
                closeCountdownElement.innerText = timeStr;
            }
        }, 1000);
    }
</script>
@endif

@section('scripts')
<script>
    const serviceSelect = document.getElementById('service_id');
    const weightInput = document.getElementById('weight_kg');
    const durationSelect = document.getElementById('duration_id');
    
    const displaySubtotal = document.getElementById('display_subtotal');
    const displayDiscount = document.getElementById('display_discount');
    const displayTotal = document.getElementById('display_total');
    const discountRow = document.getElementById('discount_row');
    
    const voucherInput = document.getElementById('voucher_code');
    const applyVoucherBtn = document.getElementById('apply_voucher');
    const voucherMessage = document.getElementById('voucher_message');

    let currentSubtotal = 0;
    let currentDiscount = 0;
    let currentDelivery = 0;

    function calculate() {
        const pricePerKg = parseFloat(serviceSelect.options[serviceSelect.selectedIndex].dataset.price || 0);
        const weight = parseFloat(weightInput.value || 0);
        const multiplier = parseFloat(durationSelect.options[durationSelect.selectedIndex].dataset.multiplier || 1);
        
        const orderType = document.querySelector('input[name="order_type"]:checked').value;
        const pickupContainer = document.getElementById('pickup_time_container');
        
        if (orderType === 'pickup_delivery') {
            pickupContainer.classList.remove('hidden');
            currentDelivery = 10000;
            document.getElementById('delivery_row').classList.remove('hidden');
        } else {
            pickupContainer.classList.add('hidden');
            currentDelivery = 0;
            document.getElementById('delivery_row').classList.add('hidden');
        }

        currentSubtotal = pricePerKg * weight * multiplier;
        
        // Update detail fields
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const serviceName = selectedOption.value ? selectedOption.text.split('(')[0].trim() : '-';
        const durationOption = durationSelect.options[durationSelect.selectedIndex];
        const durationName = durationOption ? durationOption.text : '-';
        
        document.getElementById('display_service_name').innerText = serviceName;
        document.getElementById('display_weight').innerText = weight + ' kg';
        document.getElementById('display_price_per_kg').innerText = 'Rp ' + pricePerKg.toLocaleString('id-ID');
        document.getElementById('display_duration_name').innerText = durationName;
        document.getElementById('display_multiplier').innerText = multiplier + 'x';
        document.getElementById('display_order_type').innerText = orderType === 'pickup_delivery' ? 'Antar Jemput' : 'Drop-off';
        
        // Update calculation formula
        document.getElementById('calc_formula').innerText = 
            'Rp ' + pricePerKg.toLocaleString('id-ID') + ' x ' + weight + ' kg x ' + multiplier + 'x = Rp ' + currentSubtotal.toLocaleString('id-ID');
        
        updateDisplay();
    }

    function updateDisplay() {
        const total = Math.max(0, currentSubtotal - currentDiscount + currentDelivery);
        
        displaySubtotal.innerText = 'Rp ' + currentSubtotal.toLocaleString('id-ID');
        document.getElementById('display_delivery').innerText = 'Rp ' + currentDelivery.toLocaleString('id-ID');
        displayDiscount.innerText = '- Rp ' + currentDiscount.toLocaleString('id-ID');
        displayTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');

        if (currentDiscount > 0) {
            discountRow.classList.remove('hidden');
        } else {
            discountRow.classList.add('hidden');
        }
        
        // Update payment method display
        const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
        const paymentMethodEl = document.getElementById('display_payment_method');
        if (selectedPayment) {
            paymentMethodEl.innerText = selectedPayment.value === 'COD' ? 'Tunai (COD)' : 'QRIS';
            paymentMethodEl.className = selectedPayment.value === 'COD' 
                ? 'font-bold text-xs px-2 py-1 bg-slate-700 rounded-lg text-white' 
                : 'font-bold text-xs px-2 py-1 bg-primary rounded-lg text-white';
        } else {
            paymentMethodEl.innerText = 'Belum dipilih';
            paymentMethodEl.className = 'font-bold text-xs px-2 py-1 bg-slate-100 rounded-lg text-slate-600';
        }
    }

    serviceSelect.addEventListener('change', calculate);
    weightInput.addEventListener('input', calculate);
    durationSelect.addEventListener('change', calculate);
    document.querySelectorAll('input[name="order_type"]').forEach(radio => {
        radio.addEventListener('change', calculate);
    });

    // Handle Payment method change
    const qrisInstructions = document.getElementById('qris_instructions');
    const codInstructions = document.getElementById('cod_instructions');
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const submitBtn = document.getElementById('submitBtn');
    const submitHint = document.getElementById('submitHint');

    function updatePaymentVisual() {
        // Reset all payment options
        document.querySelectorAll('.payment-option').forEach(opt => {
            const card = opt.querySelector('.payment-card');
            const icon = opt.querySelector('.payment-icon');
            const label = opt.querySelector('.payment-label');
            card.classList.remove('border-primary', 'bg-blue-50', 'shadow-lg', 'shadow-primary/10');
            card.classList.add('border-slate-100', 'bg-white');
            icon.classList.remove('bg-primary', 'text-white');
            icon.classList.add('bg-slate-100', 'text-slate-400');
            label.classList.remove('text-primary');
            label.classList.add('text-slate-600');
        });

        // Highlight selected
        const selected = document.querySelector('input[name="payment_method"]:checked');
        if (selected) {
            const opt = selected.closest('.payment-option');
            const card = opt.querySelector('.payment-card');
            const icon = opt.querySelector('.payment-icon');
            const label = opt.querySelector('.payment-label');
            card.classList.add('border-primary', 'bg-blue-50', 'shadow-lg', 'shadow-primary/10');
            card.classList.remove('border-slate-100', 'bg-white');
            icon.classList.add('bg-primary', 'text-white');
            icon.classList.remove('bg-slate-100', 'text-slate-400');
            label.classList.add('text-primary');
            label.classList.remove('text-slate-600');
        }
    }

    function updateSubmitState() {
        const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
        
        if (!selectedPayment) {
            submitBtn.disabled = true;
            submitHint.classList.remove('hidden');
            submitHint.textContent = '⚠️ Pilih metode pembayaran untuk mengaktifkan tombol pesanan.';
            return;
        }

        if (selectedPayment.value === 'QRIS') {
            const proof = document.getElementById('payment_proof');
            if (!proof || !proof.files || proof.files.length === 0) {
                submitBtn.disabled = true;
                submitHint.classList.remove('hidden');
                submitHint.textContent = '⚠️ Unggah bukti pembayaran QRIS terlebih dahulu untuk membuat pesanan.';
                return;
            }
        }

        submitBtn.disabled = false;
        submitHint.classList.add('hidden');
    }

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            updatePaymentVisual();
            updateDisplay();
            if (this.value === 'QRIS') {
                qrisInstructions.classList.remove('hidden');
                codInstructions.classList.add('hidden');
                document.getElementById('payment_proof').required = true;
            } else {
                qrisInstructions.classList.add('hidden');
                codInstructions.classList.remove('hidden');
                document.getElementById('payment_proof').required = false;
            }
            updateSubmitState();
        });
    });

    // Listen for file upload changes on payment_proof
    document.addEventListener('change', function(e) {
        if (e.target && e.target.id === 'payment_proof') {
            updateSubmitState();
        }
    });

    // Intercept form submit for validation
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
        
        if (!selectedPayment) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Pembayaran',
                text: 'Mohon pilih metode pembayaran terlebih dahulu!',
                confirmButtonColor: '#1E6FDB',
            });
            return false;
        }

        if (selectedPayment.value === 'QRIS') {
            const proof = document.getElementById('payment_proof');
            if (!proof.files || proof.files.length === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Bukti Pembayaran',
                    text: 'Mohon unggah bukti pembayaran QRIS terlebih dahulu!',
                    confirmButtonColor: '#1E6FDB',
                });
                return false;
            }
        }
    });

    applyVoucherBtn.addEventListener('click', function() {
        const code = voucherInput.value;
        if (!code) return;

        fetch('{{ route('api.voucher.validate') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                code: code,
                subtotal: currentSubtotal,
                phone: document.querySelector('input[name="customer_phone"]').value
            })
        })
        .then(response => response.json())
        .then(data => {
            voucherMessage.classList.remove('hidden', 'text-green-600', 'text-red-600');
            if (data.valid) {
                currentDiscount = data.discount_amount;
                voucherMessage.innerText = data.message;
                voucherMessage.classList.add('text-green-600');
                updateDisplay();
            } else {
                currentDiscount = 0;
                voucherMessage.innerText = data.message;
                voucherMessage.classList.add('text-red-600');
                updateDisplay();
            }
        });
    });

    // Initial calculation
    calculate();
</script>

<div id="qr-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate__animated animate__fadeIn" onclick="closeQR()">
    <div class="relative max-w-md w-full bg-white p-6 rounded-[2.5rem] shadow-2xl animate__animated animate__zoomIn" onclick="event.stopPropagation()">
        <button class="absolute -top-4 -right-4 w-10 h-10 bg-white rounded-full shadow-xl flex items-center justify-center text-slate-500 hover:text-primary transition-all" onclick="closeQR()">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="text-center space-y-4">
            <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-2 text-primary">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m0 11v1m5-4h-1m-7 0H7m11-8v1m-10 0v1m4 0v1m4 0v1m-4 8v1m-4-10a4 4 0 00-4 4v4a4 4 0 004 4h4a4 4 0 004-4v-4a4 4 0 00-4-4h-4z"/></svg>
            </div>
            <h3 class="text-2xl font-bold text-slate-900">Scan QRIS Resmi</h3>
            <div class="bg-slate-50 p-6 rounded-3xl border-2 border-dashed border-slate-200">
                <img id="qr-zoom-img" src="" class="w-full aspect-square object-contain rounded-xl" alt="QRIS Zoom">
            </div>
            <p class="text-sm text-slate-500 leading-relaxed">Silakan scan kode di atas menggunakan aplikasi pembayaran pilihan Anda. Pastikan nominal sesuai dengan total tagihan.</p>
            <button class="w-full bg-primary text-white py-4 rounded-2xl font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all" onclick="closeQR()">Tutup Pratinjau</button>
        </div>
    </div>
</div>

<script>
    function zoomQR(url) {
        document.getElementById('qr-zoom-img').src = url;
        document.getElementById('qr-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeQR() {
        document.getElementById('qr-modal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endsection
