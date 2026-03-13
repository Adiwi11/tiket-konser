@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h1 class="text-4xl font-black uppercase italic tracking-tighter mb-2">Command <span class="gradient-text">Center</span></h1>
    <p class="text-gray-500 font-medium">Powering the next generation of live music experiences.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
    <!-- Stats Cards -->
    <div class="glass p-8 rounded-[2.5rem] border-white/5 relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 blur-3xl rounded-full group-hover:bg-blue-500/20 transition-colors"></div>
        <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
            </div>
            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Active Events</span>
        </div>
        <div class="text-4xl font-black tracking-tighter mb-1">{{ $stats['concerts'] }}</div>
        <p class="text-[10px] font-bold text-gray-600 uppercase">Total Concerts</p>
    </div>

    <div class="glass p-8 rounded-[2.5rem] border-white/5 relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-500/10 blur-3xl rounded-full group-hover:bg-purple-500/20 transition-colors"></div>
        <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Live Slots</span>
        </div>
        <div class="text-4xl font-black tracking-tighter mb-1">{{ $stats['schedules'] }}</div>
        <p class="text-[10px] font-bold text-gray-600 uppercase">Upcoming Schedules</p>
    </div>

    <div class="glass p-8 rounded-[2.5rem] border-white/5 relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-pink-500/10 blur-3xl rounded-full group-hover:bg-pink-500/20 transition-colors"></div>
        <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 rounded-2xl bg-pink-500/10 flex items-center justify-center text-pink-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Total Sales</span>
        </div>
        <div class="text-4xl font-black tracking-tighter mb-1">{{ $stats['transaksi'] }}</div>
        <p class="text-[10px] font-bold text-gray-600 uppercase">Processed Bookings</p>
    </div>

    <div class="glass p-8 rounded-[2.5rem] border-white/5 relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-green-500/10 blur-3xl rounded-full group-hover:bg-green-500/20 transition-colors"></div>
        <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 rounded-2xl bg-green-500/10 flex items-center justify-center text-green-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Revenue</span>
        </div>
        <div class="text-4xl font-black tracking-tighter mb-1">IDR {{ number_format($stats['total_pendapatan']/1000000, 1) }}M</div>
        <p class="text-[10px] font-bold text-gray-600 uppercase">Market Growth</p>
    </div>
</div>

<div class="glass rounded-[3rem] border-white/5 overflow-hidden">
    <div class="p-10 border-b border-white/5 flex justify-between items-center">
        <h2 class="text-2xl font-black uppercase italic tracking-tighter">Global <span class="text-gray-500">Feed</span></h2>
        <a href="{{ route('admin.transaksi') }}" class="px-6 py-2 rounded-full bg-white/5 border border-white/5 text-[10px] font-black uppercase tracking-widest hover:bg-white/10 transition-all">View All Activity</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-white/5">
                    <th class="px-10 py-6">Identity</th>
                    <th class="px-10 py-6">Event</th>
                    <th class="px-10 py-6">Timestamp</th>
                    <th class="px-10 py-6">Investment</th>
                    <th class="px-10 py-6 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($recent_transactions as $t)
                <tr class="group hover:bg-white/[0.02] transition-colors">
                    <td class="px-10 py-8">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center font-black text-xs text-gray-400 group-hover:bg-[#ff007a]/10 group-hover:text-[#ff007a] transition-all">
                                {{ substr($t->user->name, 0, 1) }}
                            </div>
                            <span class="font-bold text-white">{{ $t->user->name }}</span>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <span class="font-black uppercase italic tracking-tighter text-gray-300">{{ $t->schedule->concert->judul }}</span>
                    </td>
                    <td class="px-10 py-8">
                        <span class="text-xs font-bold text-gray-500">{{ $t->created_at->format('d M Y, H:i') }}</span>
                    </td>
                    <td class="px-10 py-8">
                        <span class="font-black text-white italic">IDR {{ number_format($t->total_harga, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-10 py-8 text-right">
                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest 
                            {{ $t->status_pembayaran == 'success' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : ($t->status_pembayaran == 'pending' ? 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20') }}">
                            {{ $t->status_pembayaran }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
