@extends('layouts.public')

@section('preloader')
<style>
    #preloader {
        position: fixed;
        inset: 0;
        z-index: 999999;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        transition: opacity 0.8s ease, visibility 0.8s ease;
    }
    .preloader-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    .loader-icon {
        width: 70px;
        height: 70px;
        position: relative;
        margin-bottom: 24px;
    }
    .loader-icon::before, .loader-icon::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 3px solid transparent;
    }
    .loader-icon::before {
        border-top-color: #1E6FDB;
        border-right-color: #1E6FDB;
        animation: spin 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
    }
    .loader-icon::after {
        border-bottom-color: #F59E0B;
        border-left-color: #F59E0B;
        animation: spin 1.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite reverse;
        transform: scale(0.8);
    }
    .loader-center {
        position: absolute;
        inset: 12px;
        background: #F8FAFC;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #1E6FDB;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .loader-center svg {
        width: 20px;
        height: 20px;
        animation: pulse-svg 2s infinite ease-in-out;
    }
    @keyframes spin {
        100% { transform: rotate(360deg); }
    }
    @keyframes pulse-svg {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(0.85); opacity: 0.5; }
    }
    .loader-text {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 1.25rem;
        color: #1E293B;
        letter-spacing: 2px;
    }
    .loader-dots::after {
        content: '';
        animation: dots 1.5s steps(4, end) infinite;
    }
    @keyframes dots {
        0%, 20% { content: ''; }
        40% { content: '.'; }
        60% { content: '..'; }
        80%, 100% { content: '...'; }
    }
</style>

<div id="preloader">
    <div class="loader-icon">
        <div class="loader-center">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
        </div>
    </div>
    <div class="loader-text">LAUNDRY PRO<span class="loader-dots"></span></div>
</div>

<script>
    window.addEventListener('load', function() {
        const preloader = document.getElementById('preloader');
        setTimeout(() => {
            preloader.classList.add('preloader-hidden');
        }, 1200);
    });
</script>
@endsection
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
        $bgColor = 'bg-green-100';
        $textColor = 'text-green-700';
        $secondsUntilOpen = 0;
        
        if ($isClosed) {
            $statusType = 'holiday';
            $statusMessage = 'TUTUP SEMENTARA: ' . $closedReason;
            $bgColor = 'bg-red-100';
            $textColor = 'text-red-700';
        } elseif (!$isOpenTime) {
            $statusType = 'closed';
            $bgColor = 'bg-slate-100';
            $textColor = 'text-slate-700';
            
            if ($nowTimeStr < $openTimeStr) {
                $statusMessage = 'TUTUP - Buka jam ' . $openTimeStr . ' WIB';
                $secondsUntilOpen = $now->diffInSeconds($openTime);
            } else {
                $statusMessage = 'TUTUP - Buka besok jam ' . $openTimeStr . ' WIB';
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
                $bgColor = 'bg-amber-100';
                $textColor = 'text-amber-700';
                $statusMessage = 'Segera Tutup';
            } else {
                $statusType = 'open';
                $statusMessage = 'BUKA (' . $openTimeStr . ' - ' . $closeTimeStr . ' WIB)';
            }
        }
    } catch (\Exception $e) {
        $statusType = 'open';
        $statusMessage = 'BUKA (' . $openTimeStr . ' - ' . $closeTimeStr . ' WIB)';
        $bgColor = 'bg-green-100';
        $textColor = 'text-green-700';
    }
@endphp

@section('content')
<!-- Holiday Alert Banner -->
@if($isClosed)
<div class="bg-red-500 text-white p-4 text-center z-50 relative shadow-md">
    <div class="container mx-auto font-bold flex flex-col md:flex-row items-center justify-center gap-2">
        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>Mohon Maaf, Layanan Kami Sedang Libur: {{ $closedReason }}</span>
    </div>
</div>
@endif
<!-- Dynamic Hero Slider -->
<section class="relative h-[600px] md:h-[800px] bg-slate-900 overflow-hidden">
    @if($banners->count() > 0)
        <!-- Dynamic Banners -->
        @foreach($banners as $banner)
        <div class="absolute inset-0 transition-opacity duration-1000 {{ $loop->first ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" id="slide-{{ $loop->index }}">
            <img src="{{ $banner->image }}" class="absolute inset-0 w-full h-full object-cover opacity-60 animate-ken-burns" alt="{{ $banner->title }}">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-slate-900/40 to-transparent z-20"></div>
            <div class="absolute inset-0 z-30 flex items-center">
                <div class="container mx-auto px-4">
                <div class="max-w-2xl text-white">
                    <span class="inline-block bg-primary px-4 py-2 rounded-full text-[10px] md:text-xs font-bold uppercase tracking-widest mb-6 animate__animated animate__fadeInLeft">Hot Promo</span>
                    <h1 class="text-3xl md:text-7xl font-black font-heading leading-tight mb-6">{{ $banner->title }}</h1>
                    <p class="text-lg md:text-xl text-slate-300 mb-10">{{ $banner->subtitle }}</p>
                    
                    <div class="grid grid-cols-2 gap-4 mb-10">
                        <div class="flex items-center space-x-3 text-slate-200">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="font-medium">Antar Jemput Gratis</span>
                        </div>
                        <div class="flex items-center space-x-3 text-slate-200">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="font-medium">Proses 1 Hari Selesai</span>
                        </div>
                        <div class="flex items-center space-x-3 text-slate-200">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="font-medium">Hasil Wangi & Rapi</span>
                        </div>
                        <div class="flex items-center space-x-3 text-slate-200">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="font-medium">Layanan Premium</span>
                        </div>
                    </div>

                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('order.create') }}" class="w-full sm:w-auto text-center bg-primary text-white px-10 py-5 rounded-2xl font-bold text-lg hover:bg-blue-600 transition transform hover:-translate-y-1 shadow-2xl shadow-primary/30">Dapatkan Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @endif
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-20 hidden md:block">
        <div class="w-6 h-10 border-2 border-white/30 rounded-full flex justify-center p-1">
            <div class="w-1 h-2 bg-white rounded-full animate-bounce"></div>
        </div>
    </div>
</section>

@if(\App\Models\Setting::get('wheel_enabled', 1) == 1)
<!-- Lucky Wheel Promo Section -->
<section class="py-16 md:py-32 bg-slate-50 relative overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="bg-gradient-to-br from-slate-900 via-indigo-950 to-primary p-10 md:p-20 rounded-[2.5rem] md:rounded-[4rem] shadow-2xl relative overflow-hidden group border border-white/10">
            <!-- Decorative Graphics -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-primary/20 rounded-full blur-[100px] group-hover:scale-125 transition duration-1000"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-amber-500/10 rounded-full blur-[100px]"></div>
            
            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-16">
                <div class="max-w-2xl text-center lg:text-left" data-aos="fade-right">
                    <div class="inline-flex items-center gap-2 bg-amber-400/20 text-amber-400 px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest mb-6 border border-amber-400/30">
                        <svg class="w-4 h-4 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" clip-rule="evenodd"></path></svg>
                        Eksklusif Promo
                    </div>
                    <h2 class="text-4xl md:text-6xl font-black font-heading mb-8 leading-tight text-white">
                        Keberuntungan Ada di <span class="text-amber-400">Tangan Anda!</span>
                    </h2>
                    <p class="text-xl text-slate-300 mb-10 leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Putar roda keberuntungan dan dapatkan voucher diskon hingga 100%. Kesempatan terbatas, menangkan hadiahmu sekarang!
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-6 justify-center lg:justify-start">
                        <button onclick="openWheelModal()" class="group relative px-10 py-5 bg-amber-400 text-amber-950 rounded-2xl font-black text-xl hover:bg-white transition-all duration-300 shadow-xl shadow-amber-400/20 overflow-hidden">
                            <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                            <span class="relative flex items-center gap-3">
                                <svg class="w-6 h-6 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357-2H15"/></svg>
                                MAIN SEKARANG
                            </span>
                        </button>
                        <div class="flex -space-x-3">
                            @foreach(\App\Models\Voucher::where('is_in_game', true)->take(3)->get() as $v)
                                <div class="w-10 h-10 rounded-full border-2 border-slate-900 bg-primary flex items-center justify-center text-[10px] font-bold text-white">
                                    {{ $v->type == 'percent' ? $v->value . '%' : 'Rp' }}
                                </div>
                            @endforeach
                        </div>
                        <span class="text-slate-400 text-sm font-medium italic">Menangkan Voucher!</span>
                    </div>
                </div>
                
                <div class="relative lg:w-1/2 flex justify-center" data-aos="zoom-in">
                    <div class="relative w-72 h-72 md:w-96 md:h-96">
                        <div class="absolute inset-0 bg-primary/20 rounded-full animate-pulse-slow blur-2xl"></div>
                        <svg class="w-full h-full text-white/10" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="100" cy="100" r="80" stroke="currentColor" stroke-width="0.5" stroke-dasharray="4 4" />
                            <circle cx="100" cy="100" r="60" stroke="currentColor" stroke-width="0.5" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-48 h-48 md:w-64 md:h-64 bg-gradient-to-tr from-amber-400 to-amber-200 rounded-[3rem] rotate-12 flex items-center justify-center shadow-2xl">
                                <svg class="w-24 h-24 md:w-32 md:h-32 text-amber-900 -rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Stats Section -->
<section class="relative py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="py-4 text-center" data-aos="fade-up">
                    <h3 class="text-4xl font-black text-slate-900 mb-2">5000+</h3>
                    <p class="text-slate-500 font-bold uppercase text-xs tracking-widest">Pelanggan Puas</p>
                </div>
                <div class="py-4 text-center" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-4xl font-black text-slate-900 mb-2">12+</h3>
                    <p class="text-slate-500 font-bold uppercase text-xs tracking-widest">Tahun Pengalaman</p>
                </div>
                <div class="py-4 text-center" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-4xl font-black text-slate-900 mb-2">24/7</h3>
                    <p class="text-slate-500 font-bold uppercase text-xs tracking-widest">Layanan Pickup</p>
                </div>
                <div class="py-4 text-center" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-4xl font-black text-slate-900 mb-2">100%</h3>
                    <p class="text-slate-500 font-bold uppercase text-xs tracking-widest">Garansi Bersih</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How it Works -->
<section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16 md:mb-20" data-aos="fade-up">
            <h2 class="text-3xl md:text-5xl font-black font-heading mb-4">Cara Kerja Kami</h2>
            <p class="text-slate-500">Cukup 4 langkah mudah, pakaian kotor Anda kembali bersih sempurna.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 relative">
            <!-- Connection Line (Desktop) -->
            <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-slate-100 -translate-y-1/2 z-0"></div>
            
            @php 
            $steps = [
                ['icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'title' => 'Pesan Online', 'desc' => 'Pilih layanan dan jadwal melalui website.'],
                ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2', 'title' => 'Penjemputan', 'desc' => 'Kurir kami menjemput pakaian ke lokasi Anda.'],
                ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Proses Cuci', 'desc' => 'Pakaian dicuci dengan teknologi & bahan terbaik.'],
                ['icon' => 'M5 13l4 4L19 7', 'title' => 'Selesai & Antar', 'desc' => 'Pakaian bersih & wangi diantar kembali ke rumah.'],
            ];
            @endphp

            @foreach($steps as $index => $step)
            <div class="relative z-10 text-center bg-white p-4" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                <div class="w-20 h-20 bg-primary text-white rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-xl shadow-primary/30 transform hover:rotate-12 transition">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/></svg>
                </div>
                <h3 class="text-xl font-black mb-2">{{ $step['title'] }}</h3>
                <p class="text-slate-500 text-sm leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Services (Dynamic) -->
<section id="services" class="py-16 md:py-24 bg-slate-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center md:items-end mb-12 md:mb-16 gap-6" data-aos="fade-up">
            <div class="max-w-2xl text-center md:text-left">
                <h2 class="text-3xl md:text-5xl font-black font-heading mb-4 italic">Layanan Unggulan Kami</h2>
                <p class="text-slate-500">Kami memberikan perawatan terbaik untuk setiap helai kain Anda.</p>
            </div>
            <a href="{{ route('order.create') }}" class="text-primary font-black flex items-center gap-2 hover:gap-4 transition-all">
                Pesan Sekarang 
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
            <div class="bg-white rounded-[3rem] overflow-hidden shadow-sm hover:shadow-2xl transition duration-500 group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="h-64 relative overflow-hidden">
                    <img src="{{ $service->image ?? 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?q=80&w=2070&auto=format&fit=crop' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $service->name }}">
                    <div class="absolute top-6 right-6 bg-white/90 backdrop-blur px-4 py-2 rounded-2xl text-primary font-black shadow-lg">
                        Rp {{ number_format($service->price_per_kg) }}/kg
                    </div>
                </div>
                <div class="p-10">
                    <h3 class="text-2xl font-black mb-3">{{ $service->name }}</h3>
                    <p class="text-slate-500 leading-relaxed mb-8">{{ $service->description }}</p>
                    <a href="{{ route('order.create') }}?service={{ $service->id }}" class="block w-full text-center bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-primary transition">Pesan Paket Ini</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-24 bg-primary relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-2/3 text-white" data-aos="fade-right">
                <h2 class="text-4xl md:text-6xl font-black font-heading leading-tight mb-8">Malas Mencuci? <br>Biar Kami Yang Kerjakan!</h2>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed">Nikmati waktu luang Anda bersama keluarga, sementara kami memastikan pakaian Anda kembali dalam kondisi paling bersih dan wangi.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('order.create') }}" class="bg-white text-primary px-12 py-5 rounded-2xl font-black text-lg hover:shadow-2xl transition">Pesan Online Sekarang</a>
                    <a href="https://wa.me/6285383876822" class="bg-green-500 text-white px-12 py-5 rounded-2xl font-black text-lg hover:shadow-2xl transition flex items-center gap-2">
                        Chat WhatsApp
                    </a>
                </div>
            </div>
            <div class="lg:w-1/3" data-aos="fade-left">
                <div class="bg-white p-8 rounded-[3rem] shadow-2xl relative z-20 text-slate-900 text-center transform hover:scale-105 transition duration-500">
                    <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-2xl font-black font-heading mb-2">Jam Operasional</h3>
                    <p class="text-slate-500 mb-6">Status Toko Saat Ini:</p>
                    <div class="rounded-2xl p-4 inline-block font-bold text-lg {{ $bgColor }} {{ $textColor }} w-full shadow-inner flex flex-col items-center justify-center gap-1">
                        <span>{{ $statusMessage }}</span>
                        @if(isset($secondsUntilOpen) && $secondsUntilOpen > 0)
                            <span id="home-countdown-timer" class="text-sm bg-white/50 px-3 py-1 rounded-full mt-1 border border-current/20">Menghitung waktu buka...</span>
                        @elseif(isset($secondsUntilClose) && $secondsUntilClose > 0)
                            <span id="home-close-countdown" class="text-sm bg-white/50 px-3 py-1 rounded-full mt-1 border border-current/20">Tutup dalam...</span>
                        @endif
                    </div>
                    @if(!$isClosed)
                    <p class="text-xs text-slate-400 mt-4 font-medium">Jam Normal: {{ $openTimeStr }} - {{ $closeTimeStr }} WIB</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@php
    $gameVouchers = \App\Models\Voucher::where('is_in_game', true)->where('is_active', true)->get();
    $slots = [];
    if($gameVouchers->count() > 0) {
        foreach($gameVouchers as $gv) {
            $slots[] = ['label' => ($gv->type == 'percent' ? $gv->value . '%' : 'Rp'.$gv->value), 'type' => 'voucher'];
            $slots[] = ['label' => 'ZONK', 'type' => 'zonk'];
        }
    } else {
        // Fallback if no vouchers in game
        for($i=0; $i<6; $i++) {
            $slots[] = ['label' => ($i % 2 == 0 ? 'PROMO' : 'ZONK'), 'type' => ($i % 2 == 0 ? 'voucher' : 'zonk')];
        }
    }
    $totalSlots = count($slots);
    $degPerSlot = 360 / $totalSlots;
@endphp

<!-- Lucky Wheel Modals -->
<div id="wheelModal" class="fixed inset-0 z-[1000] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-md" onclick="closeWheelModal()"></div>
    <div class="bg-white rounded-[3rem] w-full max-w-lg relative z-10 shadow-2xl overflow-hidden animate__animated animate__zoomIn animate__faster">
        <button onclick="closeWheelModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-900 z-20 p-2 hover:bg-slate-100 rounded-full transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        
        <div class="p-10 text-center">
            <div class="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest mb-4">
                Wheel of Fortune
            </div>
            <h3 class="text-3xl font-black font-heading text-slate-900 mb-2">Lucky Wheel</h3>
            <p class="text-slate-500 mb-10 text-sm">Putar roda dan dapatkan voucher spesial untuk laundry Anda.</p>
            
            <div class="relative w-72 h-72 mx-auto mb-12">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-4 z-30">
                    <svg class="w-10 h-12 text-amber-500 drop-shadow-xl" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21l-8-12h16l-8 12z"/>
                    </svg>
                </div>
                
                <div id="wheel" class="w-full h-full rounded-full border-[12px] border-slate-900 relative transition-transform duration-[5s] cubic-bezier(0.15, 0, 0.15, 1) overflow-hidden shadow-2xl bg-slate-200">
                    @foreach($slots as $index => $slot)
                    <div class="dynamic-segment" style="transform: rotate({{ $index * $degPerSlot }}deg); background: {{ $slot['type'] == 'voucher' ? ($index % 2 == 0 ? '#1E6FDB' : '#2563EB') : ($index % 2 == 0 ? '#1e293b' : '#334155') }}; width: 50%; height: 50%; position: absolute; top: 0; left: 50%; transform-origin: 0% 100%; clip-path: polygon(0% 100%, 0% 0%, 100% 0%, 100% 100%);">
                        <div class="flex flex-col items-center gap-1" style="transform: rotate({{ $degPerSlot / 2 }}deg) translateY(20px) translateX(20px);">
                            @if($slot['type'] == 'voucher')
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 100 4v2a2 2 0 01-2 2H4a2 2 0 01-2-2v-2a2 2 0 100-4V6z"/></svg>
                            @else
                                <svg class="w-5 h-5 text-white/40" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                            @endif
                            <span class="text-[8px] font-black text-white uppercase">{{ $slot['label'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="absolute inset-0 flex items-center justify-center z-20">
                    <div class="w-20 h-20 bg-white rounded-full shadow-2xl border-8 border-slate-50 flex items-center justify-center">
                        <div class="w-10 h-10 bg-primary rounded-full animate-pulse flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3"/></svg>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-8" id="phoneInputContainer">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 text-left">Masukkan No. WhatsApp Aktif</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <input type="tel" id="wheelPhone" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl py-4 pl-12 pr-4 focus:ring-4 focus:ring-primary/10 focus:border-primary transition outline-none font-bold text-slate-900" placeholder="08xxxxxxxxxx">
                </div>
                <p class="text-[10px] text-slate-400 mt-2 text-left italic">* Voucher akan otomatis terkunci ke nomor HP ini.</p>
            </div>
            
            <button id="spinBtn" onclick="spinTheWheel()" class="w-full bg-slate-900 text-white py-6 rounded-2xl font-black text-xl hover:bg-primary transition-all duration-300 shadow-2xl shadow-slate-900/20 flex items-center justify-center gap-3">
                <span id="spinText">MULAI PUTAR</span>
                <svg id="spinIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
            
            <div class="mt-6 flex items-center justify-center gap-2">
                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Kesempatan Anda: <span id="remainingSpinsText" class="text-slate-900">...</span> Kali</p>
            </div>
        </div>
    </div>
</div>

<div id="winnerModal" class="fixed inset-0 z-[1100] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-md" onclick="closeWinnerModal()"></div>
    <div class="bg-white rounded-[3rem] w-full max-w-sm relative z-10 shadow-2xl overflow-hidden animate__animated animate__bounceIn">
        <div class="p-10 text-center">
            <div class="w-24 h-24 bg-green-50 text-green-500 rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-inner">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            </div>
            <h3 class="text-3xl font-black font-heading text-slate-900 mb-2 uppercase">Selamat!</h3>
            <p class="text-slate-500 mb-10 text-sm" id="winnerMessage">Kamu memenangkan Voucher 100%</p>
            
            <div class="bg-slate-50 p-8 rounded-3xl border-2 border-dashed border-slate-200 mb-8 relative group hover:border-primary transition duration-300">
                <div class="text-[10px] text-slate-400 uppercase font-black mb-2 tracking-widest">Kode Voucher Anda</div>
                <div class="text-3xl font-black text-slate-900 tracking-[0.2em]" id="wonVoucherCode">...</div>
                <button onclick="copyVoucherCode()" class="mt-6 text-xs font-black text-primary flex items-center gap-2 justify-center mx-auto hover:scale-110 transition uppercase">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    Salin Kode
                </button>
            </div>
            
            <p class="text-[10px] text-slate-400 mb-10 italic">Voucher berlaku sampai: <span id="voucherExpiryText" class="font-bold text-slate-600">...</span></p>
            
            <a href="{{ route('order.create') }}" class="block w-full bg-primary text-white py-5 rounded-2xl font-black text-lg hover:shadow-2xl transition-all shadow-primary/20">GUNAKAN SEKARANG</a>
        </div>
    </div>
</div>

<style>
    .dynamic-segment {
        position: absolute;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        transform-origin: 50% 50%;
    }
    .dynamic-segment > div {
        position: absolute;
        top: 15%;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
</style>

<!-- Scripts for Slider Simulation -->
<script>
    let currentSlide = 0;
    const slides = @json($banners->count());
    
    if(slides > 1) {
        setInterval(() => {
            const currentEl = document.getElementById(`slide-${currentSlide}`);
            if(currentEl) {
                currentEl.classList.remove('opacity-100', 'z-10');
                currentEl.classList.add('opacity-0', 'z-0');
            }
            
            currentSlide = (currentSlide + 1) % slides;
            
            const nextEl = document.getElementById(`slide-${currentSlide}`);
            if(nextEl) {
                nextEl.classList.remove('opacity-0', 'z-0');
                nextEl.classList.add('opacity-100', 'z-10');
            }
        }, 5000);
    }
</script>

<style>
    @keyframes ken-burns {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
    }
    .animate-ken-burns {
        animation: ken-burns 20s infinite alternate linear;
    }
</style>

@if(isset($secondsUntilOpen) && $secondsUntilOpen > 0)
<script>
    let secondsLeft = {{ $secondsUntilOpen }};
    const countdownElement = document.getElementById('home-countdown-timer');
    if (countdownElement) {
        const interval = setInterval(() => {
            secondsLeft--;
            if (secondsLeft <= 0) {
                clearInterval(interval);
                countdownElement.innerText = "Toko telah buka!";
                window.location.reload();
            } else {
                let h = Math.floor(secondsLeft / 3600);
                let m = Math.floor((secondsLeft % 3600) / 60);
                let s = Math.floor(secondsLeft % 60);
                
                let timeStr = "";
                if (h > 0) timeStr += h + "j ";
                if (m > 0 || h > 0) timeStr += m + "m ";
                timeStr += s + "d";
                
                countdownElement.innerText = `Buka dalam ${timeStr}`;
            }
        }, 1000);
    }
</script>
@endif

@if(isset($secondsUntilClose) && $secondsUntilClose > 0)
<script>
    let closeSecondsLeft = {{ $secondsUntilClose }};
    const closeCountdownElement = document.getElementById('home-close-countdown');
    
    if (closeCountdownElement) {
        const intervalClose = setInterval(() => {
            closeSecondsLeft--;
            if (closeSecondsLeft <= 0) {
                clearInterval(intervalClose);
                closeCountdownElement.innerText = "Toko telah tutup!";
                window.location.reload();
            } else {
                let h = Math.floor(closeSecondsLeft / 3600);
                let m = Math.floor((closeSecondsLeft % 3600) / 60);
                let s = Math.floor(closeSecondsLeft % 60);
                
                let timeStr = "";
                if (h > 0) timeStr += h + "j ";
                if (m > 0 || h > 0) timeStr += m + "m ";
                timeStr += s + "d";
                
                closeCountdownElement.innerText = `Tutup dalam ${timeStr}`;
            }
        }, 1000);
    }
</script>
@endif

<!-- Lucky Wheel Scripts -->
<script>
    let currentRotation = 0;
    let isSpinning = false;
    let maxSpins = {{ \App\Models\Setting::get('wheel_max_spins', 2) }};
    let currentSpins = 0; 
    let degPerSlot = {{ $degPerSlot ?? 60 }};
    let slots = @json($slots ?? []);

    function openWheelModal() {
        document.getElementById('wheelModal').classList.remove('hidden');
        document.getElementById('wheelModal').classList.add('flex');
        updateSpinCountText();
    }

    function closeWheelModal() {
        if (isSpinning) return;
        document.getElementById('wheelModal').classList.add('hidden');
        document.getElementById('wheelModal').classList.remove('flex');
    }

    function updateSpinCountText() {
        document.getElementById('remainingSpinsText').innerText = maxSpins - currentSpins;
    }

    function spinTheWheel() {
        const phone = document.getElementById('wheelPhone').value;
        if (!phone) {
            Swal.fire('Perhatian', 'Harap masukkan nomor HP Anda terlebih dahulu!', 'warning');
            return;
        }

        if (isSpinning || currentSpins >= maxSpins) return;

        isSpinning = true;
        const spinBtn = document.getElementById('spinBtn');
        const spinText = document.getElementById('spinText');
        spinBtn.disabled = true;
        spinText.innerText = "MEMUTAR...";

        fetch('{{ route("lucky-wheel.spin") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ phone: phone })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                Swal.fire('Info', data.message, 'info');
                isSpinning = false;
                spinBtn.disabled = false;
                spinText.innerText = "MULAI PUTAR";
                return;
            }

            // Find slot index for the prize
            let targetIndex = -1;
            if (data.prize.type === 'zonk') {
                let zonkIndices = slots.map((s, i) => s.type === 'zonk' ? i : null).filter(i => i !== null);
                targetIndex = zonkIndices[Math.floor(Math.random() * zonkIndices.length)];
            } else {
                let prizeLabel = data.prize.label.replace('Voucher ', '');
                targetIndex = slots.findIndex(s => s.label === prizeLabel);
            }

            if (targetIndex === -1) targetIndex = 1;

            // Accurate Landing
            let targetRotation = 360 - (targetIndex * degPerSlot + (degPerSlot / 2));
            const extraRotations = (Math.floor(Math.random() * 5) + 8) * 360;
            currentRotation = extraRotations + targetRotation;

            const wheel = document.getElementById('wheel');
            wheel.style.transform = `rotate(${currentRotation}deg)`;

            setTimeout(() => {
                isSpinning = false;
                spinBtn.disabled = false;
                spinText.innerText = "MULAI PUTAR";
                currentSpins++;
                updateSpinCountText();

                if (data.prize.type !== 'zonk') {
                    showWinner(data);
                } else {
                    Swal.fire({
                        title: 'Yah, Belum Beruntung! 😅',
                        text: 'Jangan menyerah, masih ada hari esok untuk mencoba lagi keberuntunganmu!',
                        icon: 'info',
                        confirmButtonText: 'Tutup'
                    });
                }
            }, 5500);
        })
        .catch(error => {
            console.error('Error:', error);
            isSpinning = false;
            spinBtn.disabled = false;
            spinText.innerText = "MULAI PUTAR";
            Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
        });
    }

    function showWinner(data) {
        Swal.fire({
            title: '🎉 SELAMAT!',
            text: 'Keberuntungan memihak Anda hari ini!',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            document.getElementById('winnerMessage').innerText = `Anda memenangkan ${data.prize.label}!`;
            document.getElementById('wonVoucherCode').innerText = data.code;
            document.getElementById('voucherExpiryText').innerText = data.expires_at;
            document.getElementById('winnerModal').classList.remove('hidden');
            document.getElementById('winnerModal').classList.add('flex');
            autoCopyVoucher(data.code);
        });
    }

    function autoCopyVoucher(code) {
        navigator.clipboard.writeText(code).then(() => {
            Toast.fire({
                icon: 'success',
                title: 'Kode Voucher otomatis tersalin!'
            });
        });
    }

    function copyVoucherCode() {
        const code = document.getElementById('wonVoucherCode').innerText;
        autoCopyVoucher(code);
    }

    function closeWinnerModal() {
        document.getElementById('winnerModal').classList.add('hidden');
        document.getElementById('winnerModal').classList.remove('flex');
    }
</script>
@endsection
