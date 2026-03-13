@extends('layouts.admin')

@section('content')
<div class="mb-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div>
        <h2 class="text-[10px] font-black text-[#ff007a] uppercase tracking-[0.3em] mb-2 leading-none">Curation</h2>
        <h1 class="text-4xl font-black uppercase italic tracking-tighter">Venue & <span class="gradient-text">Events</span></h1>
    </div>
    <div class="flex items-center gap-4">
        <form action="{{ route('admin.concerts.index') }}" method="GET" class="relative group">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search concerts..." class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-64 focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
            <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>
        <a href="{{ route('admin.concerts.create') }}" class="px-8 py-4 rounded-2xl bg-white text-black font-black uppercase tracking-widest hover:bg-[#ff007a] hover:text-white transition-all shadow-xl shadow-white/5 flex items-center gap-3 group">
            <span>Deploy New Concert</span>
            <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mb-12">
    @foreach ($concerts as $concert)
    <div class="glass rounded-[2.5rem] border-white/5 overflow-hidden group hover:border-[#ff007a]/30 transition-all duration-500 flex flex-col">
        <div class="relative h-64 overflow-hidden">
            @if($concert->poster)
                <img src="{{ asset('storage/'.$concert->poster) }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition duration-700">
            @else
                <div class="w-full h-full bg-gradient-to-br from-gray-800 to-black"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-[#111114] via-transparent to-transparent"></div>
            
            <div class="absolute top-6 right-6">
                <div class="px-3 py-1 rounded-full glass border border-white/10 text-yellow-500 text-[10px] font-black flex items-center gap-1">
                    ★ {{ $concert->rating }}
                </div>
            </div>
            
            <div class="absolute bottom-6 left-8 right-8">
                <span class="block text-[10px] font-black text-[#ff007a] uppercase tracking-widest mb-1">{{ $concert->genre }}</span>
                <h3 class="text-2xl font-black uppercase italic tracking-tighter text-white truncate">{{ $concert->judul }}</h3>
            </div>
        </div>
        
        <div class="p-8 flex-1 flex flex-col">
            <p class="text-xs text-gray-500 font-medium mb-8 line-clamp-2 leading-relaxed">
                {{ $concert->deskripsi }}
            </p>
            
            <div class="mt-auto flex items-center justify-between pt-6 border-t border-white/5">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.concerts.edit', $concert->id) }}" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-white/10 hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </a>
                    <form action="{{ route('admin.concerts.destroy', $concert->id) }}" method="POST" onsubmit="return confirm('Archive this concert?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-10 h-10 rounded-xl bg-red-500/5 flex items-center justify-center text-red-500/50 hover:bg-red-500/10 hover:text-red-500 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-black text-gray-600 uppercase">{{ $concert->durasi }}' Mins</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-8">
    {{ $concerts->links() }}
</div>
@endsection
