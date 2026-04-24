@extends('layouts.public')

@section('content')
<section class="py-12 md:py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row items-center gap-12 md:gap-16">
            <div class="lg:w-1/2" data-aos="fade-right">
                <div class="relative">
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-primary/10 rounded-full blur-3xl"></div>
                    <img src="https://images.unsplash.com/photo-1545173168-9f1947eebb7f?q=80&w=2071&auto=format&fit=crop" class="rounded-[2.5rem] md:rounded-[4rem] shadow-2xl relative z-10" alt="About Laundry Pro">
                    <div class="absolute -bottom-6 -right-6 bg-white p-6 md:p-8 rounded-3xl shadow-xl z-20 animate-bounce">
                        <p class="text-primary font-black text-3xl md:text-4xl">12+</p>
                        <p class="text-slate-500 font-bold text-[10px] md:text-xs uppercase tracking-widest">Tahun Pengalaman</p>
                    </div>
                </div>
            </div>
            <div class="lg:w-1/2" data-aos="fade-left">
                <span class="text-primary font-bold uppercase tracking-widest text-xs md:text-sm mb-4 inline-block">Tentang Kami</span>
                <h2 class="text-3xl md:text-5xl font-black font-heading mb-8 leading-tight italic">Mendedikasikan Kebersihan <br class="hidden md:block">Untuk Kenyamanan Anda</h2>
                <p class="text-slate-600 text-lg leading-relaxed mb-8">
                    Laundry Pro didirikan dengan satu visi sederhana: memberikan layanan laundry dengan kualitas hotel bintang lima untuk kebutuhan sehari-hari Anda. Kami memahami bahwa waktu Anda sangat berharga, itulah sebabnya kami menghadirkan teknologi pencucian modern dan sistem antar-jemput yang andal.
                </p>
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04c0 4.833 1.158 8.42 3.479 10.742a10.96 10.96 0 003.957 2.88 10.96 10.96 0 003.958-2.88c2.322-2.324 3.479-5.913 3.479-10.742z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Kualitas Terjamin</h4>
                            <p class="text-slate-500">Setiap helai pakaian diperiksa dengan teliti sebelum dikemas.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Proses Cepat</h4>
                            <p class="text-slate-500">Layanan ekspres yang siap dalam hitungan jam tanpa mengurangi kualitas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-slate-50">
    <div class="container mx-auto px-4 text-center">
        <h3 class="text-3xl font-black mb-16">Visi & Misi Kami</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 text-left">
            <div class="bg-white p-8 md:p-12 rounded-[2rem] md:rounded-[3rem] shadow-sm border border-slate-100" data-aos="fade-up">
                <div class="w-16 h-16 bg-primary text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-primary/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h4 class="text-xl md:text-2xl font-black mb-4 italic">Visi Kami</h4>
                <p class="text-slate-500 leading-relaxed text-sm md:text-base">Menjadi penyedia layanan laundry berbasis teknologi terdepan di Indonesia yang memberikan kemudahan hidup bagi jutaan keluarga.</p>
            </div>
            <div class="bg-white p-8 md:p-12 rounded-[2rem] md:rounded-[3rem] shadow-sm border border-slate-100" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-accent text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-accent/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h4 class="text-xl md:text-2xl font-black mb-4 italic">Misi Kami</h4>
                <p class="text-slate-500 leading-relaxed text-sm md:text-base">Terus berinovasi dalam efisiensi operasional dan kualitas pelayanan demi memberikan hasil terbaik dengan waktu sesingkat mungkin.</p>
            </div>
        </div>
    </div>
</section>
@endsection
