@extends('layouts.admin')

@section('title', 'Manajemen Voucher')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-black font-heading text-slate-900">Daftar Voucher</h2>
        <p class="text-slate-500">Kelola kode promo dan diskon pelanggan.</p>
    </div>
    <button onclick="openCreateModal()" class="bg-primary text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition">
        + Buat Voucher
    </button>
</div>

<div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
            <tr>
                <th class="px-8 py-5">Kode</th>
                <th class="px-8 py-5">Tipe</th>
                <th class="px-8 py-5">Nilai</th>
                <th class="px-8 py-5">Min. Order</th>
                <th class="px-8 py-5 text-center">Penggunaan</th>
                <th class="px-8 py-5 text-center">Game</th>
                <th class="px-8 py-5">Masa Aktif</th>
                <th class="px-8 py-5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @foreach($vouchers as $v)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-8 py-5">
                    <div class="font-black text-slate-900 tracking-wider">{{ $v->code }}</div>
                    <div class="text-xs text-slate-400">{{ $v->description }}</div>
                </td>
                <td class="px-8 py-5 text-sm uppercase font-bold text-slate-500">{{ $v->type }}</td>
                <td class="px-8 py-5 font-bold text-green-600">
                    {{ $v->type === 'percent' ? $v->value.'%' : 'Rp '.number_format($v->value) }}
                </td>
                <td class="px-8 py-5 text-sm">Rp {{ number_format($v->min_order) }}</td>
                <td class="px-8 py-5 text-center font-bold text-slate-600">
                    {{ $v->used_count }}/{{ $v->max_uses ?: '∞' }}
                </td>
                <td class="px-8 py-5 text-center">
                    @if($v->is_in_game)
                        <span class="bg-amber-100 text-amber-600 px-2 py-1 rounded text-[9px] font-bold uppercase">Game</span>
                    @else
                        <span class="bg-slate-100 text-slate-400 px-2 py-1 rounded text-[9px] font-bold uppercase">-</span>
                    @endif
                </td>
                <td class="px-8 py-5 font-medium text-slate-600">
                    @if($v->is_personal)
                        <div class="text-[10px] font-bold text-primary uppercase mb-1">Personal</div>
                        <div class="text-xs font-medium">{{ $v->expires_at ? $v->expires_at->format('d/m/Y') : '∞' }}</div>
                    @else
                        <div class="text-xs">{{ $v->end_date ? $v->end_date->format('d/m/Y') : 'Tanpa Batas' }}</div>
                    @endif
                </td>
                <td class="px-8 py-5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <span class="px-3 py-1 {{ $v->is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} rounded-full text-[10px] font-bold uppercase mr-2">
                            {{ $v->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <button onclick="editVoucher({{ json_encode($v) }})" class="p-2 text-primary hover:bg-primary/10 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <form action="{{ route('admin.vouchers.destroy', $v->id) }}" method="POST" onsubmit="return confirm('Hapus voucher ini?')">
                            @csrf @method('DELETE')
                            <button class="p-2 text-red-500 hover:bg-red-50/50 rounded-lg transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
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

<!-- Voucher Modal -->
<div id="voucherModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white rounded-[2rem] w-full max-w-lg shadow-2xl overflow-hidden animate__animated animate__zoomIn animate__faster">
        <form id="voucherForm" method="POST" class="p-8">
            @csrf
            <div id="formMethod"></div>
            <h3 id="modalTitle" class="text-xl font-black font-heading mb-6">Buat Voucher Baru</h3>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="col-span-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kode Voucher</label>
                    <input type="text" name="code" id="v_code" required class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition uppercase">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tipe</label>
                    <select name="type" id="v_type" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                        <option value="percent">Persentase (%)</option>
                        <option value="fixed">Potongan Tetap (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nilai</label>
                    <input type="number" name="value" id="v_value" required class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Min. Order (Rp)</label>
                    <input type="number" name="min_order" id="v_min_order" value="0" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Max. Pakai (0=unlimited)</label>
                    <input type="number" name="max_uses" id="v_max_uses" value="0" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                </div>
                <div class="col-span-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Deskripsi</label>
                    <input type="text" name="description" id="v_description" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                </div>
                <div id="expiry_container" class="col-span-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Berlaku Sampai (Masa Aktif)</label>
                    <input type="date" name="expires_at" id="v_expires_at" class="w-full mt-1 p-3 rounded-xl border border-slate-200 outline-none focus:border-primary transition">
                    <p class="text-[9px] text-slate-400 mt-1 italic">Kosongkan jika voucher berlaku selamanya.</p>
                </div>
                <div class="col-span-1 flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="v_is_active" value="1" checked class="rounded text-primary focus:ring-primary">
                    <label class="text-sm font-medium text-slate-600">Voucher Aktif</label>
                </div>
                <div class="col-span-1 flex items-center gap-2">
                    <input type="checkbox" name="is_in_game" id="v_is_in_game" value="1" class="rounded text-amber-500 focus:ring-amber-500">
                    <label class="text-sm font-medium text-slate-600 italic">Muncul di Game?</label>
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <button type="button" onclick="closeVoucherModal()" class="flex-1 px-6 py-3 border border-slate-200 rounded-xl font-bold text-slate-600 hover:bg-slate-50 transition">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-primary text-white rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('voucherModal');
    const form = document.getElementById('voucherForm');
    const title = document.getElementById('modalTitle');
    const methodDiv = document.getElementById('formMethod');

    function openCreateModal() {
        title.innerText = 'Buat Voucher Baru';
        form.action = "{{ route('admin.vouchers.store') }}";
        methodDiv.innerHTML = '';
        form.reset();
        
        // Reset checkboxes because form.reset() doesn't always handle them correctly in all browsers
        document.getElementById('v_is_active').checked = true;
        document.getElementById('v_is_in_game').checked = false;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function editVoucher(voucher) {
        title.innerText = 'Edit Voucher: ' + voucher.code;
        form.action = `/admin/vouchers/${voucher.id}`;
        methodDiv.innerHTML = '@method("PUT")';
        
        document.getElementById('v_code').value = voucher.code;
        document.getElementById('v_type').value = voucher.type;
        document.getElementById('v_value').value = voucher.value;
        document.getElementById('v_min_order').value = voucher.min_order;
        document.getElementById('v_max_uses').value = voucher.max_uses;
        document.getElementById('v_description').value = voucher.description || '';
        document.getElementById('v_is_active').checked = voucher.is_active;
        document.getElementById('v_is_in_game').checked = voucher.is_in_game;
        
        if (voucher.expires_at) {
            const date = new Date(voucher.expires_at);
            document.getElementById('v_expires_at').value = date.toISOString().split('T')[0];
        } else {
            document.getElementById('v_expires_at').value = '';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeVoucherModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Attach create listener
    document.querySelector('button[onclick="openCreateModal()"]').addEventListener('click', openCreateModal);
</script>
@endsection
