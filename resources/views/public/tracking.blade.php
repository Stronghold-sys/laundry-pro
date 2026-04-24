@extends('layouts.public')

@section('content')
<section class="py-16 bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12 animate__animated animate__fadeIn">
                <h1 class="text-4xl font-extrabold font-heading text-slate-900 mb-4">Lacak Pesanan</h1>
                <p class="text-slate-500">Masukkan nomor resi untuk melihat status terkini cucian Anda.</p>
            </div>

            <!-- Search Box -->
            <div class="bg-white p-6 rounded-[2rem] shadow-sm mb-12 border border-slate-100 animate__animated animate__zoomIn" data-aos="zoom-in">
                <form action="{{ route('tracking') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 relative group">
                        <div class="absolute inset-y-0 left-4 flex items-center text-slate-400 group-focus-within:text-primary transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="resi" value="{{ request('resi') }}" placeholder="Contoh: LDR-202501-XXXXXX" class="w-full pl-12 pr-4 py-4 rounded-2xl border border-slate-200 focus:border-primary focus:ring-4 focus:ring-primary/10 transition outline-none font-bold">
                    </div>
                    <button type="submit" class="bg-primary text-white px-10 py-4 rounded-2xl font-bold hover:bg-primary/90 transition shadow-lg shadow-primary/20 hover:scale-105 active:scale-95">
                        Cari Pesanan
                    </button>
                </form>
            </div>

            @if($order)
            <div class="space-y-8 animate__animated animate__fadeInUp">
                <!-- Order Info Card -->
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-8 hover:shadow-xl transition duration-500" data-aos="fade-up">
                    <div class="space-y-1">
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Nama Pelanggan</p>
                        <p class="text-lg font-bold text-slate-900">{{ $order->customer_name }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Layanan</p>
                        <p class="text-lg font-bold text-primary">{{ $order->service->name }} ({{ $order->duration_option }})</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Status Bayar</p>
                        <p class="text-lg font-bold {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-red-500' }}">
                            {{ $order->payment_status === 'paid' ? 'SUDAH LUNAS' : 'BELUM BAYAR / VERIFIKASI' }}
                        </p>
                    </div>
                </div>

                <!-- Print Receipt Action (Only if paid) -->
                @if($order->payment_status === 'paid')
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900">Pembayaran Berhasil Diverifikasi</h4>
                            <p class="text-sm text-slate-500">Kwitansi resmi Anda sudah tersedia untuk diunduh atau dicetak.</p>
                        </div>
                    </div>
                    <a href="{{ route('receipt.download', $order->order_code) }}" target="_blank" class="w-full sm:w-auto px-6 py-3 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 012 2v1H7v-1a2 2 0 012-2zM9 9h6v4H9V9z"/></svg>
                        Cetak Kwitansi
                    </a>
                </div>
                @else
                <div class="bg-amber-50 p-6 rounded-[2rem] border border-amber-100 flex flex-col sm:flex-row items-center justify-between gap-4 animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-amber-800">Menunggu Pembayaran / Verifikasi</h4>
                            <p class="text-sm text-amber-600">Kwitansi hanya dapat dicetak setelah status pembayaran LUNAS dan dikonfirmasi admin.</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Cash Payment Details -->
                @if($order->payment_method === 'COD')
                @php
                    $displayAmountPaid = $order->amount_paid > 0 ? $order->amount_paid : ($order->payment_status === 'paid' ? $order->total_price : 0);
                    $displayChange = $order->change_amount > 0 ? $order->change_amount : 0;
                @endphp
                @if($displayAmountPaid > 0)
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="150">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold font-heading">Rincian Pembayaran Tunai</h3>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Total Tagihan</p>
                            <p class="text-lg font-black text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Uang Dibayar</p>
                            <p class="text-lg font-black text-slate-900">Rp {{ number_format($displayAmountPaid, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-green-50 p-5 rounded-2xl border border-green-100 md:col-span-2">
                            <p class="text-[10px] font-bold text-green-600 uppercase tracking-wider mb-1">Uang Kembalian</p>
                            <p class="text-2xl font-black text-green-700">Rp {{ number_format($displayChange, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                @endif
                @endif

                <!-- Visual Timeline -->
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-xl font-bold font-heading mb-10">Status Pengerjaan</h3>
                    
                    @php
                        $milestones = [
                            'pending' => 'Pending',
                            'queued' => 'Antrian',
                            'washing' => 'Dicuci',
                            'drying' => 'Dikeringkan',
                            'ironing' => 'Disetrika',
                            'packaging' => 'Dikemas',
                            'ready' => 'Siap Diambil',
                            'delivered' => 'Selesai'
                        ];
                        $statusOrder = array_keys($milestones);
                        $currentIdx = array_search($order->status, $statusOrder);
                    @endphp

                    <div class="relative">
                        <!-- Desktop Timeline -->
                        <div class="hidden md:flex justify-between items-center relative z-10">
                            @foreach($milestones as $key => $label)
                                @php $isPast = array_search($key, $statusOrder) <= $currentIdx; @endphp
                                <div class="flex flex-col items-center text-center w-full relative">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center mb-4 transition-all duration-500 {{ $isPast ? 'bg-primary text-white scale-110 shadow-lg shadow-primary/30' : 'bg-slate-100 text-slate-400' }}">
                                        @if($isPast)
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            <div class="w-3 h-3 bg-slate-300 rounded-full"></div>
                                        @endif
                                    </div>
                                    <p class="text-[10px] font-bold uppercase tracking-tighter {{ $isPast ? 'text-primary' : 'text-slate-400' }}">{{ $label }}</p>
                                    
                                    @if(!$loop->last)
                                        <div class="absolute top-5 left-[calc(50%+20px)] w-[calc(100%-40px)] h-1 {{ $isPast ? 'bg-primary' : 'bg-slate-100' }} -z-10"></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Mobile Timeline (Vertical) -->
                        <div class="md:hidden space-y-8 pl-8 relative">
                            <div class="absolute left-3 top-0 bottom-0 w-1 bg-slate-100"></div>
                            @foreach($milestones as $key => $label)
                                @php $isPast = array_search($key, $statusOrder) <= $currentIdx; @endphp
                                <div class="relative">
                                    <div class="absolute -left-8 top-1 w-6 h-6 rounded-full flex items-center justify-center {{ $isPast ? 'bg-primary text-white' : 'bg-slate-200' }}">
                                        @if($isPast)
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        @endif
                                    </div>
                                    <p class="font-bold {{ $isPast ? 'text-primary' : 'text-slate-400' }}">{{ $label }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Status Logs -->
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                    <h3 class="text-xl font-bold font-heading mb-8">Riwayat Aktivitas</h3>
                    <div class="space-y-6">
                        @foreach($order->statusLogs as $log)
                        <div class="flex items-start space-x-6 border-l-2 border-slate-100 pl-8 relative">
                            <div class="absolute -left-2 top-1.5 w-4 h-4 bg-white border-4 border-primary rounded-full"></div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-primary mb-1">{{ strtoupper($milestones[$log->status] ?? $log->status) }}</p>
                                <p class="text-slate-600 mb-2">{{ $log->note ?? 'Status diperbarui oleh sistem.' }}</p>
                                <p class="text-xs text-slate-400 font-medium">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @elseif(request('resi'))
            <div class="text-center py-20 bg-white rounded-[2rem] shadow-sm">
                <div class="w-20 h-20 bg-red-50 text-red-400 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-2xl font-bold font-heading mb-2">Resi Tidak Ditemukan</h3>
                <p class="text-slate-500">Pastikan nomor resi yang Anda masukkan sudah benar.</p>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection
