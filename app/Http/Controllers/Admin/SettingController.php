<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email,' . auth()->id(),
            'admin_password' => 'nullable|min:8|confirmed',
            'profile_photo' => 'nullable|image|max:2048',
            'payment_qr' => 'nullable|image|max:2048',
            'receipt_stamp' => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['_token', 'admin_name', 'admin_email', 'admin_password', 'admin_password_confirmation']);

        $user = auth()->user();
        
        // Update User Profile
        $userUpdateData = [
            'name' => $request->admin_name,
            'email' => $request->admin_email,
        ];

        if ($request->filled('admin_password')) {
            $userUpdateData['password'] = bcrypt($request->admin_password);
        }

        if ($request->filled('payment_qr_cropped')) {
            $base64Image = $request->input('payment_qr_cropped');
            $image_parts = explode(";base64,", $base64Image);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            
            $filename = 'qr_' . time() . '.' . $image_type;
            $targetDir = public_path('uploads/settings');
            
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            
            file_put_contents($targetDir . '/' . $filename, $image_base64);
            $data['payment_qr'] = 'uploads/settings/' . $filename;
            
            unset($data['payment_qr_cropped']);
        }

        if ($request->hasFile('payment_qr')) {
            $file = $request->file('payment_qr');
            $filename = time() . '_qr_' . $file->getClientOriginalName();
            $targetDir = public_path('uploads/settings');
            if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
            $file->move($targetDir, $filename);
            $data['payment_qr'] = 'uploads/settings/' . $filename;
        }

        if ($request->hasFile('receipt_stamp')) {
            $file = $request->file('receipt_stamp');
            $filename = time() . '_stamp_' . $file->getClientOriginalName();
            $targetDir = public_path('uploads/settings');
            if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
            $file->move($targetDir, $filename);
            $data['receipt_stamp'] = 'uploads/settings/' . $filename;
        }

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_profile_' . $file->getClientOriginalName();
            $targetDir = public_path('uploads/profiles');
            if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
            $file->move($targetDir, $filename);
            
            $userUpdateData['profile_photo'] = 'uploads/profiles/' . $filename;
        }

        $user->update($userUpdateData);

        // Remove profile_photo from settings data if it exists
        unset($data['profile_photo']);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan dan profil berhasil diperbarui.');
    }
}
