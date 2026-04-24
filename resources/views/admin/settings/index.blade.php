@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl space-y-8">
    @csrf
    <!-- Lucky Wheel Settings -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold font-heading flex items-center gap-2 text-primary">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pengaturan Game Lucky Wheel (Voucher)
            </h3>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="hidden" name="wheel_enabled" value="0">
                <input type="checkbox" name="wheel_enabled" value="1" class="sr-only peer" {{ ($settings['wheel_enabled'] ?? '1') == '1' ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                <span class="ml-3 text-sm font-bold text-slate-600">Game Aktif</span>
            </label>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Tingkat Kesulitan (Win Rate %)</label>
                <input type="number" name="wheel_win_rate" value="{{ $settings['wheel_win_rate'] ?? 75 }}" min="0" max="100" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <p class="text-[10px] text-slate-400 mt-2 italic">Persentase kemungkinan menang voucher (0-100).</p>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Maksimal Putaran per User</label>
                <input type="number" name="wheel_max_spins" value="{{ $settings['wheel_max_spins'] ?? 2 }}" min="1" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <p class="text-[10px] text-slate-400 mt-2 italic">Berapa kali user bisa memutar roda.</p>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Masa Aktif Voucher (Hari)</label>
                <input type="number" name="wheel_expiry_days" value="{{ $settings['wheel_expiry_days'] ?? 30 }}" min="1" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <p class="text-[10px] text-slate-400 mt-2 italic">Voucher otomatis hangus setelah X hari.</p>
            </div>
        </div>
    </div>

    <!-- Store Status & Time -->
    <!-- Business Profile -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
        <h3 class="text-xl font-bold font-heading mb-6 flex items-center gap-2 text-primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4a1 1 0 011-1h2a1 1 0 011 1v3M12 7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Profil Bisnis
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="text-xs font-bold text-slate-400 uppercase">Nama Bisnis</label>
                <input type="text" name="business_name" value="{{ $settings['business_name'] ?? '' }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold">
            </div>
            <div class="md:col-span-2">
                <label class="text-xs font-bold text-slate-400 uppercase">Tagline / Slogan</label>
                <input type="text" name="business_tagline" value="{{ $settings['business_tagline'] ?? '' }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">WhatsApp CS (628xxx)</label>
                <input type="text" name="business_whatsapp" value="{{ $settings['business_whatsapp'] ?? '' }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Email Bisnis</label>
                <input type="email" name="business_email" value="{{ $settings['business_email'] ?? '' }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <div class="md:col-span-2">
                <label class="text-xs font-bold text-slate-400 uppercase">Alamat Lengkap</label>
                <textarea name="business_address" rows="3" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">{{ $settings['business_address'] ?? '' }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="text-xs font-bold text-slate-400 uppercase">Google Maps Embed (Iframe)</label>
                <textarea name="google_maps_iframe" rows="4" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-mono text-sm" placeholder="Paste kode iframe dari Google Maps di sini (Buka Maps > Bagikan > Sematkan Peta > Salin HTML)">{{ $settings['google_maps_iframe'] ?? '' }}</textarea>
                <p class="text-[10px] text-slate-400 mt-2 italic">Cara: Buka Google Maps > Cari Alamat Anda > Klik Bagikan > Pilih tab 'Sematkan Peta' > Klik 'Salin HTML' lalu tempel di sini.</p>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Jam Buka Toko</label>
                <input type="time" name="store_open_time" value="{{ $settings['store_open_time'] ?? '08:00' }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Jam Tutup Toko</label>
                <input type="time" name="store_close_time" value="{{ $settings['store_close_time'] ?? '20:00' }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            
            <div class="md:col-span-2">
                <label class="text-xs font-bold text-slate-400 uppercase">Estimasi Penjemputan Kurir (Antar Jemput)</label>
                <input type="text" name="pickup_estimation_time" value="{{ $settings['pickup_estimation_time'] ?? '30 - 60 Menit' }}" placeholder="Contoh: 30 - 60 Menit" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold">
                <p class="text-[10px] text-slate-400 mt-2 italic">Estimasi ini akan dikirimkan ke WhatsApp pelanggan saat memilih layanan Antar Jemput.</p>
            </div>
            
            <div class="md:col-span-2 mt-4 pt-6 border-t border-slate-100">
                <h4 class="text-sm font-bold mb-4 text-slate-900">Status Libur Panjang</h4>
                <div class="flex items-start gap-4">
                    <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-2">
                        <input type="hidden" name="is_store_closed" value="0">
                        <input type="checkbox" name="is_store_closed" value="1" class="sr-only peer" {{ ($settings['is_store_closed'] ?? '0') == '1' ? 'checked' : '' }}>
                        <div class="w-14 h-7 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-red-500"></div>
                    </label>
                    <div class="flex-1">
                        <label class="text-sm font-bold text-slate-700">Aktifkan Mode Libur</label>
                        <p class="text-xs text-slate-500 mb-3">Jika diaktifkan, pelanggan tidak dapat membuat pesanan baru.</p>
                        
                        <input type="text" name="store_closed_reason" value="{{ $settings['store_closed_reason'] ?? '' }}" placeholder="Alasan Libur (Contoh: Libur Hari Raya Idul Fitri / Libur Tahun Baru)" class="w-full p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition {{ ($settings['is_store_closed'] ?? '0') == '1' ? '' : 'bg-slate-50 text-slate-400' }}" id="store_closed_reason_input">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- API Settings -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
        <h3 class="text-xl font-bold font-heading mb-6 flex items-center gap-2 text-primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Integrasi API Fonnte
        </h3>
        <div>
            <label class="text-xs font-bold text-slate-400 uppercase">Fonnte API Token</label>
            <input type="password" name="fonnte_token" value="{{ $settings['fonnte_token'] ?? '' }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            <p class="text-[10px] text-slate-400 mt-2 italic">Dapatkan token di dashboard fonnte.com untuk mengaktifkan notifikasi WhatsApp otomatis.</p>
        </div>
    </div>

    <!-- Payment Settings -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
        <h3 class="text-xl font-bold font-heading mb-6 flex items-center gap-2 text-primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            Pengaturan QRIS Pembayaran
        </h3>
        <div class="max-w-md mx-auto">
            <div class="p-8 bg-slate-50 rounded-[2.5rem] border-2 border-dashed border-slate-200 text-center space-y-6">
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase block mb-6">Unggah QRIS Toko (Wajib untuk Non-Tunai)</label>
                    <div class="relative w-48 h-48 mx-auto bg-white rounded-3xl shadow-inner border border-slate-100 flex items-center justify-center overflow-hidden mb-6">
                        @if(isset($settings['payment_qr']))
                            @php 
                                $qr = $settings['payment_qr'];
                                $qrUrl = str_contains($qr, 'uploads/') ? asset($qr) : asset('storage/' . $qr);
                            @endphp
                            <img src="{{ $qrUrl }}" class="w-full h-full object-contain p-2" alt="QRIS" onerror="this.src='https://via.placeholder.com/200?text=QR+Tidak+Ditemukan';">
                        @else
                            <div class="text-slate-300 text-center p-4">
                                <svg class="w-12 h-12 mx-auto mb-2 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                <p class="text-[10px] font-bold">BELUM ADA QRIS</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="space-y-4">
                    <input type="file" id="qr_input" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-primary file:text-white hover:file:bg-primary/90 transition-all cursor-pointer">
                    <input type="hidden" name="payment_qr_cropped" id="payment_qr_cropped">
                    <p class="text-[10px] text-slate-400 leading-relaxed italic">Klik "Pilih File" untuk memotong dan mengunggah QRIS baru.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Profile Settings -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
        <h3 class="text-xl font-bold font-heading mb-6 flex items-center gap-2 text-primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Profil Admin
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2 mb-4">
                <label class="text-xs font-bold text-slate-400 uppercase block mb-4">Foto Profil</label>
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-slate-100 shrink-0">
                        @if(auth()->user()->profile_photo)
                            @php $profileUrl = str_contains(auth()->user()->profile_photo, 'uploads/') ? asset(auth()->user()->profile_photo) : asset('storage/' . auth()->user()->profile_photo); @endphp
                            <img src="{{ $profileUrl }}" class="w-full h-full object-cover" alt="Profile">
                        @else
                            <div class="w-full h-full bg-slate-200 flex items-center justify-center text-slate-500 font-bold text-xl">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <input type="file" name="profile_photo" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 transition-all cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-2">Format: JPG, PNG. Maksimal 2MB.</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Nama Lengkap</label>
                <input type="text" name="admin_name" value="{{ auth()->user()->name }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Alamat Email Login</label>
                <input type="email" name="admin_email" value="{{ auth()->user()->email }}" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            
            <div class="md:col-span-2 pt-4 border-t border-slate-50">
                <p class="text-xs font-bold text-slate-400 uppercase mb-4">Ganti Password (Kosongkan jika tidak ingin ganti)</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-xs font-bold text-slate-600 uppercase">Password Baru</label>
                        <input type="password" name="admin_password" placeholder="Minimal 8 karakter" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-600 uppercase">Konfirmasi Password Baru</label>
                        <input type="password" name="admin_password_confirmation" placeholder="Ulangi password baru" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Settings -->
    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
        <h3 class="text-xl font-bold font-heading mb-6 flex items-center gap-2 text-primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Pengaturan Kwitansi
        </h3>
        <div class="space-y-6">
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Nama Petugas Kasir</label>
                <input type="text" name="receipt_officer" value="{{ $settings['receipt_officer'] ?? '' }}" placeholder="Contoh: RAHMAT" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase block mb-4">Stempel Lunas (PNG transparan)</label>
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 rounded-2xl border-2 border-dashed border-slate-200 flex items-center justify-center p-2 bg-slate-50 shrink-0">
                        @if(isset($settings['receipt_stamp']) && file_exists(public_path($settings['receipt_stamp'])))
                            <img src="{{ asset($settings['receipt_stamp']) }}" class="w-full h-full object-contain" alt="Stempel">
                        @else
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        @endif
                    </div>
                    <div class="flex-1">
                        <input type="file" name="receipt_stamp" accept="image/png,image/jpeg" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 transition-all cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-2">Disarankan gambar PNG dengan latar transparan agar hasil cetakan rapi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="w-full bg-primary text-white py-5 rounded-[2rem] font-bold text-lg shadow-xl shadow-primary/20 hover:scale-[1.02] transition transform">
        Simpan Seluruh Pengaturan
    </button>
</form>

<!-- Cropper Modal -->
<div id="cropperModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-xl font-bold font-heading">Crop Gambar QRIS</h3>
            <button type="button" onclick="closeCropper()" class="text-slate-400 hover:text-slate-900 text-2xl">&times;</button>
        </div>
        <div class="p-8">
            <div class="max-h-[400px] overflow-hidden bg-slate-100 rounded-3xl">
                <img id="cropperImage" class="max-w-full">
            </div>
            <div class="mt-8 flex gap-4">
                <button type="button" onclick="closeCropper()" class="flex-1 bg-slate-100 text-slate-900 py-4 rounded-xl font-bold hover:bg-slate-200 transition">Batal</button>
                <button type="button" onclick="saveCrop()" class="flex-1 bg-primary text-white py-4 rounded-xl font-bold hover:bg-primary/90 transition shadow-lg shadow-primary/20">Potong & Gunakan</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    let cropper;
    const qrInput = document.getElementById('qr_input');
    const cropperModal = document.getElementById('cropperModal');
    const cropperImage = document.getElementById('cropperImage');
    const hiddenInput = document.getElementById('payment_qr_cropped');

    qrInput.addEventListener('change', function(e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = function(event) {
                cropperImage.src = event.target.result;
                cropperModal.classList.remove('hidden');
                
                if (cropper) {
                    cropper.destroy();
                }
                
                cropper = new Cropper(cropperImage, {
                    aspectRatio: NaN, // Bebas
                    viewMode: 1,
                    autoCropArea: 1,
                });
            };
            reader.readAsDataURL(files[0]);
        }
    });

    function closeCropper() {
        cropperModal.classList.add('hidden');
        qrInput.value = '';
    }

    function saveCrop() {
        const canvas = cropper.getCroppedCanvas({
            maxWidth: 1024,
            maxHeight: 1024,
        });
        
        hiddenInput.value = canvas.toDataURL('image/png');
        
        // Show preview in the main UI
        const previewImg = document.querySelector('img[alt="QRIS"]');
        if (previewImg) {
            previewImg.src = hiddenInput.value;
        } else {
            // If no previous image, replace the placeholder
            const placeholder = document.querySelector('.relative.w-48.h-48.mx-auto');
            placeholder.innerHTML = `<img src="${hiddenInput.value}" class="w-full h-full object-contain p-2" alt="QRIS">`;
        }
        
        cropperModal.classList.add('hidden');
        
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Dipotong',
            text: 'Klik "Simpan Seluruh Pengaturan" untuk menerapkan perubahan.',
            timer: 2000,
            showConfirmButton: false
        });
        
        // Store closed reason toggle
        const closedCheckbox = document.querySelector('input[name="is_store_closed"][type="checkbox"]');
        const reasonInput = document.getElementById('store_closed_reason_input');
        if (closedCheckbox && reasonInput) {
            closedCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    reasonInput.classList.remove('bg-slate-50', 'text-slate-400');
                    reasonInput.setAttribute('required', 'required');
                    reasonInput.focus();
                } else {
                    reasonInput.classList.add('bg-slate-50', 'text-slate-400');
                    reasonInput.removeAttribute('required');
                }
            });
        }
    </script>
@endsection
@endsection
