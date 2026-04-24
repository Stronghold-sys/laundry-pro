<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\OrderController;
use App\Http\Controllers\Public\TrackingController;
use App\Http\Controllers\Public\ReceiptController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Public\FeedbackController as PublicFeedbackController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/test-wa', function() {
    $phone = '085383876822';
    $message = "Halo! Ini adalah pesan test dari sistem Laundry Pro.\nIntegrasi WhatsApp Fonnte Anda sudah AKTIF.";
    $service = new \App\Services\FonnteService();
    $result = $service->send($phone, $message);
    return $result ? "Pesan Berhasil Dikirim ke $phone" : "Gagal Mengirim Pesan. Cek Token Fonnte Anda.";
});

Route::get('/fix-db', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return "Database berhasil diperbaiki! Silakan kembali ke Beranda.";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

Route::get('/check-wa-logs', function() {
    return \App\Models\WaLog::orderBy('id', 'desc')->take(5)->get();
});

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/layanan', [HomeController::class, 'services'])->name('services');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');

Route::get('/pesan', [OrderController::class, 'create'])->name('order.create');
Route::post('/pesan', [OrderController::class, 'store'])->name('order.store');
Route::get('/pesan/sukses/{order_code}', [OrderController::class, 'success'])->name('order.success');
Route::post('/api/voucher/validate', [OrderController::class, 'validateVoucher'])->name('api.voucher.validate');

// Lucky Wheel Game
Route::post('/lucky-wheel/spin', [App\Http\Controllers\Public\LuckyWheelController::class, 'spin'])->name('lucky-wheel.spin');

Route::get('/lacak', [TrackingController::class, 'index'])->name('tracking');
Route::get('/order/{order_code}/receipt', [ReceiptController::class, 'download'])->name('receipt.download');

Route::post('/feedback', [PublicFeedbackController::class, 'store'])->name('feedback.store');

// Admin Routes (Protected by auth)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders/{id}/confirm-payment', [AdminOrderController::class, 'confirmPayment'])->name('orders.confirmPayment');
    Route::post('/orders/bulk-wa', [AdminOrderController::class, 'bulkWhatsApp'])->name('orders.bulkWa');
    Route::post('/orders/update-global-estimation', [AdminOrderController::class, 'updateGlobalEstimation'])->name('orders.updateGlobalEstimation');
    
    // Banners
    Route::resource('banners', App\Http\Controllers\Admin\BannerController::class);
    
    // CRUDs
    Route::resource('services', ServiceController::class);
    Route::get('/durations', [ContentController::class, 'durations'])->name('durations.index');
    Route::post('/durations', [ContentController::class, 'storeDuration'])->name('durations.store');
    Route::put('/durations/{id}', [ContentController::class, 'updateDuration'])->name('durations.update');
    Route::delete('/durations/{id}', [ContentController::class, 'destroyDuration'])->name('durations.destroy');
    
    Route::get('/vouchers', [ContentController::class, 'vouchers'])->name('vouchers.index');
    Route::post('/vouchers', [ContentController::class, 'storeVoucher'])->name('vouchers.store');
    Route::put('/vouchers/{id}', [ContentController::class, 'updateVoucher'])->name('vouchers.update');
    Route::delete('/vouchers/{id}', [ContentController::class, 'destroyVoucher'])->name('vouchers.destroy');
    
    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    
    // Feedbacks & WA Logs
    Route::get('/feedbacks', [AdminFeedbackController::class, 'index'])->name('feedbacks.index');
    Route::post('/feedbacks/{id}/reply', [AdminFeedbackController::class, 'reply'])->name('feedbacks.reply');
    Route::delete('/feedbacks/{id}', [AdminFeedbackController::class, 'destroy'])->name('feedbacks.destroy');
    
    Route::get('/wa-logs', function() {
        return view('admin.wa_logs.index', ['logs' => \App\Models\WaLog::latest()->paginate(20)]);
    })->name('wa_logs.index');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    Route::post('/reports/reset', [ReportController::class, 'resetData'])->name('reports.reset');
    
    // Profile photo upload
    Route::post('/profile/photo', function(\Illuminate\Http\Request $request) {
        $request->validate(['profile_photo' => 'required|image|max:2048']);
        $path = $request->file('profile_photo')->store('profile_photos', 'public');
        auth()->user()->update(['profile_photo' => $path]);
        return back()->with('success', 'Foto profil berhasil diperbarui.');
    })->name('profile.photo');
});
