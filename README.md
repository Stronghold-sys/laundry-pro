# Laundry Pro - Sistem Manajemen Laundry Profesional

Sistem web laundry profesional berbasis Laravel dengan integrasi WhatsApp realtime via Fonnte, pelacakan pesanan (tracking) visual, dan cetak struk PDF dengan QR Code.

## Fitur Utama
- **Realtime Price Calculation**: Kalkulasi harga instan berdasarkan berat dan durasi (Reguler, Express, Kilat, dll).
- **Voucher System**: Diskon persentase atau nominal dengan validasi AJAX.
- **WhatsApp Notification**: Pengiriman otomatis (Async Job) saat order dibuat, pembayaran dikonfirmasi, dan setiap perubahan status laundry.
- **Visual Tracking**: Timeline progres cucian bagi pelanggan (Pending -> Dicuci -> Dikemas -> dll).
- **Admin Dashboard**: Statistik pendapatan harian/bulanan dengan grafik Chart.js.
- **Cetak Struk PDF**: Template A5 profesional dengan QR Code tracking.

## Persyaratan Sistem
- PHP >= 8.2
- Composer
- XAMPP (MySQL & Apache)
- Koneksi Internet (untuk CDN & API Fonnte)

## Langkah Instalasi

1. **Persiapkan Database**:
   - Buka phpMyAdmin (XAMPP).
   - Buat database baru dengan nama: `laundry_pro`.

2. **Migrasi & Seed Data**:
   Jalankan perintah berikut di terminal (dalam folder `laundry-pro`):
   ```bash
   php artisan migrate --seed
   ```

3. **Symlink Storage**:
   Untuk menampilkan bukti transfer dan gambar layanan:
   ```bash
   php artisan storage:link
   ```

4. **Jalankan Aplikasi**:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser Anda.

5. **Akses Admin**:
   - URL: `http://127.0.0.1:8000/admin/dashboard`
   - Email: `admin@laundry.com`
   - Password: `admin123`

6. **Konfigurasi WhatsApp (Fonnte)**:
   - Masuk ke dashboard admin.
   - Pergi ke menu **Pengaturan**.
   - Masukkan **Fonnte API Token** Anda.

## Akun Default Admin
- **Email**: admin@laundry.com
- **Password**: admin123

---
Dibuat dengan presisi oleh Antigravity.
