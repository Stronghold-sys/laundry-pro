<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price_per_kg' => 'required|numeric',
            'image' => 'nullable|string', // Support URL
            'image_file' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image_file')) {
            $data['image'] = url(Storage::url($request->file('image_file')->store('services', 'public')));
        }

        Service::create($data);
        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $data = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price_per_kg' => 'required|numeric',
            'image' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('image_file')) {
            $data['image'] = url(Storage::url($request->file('image_file')->store('services', 'public')));
        }

        $service->update($data);
        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Service::findOrFail($id)->delete();
        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}
