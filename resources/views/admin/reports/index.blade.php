@extends('layouts.admin')

@section('title', 'Laporan Pendapatan')

@section('content')
<div class="space-y-8 animate__animated animate__fadeIn">
    <!-- Header & Summary Cards -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h3 class="text-2xl font-black text-slate-900 italic">Analisis Keuangan</h3>
            <p class="text-slate-500 text-sm">Periode: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.reports.pdf', request()->all()) }}" class="flex items-center gap-2 bg-red-50 text-red-600 px-6 py-3 rounded-2xl font-bold hover:bg-red-100 transition shadow-sm border border-red-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9h1m4 0h1m-5 4h5m-5 4h5"/></svg>
                Export PDF
            </a>
            <a href="{{ route('admin.reports.excel', request()->all()) }}" class="flex items-center gap-2 bg-green-50 text-green-600 px-6 py-3 rounded-2xl font-bold hover:bg-green-100 transition shadow-sm border border-green-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Excel
            </a>
            <button onclick="confirmReset()" class="flex items-center gap-2 bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold hover:bg-slate-800 transition shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Reset Data
            </button>
            <form id="reset-form" action="{{ route('admin.reports.reset') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 block">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}" class="w-full p-3 rounded-xl border border-slate-200 focus:border-primary outline-none transition font-bold">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 block">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}" class="w-full p-3 rounded-xl border border-slate-200 focus:border-primary outline-none transition font-bold">
            </div>
            <button type="submit" class="bg-primary text-white p-3 rounded-xl font-bold hover:bg-primary/90 transition shadow-lg shadow-primary/20">
                Filter Data
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Revenue Chart -->
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h4 class="text-lg font-bold mb-8">Tren Pendapatan Harian</h4>
            <div class="h-[300px]">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="space-y-6">
            <div class="bg-gradient-to-br from-primary to-blue-700 p-8 rounded-[2.5rem] text-white shadow-xl shadow-primary/20">
                <p class="text-primary-100 text-xs font-bold uppercase tracking-widest mb-2">Total Pendapatan</p>
                <h2 class="text-4xl font-black italic">Rp {{ number_format($totalRevenue) }}</h2>
                <div class="mt-8 flex items-center gap-3 bg-white/10 p-4 rounded-2xl">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold">{{ $totalOrders }} Pesanan Selesai</p>
                        <p class="text-[10px] opacity-70 italic text-white/80">Periode Terpilih</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-6">Informasi Tambahan</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-50">
                        <span class="text-slate-500 text-sm">Rata-rata / Pesanan</span>
                        <span class="font-bold">Rp {{ number_format($totalOrders > 0 ? $totalRevenue / $totalOrders : 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 text-sm">Target Bulanan</span>
                        <span class="text-green-500 font-bold">Tercapai</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center">
            <h4 class="text-lg font-bold">Rincian Transaksi Terverifikasi</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs font-bold text-slate-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-5">No. Resi</th>
                        <th class="px-8 py-5">Tanggal</th>
                        <th class="px-8 py-5">Pelanggan</th>
                        <th class="px-8 py-5">Layanan</th>
                        <th class="px-8 py-5">Pembayaran</th>
                        <th class="px-8 py-5 text-right">Total Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($orders as $order)
                    <tr class="hover:bg-slate-50 transition group">
                        <td class="px-8 py-5 font-mono text-xs font-bold text-primary">{{ $order->order_code }}</td>
                        <td class="px-8 py-5 text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-8 py-5">
                            <p class="font-bold text-slate-900">{{ $order->customer_name }}</p>
                            <p class="text-[10px] text-slate-400">{{ $order->customer_phone }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-xs font-medium">{{ $order->service->name }}</span>
                            <span class="block text-[10px] text-slate-400">{{ $order->duration_option }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-green-100 text-green-600">LUNAS</span>
                            <span class="block text-[10px] text-slate-400 mt-1">{{ $order->payment_method }}</span>
                        </td>
                        <td class="px-8 py-5 text-right font-bold text-slate-900">Rp {{ number_format($order->total_price) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center text-slate-400 italic">Tidak ada data transaksi untuk periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmReset() {
        Swal.fire({
            title: 'RESET SEMUA DATA?',
            text: "Seluruh data transaksi dan total pendapatan akan dihapus permanen dan kembali ke nol!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1E6FDB',
            cancelButtonColor: '#f1f5f9',
            confirmButtonText: 'Ya, Reset Semuanya!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('reset-form').submit();
            }
        });
    }

    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueData->pluck('date')) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($revenueData->pluck('total')) !!},
                borderColor: '#1E6FDB',
                backgroundColor: 'rgba(30, 111, 219, 0.1)',
                borderWidth: 4,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#1E6FDB',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        },
                        font: { size: 10 }
                    },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    ticks: { font: { size: 10 } },
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endsection
