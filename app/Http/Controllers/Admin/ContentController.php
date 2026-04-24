<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DurationOption;
use App\Models\Voucher;
use App\Models\Promotion;
use App\Models\Gallery;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    // Duration Options
    public function durations() {
        $durations = DurationOption::all();
        $vouchers = Voucher::all();
        return view('admin.durations.index', compact('durations', 'vouchers'));
    }

    public function storeDuration(Request $request) {
        DurationOption::create($request->all());
        return back()->with('success', 'Durasi berhasil ditambahkan.');
    }

    public function updateDuration(Request $request, $id) {
        $duration = DurationOption::findOrFail($id);
        $duration->update($request->all());
        return back()->with('success', 'Durasi berhasil diperbarui.');
    }

    public function destroyDuration($id) {
        DurationOption::findOrFail($id)->delete();
        return back()->with('success', 'Durasi berhasil dihapus.');
    }

    // Vouchers
    public function vouchers() {
        $vouchers = Voucher::all();
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function storeVoucher(Request $request) {
        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['is_in_game'] = $request->has('is_in_game');
        Voucher::create($data);
        return back()->with('success', 'Voucher berhasil ditambahkan.');
    }

    public function updateVoucher(Request $request, $id) {
        $voucher = Voucher::findOrFail($id);
        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['is_in_game'] = $request->has('is_in_game');
        $voucher->update($data);
        return back()->with('success', 'Voucher berhasil diperbarui.');
    }

    public function destroyVoucher($id) {
        Voucher::findOrFail($id)->delete();
        return back()->with('success', 'Voucher berhasil dihapus.');
    }

    // Settings
    public function settings() {
        $settings = Setting::pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request) {
        $inputs = $request->except('_token');

        if ($request->hasFile('payment_qr')) {
            $path = $request->file('payment_qr')->store('settings', 'public');
            Setting::updateOrCreate(['key' => 'payment_qr'], ['value' => $path]);
            unset($inputs['payment_qr']);
        }

        foreach ($inputs as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        
        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
