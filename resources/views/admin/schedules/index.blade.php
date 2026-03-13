@extends('layouts.admin')

@section('content')
<div class="mb-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div>
        <h2 class="text-[10px] font-black text-[#ff007a] uppercase tracking-[0.3em] mb-2 leading-none">Timeline</h2>
        <h1 class="text-4xl font-black uppercase italic tracking-tighter">Experience <span class="gradient-text">Schedules</span></h1>
    </div>
    <a href="{{ route('admin.schedules.create') }}" class="px-8 py-4 rounded-2xl bg-white text-black font-black uppercase tracking-widest hover:bg-[#ff007a] hover:text-white transition-all shadow-xl shadow-white/5 flex items-center gap-3 group">
        <span>Allocate Slot</span>
        <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </a>
</div>

<div class="glass rounded-[3rem] border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-white/5">
                    <th class="px-10 py-6">Concert Event</th>
                    <th class="px-10 py-6">Venue / Hall</th>
                    <th class="px-10 py-6">Date & Time</th>
                    <th class="px-10 py-6">Ticket Entry</th>
                    <th class="px-10 py-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($schedules as $s)
                <tr class="group hover:bg-white/[0.02] transition-colors">
                    <td class="px-10 py-8">
                        <div class="flex items-center gap-4">
                            @if($s->concert->poster)
                                <img src="{{ asset('storage/'.$s->concert->poster) }}" class="w-10 h-14 object-cover rounded-lg border border-white/10 group-hover:scale-110 transition-transform">
                            @else
                                <div class="w-10 h-14 bg-white/5 rounded-lg border border-white/10 flex items-center justify-center text-[10px] text-gray-600 font-black">N/A</div>
                            @endif
                            <div>
                                <div class="font-black uppercase italic tracking-tighter text-white">{{ $s->concert->judul }}</div>
                                <div class="text-[10px] font-bold text-[#ff007a] uppercase tracking-widest">{{ $s->concert->genre }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <span class="text-xs font-bold text-gray-400">{{ $s->venue }}</span>
                    </td>
                    <td class="px-10 py-8">
                        <div class="text-xs font-bold text-white">{{ \Carbon\Carbon::parse($s->tanggal)->format('d M Y') }}</div>
                        <div class="text-[10px] font-black text-gray-500 uppercase tracking-widest">{{ substr($s->jam_tayang, 0, 5) }} HRS</div>
                    </td>
                    <td class="px-10 py-8">
                        <div class="text-sm font-black text-white italic">IDR {{ number_format($s->harga_tiket, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-10 py-8 text-right">
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('admin.schedules.edit', $s->id) }}" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-white/10 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.schedules.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Archive this slot?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-10 h-10 rounded-xl bg-red-500/5 flex items-center justify-center text-red-500/50 hover:bg-red-500/10 hover:text-red-500 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-8 border-t border-white/5">
        {{ $schedules->links() }}
    </div>
</div>
@endsection
