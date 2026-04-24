@extends('layouts.public')

@section('content')
<section class="py-20 bg-primary text-white overflow-hidden">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-black font-heading mb-4 animate__animated animate__fadeInDown">Layanan & Harga</h1>
        <p class="text-xl opacity-80 animate__animated animate__fadeInUp">Transparansi harga untuk kualitas pencucian terbaik.</p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($services as $service)
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-slate-100 hover:shadow-2xl transition-all duration-500 group hover:-translate-y-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ $service->image }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $service->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <p class="text-xs font-bold uppercase tracking-widest opacity-80 mb-1">Mulai Dari</p>
                        <p class="text-2xl font-black">Rp {{ number_format($service->price_per_kg) }}<span class="text-sm font-normal">/kg</span></p>
                    </div>
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-bold mb-4 group-hover:text-primary transition">{{ $service->name }}</h3>
                    <p class="text-slate-500 leading-relaxed mb-8">{{ $service->description }}</p>
                    <div class="space-y-3 mb-8">
                        <div class="flex items-center gap-3 text-sm font-medium text-slate-600">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            Pencucian Higienis
                        </div>
                        <div class="flex items-center gap-3 text-sm font-medium text-slate-600">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            Parfum Premium
                        </div>
                        <div class="flex items-center gap-3 text-sm font-medium text-slate-600">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            Setrika Uap (Opsional)
                        </div>
                    </div>
                    <a href="{{ route('order.create', ['service' => $service->id]) }}" class="block text-center bg-primary text-white font-bold py-4 rounded-2xl hover:bg-primary/90 transition transform hover:scale-[1.03] shadow-lg shadow-primary/20">
                        Pilih Layanan Ini
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Price Calculator Call to Action -->
<section class="py-20 bg-slate-900 text-white">
    <div class="container mx-auto px-4 text-center" data-aos="zoom-in">
        <h2 class="text-3xl font-bold font-heading mb-6">Ingin tahu estimasi biaya total?</h2>
        <p class="text-slate-400 mb-10 max-w-xl mx-auto">Gunakan sistem kalkulator otomatis kami di halaman pemesanan untuk hitung harga berdasarkan berat dan durasi.</p>
        <a href="{{ route('order.create') }}" class="inline-flex items-center gap-3 bg-accent text-slate-900 px-12 py-5 rounded-full font-bold text-lg hover:scale-110 transition shadow-xl shadow-accent/20">
            Buka Kalkulator Harga
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</section>
@endsection
