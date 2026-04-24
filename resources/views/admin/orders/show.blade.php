@extends('layouts.admin')

@section('title', 'Detail Pesanan: ' . $order->order_code)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h3 class="text-xl font-bold font-heading mb-1">Informasi Pelanggan</h3>
                    <p class="text-slate-500 text-sm">Detail data diri dan alamat penjemputan.</p>
                </div>
                <span class="px-4 py-2 bg-primary/10 text-primary rounded-xl font-bold text-sm uppercase tracking-widest">
                    {{ $order->status }}
                </span>
            </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Nama</p>
                        <p class="font-bold text-slate-900">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">WhatsApp</p>
                        <p class="font-bold text-slate-900">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Tipe Order</p>
                        <p class="font-bold {{ $order->order_type === 'pickup_delivery' ? 'text-primary' : 'text-slate-900' }}">
                            {{ $order->order_type === 'pickup_delivery' ? 'Antar Jemput' : 'Drop-off' }}
                        </p>
                    </div>
                    @if($order->pickup_time)
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Jadwal Penjemputan</p>
                        <p class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($order->pickup_time)->format('d M Y, H:i') }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Tanggal Pesanan</p>
                        <p class="font-bold text-slate-900">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">No. Resi</p>
                        <p class="font-bold text-primary tracking-wider">{{ $order->order_code }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Alamat</p>
                        <p class="text-slate-600">{{ $order->customer_address ?? 'Datang langsung ke toko' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-1">Catatan Pesanan</p>
                        <p class="text-slate-600">{{ $order->notes ?? '-' }}</p>
                    </div>
                </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-bold font-heading mb-8">Detail Transaksi</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-slate-100">
                        <tr>
                            <th class="text-left pb-4 font-bold text-slate-400 text-xs uppercase">Item Layanan</th>
                            <th class="text-center pb-4 font-bold text-slate-400 text-xs uppercase">Berat</th>
                            <th class="text-center pb-4 font-bold text-slate-400 text-xs uppercase">Harga/kg</th>
                            <th class="text-center pb-4 font-bold text-slate-400 text-xs uppercase">Durasi</th>
                            <th class="text-right pb-4 font-bold text-slate-400 text-xs uppercase">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr>
                            <td class="py-6">
                                <div class="font-bold text-slate-900">{{ $order->service->name }}</div>
                                <div class="text-xs text-slate-500">Kategori: {{ $order->service->category ?? 'Umum' }}</div>
                            </td>
                            <td class="py-6 text-center font-bold">{{ $order->weight_kg }} kg</td>
                            <td class="py-6 text-center font-medium text-slate-600">Rp {{ number_format($order->service->price_per_kg ?? 0) }}</td>
                            <td class="py-6 text-center">
                                <span class="px-3 py-1 bg-primary/10 text-primary rounded-lg text-xs font-bold">{{ $order->duration_option }}</span>
                            </td>
                            <td class="py-6 text-right font-bold">Rp {{ number_format($order->subtotal) }}</td>
                        </tr>
                    </tbody>
                    <tfoot class="border-t-2 border-slate-100">
                        <tr>
                            <td colspan="4" class="py-4 text-right text-slate-500 font-medium">Subtotal Layanan</td>
                            <td class="py-4 text-right font-bold text-slate-900">Rp {{ number_format($order->subtotal) }}</td>
                        </tr>
                        @if($order->delivery_fee > 0)
                        <tr>
                            <td colspan="4" class="py-4 text-right text-slate-500 font-medium">Biaya Antar-Jemput</td>
                            <td class="py-4 text-right font-bold text-slate-900">Rp {{ number_format($order->delivery_fee) }}</td>
                        </tr>
                        @endif
                        @if($order->discount_amount > 0)
                        <tr>
                            <td colspan="4" class="py-4 text-right text-slate-500 font-medium">Diskon ({{ $order->voucher_code }})</td>
                            <td class="py-4 text-right text-green-600 font-bold">- Rp {{ number_format($order->discount_amount) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="4" class="py-4 text-right text-lg font-bold pt-6">Total Akhir</td>
                            <td class="py-4 text-right text-3xl font-black text-primary pt-6">Rp {{ number_format($order->total_price) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Calculation summary -->
            <div class="mt-6 p-4 bg-slate-50 rounded-2xl">
                <p class="text-xs text-slate-500">
                    <span class="font-bold text-slate-600">Rumus Perhitungan:</span>
                    Rp {{ number_format($order->service->price_per_kg ?? 0) }}/kg
                    × {{ $order->weight_kg }} kg
                    @php
                        $multiplier = $order->weight_kg > 0 && ($order->service->price_per_kg ?? 0) > 0 
                            ? round($order->subtotal / ($order->weight_kg * $order->service->price_per_kg), 1) 
                            : 1;
                    @endphp
                    × {{ $multiplier }}x ({{ $order->duration_option }})
                    = Rp {{ number_format($order->subtotal) }}
                    @if($order->delivery_fee > 0) + Rp {{ number_format($order->delivery_fee) }} (Antar-Jemput) @endif
                    @if($order->discount_amount > 0) - Rp {{ number_format($order->discount_amount) }} (Diskon) @endif
                    = <strong class="text-primary">Rp {{ number_format($order->total_price) }}</strong>
                </p>
            </div>
        </div>
    </div>

    <!-- Actions Sidebar -->
    <div class="space-y-8">
        <!-- Status Update -->
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <h3 class="text-lg font-bold font-heading mb-6">Update Status</h3>
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Status Laundry</label>
                    <select name="status" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="queued" {{ $order->status == 'queued' ? 'selected' : '' }}>Antrian</option>
                        <option value="washing" {{ $order->status == 'washing' ? 'selected' : '' }}>Dicuci</option>
                        <option value="drying" {{ $order->status == 'drying' ? 'selected' : '' }}>Dikeringkan</option>
                        <option value="ironing" {{ $order->status == 'ironing' ? 'selected' : '' }}>Disetrika</option>
                        <option value="packaging" {{ $order->status == 'packaging' ? 'selected' : '' }}>Dikemas</option>
                        <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Siap Diambil</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Catatan Tambahan (Kirim ke WA)</label>
                    <textarea name="note" rows="2" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="Contoh: Baju sudah wangi parfum lavender..."></textarea>
                </div>
                <button type="submit" class="w-full bg-slate-900 text-white py-3 rounded-xl font-bold hover:bg-primary transition">Update & Kirim WA</button>
            </form>
        </div>

        <!-- Payment Actions -->
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <h3 class="text-lg font-bold font-heading mb-6">Pembayaran</h3>
            <div class="space-y-4">
                <!-- Payment Method -->
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-slate-500">Metode Bayar</span>
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->payment_method === 'QRIS' ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-600' }}">
                        {{ $order->payment_method === 'COD' ? 'Tunai (COD)' : 'QRIS' }}
                    </span>
                </div>

                <!-- Payment Status -->
                <div class="flex justify-between items-center mb-4">
                    <span class="text-sm font-medium text-slate-500">Status Bayar</span>
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-600' : ($order->payment_status === 'waiting_verification' ? 'bg-amber-100 text-amber-600' : 'bg-red-100 text-red-600') }}">
                        @if($order->payment_status === 'paid')
                            SUDAH LUNAS
                        @elseif($order->payment_status === 'waiting_verification')
                            MENUNGGU VERIFIKASI
                        @else
                            BELUM BAYAR
                        @endif
                    </span>
                </div>

                <!-- Total Amount -->
                <div class="flex justify-between items-center py-3 border-y border-dashed border-slate-100">
                    <span class="text-sm font-medium text-slate-500">Total Dibayar</span>
                    <span class="text-lg font-black text-primary">Rp {{ number_format($order->total_price) }}</span>
                </div>
                
                @if($order->payment_status !== 'paid')
                    @if($order->payment_method === 'COD')
                        <button type="button" onclick="document.getElementById('kasirModal').classList.remove('hidden')" class="w-full bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Buka Mini Kasir (Bayar Tunai)
                        </button>
                    @else
                        <form action="{{ route('admin.orders.confirmPayment', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition">Verifikasi & Masuk Antrian</button>
                        </form>
                    @endif
                @endif

                @if($order->payment_proof)
                <div class="pt-4 border-t border-slate-50">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-4">Bukti Pembayaran</p>
                    <div class="relative group">
                        @php $proofUrl = str_contains($order->payment_proof, 'uploads/') ? asset($order->payment_proof) : asset('storage/' . $order->payment_proof); @endphp
                        <button type="button" onclick="document.getElementById('proofModal').classList.remove('hidden')" class="w-full block rounded-2xl overflow-hidden border-2 border-slate-100 hover:border-primary/30 transition-all shadow-sm hover:shadow-lg focus:outline-none">
                            <img src="{{ $proofUrl }}" class="w-full h-48 object-cover" alt="Bukti Pembayaran" onerror="this.parentElement.innerHTML='<div class=\'p-6 text-center text-slate-400\'><svg class=\'w-10 h-10 mx-auto mb-2 opacity-30\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h14a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg><p class=\'text-xs\'>Gambar tidak tersedia</p></div>'">
                            <div class="absolute inset-0 bg-primary/10 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center">
                                <div class="bg-white/90 backdrop-blur-sm px-4 py-2 rounded-xl shadow-lg flex items-center gap-2">
                                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    <span class="text-xs font-bold text-primary">Zoom Bukti</span>
                                </div>
                            </div>
                        </button>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-2 text-center">Klik gambar untuk memperbesar</p>
                </div>
                @else
                <div class="pt-4 border-t border-slate-50">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-4">Bukti Pembayaran</p>
                    <div class="p-6 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 text-center">
                        <svg class="w-8 h-8 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h14a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-xs text-slate-400">Belum ada bukti pembayaran</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Print Actions -->
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <h3 class="text-lg font-bold font-heading mb-4">Dokumen</h3>
            <a href="{{ route('receipt.download', $order->order_code) }}" target="_blank" class="flex items-center justify-center space-x-2 w-full bg-slate-100 text-slate-900 py-3 rounded-xl font-bold hover:bg-slate-200 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 012 2v1H7v-1a2 2 0 012-2zM9 9h6v4H9V9z"/></svg>
                <span>Cetak Struk PDF</span>
            </a>
        </div>
    </div>
</div>

<!-- Image Zoom Modal -->
@if($order->payment_proof)
<div id="proofModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div class="relative max-w-4xl w-full max-h-[90vh] flex flex-col items-center justify-center" onclick="event.stopPropagation()">
        @php $proofUrl = str_contains($order->payment_proof, 'uploads/') ? asset($order->payment_proof) : asset('storage/' . $order->payment_proof); @endphp
        <button type="button" onclick="document.getElementById('proofModal').classList.add('hidden')" class="absolute -top-12 right-0 text-white hover:text-red-400 transition bg-slate-800/50 rounded-full p-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <img src="{{ $proofUrl }}" class="max-w-full max-h-[85vh] rounded-2xl shadow-2xl object-contain bg-white" alt="Zoom Bukti">
    </div>
</div>
@endif

<!-- Mini Kasir Modal -->
@if($order->payment_status !== 'paid' && $order->payment_method === 'COD')
<div id="kasirModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-md shadow-2xl overflow-hidden animate__animated animate__zoomIn animate__faster">
        <div class="bg-slate-900 p-6 text-white text-center relative">
            <h3 class="text-2xl font-black font-heading mb-1 flex items-center justify-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Mini Kasir
            </h3>
            <p class="text-slate-400 text-sm">Penerimaan Pembayaran Tunai</p>
            <button type="button" onclick="document.getElementById('kasirModal').classList.add('hidden')" class="absolute top-6 right-6 text-slate-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <form action="{{ route('admin.orders.confirmPayment', $order->id) }}" method="POST" class="p-8">
            @csrf
            
            <div class="mb-6 bg-slate-50 p-4 rounded-2xl border border-slate-100 text-center">
                <p class="text-sm font-bold text-slate-500 uppercase mb-1">Total Tagihan</p>
                <p class="text-3xl font-black text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                <input type="hidden" id="tagihan_amount" value="{{ $order->total_price }}">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Uang Dibayar (Rp)</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">Rp</span>
                    <input type="number" name="amount_paid" id="amount_paid_input" class="w-full pl-12 p-4 rounded-xl border-2 border-slate-200 outline-none focus:border-primary transition font-bold text-xl" placeholder="0" required min="{{ $order->total_price }}" oninput="calculateChange()">
                </div>
                <!-- Quick Amount Buttons -->
                <div class="flex flex-wrap gap-2 mt-3 justify-center">
                    @php
                        $total = $order->total_price;
                        $suggestions = [];
                        if ($total <= 20000) $suggestions = [20000, 50000, 100000];
                        elseif ($total <= 50000) $suggestions = [50000, 100000, 150000];
                        elseif ($total <= 100000) $suggestions = [100000, 150000, 200000];
                        else $suggestions = [ceil($total / 50000) * 50000, ceil($total / 100000) * 100000];
                    @endphp
                    <button type="button" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg text-xs font-bold text-slate-600 transition" onclick="setKasirAmount({{ $total }})">Uang Pas</button>
                    @foreach($suggestions as $sug)
                    <button type="button" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg text-xs font-bold text-slate-600 transition" onclick="setKasirAmount({{ $sug }})">{{ number_format($sug, 0, ',', '.') }}</button>
                    @endforeach
                </div>
            </div>
            
            <div class="mb-8 bg-green-50 p-4 rounded-2xl border border-green-100 text-center">
                <p class="text-sm font-bold text-green-600 uppercase mb-1">Kembalian</p>
                <p class="text-3xl font-black text-green-700" id="change_amount_display">Rp 0</p>
                <input type="hidden" name="change_amount" id="change_amount_input" value="0">
            </div>
            
            <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-primary/30 text-lg flex items-center justify-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Terima Pembayaran
            </button>
        </form>
    </div>
</div>

<script>
    function setKasirAmount(amount) {
        document.getElementById('amount_paid_input').value = amount;
        calculateChange();
    }
    
    function calculateChange() {
        const tagihan = parseInt(document.getElementById('tagihan_amount').value) || 0;
        const dibayar = parseInt(document.getElementById('amount_paid_input').value) || 0;
        
        let kembalian = dibayar - tagihan;
        if (kembalian < 0) kembalian = 0;
        
        document.getElementById('change_amount_input').value = kembalian;
        document.getElementById('change_amount_display').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(kembalian);
    }
</script>
@endif
@endsection
