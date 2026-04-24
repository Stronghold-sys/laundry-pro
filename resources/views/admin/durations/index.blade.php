@extends('layouts.admin')

@section('title', 'Manajemen Durasi & Voucher')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
    <!-- Durations -->
    <div class="space-y-8">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-black font-heading">Pilihan Durasi</h2>
            <button type="button" onclick="document.getElementById('addDurationModal').classList.remove('hidden')" class="bg-primary text-white px-4 py-2 rounded-xl font-bold hover:bg-primary/90 transition text-sm flex items-center gap-2 shadow-lg shadow-primary/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah
            </button>
        </div>
        
        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Multiplier</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($durations as $d)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $d->name }}</div>
                            <div class="text-xs text-slate-400">{{ $d->label ?? 'Durasi standar' }}</div>
                        </td>
                        <td class="px-6 py-4 font-bold text-primary">{{ $d->multiplier_price }}x</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" onclick="editDuration({{ $d->toJson() }})" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 hover:bg-amber-100 flex items-center justify-center transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <form id="delete-form-duration-{{ $d->id }}" action="{{ route('admin.durations.destroy', $d->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('duration-{{ $d->id }}')" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Vouchers -->
    <div class="space-y-8">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-black font-heading">Voucher Aktif</h2>
            <button type="button" onclick="document.getElementById('addVoucherModal').classList.remove('hidden')" class="bg-primary text-white px-4 py-2 rounded-xl font-bold hover:bg-primary/90 transition text-sm flex items-center gap-2 shadow-lg shadow-primary/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah
            </button>
        </div>
        
        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Kode</th>
                        <th class="px-6 py-4">Potongan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($vouchers as $v)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-black text-slate-900">{{ $v->code }}</div>
                            <div class="text-[10px] text-slate-400 mt-1">
                                Kuota: {{ $v->used_count }} / {{ $v->max_uses == 0 ? '∞' : $v->max_uses }}
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-green-600">
                            {{ $v->type === 'percent' ? $v->value.'%' : 'Rp '.number_format($v->value) }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" onclick="editVoucher({{ $v->toJson() }})" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 hover:bg-amber-100 flex items-center justify-center transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <form id="delete-form-voucher-{{ $v->id }}" action="{{ route('admin.vouchers.destroy', $v->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('voucher-{{ $v->id }}')" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Durasi -->
<div id="addDurationModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-lg font-bold font-heading" id="durationModalTitle">Tambah Durasi</h3>
            <button type="button" onclick="closeDurationModal()" class="text-slate-400 hover:text-slate-900">&times;</button>
        </div>
        <form id="durationForm" action="{{ route('admin.durations.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="durationMethod" value="POST">
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Nama Durasi</label>
                <input type="text" name="name" id="duration_name" required class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold" placeholder="Contoh: Reguler">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Keterangan (Label)</label>
                <input type="text" name="label" id="duration_label" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="Contoh: 3 Hari Selesai">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Pengali Harga (Multiplier)</label>
                <input type="number" step="0.1" name="multiplier_price" id="duration_multiplier" required class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="Contoh: 1.0">
                <p class="text-[10px] text-slate-400 mt-1">1.0 = Harga normal, 1.5 = Tambah 50% biaya</p>
            </div>
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-bold mt-4 hover:bg-primary/90 transition">Simpan Durasi</button>
        </form>
    </div>
</div>

<!-- Modal Tambah Voucher -->
<div id="addVoucherModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-lg font-bold font-heading" id="voucherModalTitle">Tambah Voucher</h3>
            <button type="button" onclick="closeVoucherModal()" class="text-slate-400 hover:text-slate-900">&times;</button>
        </div>
        <form id="voucherForm" action="{{ route('admin.vouchers.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="voucherMethod" value="POST">
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Kode Voucher</label>
                <input type="text" name="code" id="voucher_code" required class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-black uppercase" placeholder="Contoh: PROMO10">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Tipe Diskon</label>
                    <select name="type" id="voucher_type" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold">
                        <option value="percent">Persentase (%)</option>
                        <option value="fixed">Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase">Nilai Diskon</label>
                    <input type="number" name="value" id="voucher_value" required class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition font-bold" placeholder="Contoh: 10">
                </div>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase">Maksimal Penggunaan (Kuota)</label>
                <input type="number" name="max_uses" id="voucher_max" value="0" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition" placeholder="0 = Tanpa batas">
                <p class="text-[10px] text-slate-400 mt-1">Biarkan 0 jika kuota tidak terbatas</p>
            </div>
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-bold mt-4 hover:bg-primary/90 transition">Simpan Voucher</button>
        </form>
    </div>
</div>

@section('scripts')
<script>
    function closeDurationModal() {
        document.getElementById('addDurationModal').classList.add('hidden');
        document.getElementById('durationForm').reset();
        document.getElementById('durationForm').action = "{{ route('admin.durations.store') }}";
        document.getElementById('durationMethod').value = "POST";
        document.getElementById('durationModalTitle').innerText = "Tambah Durasi";
    }

    function editDuration(data) {
        document.getElementById('duration_name').value = data.name;
        document.getElementById('duration_label').value = data.label || '';
        document.getElementById('duration_multiplier').value = data.multiplier_price;
        
        document.getElementById('durationForm').action = `/admin/durations/${data.id}`;
        document.getElementById('durationMethod').value = "PUT";
        document.getElementById('durationModalTitle').innerText = "Edit Durasi";
        
        document.getElementById('addDurationModal').classList.remove('hidden');
    }

    function closeVoucherModal() {
        document.getElementById('addVoucherModal').classList.add('hidden');
        document.getElementById('voucherForm').reset();
        document.getElementById('voucherForm').action = "{{ route('admin.vouchers.store') }}";
        document.getElementById('voucherMethod').value = "POST";
        document.getElementById('voucherModalTitle').innerText = "Tambah Voucher";
    }

    function editVoucher(data) {
        document.getElementById('voucher_code').value = data.code;
        document.getElementById('voucher_type').value = data.type;
        document.getElementById('voucher_value').value = data.value;
        document.getElementById('voucher_max').value = data.max_uses;
        
        document.getElementById('voucherForm').action = `/admin/vouchers/${data.id}`;
        document.getElementById('voucherMethod').value = "PUT";
        document.getElementById('voucherModalTitle').innerText = "Edit Voucher";
        
        document.getElementById('addVoucherModal').classList.remove('hidden');
    }
</script>
@endsection

@endsection
