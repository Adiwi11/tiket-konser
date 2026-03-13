@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h2 class="text-[10px] font-black text-[#ff007a] uppercase tracking-[0.3em] mb-2 leading-none">Ecosystem</h2>
    <h1 class="text-4xl font-black uppercase italic tracking-tighter">Community <span class="gradient-text">Base</span></h1>
</div>

<div class="glass rounded-[3rem] border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-white/5">
                    <th class="px-10 py-6">Member Identity</th>
                    <th class="px-10 py-6">Digital Address</th>
                    <th class="px-10 py-6">Joined Since</th>
                    <th class="px-10 py-6">Engagement</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($users as $user)
                <tr class="group hover:bg-white/[0.02] transition-colors">
                    <td class="px-10 py-8">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#ff007a] to-[#7a00ff] flex items-center justify-center text-white font-black uppercase italic tracking-tighter text-xs shadow-lg shadow-pink-500/20">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="font-black uppercase italic tracking-tighter text-white">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <span class="text-xs font-bold text-gray-400 font-mono tracking-tight">{{ $user->email }}</span>
                    </td>
                    <td class="px-10 py-8">
                        <div class="text-[10px] font-black text-gray-500 uppercase tracking-widest">{{ $user->created_at->format('d M Y') }}</div>
                    </td>
                    <td class="px-10 py-8">
                        <span class="px-4 py-2 rounded-xl bg-[#ff007a]/5 border border-[#ff007a]/10 text-[10px] font-black uppercase tracking-widest text-[#ff007a] italic">
                            {{ $user->transaksis->count() }} Deployments
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-8 border-t border-white/5">
        {{ $users->links() }}
    </div>
</div>
@endsection
