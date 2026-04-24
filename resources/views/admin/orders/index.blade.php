@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')

@section('content')
<div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <!-- Filter & Search -->
    <div class="p-8 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 flex-1">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Resi, Nama, atau No. HP..." class="w-full pl-4 pr-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <select name="order_type" class="px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <option value="">Semua Tipe</option>
                <option value="pickup_delivery" {{ request('order_type') == 'pickup_delivery' ? 'selected' : '' }}>Antar Jemput</option>
                <option value="drop_off" {{ request('order_type') == 'drop_off' ? 'selected' : '' }}>Drop-off</option>
            </select>
            <select name="status" class="px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="queued" {{ request('status') == 'queued' ? 'selected' : '' }}>Antrian</option>
                <option value="washing" {{ request('status') == 'washing' ? 'selected' : '' }}>Dicuci</option>
                <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>Siap Diambil</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="bg-primary text-white px-8 py-3 rounded-xl font-bold hover:bg-primary/90 transition">Filter</button>
            
            <div class="flex gap-2">
                <button type="button" onclick="openBulkWaModal()" id="bulk_wa_btn" class="hidden bg-green-600 text-white px-4 py-3 rounded-xl font-bold hover:bg-green-700 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Massal WA
                </button>
                <button type="button" onclick="openBulkEstimationModal()" id="bulk_est_btn" class="hidden bg-amber-500 text-white px-4 py-3 rounded-xl font-bold hover:bg-amber-600 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Edit Estimasi
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5">
                        <input type="checkbox" id="check_all" class="rounded text-primary focus:ring-primary">
                    </th>
                    <th class="px-8 py-5">No. Resi</th>
                    <th class="px-8 py-5">Pelanggan</th>
                    <th class="px-8 py-5">Layanan</th>
                    <th class="px-8 py-5">Tipe</th>
                    <th class="px-8 py-5">Total</th>
                    <th class="px-8 py-5">Pembayaran</th>
                    <th class="px-8 py-5">Status Laundry</th>
                    <th class="px-8 py-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($orders as $order)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-8 py-5">
                        <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" class="order-checkbox rounded text-primary focus:ring-primary" data-type="{{ $order->order_type }}" data-phone="{{ $order->customer_phone }}" data-name="{{ $order->customer_name }}">
                    </td>
                    <td class="px-8 py-5 font-bold text-slate-900">{{ $order->order_code }}</td>
                    <td class="px-8 py-5">
                        <div class="font-medium">{{ $order->customer_name }}</div>
                        <div class="text-xs text-slate-400">{{ $order->customer_phone }}</div>
                    </td>
                    <td class="px-8 py-5 text-sm">{{ $order->service->name }} ({{ $order->duration_option }})</td>
                    <td class="px-8 py-5">
                        <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase {{ $order->order_type === 'pickup_delivery' ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-500' }}">
                            {{ $order->order_type === 'pickup_delivery' ? 'Antar Jemput' : 'Drop-off' }}
                        </span>
                    </td>
                    <td class="px-8 py-5 font-bold">Rp {{ number_format($order->total_price) }}</td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-600' : ($order->payment_status === 'waiting_verification' ? 'bg-amber-100 text-amber-600' : 'bg-red-100 text-red-600') }}">
                            @if($order->payment_status === 'paid')
                                LUNAS
                            @elseif($order->payment_status === 'waiting_verification')
                                VERIFIKASI
                            @else
                                BELUM BAYAR
                            @endif
                        </span>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-2">
                            <select onchange="updateOrderStatus({{ $order->id }}, this.value)" class="text-[10px] font-bold uppercase py-1 px-3 rounded-full border-none bg-slate-100 text-slate-600 focus:ring-2 focus:ring-primary/20 transition cursor-pointer">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="queued" {{ $order->status == 'queued' ? 'selected' : '' }}>Antrian</option>
                                <option value="washing" {{ $order->status == 'washing' ? 'selected' : '' }}>Dicuci</option>
                                <option value="drying" {{ $order->status == 'drying' ? 'selected' : '' }}>Dijemur</option>
                                <option value="ironing" {{ $order->status == 'ironing' ? 'selected' : '' }}>Disetrika</option>
                                <option value="packaging" {{ $order->status == 'packaging' ? 'selected' : '' }}>Dikemas</option>
                                <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Siap</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Selesai</option>
                            </select>

                            @php
                                $nextStatus = [
                                    'pending' => ['status' => 'queued', 'label' => 'Antrian', 'color' => 'bg-primary'],
                                    'queued' => ['status' => 'washing', 'label' => 'Cuci', 'color' => 'bg-blue-500'],
                                    'washing' => ['status' => 'drying', 'label' => 'Jemur', 'color' => 'bg-amber-500'],
                                    'drying' => ['status' => 'ironing', 'label' => 'Setrika', 'color' => 'bg-indigo-500'],
                                    'ironing' => ['status' => 'packaging', 'label' => 'Kemas', 'color' => 'bg-purple-500'],
                                    'packaging' => ['status' => 'ready', 'label' => 'Siap', 'color' => 'bg-green-500'],
                                    'ready' => ['status' => 'delivered', 'label' => 'Selesai', 'color' => 'bg-slate-900'],
                                ];
                                $next = $nextStatus[$order->status] ?? null;
                            @endphp

                            @if($next)
                                <button onclick="updateOrderStatus({{ $order->id }}, '{{ $next['status'] }}')" class="p-2 {{ $next['color'] }} text-white rounded-lg hover:scale-110 transition-all shadow-lg shadow-{{ str_replace('bg-', '', $next['color']) }}/20 group relative" title="Klik untuk ubah ke: {{ $next['label'] }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                                    <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1 bg-slate-900 text-white text-[8px] rounded opacity-0 group-hover:opacity-100 transition-all pointer-events-none whitespace-nowrap">Ke {{ $next['label'] }}</span>
                                </button>
                            @endif
                        </div>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-primary font-bold text-sm hover:underline">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-8 border-t border-slate-50">
        {{ $orders->links() }}
    </div>
</div>

<!-- Bulk WA Modal -->
<div id="bulkWaModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-lg shadow-2xl overflow-hidden animate__animated animate__zoomIn animate__faster">
        <div class="bg-green-600 p-6 text-white flex justify-between items-center">
            <h3 class="text-xl font-bold font-heading">Kirim Pesan Massal WA</h3>
            <button onclick="closeBulkWaModal()" class="text-white/80 hover:text-white"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <div class="p-8">
            <p class="text-sm text-slate-500 mb-6">Pesan akan dikirim ke <span id="selected_count_wa" class="font-bold text-slate-900">0</span> pelanggan yang dipilih.</p>
            
            <div class="mb-6">
                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Template Pesan</label>
                <textarea id="bulk_wa_message" rows="6" class="w-full p-4 rounded-xl border border-slate-200 outline-none focus:border-green-500 transition text-sm">Halo kak {nama}, kami dari Laundry Pro ingin menginfokan bahwa kurir kami akan segera menjemput pakaian Anda di alamat tujuan dengan estimasi waktu {estimasi}. Mohon kesediaannya untuk menyiapkan pakaian yang akan dilaundry. Terima kasih!</textarea>
                <p id="est_placeholder_info" class="text-[10px] text-slate-400 mt-2 italic">Gunakan {nama}, {resi}, atau {estimasi} untuk personalisasi otomatis.</p>
            </div>
            
            <button onclick="sendBulkWa()" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-green-200">Kirim Pesan Sekarang</button>
        </div>
    </div>
</div>

<!-- Bulk Estimation Modal -->
<div id="bulkEstModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-md shadow-2xl overflow-hidden animate__animated animate__zoomIn animate__faster">
        <div class="bg-amber-500 p-6 text-white flex justify-between items-center">
            <h3 class="text-xl font-bold font-heading">Edit Estimasi Penjemputan</h3>
            <button onclick="closeBulkEstModal()" class="text-white/80 hover:text-white"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <div class="p-8 text-center">
            <div class="w-16 h-16 bg-amber-100 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-sm text-slate-500 mb-6">Ubah estimasi penjemputan global untuk semua notifikasi.</p>
            
            <div class="mb-8">
                <input type="text" id="bulk_estimation_input" value="{{ \App\Models\Setting::get('pickup_estimation_time', '30 - 60 Menit') }}" class="w-full p-4 rounded-xl border-2 border-slate-200 outline-none focus:border-amber-500 transition text-center font-bold text-xl">
            </div>
            
            <button onclick="updateBulkEstimation()" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-amber-200">Simpan Estimasi Baru</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const checkAll = document.getElementById('check_all');
    const orderCheckboxes = document.querySelectorAll('.order-checkbox');
    const bulkWaBtn = document.getElementById('bulk_wa_btn');
    const bulkEstBtn = document.getElementById('bulk_est_btn');

    checkAll.addEventListener('change', function() {
        orderCheckboxes.forEach(cb => cb.checked = this.checked);
        toggleBulkButtons();
    });

    orderCheckboxes.forEach(cb => {
        cb.addEventListener('change', toggleBulkButtons);
    });

    function toggleBulkButtons() {
        const checkedCheckboxes = document.querySelectorAll('.order-checkbox:checked');
        const checkedCount = checkedCheckboxes.length;
        
        let hasPickup = false;
        checkedCheckboxes.forEach(cb => {
            if (cb.getAttribute('data-type') === 'pickup_delivery') hasPickup = true;
        });

        if (checkedCount > 0) {
            bulkWaBtn.classList.remove('hidden');
            if (hasPickup) {
                bulkEstBtn.classList.remove('hidden');
            } else {
                bulkEstBtn.classList.add('hidden');
            }
        } else {
            bulkWaBtn.classList.add('hidden');
            bulkEstBtn.classList.add('hidden');
        }
    }

    function openBulkWaModal() {
        const selectedCheckboxes = document.querySelectorAll('.order-checkbox:checked');
        const checkedCount = selectedCheckboxes.length;
        
        let types = new Set();
        selectedCheckboxes.forEach(cb => types.add(cb.getAttribute('data-type')));
        
        const messageArea = document.getElementById('bulk_wa_message');
        const estInfo = document.getElementById('est_placeholder_info');
        
        if (types.size === 1) {
            const type = types.values().next().value;
            if (type === 'pickup_delivery') {
                messageArea.value = "Halo kak {nama}, kami dari Laundry Pro ingin menginfokan bahwa kurir kami akan segera menjemput pakaian Anda di alamat tujuan dengan estimasi waktu {estimasi}. Mohon kesediaannya untuk menyiapkan pakaian yang akan dilaundry. Terima kasih!";
                estInfo.classList.remove('hidden');
            } else {
                const closeTime = "{{ \App\Models\Setting::get('store_close_time', '20:00') }}";
                messageArea.value = "Halo kak {nama}, pakaiannya sudah siap untuk dilaundry? 😊 Kami tunggu di toko ya kak sebelum jam tutup operasional kami pada pukul " + closeTime + " WIB. Terima kasih!";
                estInfo.classList.add('hidden');
            }
        } else if (types.size > 1) {
            messageArea.value = "Halo kak {nama}, kami dari Laundry Pro ingin menanyakan status cucian kakak. Mohon segera diproses ya kak agar bisa kami kerjakan secepatnya. Terima kasih!";
            estInfo.classList.add('hidden');
        }

        document.getElementById('selected_count_wa').innerText = checkedCount;
        document.getElementById('bulkWaModal').classList.remove('hidden');
    }

    function closeBulkWaModal() {
        document.getElementById('bulkWaModal').classList.add('hidden');
    }

    function openBulkEstimationModal() {
        document.getElementById('bulkEstModal').classList.remove('hidden');
    }

    function closeBulkEstModal() {
        document.getElementById('bulkEstModal').classList.add('hidden');
    }

    function sendBulkWa() {
        const selectedIds = Array.from(document.querySelectorAll('.order-checkbox:checked')).map(cb => cb.value);
        const message = document.getElementById('bulk_wa_message').value;

        Swal.fire({
            title: 'Kirim WA Massal?',
            text: `Anda akan mengirim pesan ke ${selectedIds.length} pelanggan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            confirmButtonText: 'Ya, Kirim!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Mengirim...', didOpen: () => Swal.showLoading() });

                fetch('{{ route("admin.orders.bulkWa") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ order_ids: selectedIds, message: message })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Berhasil!', 'Pesan massal sedang dikirim.', 'success');
                        closeBulkWaModal();
                    }
                });
            }
        });
    }

    function updateBulkEstimation() {
        const estimation = document.getElementById('bulk_estimation_input').value;

        fetch('{{ route("admin.orders.updateGlobalEstimation") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ estimation: estimation })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Berhasil!', 'Estimasi penjemputan telah diperbarui.', 'success');
                closeBulkEstModal();
            }
        });
    }

    function updateOrderStatus(orderId, status) {
        Swal.fire({
            title: 'Ubah Status Pesanan?',
            text: "Pelanggan akan menerima notifikasi WhatsApp secara otomatis.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Perbarui',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    didOpen: () => {
                        Swal.showLoading()
                    },
                    allowOutsideClick: false,
                    showConfirmButton: false
                });

                fetch(`{{ url('admin/orders') }}/${orderId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        status: status,
                        note: 'Status diperbarui via dashboard admin.'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Status pesanan telah diperbarui dan notifikasi WA terkirim.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', 'Terjadi kesalahan saat memperbarui status.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Gagal!', 'Koneksi ke server bermasalah.', 'error');
                });
            }
        });
    }
</script>
@endsection
