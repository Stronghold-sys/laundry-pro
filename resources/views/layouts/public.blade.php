<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['business_name'] ?? 'Laundry Pro' }} - {{ $settings['business_tagline'] ?? 'Profesional Laundry' }}</title>
    <meta name="description" content="Layanan laundry profesional terbaik dengan layanan antar jemput dan sistem pelacakan realtime.">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- AOS (Animate on Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E6FDB',
                        accent: '#F59E0B',
                        background: '#F8FAFC',
                        text: '#1E293B',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Heroicons -->
    <script src="https://unpkg.com/@heroicons/vue@2.0.18/dist/heroicons.min.js"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; color: #1E293B; overflow-x: hidden; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
        .marquee { overflow: hidden; white-space: nowrap; }
        .marquee-content { display: inline-block; animation: marquee 20s linear infinite; }
        @keyframes marquee { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
        
        /* Smooth Transitions */
        .hover-scale { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .hover-scale:hover { transform: scale(1.05); }
        
        /* Floating Animation */
        .floating { animation: floating 3s ease-in-out infinite; }
        @keyframes floating { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        
        /* Custom SweetAlert Style */
        .swal2-popup {
            border-radius: 2rem !important;
            padding: 3rem !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .swal2-title {
            font-weight: 800 !important;
            color: #0f172a !important;
        }
        .swal2-html-container {
            color: #64748b !important;
            font-weight: 500 !important;
        }
        .swal2-styled.swal2-confirm {
            background-color: #1E6FDB !important;
            border-radius: 1.25rem !important;
            padding: 1rem 2.5rem !important;
            font-weight: 700 !important;
            box-shadow: 0 10px 15px -3px rgba(30, 111, 219, 0.3) !important;
        }
        .swal2-styled.swal2-cancel {
            background-color: #f1f5f9 !important;
            color: #475569 !important;
            border-radius: 1.25rem !important;
            padding: 1rem 2.5rem !important;
            font-weight: 700 !important;
        }
        .swal2-actions {
            justify-content: center !important;
            gap: 1.5rem !important;
            margin-top: 2rem !important;
        }
        .swal2-icon {
            border-width: 3px !important;
        }

        /* AI Bot Styles */
        #ai-bot-container {
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        .chat-bubble-ai {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(30, 111, 219, 0.1);
        }
        .chat-message-in {
            animation: slideInUp 0.3s ease-out forwards;
        }
        .typing-dot {
            width: 4px;
            height: 4px;
            background: #1E6FDB;
            border-radius: 50%;
            display: inline-block;
            animation: typing 1s infinite ease-in-out;
        }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes typing {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Iframe Maps Responsive */
        .aspect-video iframe, .aspect-\[21\/9\] iframe {
            width: 100% !important;
            height: 100% !important;
            border: 0 !important;
        }

        /* Responsive Typography */
        @media (max-width: 640px) {
            html { font-size: 14px; }
            .container { padding-left: 1.5rem !important; padding-right: 1.5rem !important; }
        }

        /* AI Bot Responsive */
        #ai-bot-window {
            width: calc(100vw - 2rem);
            max-width: 400px;
        }
    </style>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    </script>
    @yield('styles')
</head>
<body onload="AOS.init({duration: 1000, once: true})">

    @yield('preloader')

    <!-- Navbar -->
    <nav class="bg-white border-b sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <span class="text-xl font-bold font-heading text-primary">{{ $settings['business_name'] ?? 'Laundry Pro' }}</span>
            </a>
            
            <div class="hidden md:flex space-x-8 font-medium">
                <a href="{{ route('home') }}" class="hover:text-primary transition {{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary' : '' }}">Beranda</a>
                <a href="{{ route('services') }}" class="hover:text-primary transition {{ request()->routeIs('services') ? 'text-primary border-b-2 border-primary' : '' }}">Layanan</a>
                <a href="{{ route('tracking') }}" class="hover:text-primary transition text-accent font-semibold {{ request()->routeIs('tracking') ? 'border-b-2 border-accent' : '' }}">Lacak Pesanan</a>
                <a href="{{ route('about') }}" class="hover:text-primary transition {{ request()->routeIs('about') ? 'text-primary border-b-2 border-primary' : '' }}">Tentang</a>
                <a href="{{ route('contact') }}" class="hover:text-primary transition {{ request()->routeIs('contact') ? 'text-primary border-b-2 border-primary' : '' }}">Kontak</a>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="{{ route('order.create') }}" class="hidden sm:block bg-primary text-white px-6 py-2.5 rounded-full font-bold hover:bg-opacity-90 transition shadow-lg shadow-primary/20">
                    Pesan Sekarang
                </a>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-slate-600 focus:outline-none p-2 hover:bg-slate-100 rounded-xl transition">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 p-6 space-y-4 animate__animated animate__fadeIn">
            <a href="{{ route('home') }}" class="block font-bold p-3 hover:bg-slate-50 rounded-xl transition {{ request()->routeIs('home') ? 'text-primary bg-primary/5' : 'text-slate-600' }}">Beranda</a>
            <a href="{{ route('services') }}" class="block font-bold p-3 hover:bg-slate-50 rounded-xl transition {{ request()->routeIs('services') ? 'text-primary bg-primary/5' : 'text-slate-600' }}">Layanan</a>
            <a href="{{ route('tracking') }}" class="block font-bold p-3 hover:bg-slate-50 rounded-xl transition text-accent {{ request()->routeIs('tracking') ? 'bg-accent/5' : '' }}">Lacak Pesanan</a>
            <a href="{{ route('about') }}" class="block font-bold p-3 hover:bg-slate-50 rounded-xl transition {{ request()->routeIs('about') ? 'text-primary bg-primary/5' : 'text-slate-600' }}">Tentang</a>
            <a href="{{ route('contact') }}" class="block font-bold p-3 hover:bg-slate-50 rounded-xl transition {{ request()->routeIs('contact') ? 'text-primary bg-primary/5' : 'text-slate-600' }}">Kontak</a>
            <div class="pt-4">
                <a href="{{ route('order.create') }}" class="block bg-primary text-white text-center py-4 rounded-2xl font-bold shadow-lg shadow-primary/20">Pesan Sekarang</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    confirmButtonText: 'Oke, Mengerti',
                    timer: 4000,
                    timerProgressBar: true
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Waduh...',
                    text: "{{ session('error') }}",
                    confirmButtonText: 'Coba Lagi'
                });
            </script>
        @endif

        @yield('content')
    </main>

    <!-- Maps Section (If Configured) -->
    @if(isset($settings['google_maps_iframe']) && !empty($settings['google_maps_iframe']))
    <section class="py-20 bg-white overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4">Lokasi Kami</h2>
                    <p class="text-slate-500 font-medium">Kunjungi workshop kami untuk layanan laundry terbaik dan berkualitas.</p>
                </div>
                
                <div class="relative rounded-[3rem] overflow-hidden shadow-2xl border-8 border-white group" data-aos="zoom-in">
                    <div class="aspect-video md:aspect-[21/9] w-full">
                        {!! $settings['google_maps_iframe'] !!}
                    </div>
                    <div class="absolute inset-0 bg-primary/10 pointer-events-none group-hover:bg-transparent transition duration-700"></div>
                </div>
                
                <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-center" data-aos="fade-up">
                    <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 mb-1">Alamat</h4>
                        <p class="text-sm text-slate-500">{{ $settings['business_address'] ?? '-' }}</p>
                    </div>
                    <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 mb-1">Jam Operasional</h4>
                        <p class="text-sm text-slate-500">{{ $settings['business_hours'] ?? '-' }}</p>
                    </div>
                    <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 mb-1">Kontak</h4>
                        <p class="text-sm text-slate-500">{{ $settings['business_whatsapp'] ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Footer -->
    <footer class="bg-slate-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-12">
            <div class="space-y-4">
                <h3 class="text-2xl font-bold font-heading">{{ $settings['business_name'] ?? 'Laundry Pro' }}</h3>
                <p class="text-slate-400">{{ $settings['business_tagline'] ?? 'Solusi laundry profesional terpercaya.' }}</p>
                <div class="flex space-x-4">
                    <!-- Social Icons (Heroicons based) -->
                    <a href="{{ $settings['instagram_url'] ?? '#' }}" class="p-2 bg-slate-800 rounded-full hover:bg-primary transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <!-- FB Icon -->
                    <a href="{{ $settings['facebook_url'] ?? '#' }}" class="p-2 bg-slate-800 rounded-full hover:bg-primary transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                </div>
            </div>
            
            <div>
                <h4 class="text-lg font-bold font-heading mb-6">Navigasi</h4>
                <ul class="space-y-3 text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-all hover:pl-2">Beranda</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-all hover:pl-2">Layanan & Harga</a></li>
                    <li><a href="{{ route('tracking') }}" class="hover:text-white transition-all hover:pl-2">Lacak Pesanan</a></li>
                    <li><a href="{{ route('order.create') }}" class="hover:text-white transition-all hover:pl-2">Buat Pesanan</a></li>
                    <li class="pt-4 border-t border-slate-800"><a href="{{ route('login') }}" class="text-slate-500 hover:text-primary transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Admin Login
                    </a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-lg font-bold font-heading mb-6">Kontak Kami</h4>
                <ul class="space-y-4 text-slate-400">
                    <li class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <div class="flex flex-col gap-2">
                            <span>{{ $settings['business_address'] ?? '-' }}</span>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($settings['business_address'] ?? 'Laundry') }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold text-primary hover:text-white bg-primary/10 hover:bg-primary px-3 py-1.5 rounded-lg transition-all w-fit">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg>
                                Buka di Google Maps
                            </a>
                        </div>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>{{ $settings['business_whatsapp'] ?? '-' }}</span>
                    </li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-lg font-bold font-heading mb-6">Jam Operasional</h4>
                <p class="text-slate-400">{{ $settings['business_hours'] ?? 'Setiap Hari: 08:00 - 20:00' }}</p>
                <div class="mt-6 p-4 bg-slate-800 rounded-xl border border-slate-700">
                    <p class="text-sm">Butuh bantuan cepat?</p>
                    <a href="https://wa.me/{{ $settings['business_whatsapp'] ?? '' }}" class="text-primary font-bold hover:underline">Hubungi WhatsApp CS</a>
                </div>
            </div>
        </div>
        
        <div class="container mx-auto px-4 mt-16 pt-8 border-t border-slate-800 text-center text-slate-500 text-sm">
            <p>&copy; {{ date('Y') }} {{ $settings['business_name'] ?? 'Laundry Pro' }}. Seluruh Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- Floating WhatsApp -->
    <div class="fixed bottom-8 right-8 z-[100] flex flex-col items-end gap-4">
        <!-- AI Bot Widget -->
        <div id="ai-bot-window" class="hidden chat-bubble-ai rounded-[2.5rem] shadow-2xl overflow-hidden mb-2 animate__animated animate__fadeInUp">
            <!-- Header -->
            <div class="bg-primary p-6 text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Laundry Pro AI</h4>
                        <div class="flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                            <span class="text-[10px] opacity-80">Online | Siap Membantu</span>
                        </div>
                    </div>
                </div>
                <button onclick="toggleAIBot()" class="hover:bg-white/10 p-2 rounded-full transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <!-- Chat Body -->
            <div id="ai-chat-body" class="h-[350px] overflow-y-auto p-6 space-y-4 bg-slate-50/50">
                <div class="chat-message-in flex flex-col gap-2 max-w-[85%]">
                    <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow-sm border border-slate-100 text-sm leading-relaxed">
                        Halo Kak! Saya Laundry Pro Assistant. 👋 Ada yang bisa saya bantu hari ini?
                    </div>
                    <span class="text-[10px] text-slate-400 ml-1">Baru saja</span>
                </div>
                
                <div id="ai-quick-options" class="flex flex-wrap gap-2 pt-2">
                    <button onclick="askAI('harga')" class="px-4 py-2 bg-white border border-primary/20 text-primary text-xs font-bold rounded-full hover:bg-primary hover:text-white transition-all shadow-sm">💰 Daftar Harga</button>
                    <button onclick="askAI('jam')" class="px-4 py-2 bg-white border border-primary/20 text-primary text-xs font-bold rounded-full hover:bg-primary hover:text-white transition-all shadow-sm">🕒 Jam Buka</button>
                    <button onclick="askAI('lacak')" class="px-4 py-2 bg-white border border-primary/20 text-primary text-xs font-bold rounded-full hover:bg-primary hover:text-white transition-all shadow-sm">🔍 Lacak Cucian</button>
                    <button onclick="askAI('promo')" class="px-4 py-2 bg-white border border-primary/20 text-primary text-xs font-bold rounded-full hover:bg-primary hover:text-white transition-all shadow-sm">🎁 Info Promo</button>
                </div>
            </div>

            <!-- Input Area -->
            <div class="p-4 bg-white border-t border-slate-100 flex items-center gap-2">
                <input type="text" id="ai-input" placeholder="Tulis pesan Anda..." class="flex-1 bg-slate-100 border-none rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-primary/20 outline-none" onkeypress="if(event.key === 'Enter') sendAIMessage()">
                <button onclick="sendAIMessage()" class="p-2 bg-primary text-white rounded-xl hover:bg-primary/90 transition shadow-lg shadow-primary/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- Toggle Buttons -->
        <div class="flex flex-col items-end gap-3">
            <!-- Bot Toggle -->
            <button onclick="toggleAIBot()" class="bg-white text-primary p-4 rounded-full shadow-2xl border border-primary/10 hover:scale-110 transition duration-500 group relative">
                <div class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full border-2 border-white animate-bounce"></div>
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
            </button>

            <!-- WA Button -->
            <a href="https://wa.me/{{ $settings['business_whatsapp'] ?? '6285383876822' }}" target="_blank" class="group">
                <div class="relative bg-green-500 text-white p-4 rounded-full shadow-2xl shadow-green-500/40 transform hover:scale-110 transition duration-500 flex items-center gap-3">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.067 2.877 1.215 3.076.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                </div>
            </a>
        </div>
    </div>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // AI Bot Logic
        const aiBotWindow = document.getElementById('ai-bot-window');
        const aiChatBody = document.getElementById('ai-chat-body');
        const aiInput = document.getElementById('ai-input');
        const businessName = "{{ $settings['business_name'] ?? 'Laundry Pro' }}";
        const businessHours = "{{ $settings['business_hours'] ?? 'Setiap Hari: 08:00 - 20:00' }}";
        const businessAddress = "{{ $settings['business_address'] ?? 'Jl. Raya No. 1' }}";

        function toggleAIBot() {
            aiBotWindow.classList.toggle('hidden');
            if (!aiBotWindow.classList.contains('hidden')) {
                aiInput.focus();
            }
        }

        function appendMessage(text, isUser = false) {
            const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message-in flex flex-col gap-2 ${isUser ? 'items-end ml-auto' : 'max-w-[85%]'}`;
            
            messageDiv.innerHTML = `
                <div class="${isUser ? 'bg-primary text-white rounded-tr-none' : 'bg-white rounded-tl-none'} p-4 rounded-2xl shadow-sm border border-slate-100 text-sm leading-relaxed">
                    ${text}
                </div>
                <span class="text-[10px] text-slate-400 ${isUser ? 'mr-1' : 'ml-1'}">${time}</span>
            `;
            
            aiChatBody.appendChild(messageDiv);
            aiChatBody.scrollTop = aiChatBody.scrollHeight;
        }

        function showTyping() {
            const typingDiv = document.createElement('div');
            typingDiv.id = 'ai-typing';
            typingDiv.className = 'chat-message-in flex flex-col gap-2 max-w-[85%]';
            typingDiv.innerHTML = `
                <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm border border-slate-100 flex gap-1 items-center">
                    <span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span>
                </div>
            `;
            aiChatBody.appendChild(typingDiv);
            aiChatBody.scrollTop = aiChatBody.scrollHeight;
        }

        function removeTyping() {
            const el = document.getElementById('ai-typing');
            if (el) el.remove();
        }

        function askAI(type) {
            let userMsg = "";
            let botMsg = "";

            switch(type) {
                case 'harga':
                    userMsg = "Berapa harga laundry di sini?";
                    botMsg = `Untuk harga sangat terjangkau kok Kak. Cuci reguler mulai dari Rp 6.000/kg. Kakak bisa cek daftar lengkap tiap layanannya di menu Layanan ya!`;
                    break;
                case 'jam':
                    userMsg = "Jam berapa toko buka?";
                    botMsg = `Toko ${businessName} siap melayani Kakak setiap hari pada jam operasional: ${businessHours}. Kami tunggu kedatangannya!`;
                    break;
                case 'lacak':
                    userMsg = "Bagaimana cara lacak pesanan?";
                    botMsg = `Gampang banget Kak, silakan ke menu Lacak Pesanan lalu masukkan nomor resinya ya. Nanti status cucian Kakak bakal muncul semua di situ.`;
                    break;
                case 'promo':
                    userMsg = "Apakah ada promo hari ini?";
                    botMsg = `Wah pas banget! Kakak bisa dapat voucher diskon hingga 100% lho. Caranya tinggal mainkan Lucky Wheel di halaman depan. Semoga beruntung ya! 🎁`;
                    break;
            }

            appendMessage(userMsg, true);
            showTyping();
            setTimeout(() => {
                removeTyping();
                appendMessage(botMsg);
            }, 1200);
        }

        function sendAIMessage() {
            const msg = aiInput.value.trim().toLowerCase();
            if (!msg) return;

            appendMessage(aiInput.value, true);
            aiInput.value = '';

            showTyping();

            setTimeout(() => {
                removeTyping();
                let response = "Waduh, maaf ya Kak, untuk pertanyaan itu saya belum tahu jawabannya. 🙏 Mungkin Kakak bisa coba tanya soal harga, jam buka, atau lokasi? Atau kalau mau fast respon bisa chat admin WhatsApp kami di bawah ya.";

                // Human-like response logic
                if (msg.includes('harga') || msg.includes('biaya') || msg.includes('murah')) {
                    response = `Tenang aja Kak, harga di ${businessName} bersaing kok. Mulai dari Rp 6.000 per kg. Murah banget kan?`;
                } else if (msg.includes('jam') || msg.includes('buka') || msg.includes('tutup') || msg.includes('kapan')) {
                    response = `Kami buka setiap hari Kak, dari jam ${businessHours.split(': ')[1] || '08.00 sampai 20.00'}.`;
                } else if (msg.includes('lokasi') || msg.includes('alamat') || msg.includes('dimana')) {
                    response = `Toko kami ada di ${businessAddress}. Kalau bingung, bisa cek Google Maps atau tanya langsung ke WA admin ya Kak.`;
                } else if (msg.includes('lacak') || msg.includes('resi') || msg.includes('status') || msg.includes('cucian')) {
                    response = `Kakak bisa langsung cek di menu Lacak Pesanan ya. Masukkan nomor resinya buat tahu cuciannya sudah sampai mana.`;
                } else if (msg.includes('halo') || msg.includes('hi') || msg.includes('p') || msg.includes('halo') || msg.includes('pagi') || msg.includes('siang') || msg.includes('sore') || msg.includes('malam')) {
                    response = `Halo juga Kak! Ada yang bisa saya bantu buat urusan laundry hari ini? 😊`;
                } else if (msg.includes('terima kasih') || msg.includes('makasih') || msg.includes('thx') || msg.includes('oke') || msg.includes('siap')) {
                    response = `Sama-sama Kak! Senang bisa membantu. Kalau ada apa-apa lagi, jangan ragu buat tanya ya.`;
                } else if (msg.includes('apa kabar') || msg.includes('gimana kabar')) {
                    response = `Kabar saya baik sekali Kak, selalu semangat bantu cari info laundry! Kakak sendiri gimana kabarnya hari ini?`;
                } else if (msg.includes('siapa') || msg.includes('namamu')) {
                    response = `Saya Laundry Assistant, asisten digital di sini. Saya bukan manusia, tapi saya bakal berusaha bantu Kakak sebaik mungkin!`;
                } else if (msg.includes('cantik') || msg.includes('ganteng')) {
                    response = `Waduh, Kakak bisa aja. Terima kasih pujiannya ya! Jadi makin semangat nih bantu Kakak.`;
                }

                appendMessage(response);
            }, 1500);
        }
    </script>
    @yield('scripts')
</body>
</html>
