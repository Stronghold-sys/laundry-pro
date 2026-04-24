@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <!-- Card 1: Pesanan Hari Ini -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <span class="text-xs font-bold text-slate-400 uppercase">Hari Ini</span>
        </div>
        <h3 class="text-3xl font-black">{{ $stats['orders_today'] }}</h3>
        <p class="text-slate-500 text-sm font-medium">Pesanan Masuk</p>
    </div>

    <!-- Card 2: Dalam Pengerjaan -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="text-xs font-bold text-slate-400 uppercase">Aktif</span>
        </div>
        <h3 class="text-3xl font-black">{{ $stats['active_orders'] }}</h3>
        <p class="text-slate-500 text-sm font-medium">Dalam Pengerjaan</p>
    </div>

    <!-- Card 3: Pendapatan Hari Ini -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="text-xs font-bold text-green-500 uppercase">Hari Ini</span>
        </div>
        <h3 class="text-2xl font-black text-green-600">Rp {{ number_format($stats['revenue_today']) }}</h3>
        <p class="text-slate-500 text-sm font-medium">Pendapatan Harian</p>
    </div>

    <!-- Card 4: Pendapatan Bulan Ini -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <span class="text-xs font-bold text-slate-400 uppercase">Bulan Ini</span>
        </div>
        <h3 class="text-2xl font-black">Rp {{ number_format($stats['revenue_month']) }}</h3>
        <p class="text-slate-500 text-sm font-medium">Pendapatan Bulanan</p>
    </div>

    <!-- Card 5: Total Keseluruhan -->
    <div class="bg-gradient-to-br from-primary to-blue-700 p-6 rounded-3xl shadow-xl shadow-primary/20 text-white">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <span class="text-xs font-bold text-white/60 uppercase">Total</span>
        </div>
        <h3 class="text-2xl font-black">Rp {{ number_format($stats['revenue_total']) }}</h3>
        <p class="text-white/70 text-sm font-medium">Total Pendapatan</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Chart: Pesanan -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
        <h3 class="text-lg font-bold mb-6">Tren Pesanan 7 Hari Terakhir</h3>
        <div class="h-[250px]">
            <canvas id="orderChart"></canvas>
        </div>
    </div>

    <!-- Chart: Pendapatan Harian -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
        <h3 class="text-lg font-bold mb-6">Pelacakan Pendapatan Harian</h3>
        <div class="h-[250px]">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold">Pesanan Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-primary font-bold hover:underline">Lihat Semua</a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                <tr>
                    <th class="pb-4">Resi</th>
                    <th class="pb-4">Pelanggan</th>
                    <th class="pb-4">Total</th>
                    <th class="pb-4 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($recentOrders as $order)
                <tr class="hover:bg-slate-50 transition">
                    <td class="py-4 font-bold text-slate-900">{{ $order->order_code }}</td>
                    <td class="py-4 text-sm">{{ $order->customer_name }}</td>
                    <td class="py-4 font-bold">Rp {{ number_format($order->total_price) }}</td>
                    <td class="py-4 text-right">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->status === 'delivered' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' }}">
                            {{ $order->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Chart 1: Tren Pesanan
    const ctx1 = document.getElementById('orderChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: {!! json_encode($weeklyOrders->pluck('date')) !!},
            datasets: [{
                label: 'Jumlah Pesanan',
                data: {!! json_encode($weeklyOrders->pluck('count')) !!},
                backgroundColor: 'rgba(30, 111, 219, 0.15)',
                borderColor: '#1E6FDB',
                borderWidth: 2,
                borderRadius: 12,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { font: { size: 10 } }, grid: { color: '#f1f5f9' } },
                x: { ticks: { font: { size: 10 } }, grid: { display: false } }
            }
        }
    });

    // Chart 2: Pendapatan Harian
    const ctx2 = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: {!! json_encode($dailyRevenue->pluck('date')) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($dailyRevenue->pluck('total')) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 4,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#10b981',
                pointBorderColor: '#fff',
                pointBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return 'Rp ' + value.toLocaleString(); },
                        font: { size: 10 }
                    },
                    grid: { color: '#f1f5f9' }
                },
                x: { ticks: { font: { size: 10 } }, grid: { display: false } }
            }
        }
    });
</script>
@endsection
