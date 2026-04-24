@extends('layouts.admin')

@section('title', 'Manajemen Banner Promosi')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-black font-heading text-slate-900">Banner Beranda</h2>
        <p class="text-slate-500">Kelola gambar promosi yang muncul di halaman depan.</p>
    </div>
    <button onclick="toggleModal('addBannerModal')" class="bg-primary text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition">
        + Tambah Banner
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    @foreach($banners as $banner)
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden group">
        <div class="h-64 relative overflow-hidden">
            <img src="{{ $banner->image }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $banner->title }}">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent flex items-end p-8">
                <div class="text-white">
                    <h3 class="text-xl font-bold mb-1">{{ $banner->title }}</h3>
                    <p class="text-sm opacity-80">{{ $banner->subtitle }}</p>
                </div>
            </div>
            <div class="absolute top-4 right-4">
                <span class="px-3 py-1 {{ $banner->is_active ? 'bg-green-500' : 'bg-red-500' }} text-white rounded-lg text-[10px] font-bold uppercase tracking-widest">
                    {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>
        <div class="p-6 flex gap-2">
            <button onclick="editBanner({{ json_encode($banner) }})" class="flex-1 bg-slate-100 text-slate-900 py-3 rounded-xl text-sm font-bold hover:bg-slate-200 transition">Edit</button>
            <form id="delete-form-banner-{{ $banner->id }}" action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" class="flex-1">
                @csrf @method('DELETE')
                <button type="button" onclick="confirmDelete('banner-{{ $banner->id }}', 'Banner ini akan dihapus secara permanen dari beranda.')" class="w-full bg-red-50 text-red-600 py-3 rounded-xl text-sm font-bold hover:bg-red-600 hover:text-white transition">Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal Add -->
<div id="addBannerModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-xl font-bold font-heading">Tambah Banner Baru</h3>
            <button onclick="toggleModal('addBannerModal')" class="text-slate-400 hover:text-slate-900">&times;</button>
        </div>
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Judul Utama</label>
                <input type="text" name="title" required class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Sub Judul / Promo</label>
                <input type="text" name="subtitle" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="Contoh: Diskon 30% Hingga Akhir Bulan">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Upload Gambar</label>
                <input type="file" name="image_file" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <input type="text" name="image" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="Atau paste URL gambar...">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Link Tujuan (Opsional)</label>
                <input type="text" name="link" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="/order">
            </div>
            <button type="submit" class="w-full bg-primary text-white py-4 rounded-xl font-bold hover:bg-primary/90 transition shadow-lg shadow-primary/20">Simpan Banner</button>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="editBannerModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-xl font-bold font-heading">Edit Banner</h3>
            <button onclick="toggleModal('editBannerModal')" class="text-slate-400 hover:text-slate-900">&times;</button>
        </div>
        <form id="editBannerForm" method="POST" enctype="multipart/form-data" class="p-8 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Judul Utama</label>
                <input type="text" name="title" id="edit_title" required class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Sub Judul</label>
                <input type="text" name="subtitle" id="edit_subtitle" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Status</label>
                <select name="is_active" id="edit_active" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Update Gambar</label>
                <input type="file" name="image_file" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <input type="text" name="image" id="edit_image" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
            </div>
            <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-xl font-bold hover:bg-primary transition shadow-lg">Perbarui Banner</button>
        </form>
    </div>
</div>

<script>
    function toggleModal(id) {
        document.getElementById(id).classList.toggle('hidden');
    }
    
    function editBanner(banner) {
        document.getElementById('editBannerForm').action = `/admin/banners/${banner.id}`;
        document.getElementById('edit_title').value = banner.title;
        document.getElementById('edit_subtitle').value = banner.subtitle;
        document.getElementById('edit_active').value = banner.is_active;
        document.getElementById('edit_image').value = banner.image;
        toggleModal('editBannerModal');
    }
</script>
@endsection
