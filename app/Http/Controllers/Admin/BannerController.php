<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'subtitle' => 'nullable',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|max:2048',
            'link' => 'nullable|string',
        ]);

        if ($request->hasFile('image_file')) {
            $data['image'] = url(Storage::url($request->file('image_file')->store('banners', 'public')));
        }

        Banner::create($data);
        return back()->with('success', 'Banner berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        $data = $request->validate([
            'title' => 'required',
            'subtitle' => 'nullable',
            'image' => 'nullable|string',
            'link' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('image_file')) {
            $data['image'] = url(Storage::url($request->file('image_file')->store('banners', 'public')));
        }

        $banner->update($data);
        return back()->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Banner::findOrFail($id)->delete();
        return back()->with('success', 'Banner berhasil dihapus.');
    }
}
