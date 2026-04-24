@extends('layouts.admin')

@section('title', 'Manajemen Layanan')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-black font-heading text-slate-900">Daftar Layanan</h2>
        <p class="text-slate-500">Kelola jenis layanan laundry dan harga per kg.</p>
    </div>
    <button onclick="toggleModal('addModal')" class="bg-primary text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition">
        + Tambah Layanan
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($services as $service)
    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden flex flex-col">
        <div class="h-48 relative">
            <img src="{{ $service->image }}" class="w-full h-full object-cover" alt="{{ $service->name }}">
            <div class="absolute top-4 right-4 px-3 py-1 bg-white/90 backdrop-blur rounded-lg text-xs font-bold text-primary">
                Rp {{ number_format($service->price_per_kg) }}/kg
            </div>
        </div>
        <div class="p-6 flex-1 flex flex-col">
            <div class="flex justify-between items-start mb-2">
                <h3 class="text-lg font-bold">{{ $service->name }}</h3>
                <span class="px-2 py-1 {{ $service->is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} rounded text-[10px] font-bold uppercase">
                    {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <p class="text-sm text-slate-500 mb-6 flex-1">{{ $service->description }}</p>
            
            <div class="flex gap-2">
                <button onclick="editService({{ json_encode($service) }})" class="flex-1 bg-slate-100 text-slate-900 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-200 transition">Edit</button>
                <form id="delete-form-service-{{ $service->id }}" action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="button" onclick="confirmDelete('service-{{ $service->id }}', 'Layanan ini akan dihapus permanen.')" class="w-full bg-red-50 text-red-600 py-2.5 rounded-xl text-sm font-bold hover:bg-red-600 hover:text-white transition">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal Add -->
<div id="addModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-xl font-bold font-heading">Tambah Layanan Baru</h3>
            <button onclick="toggleModal('addModal')" class="text-slate-400 hover:text-slate-900">&times;</button>
        </div>
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Nama Layanan</label>
                    <input type="text" name="name" required class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Harga per KG</label>
                    <input type="number" name="price_per_kg" required class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                </div>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Upload Gambar</label>
                <input type="file" name="image_file" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <p class="text-[10px] text-slate-400 mt-1">Atau masukkan URL gambar di bawah:</p>
                <input type="text" name="image" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="https://...">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition"></textarea>
            </div>
            <button type="submit" class="w-full bg-primary text-white py-4 rounded-xl font-bold hover:bg-primary/90 transition shadow-lg shadow-primary/20">Simpan Layanan</button>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-xl font-bold font-heading">Edit Layanan</h3>
            <button onclick="toggleModal('editModal')" class="text-slate-400 hover:text-slate-900">&times;</button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data" class="p-8 space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Nama Layanan</label>
                    <input type="text" name="name" id="edit_name" required class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Harga per KG</label>
                    <input type="number" name="price_per_kg" id="edit_price" required class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                </div>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Status Layanan</label>
                <select name="is_active" id="edit_status" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Upload Gambar Baru</label>
                <input type="file" name="image_file" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                <input type="text" name="image" id="edit_image_url" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="https://...">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Deskripsi</label>
                <textarea name="description" id="edit_description" rows="3" class="w-full mt-2 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition"></textarea>
            </div>
            <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-xl font-bold hover:bg-primary transition shadow-lg">Perbarui Layanan</button>
        </form>
    </div>
</div>

<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        modal.classList.toggle('hidden');
    }
    
    function editService(service) {
        document.getElementById('editForm').action = `/admin/services/${service.id}`;
        document.getElementById('edit_name').value = service.name;
        document.getElementById('edit_price').value = service.price_per_kg;
        document.getElementById('edit_status').value = service.is_active;
        document.getElementById('edit_description').value = service.description;
        document.getElementById('edit_image_url').value = service.image;
        toggleModal('editModal');
    }
</script>
@endsection
