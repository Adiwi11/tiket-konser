@extends('layouts.customer')

@section('title', 'Konser Mendatang')

@section('content')
<!-- Hero Section -->
<div class="relative h-[85vh] w-full overflow-hidden mb-24">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-[var(--concert-dark)] z-10"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[var(--concert-dark)] via-transparent to-transparent z-10"></div>
    
    @if($concerts->count() > 0)
        <div class="absolute inset-0">
            @if($concerts[0]->poster)
                <img src="{{ asset('storage/'.$concerts[0]->poster) }}" class="w-full h-full object-cover opacity-50 scale-105" alt="Hero">
            @else
                <div class="w-full h-full bg-gradient-to-br from-indigo-900 to-purple-900 opacity-40"></div>
            @endif
        </div>
        <div class="absolute inset-0 z-20 flex flex-col justify-center max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs font-bold uppercase tracking-widest mb-6">
                    <span class="w-2 h-2 rounded-full bg-[#ff007a] animate-pulse"></span>
                    Acara Unggulan
                </div>
                <h1 class="text-6xl md:text-8xl font-black mb-6 leading-tight tracking-tighter uppercase italic">
                    {{ $concerts[0]->judul }}
                </h1>
                <p class="text-xl text-gray-400 mb-10 line-clamp-3 leading-relaxed font-medium">
                    {{ $concerts[0]->deskripsi }}
                </p>
                <div class="flex flex-wrap gap-5">
                    <a href="{{ route('concert.show', $concerts[0]->id) }}" class="px-10 py-4 rounded-full bg-gradient-to-r from-[#ff007a] to-[#7a00ff] text-white font-bold text-lg shadow-2xl shadow-pink-500/40 hover:scale-105 transition-transform flex items-center gap-2">
                        <span>Beli Tiket Sekarang</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                    <button class="px-10 py-4 rounded-full bg-white/5 backdrop-blur-xl border border-white/10 text-white font-bold text-lg hover:bg-white/10 transition-colors">
                        Lihat Detail
                    </button>
                </div>
            </div>
        </div>
    @else
        <div class="absolute inset-0 flex items-center justify-center">
            <h1 class="text-4xl text-gray-500 font-bold uppercase tracking-widest italic opacity-20">Konser Baru Segera Hadir</h1>
        </div>
    @endif
</div>

<!-- Concerts Grid -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between mb-12">
        <div>
            <h2 class="text-sm font-bold gradient-text uppercase tracking-[0.3em] mb-2 leading-none">Eksplorasi</h2>
            <h3 class="text-4xl font-extrabold tracking-tight">Acara <span class="text-gray-500">Mendatang</span></h3>
        </div>
        <div class="flex gap-4">
            <button class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center hover:bg-white/5 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center hover:bg-white/5 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-8 gap-y-12">
        @foreach($concerts as $concert)
        <div class="group relative card-hover">
            <a href="{{ route('concert.show', $concert->id) }}">
                <div class="relative aspect-[4/5] overflow-hidden rounded-[2.5rem] shadow-2xl mb-6 bg-gray-900 border border-white/5">
                    @if($concert->poster)
                        <img src="{{ asset('storage/'.$concert->poster) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 group-hover:rotate-2 group-hover:opacity-60" alt="{{ $concert->judul }}">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-gray-800 to-black flex items-center justify-center p-8">
                            <span class="text-gray-600 font-bold text-center uppercase italic opacity-20">{{ $concert->judul }}</span>
                        </div>
                    @endif
                    
                    <div class="absolute top-6 right-6 z-20">
                        <div class="px-3 py-1.5 rounded-full glass border border-white/20 text-yellow-400 text-xs font-black flex items-center gap-1">
                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M12 .587l3.668 7.431 8.332 1.21-6.001 5.85 1.416 8.296-7.415-3.897-7.415 3.897 1.416-8.296-6.001-5.85 8.332-1.21z"/></svg>
                            {{ $concert->rating }}
                        </div>
                    </div>

                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <div class="absolute bottom-10 left-0 right-0 px-8 translate-y-10 group-hover:translate-y-0 transition-transform duration-500">
                        <span class="inline-block px-8 py-3 rounded-full bg-white text-black font-bold text-sm">Lihat Konser</span>
                    </div>
                </div>
                
                <h3 class="font-extrabold text-2xl mb-1 tracking-tight truncate">{{ $concert->judul }}</h3>
                <p class="text-sm font-bold text-gray-500 uppercase tracking-widest">{{ $concert->genre }}</p>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
