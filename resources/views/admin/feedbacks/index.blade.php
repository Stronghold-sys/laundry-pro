@extends('layouts.admin')

@section('title', 'Feedback & Komplain')

@section('content')
<div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-100 flex justify-between items-center">
        <div>
            <h3 class="text-xl font-bold font-heading mb-2">Masukan Pelanggan</h3>
            <p class="text-slate-500 text-sm">Daftar komplain dan feedback dari pelanggan.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5">Pelanggan</th>
                    <th class="px-8 py-5">Order #</th>
                    <th class="px-8 py-5">Pesan</th>
                    <th class="px-8 py-5">Status</th>
                    <th class="px-8 py-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($feedbacks as $item)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-8 py-5">
                        <div class="font-bold text-slate-900">{{ $item->name }}</div>
                        <div class="text-xs text-slate-500">{{ $item->email }}</div>
                    </td>
                    <td class="px-8 py-5 text-sm font-mono">{{ $item->order_code ?? '-' }}</td>
                    <td class="px-8 py-5">
                        <div class="max-w-xs truncate text-xs text-slate-600" title="{{ $item->message }}">
                            {{ $item->message }}
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $item->status === 'resolved' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right space-x-2">
                        <button type="button" onclick="document.getElementById('modal-{{ $item->id }}').classList.remove('hidden')" class="text-primary font-bold text-sm hover:underline">
                            {{ $item->status === 'resolved' ? 'Lihat' : 'Tanggapi' }}
                        </button>
                        <form action="{{ route('admin.feedbacks.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 font-bold text-sm hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-10 text-center text-slate-400 italic">Belum ada feedback yang masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($feedbacks->count() > 0)
    <div class="p-8 border-t border-slate-50">
        {{ $feedbacks->links() }}
    </div>
    @endif
</div>

<!-- Modals -->
@foreach($feedbacks as $item)
<div id="modal-{{ $item->id }}" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="bg-slate-900 p-6 text-white text-center relative">
            <h3 class="text-xl font-bold font-heading mb-1">Detail Feedback</h3>
            <p class="text-slate-400 text-sm">Dari: {{ $item->name }}</p>
            <button type="button" onclick="document.getElementById('modal-{{ $item->id }}').classList.add('hidden')" class="absolute top-6 right-6 text-slate-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <div class="p-8">
            <div class="space-y-4 mb-8">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Email</p>
                    <p class="text-sm font-bold">{{ $item->email }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">No. Resi</p>
                    <p class="text-sm font-mono">{{ $item->order_code ?? '-' }}</p>
                </div>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Isi Pesan / Komplain</p>
                    <p class="text-sm text-slate-700 italic">"{{ $item->message }}"</p>
                </div>
            </div>

            @if($item->status === 'pending')
            <form action="{{ route('admin.feedbacks.reply', $item->id) }}" method="POST">
                @csrf
                <div class="space-y-2 mb-6">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggapan (Opsional Catatan Internal)</label>
                    <textarea name="admin_reply" rows="3" class="w-full bg-slate-50 border border-slate-100 p-4 rounded-xl outline-none focus:border-primary transition" placeholder="Tuliskan catatan atau hasil follow up..."></textarea>
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-primary/30">
                    Tandai Selesai (Resolved)
                </button>
            </form>
            @else
            <div class="bg-green-50 p-4 rounded-xl border border-green-100">
                <p class="text-[10px] font-bold text-green-600 uppercase tracking-widest mb-2">Tanggapan Admin</p>
                <p class="text-sm text-green-800">{{ $item->admin_reply ?? 'Diselesaikan tanpa catatan.' }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endforeach

@endsection
