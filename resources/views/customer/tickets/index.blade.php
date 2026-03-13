@extends('layouts.customer')

@section('title', 'Tiket Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="mb-16">
        <h2 class="text-sm font-black text-[#ff007a] uppercase tracking-[0.3em] leading-none mb-4">Koleksi Anda</h2>
        <h1 class="text-5xl md:text-7xl font-black mb-4 uppercase italic tracking-tighter">Tiket <span class="gradient-text">Saya</span></h1>
        <p class="text-xl text-gray-500 font-medium">Kelola pengalaman musik langsung yang akan datang.</p>
    </div>

    <div class="space-y-12">
        @forelse($transaksis as $t)
            <div class="relative group">
                <!-- Decorative Glow behind ticket -->
                <div class="absolute -inset-1 bg-gradient-to-r from-[#ff007a] to-[#7a00ff] rounded-[3rem] blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                
                <div class="relative glass rounded-[3rem] overflow-hidden border-white/10 flex flex-col lg:flex-row h-full lg:h-72">
                    <!-- Ticket Pass Left: Concert Visuals -->
                    <div class="lg:w-1/4 h-48 lg:h-full relative overflow-hidden flex-shrink-0">
                        @if($t->schedule->concert->poster)
                            <img src="{{ asset('storage/'.$t->schedule->concert->poster) }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-800 to-black"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 left-8">
                            <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/20 text-[10px] font-black uppercase tracking-widest text-white">Tiket Acara</span>
                        </div>
                    </div>

                    <!-- Ticket Pass Middle: Details -->
                    <div class="flex-1 p-10 flex flex-col justify-between border-y lg:border-y-0 lg:border-x border-white/5">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-3xl font-black uppercase italic tracking-tighter mb-2">{{ $t->schedule->concert->judul }}</h2>
                                <div class="flex flex-wrap gap-4 text-xs font-bold uppercase tracking-widest text-gray-500">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-[#ff007a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ $t->schedule->venue }}
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-[#7a00ff]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ \Carbon\Carbon::parse($t->schedule->tanggal)->format('d M Y') }} • {{ substr($t->schedule->jam_tayang, 0, 5) }}
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="block text-[10px] font-black text-white/40 uppercase tracking-[0.3em] mb-1">Ref Pemesanan</span>
                                <span class="text-xl font-black font-mono text-white">{{ $t->kode_booking }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @foreach($t->details as $d)
                                <div class="px-4 py-2 rounded-xl bg-white/5 border border-white/10 flex items-center gap-2">
                                    <svg class="w-3 h-3 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a1 1 0 00-2 0v12a1 1 0 002 0V4zM9 4a1 1 0 00-2 0v12a1 1 0 002 0V4zM13 4a1 1 0 00-2 0v12a1 1 0 002 0V4zM17 4a1 1 0 00-2 0v12a1 1 0 002 0V4z"></path></svg>
                                    <span class="text-xs font-black text-white">Zona {{ $d->nomor_kursi }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Ticket Pass Right: Status -->
                    <div class="lg:w-1/4 p-10 flex flex-col justify-between items-end bg-white/5">
                        <div class="text-right">
                            <span class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-3">Status</span>
                            <div class="px-4 py-1.5 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-[10px] font-black uppercase tracking-widest inline-flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                {{ $t->status_pembayaran }}
                            </div>
                        </div>
                        
                        <div class="text-right w-full">
                            <span class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Total Dibayar</span>
                            <div class="text-2xl font-black text-white tracking-tighter">IDR {{ number_format($t->total_harga/1000, 0) }}K</div>
                        </div>

                        <button class="w-full mt-6 py-3 rounded-2xl bg-white text-black text-xs font-black uppercase tracking-widest hover:bg-[#ff007a] hover:text-white transition-all">Unduh Tiket Elektronik</button>
                    </div>
                </div>
                
                <!-- Ticket Stub Cutout Simulation (Left) -->
                <div class="hidden lg:block absolute left-1/4 top-0 bottom-0 w-[1px] border-l border-dashed border-white/20 z-20"></div>
                <div class="hidden lg:block absolute left-1/4 top-0 -translate-y-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-[var(--concert-dark)] border-b border-white/10 z-30"></div>
                <div class="hidden lg:block absolute left-1/4 bottom-0 translate-y-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-[var(--concert-dark)] border-t border-white/10 z-30"></div>
            </div>
        @empty
            <div class="glass border-dashed border-white/10 rounded-[4rem] p-24 text-center">
                <div class="w-32 h-32 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-10 border border-white/5 relative">
                    <svg class="w-12 h-12 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    <div class="absolute -top-2 -right-2 w-8 h-8 bg-[#ff007a] rounded-full flex items-center justify-center text-xs font-bold text-white shadow-lg">0</div>
                </div>
                <h3 class="text-4xl font-black uppercase italic tracking-tighter mb-4 text-gray-700">Belakang Panggung Kosong</h3>
                <p class="text-xl text-gray-500 font-medium mb-12 max-w-lg mx-auto leading-relaxed">Sepertinya Anda belum memesan tiket untuk acara apa pun yang akan datang.</p>
                <a href="{{ route('home') }}" class="inline-flex px-12 py-5 rounded-full bg-gradient-to-r from-[#ff007a] to-[#7a00ff] text-white font-black uppercase tracking-widest shadow-2xl shadow-pink-500/20 hover:scale-105 transition-transform">Jelajahi Konser</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
