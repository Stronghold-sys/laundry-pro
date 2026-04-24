<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Laundry Pro</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E6FDB',
                    }
                }
            }
        }
    </script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Cropper.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F1F5F9; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; }
        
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
    </style>
</head>
<body class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-[60] w-64 bg-slate-900 text-white flex-shrink-0 -translate-x-full md:translate-x-0 md:static md:flex flex-col transition-transform duration-300">
        <div class="p-6 border-b border-slate-800 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-primary">LAUNDRY PRO</h1>
                <p class="text-xs text-slate-500 uppercase font-bold mt-1 tracking-widest">Admin Panel</p>
            </div>
            <button onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="font-medium">Dashboard</span>
            </a>
            
            <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.orders.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span class="font-medium">Semua Pesanan</span>
            </a>

            <a href="{{ route('admin.banners.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.banners.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h14a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span class="font-medium">Banner Promo</span>
            </a>

            <div class="pt-4 pb-2 px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Master Data</div>
            
            <a href="{{ route('admin.services.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.services.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span class="font-medium">Layanan</span>
            </a>
            
            <a href="{{ route('admin.durations.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.durations.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium">Durasi</span>
            </a>
            
            <a href="{{ route('admin.vouchers.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.vouchers.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span class="font-medium">Voucher</span>
            </a>

            <div class="pt-4 pb-2 px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Laporan & Pengaturan</div>
            
            <a href="{{ route('admin.reports.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.reports.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span class="font-medium">Laporan</span>
            </a>
            
            <a href="{{ route('admin.settings.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="font-medium">Pengaturan</span>
            </a>

            <a href="{{ route('admin.feedbacks.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.feedbacks.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <span class="font-medium">Feedback</span>
            </a>

            <a href="{{ route('admin.wa_logs.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('admin.wa_logs.*') ? 'bg-primary text-white' : 'text-slate-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium">Log WA</span>
            </a>
        </nav>
        
        <div class="p-4 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 p-3 rounded-xl hover:bg-red-500/10 text-red-400 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="font-medium">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <!-- Overlay -->
        <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden md:hidden"></div>
        
        <!-- Topbar -->
        <header class="bg-white border-b h-16 flex items-center justify-between px-4 md:px-8 flex-shrink-0">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="md:hidden p-2 hover:bg-slate-100 rounded-xl transition text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                </button>
                <h2 class="text-lg font-bold truncate">@yield('title')</h2>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium">{{ auth()->user()->name ?? 'Administrator' }}</span>
                <div class="relative group">
                    <a href="{{ route('admin.settings.index') }}" class="block w-10 h-10 rounded-full overflow-hidden border-2 border-slate-200 hover:border-primary transition focus:outline-none focus:ring-2 focus:ring-primary/30">
                        @if(auth()->user()->profile_photo)
                            @php $profileUrl = str_contains(auth()->user()->profile_photo, 'uploads/') ? asset(auth()->user()->profile_photo) : asset('storage/' . auth()->user()->profile_photo); @endphp
                            <img src="{{ $profileUrl }}" class="w-full h-full object-cover" alt="Profile">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-primary/70 to-primary flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                        @endif
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-8">
            @if(session('success'))
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: "{{ session('success') }}",
                        showConfirmButton: true,
                        confirmButtonText: 'Tutup',
                        timer: 3000,
                        timerProgressBar: true
                    });
                </script>
            @endif

            @if(session('error'))
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: "{{ session('error') }}",
                        confirmButtonText: 'Tutup'
                    });
                </script>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-xl shadow-sm animate__animated animate__shakeX">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <h3 class="font-bold text-red-800">Terdapat Kesalahan:</h3>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $globalSettings = \App\Models\Setting::pluck('value', 'key');
                $tzAdmin = 'Asia/Jakarta';
                $adminOpenStr = $globalSettings['store_open_time'] ?? '08:00';
                $adminCloseStr = $globalSettings['store_close_time'] ?? '20:00';
                $adminIsClosed = ($globalSettings['is_store_closed'] ?? '0') == '1';
                
                $adminNow = \Carbon\Carbon::now($tzAdmin);
                
                $storeIsCurrentlyClosed = false;
                $closedMessage = '';
                
                $nowTimeStr = $adminNow->format('H:i');
                $isOpenTime = false;
                
                if ($adminOpenStr < $adminCloseStr) {
                    $isOpenTime = ($nowTimeStr >= $adminOpenStr && $nowTimeStr <= $adminCloseStr);
                } elseif ($adminOpenStr > $adminCloseStr) {
                    $isOpenTime = ($nowTimeStr >= $adminOpenStr || $nowTimeStr <= $adminCloseStr);
                } else {
                    $isOpenTime = true;
                }
                
                if ($adminIsClosed) {
                    $storeIsCurrentlyClosed = true;
                    $closedMessage = 'Toko sedang diliburkan (Mode Libur Aktif).';
                } elseif (!$isOpenTime) {
                    $storeIsCurrentlyClosed = true;
                    $closedMessage = 'Toko telah melebihi jam operasional (' . $adminCloseStr . ' WIB).';
                }
            @endphp

            @if($storeIsCurrentlyClosed)
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm animate__animated animate__fadeInDown">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-500 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-red-800">Peringatan: Toko Sedang Tutup</h3>
                        <p class="text-sm text-red-600">{{ $closedMessage }} Pelanggan tidak dapat membuat pesanan baru.</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 shrink-0">
                    @if($adminIsClosed)
                        <form action="{{ route('admin.settings.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="is_store_closed" value="0">
                            <button type="submit" class="px-4 py-2 bg-white text-red-600 border border-red-200 hover:bg-red-50 rounded-lg text-sm font-bold shadow-sm transition">
                                Batalkan Libur
                            </button>
                        </form>
                    @else
                        <!-- Lembur Modal Trigger -->
                        <button onclick="document.getElementById('lemburModal').classList.remove('hidden')" class="px-4 py-2 bg-red-600 text-white hover:bg-red-700 rounded-lg text-sm font-bold shadow-sm transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Perpanjang Waktu (Lembur)
                        </button>
                    @endif
                </div>
            </div>

            @if(!$adminIsClosed)
            <!-- Modal Lembur -->
            <div id="lemburModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl p-6">
                    <h3 class="text-xl font-bold font-heading mb-2 text-slate-900">Perpanjang Waktu Operasional</h3>
                    <p class="text-sm text-slate-500 mb-6">Pilih jam tutup yang baru untuk mengizinkan pesanan masuk kembali hari ini.</p>
                    
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Jam Tutup Baru (WIB)</label>
                            <input type="time" name="store_close_time" class="w-full p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" value="{{ $adminNow->copy()->addHours(2)->format('H:i') }}" required>
                        </div>
                        
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="document.getElementById('lemburModal').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl font-bold transition shadow-lg shadow-primary/20">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function confirmDelete(id, message = 'Data yang dihapus tidak dapat dikembalikan!') {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1E6FDB',
                cancelButtonColor: '#f1f5f9',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
