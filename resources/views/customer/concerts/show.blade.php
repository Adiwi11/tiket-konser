@extends('layouts.customer')

@section('title', $concert->judul)

@section('content')
<div class="relative pt-20">
    <!-- Immersive Background Wallpaper -->
    <div class="absolute top-0 left-0 w-full h-[70vh] -z-10 bg-black">
        @if($concert->poster)
            <img src="{{ asset('storage/'.$concert->poster) }}" class="w-full h-full object-cover blur-2xl opacity-20 transform scale-110">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-[var(--concert-dark)] to-[var(--concert-dark)]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-16">
            <!-- Left Side: Poster & Quick Info -->
            <div class="w-full lg:w-1/3 flex-shrink-0">
                <div class="sticky top-32">
                    <div class="rounded-[3rem] overflow-hidden shadow-[0_0_80px_rgba(0,0,0,0.8)] border border-white/10 aspect-[3/4] mb-10 group relative">
                        @if($concert->poster)
                            <img src="{{ asset('storage/'.$concert->poster) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $concert->judul }}">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-800 to-black"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="glass p-6 rounded-[2rem] text-center border-white/5">
                            <span class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1 leading-none">Peringkat</span>
                            <span class="text-2xl font-black text-yellow-400">★ {{ $concert->rating }}</span>
                        </div>
                        <div class="glass p-6 rounded-[2rem] text-center border-white/5">
                            <span class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1 leading-none">Durasi</span>
                            <span class="text-2xl font-black text-blue-400">{{ $concert->durasi }}'</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Detailed Info & Ticket Selector -->
            <div class="flex-1">
                <div class="mb-12">
                    <div class="inline-block px-4 py-1.5 rounded-full bg-gradient-to-r from-[#ff007a] to-[#7a00ff] text-[10px] font-black uppercase tracking-[0.2em] mb-6">
                        Acara Langsung
                    </div>
                    <h1 class="text-6xl md:text-8xl font-black mb-8 leading-none tracking-tighter uppercase italic">
                        {{ $concert->judul }}
                    </h1>
                    <div class="flex flex-wrap gap-4 mb-12">
                        @foreach(explode(',', $concert->genre) as $g)
                            <span class="px-6 py-2 rounded-full border border-white/10 bg-white/5 text-sm font-bold text-gray-300">{{ trim($g) }}</span>
                        @endforeach
                    </div>
                    
                    <div class="prose prose-invert max-w-none mb-16">
                        <h2 class="text-sm font-black text-white uppercase tracking-[0.3em] mb-6 flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-gradient-to-r from-[#ff007a] to-[#7a00ff]"></span>
                            Cerita di Balik Konser
                        </h2>
                        <p class="text-xl text-gray-400 leading-relaxed font-medium">
                            {{ $concert->deskripsi }}
                        </p>
                    </div>

                    <div>
                        <h2 class="text-sm font-black text-white uppercase tracking-[0.3em] mb-8 flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-gradient-to-r from-[#ff007a] to-[#7a00ff]"></span>
                            Pilih Pengalaman Anda
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @forelse($concert->schedules as $s)
                                <a href="{{ route('pesan.create', $s->id) }}" class="group relative p-8 rounded-[2.5rem] bg-white/5 border border-white/10 hover:border-[#ff007a]/50 hover:bg-white/10 transition-all duration-500">
                                    <div class="flex justify-between items-start mb-6">
                                        <div>
                                            <span class="block text-xs font-bold text-[#ff007a] uppercase tracking-widest mb-1">{{ $s->venue }}</span>
                                            <span class="text-2xl font-black text-white leading-none">
                                                {{ \Carbon\Carbon::parse($s->tanggal)->format('d M Y') }}
                                            </span>
                                        </div>
                                        <div class="text-right">
                                            <span class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Harga</span>
                                            <span class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500 italic">
                                                IDR {{ number_format($s->harga_tiket/1000, 0) }}K
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10 group-hover:border-transparent group-hover:bg-[#ff007a] transition-all duration-500">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span class="text-sm font-bold text-white">{{ substr($s->jam_tayang, 0, 5) }}</span>
                                        </div>
                                        <div class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center group-hover:bg-white group-hover:text-black transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="col-span-full p-12 rounded-[2.5rem] bg-white/5 border border-white/5 text-center">
                                    <p class="text-gray-500 font-bold uppercase tracking-widest italic opacity-40">Tidak ada jadwal tersedia saat ini</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
