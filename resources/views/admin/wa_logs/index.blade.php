@extends('layouts.admin')

@section('title', 'WhatsApp Delivery Logs')

@section('content')
<div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-100">
        <h3 class="text-xl font-bold font-heading mb-2">Log Pengiriman WhatsApp</h3>
        <p class="text-slate-500 text-sm">Pantau status pengiriman notifikasi otomatis ke pelanggan.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5">Waktu</th>
                    <th class="px-8 py-5">Tujuan</th>
                    <th class="px-8 py-5">Pesan</th>
                    <th class="px-8 py-5">Status</th>
                    <th class="px-8 py-5">Error / Response</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($logs as $log)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-8 py-5 text-xs text-slate-500">
                        {{ $log->created_at ? $log->created_at->format('d M Y, H:i') : $log->sent_at }}
                    </td>
                    <td class="px-8 py-5 font-bold text-slate-900">{{ $log->phone }}</td>
                    <td class="px-8 py-5">
                        <div class="max-w-xs truncate text-xs text-slate-600" title="{{ $log->message }}">
                            {{ $log->message }}
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $log->status === 'success' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ $log->status }}
                        </span>
                    </td>
                    <td class="px-8 py-5">
                        @if($log->error_message)
                        <div class="text-[10px] font-mono bg-slate-100 p-2 rounded max-w-xs overflow-auto max-h-20">
                            {{ $log->error_message }}
                        </div>
                        @else
                        <span class="text-slate-300">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="p-8 border-t border-slate-50">
        {{ $logs->links() }}
    </div>
</div>
@endsection
