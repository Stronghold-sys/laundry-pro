@extends('layouts.public')

@section('content')
<section class="py-12 md:py-24 bg-slate-50 overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-up">
                <span class="text-primary font-bold uppercase tracking-widest text-xs md:text-sm mb-4 inline-block">Kontak Kami</span>
                <h2 class="text-3xl md:text-5xl font-black font-heading mb-4 leading-tight italic">Hubungi Kami Kapan Saja</h2>
                <p class="text-sm md:text-base text-slate-500">Kami siap membantu kebutuhan laundry Anda dengan senang hati.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 mb-16">
                <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-100 text-center hover:shadow-xl transition" data-aos="fade-up">
                    <div class="w-14 h-14 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <h4 class="font-bold mb-2">Telepon / WA</h4>
                    <p class="text-slate-500 text-sm italic">{{ $settings['business_whatsapp'] ?? '085383876822' }}</p>
                </div>
                <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-100 text-center hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="font-bold mb-2">Email</h4>
                    <p class="text-slate-500 text-sm italic">{{ $settings['business_email'] ?? 'hello@laundrypro.com' }}</p>
                </div>
                <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-100 text-center hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4 class="font-bold mb-2">Lokasi Toko</h4>
                    <p class="text-slate-500 text-sm italic">{{ $settings['business_address'] ?? 'Jl. Merdeka No. 123, Jakarta' }}</p>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] md:rounded-[3rem] shadow-2xl overflow-hidden flex flex-col md:flex-row">
                <div class="md:w-1/2 p-8 md:p-12 lg:p-16">
                    <h3 class="text-xl md:text-2xl font-black mb-8 italic text-primary">Kirim Pesan / Feedback</h3>
                    <form action="{{ route('feedback.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Lengkap *</label>
                            <input type="text" name="name" class="w-full bg-slate-50 border border-slate-100 p-4 rounded-2xl outline-none focus:border-primary transition" placeholder="Contoh: Ahmad" required>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest">Alamat Email *</label>
                                <input type="email" name="email" class="w-full bg-slate-50 border border-slate-100 p-4 rounded-2xl outline-none focus:border-primary transition" placeholder="ahmad@email.com" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest">No. Resi (Opsional)</label>
                                <input type="text" name="order_code" class="w-full bg-slate-50 border border-slate-100 p-4 rounded-2xl outline-none focus:border-primary transition" placeholder="LDR-...">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest">Pesan / Komplain *</label>
                            <textarea name="message" rows="4" class="w-full bg-slate-50 border border-slate-100 p-4 rounded-2xl outline-none focus:border-primary transition" placeholder="Sampaikan kritik, saran, atau komplain Anda..." required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl font-black text-lg shadow-xl shadow-primary/20 hover:bg-blue-600 transition">Kirim Sekarang</button>
                    </form>
                </div>
                <div class="md:w-1/2 bg-slate-200 min-h-[400px] relative">
                    <!-- Placeholder Map -->
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=2074&auto=format&fit=crop')">
                        <div class="absolute inset-0 bg-primary/20 backdrop-blur-[2px]"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="bg-white p-6 rounded-3xl shadow-2xl text-center">
                                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 animate-ping absolute opacity-30"></div>
                                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 relative z-10">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <h5 class="font-black text-primary italic">Laundry Pro Store</h5>
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Dapatkan Petunjuk Arah</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
