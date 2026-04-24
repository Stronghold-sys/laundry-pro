@extends('layouts.public')

@section('content')
<section class="py-16 bg-slate-50 min-h-screen flex items-center">
    <div class="container mx-auto px-4">
        <div class="max-w-xl mx-auto">
            <div class="bg-white rounded-[3rem] shadow-xl overflow-hidden border border-slate-100 animate__animated animate__zoomIn">
                <div class="bg-primary p-12 text-center text-white relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6 backdrop-blur-md">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h1 class="text-3xl font-black font-heading mb-2">Pesanan Berhasil!</h1>
                    <p class="opacity-80">Nomor Resi: <span class="font-bold tracking-widest">{{ $order->order_code }}</span></p>
                </div>

                <div class="p-10 space-y-8">
                    <!-- Customer & Order Info -->
                    <div class="grid grid-cols-2 gap-6 text-sm">
                        <div class="space-y-1">
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Nama Pelanggan</p>
                            <p class="font-bold text-slate-900">{{ $order->customer_name }}</p>
                        </div>
                        <div class="space-y-1 text-right">
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">No. HP / WA</p>
                            <p class="font-bold text-slate-900">{{ $order->customer_phone }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Layanan</p>
                            <p class="font-bold text-slate-900">{{ $order->service->name }}</p>
                        </div>
                        <div class="space-y-1 text-right">
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Durasi</p>
                            <p class="font-bold text-slate-900">{{ $order->duration_option }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Berat</p>
                            <p class="font-bold text-slate-900">{{ $order->weight_kg }} kg</p>
                        </div>
                        <div class="space-y-1 text-right">
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Metode Bayar</p>
                            <p class="font-bold text-primary">{{ $order->payment_method === 'COD' ? 'Tunai (COD)' : 'QRIS' }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Tipe Order</p>
                            <p class="font-bold text-slate-900">{{ $order->order_type === 'pickup_delivery' ? 'Antar Jemput' : 'Drop-off' }}</p>
                        </div>
                        @if($order->pickup_time)
                        <div class="space-y-1 text-right">
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Jadwal Jemput</p>
                            <p class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($order->pickup_time)->format('d M Y, H:i') }}</p>
                        </div>
                        @endif
                    </div>

                    @if($order->customer_address)
                    <div class="text-sm">
                        <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider mb-1">Alamat</p>
                        <p class="font-medium text-slate-700">{{ $order->customer_address }}</p>
                    </div>
                    @endif

                    @if($order->notes)
                    <div class="text-sm">
                        <p class="text-slate-400 font-bold uppercase text-[10px] tracking-wider mb-1">Catatan</p>
                        <p class="font-medium text-slate-700">{{ $order->notes }}</p>
                    </div>
                    @endif

                    <!-- Detailed Cost Breakdown -->
                    <div class="border-t border-dashed pt-6 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Subtotal Layanan ({{ $order->weight_kg }}kg × Rp {{ number_format($order->service->price_per_kg ?? 0) }}/kg)</span>
                            <span class="font-bold">Rp {{ number_format($order->subtotal) }}</span>
                        </div>
                        @if($order->delivery_fee > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Biaya Antar-Jemput</span>
                            <span class="font-bold">Rp {{ number_format($order->delivery_fee) }}</span>
                        </div>
                        @endif
                        @if($order->discount_amount > 0)
                        <div class="flex justify-between text-sm text-green-600">
                            <span>Diskon Voucher ({{ $order->voucher_code }})</span>
                            <span class="font-bold">- Rp {{ number_format($order->discount_amount) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-xl font-black text-primary pt-2">
                            <span>Total Bayar</span>
                            <span>Rp {{ number_format($order->total_price) }}</span>
                        </div>
                    </div>

                    @if($order->payment_method !== 'COD' && $order->payment_status === 'waiting_verification')
                    <div class="bg-amber-50 rounded-3xl p-8 border border-amber-100 text-center space-y-4">
                        <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="font-bold text-amber-800 text-lg">Pembayaran Menunggu Verifikasi</h4>
                        <p class="text-sm text-amber-600 leading-relaxed">
                            Terima kasih! Bukti pembayaran Anda telah kami terima. Admin akan segera memverifikasi pembayaran Anda agar pesanan masuk ke antrean pengerjaan.
                        </p>
                    </div>
                    @endif

                    <div class="pt-4">
                        <a href="{{ route('tracking', ['resi' => $order->order_code]) }}" class="w-full bg-primary text-white text-center py-4 rounded-2xl font-bold hover:bg-primary/90 transition shadow-lg shadow-primary/20 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Lacak Status
                        </a>
                    </div>
                </div>
            </div>
            
            <p class="text-center mt-10 text-slate-400 text-sm">
                Hubungi kami via <a href="https://wa.me/{{ $settings['business_whatsapp'] ?? '6285383876822' }}" class="text-primary font-bold hover:underline">WhatsApp</a> jika ada kendala.
            </p>
        </div>
    </div>
</section>
@endsection
