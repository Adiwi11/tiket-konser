@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h2 class="text-[10px] font-black text-[#ff007a] uppercase tracking-[0.3em] mb-2 leading-none">Financials</h2>
    <h1 class="text-4xl font-black uppercase italic tracking-tighter">Bookings & <span class="gradient-text">Revenue</span></h1>
</div>

<div class="glass rounded-[3rem] border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-white/5">
                    <th class="px-10 py-6">Identity / Code</th>
                    <th class="px-10 py-6">Customer</th>
                    <th class="px-10 py-6">Event / Schedule</th>
                    <th class="px-10 py-6">Investment</th>
                    <th class="px-10 py-6">Status</th>
                    <th class="px-10 py-6 text-right">Settlement</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($transaksi as $t)
                <tr class="group hover:bg-white/[0.02] transition-colors">
                    <td class="px-10 py-8">
                        <div class="font-black font-mono text-xs text-[#ff007a] tracking-widest">{{ $t->kode_booking }}</div>
                        <div class="text-[10px] font-bold text-gray-600 uppercase mt-1">Ref: #{{ $t->id }}</div>
                    </td>
                    <td class="px-10 py-8">
                        <div class="font-black uppercase italic tracking-tighter text-white">{{ $t->user->name }}</div>
                        <div class="text-[10px] font-bold text-gray-500 lowercase mt-1 tracking-widest">{{ $t->user->email }}</div>
                    </td>
                    <td class="px-10 py-8">
                        <div class="font-black uppercase italic tracking-tighter text-white">{{ $t->schedule->concert->judul }}</div>
                        <div class="text-[10px] font-bold text-gray-500 uppercase mt-1 tracking-widest">{{ \Carbon\Carbon::parse($t->schedule->tanggal)->format('d M Y') }}</div>
                    </td>
                    <td class="px-10 py-8">
                        <div class="text-sm font-black text-white italic">IDR {{ number_format($t->total_harga, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-10 py-8">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest
                            {{ $t->status_pembayaran == 'success' ? 'bg-green-500/10 text-green-500' : ($t->status_pembayaran == 'pending' ? 'bg-yellow-500/10 text-yellow-500' : 'bg-red-500/10 text-red-500') }}">
                            {{ strtoupper($t->status_pembayaran) }}
                        </span>
                    </td>
                    <td class="px-10 py-8 text-right">
                        <form action="{{ route('admin.transaksi.status', $t->id) }}" method="POST" class="inline-block relative">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="bg-white/5 border border-white/10 rounded-xl text-[10px] font-black uppercase tracking-widest px-4 py-2 focus:outline-none focus:border-[#ff007a]/50 appearance-none text-gray-400 hover:text-white transition-all cursor-pointer">
                                <option value="pending" {{ $t->status_pembayaran == 'pending' ? 'selected' : '' }} class="bg-[#111114]">Pending</option>
                                <option value="success" {{ $t->status_pembayaran == 'success' ? 'selected' : '' }} class="bg-[#111114]">Success</option>
                                <option value="failed" {{ $t->status_pembayaran == 'failed' ? 'selected' : '' }} class="bg-[#111114]">Failed</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-8 border-t border-white/5">
        {{ $transaksi->links() }}
    </div>
</div>
@endsection
