@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <a href="{{ route('admin.concerts.index') }}" class="group inline-flex items-center text-gray-500 hover:text-white transition-colors mb-6">
        <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center mr-4 group-hover:bg-white/10 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </div>
        <span class="text-xs font-black uppercase tracking-widest">Back to Curation</span>
    </a>
    <h1 class="text-4xl font-black uppercase italic tracking-tighter">Edit <span class="gradient-text">Event</span>: {{ $concert->judul }}</h1>
</div>

<div class="glass rounded-[3rem] border-white/5 p-12 max-w-5xl">
    <form action="{{ route('admin.concerts.update', $concert->id) }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Event Identity</label>
                <div class="relative group">
                    <input type="text" name="judul" value="{{ old('judul', $concert->judul) }}" required class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('judul') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Vibe / Genre</label>
                <div class="relative group">
                    <input type="text" name="genre" value="{{ old('genre', $concert->genre) }}" required class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('genre') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Duration (Mins)</label>
                <div class="relative group">
                    <input type="number" name="durasi" value="{{ old('durasi', $concert->durasi) }}" required class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('durasi') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Hype Rating (0-10)</label>
                <div class="relative group">
                    <input type="number" step="0.1" name="rating" value="{{ old('rating', $concert->rating) }}" required class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('rating') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-4">
            <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Event Manifesto</label>
            <div class="relative group">
                <textarea name="deskripsi" required rows="4" class="bg-white/5 border border-white/5 rounded-[2rem] px-8 py-6 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10 leading-relaxed">{{ old('deskripsi', $concert->deskripsi) }}</textarea>
            </div>
            @error('deskripsi') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-6">
            <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Refresh Key Visual</label>
            <div class="flex flex-col md:flex-row gap-8 items-start">
                @if($concert->poster)
                    <div class="relative group/poster w-40 h-56 rounded-2xl overflow-hidden border border-white/10">
                        <img src="{{ asset('storage/'.$concert->poster) }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover/poster:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="text-[8px] font-black uppercase text-white tracking-widest text-center px-4">Current Visual</span>
                        </div>
                    </div>
                @endif
                <div class="flex-1 w-full space-y-4">
                    <div class="relative group">
                        <input type="file" name="poster" class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10 file:mr-6 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-white/10 file:text-white hover:file:bg-white/20">
                    </div>
                    <p class="text-[10px] text-gray-600 font-bold uppercase tracking-wider ml-4 italic">Leave empty to preserve existing visual. Recommended: 1200x1800px</p>
                    @error('poster') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full py-6 rounded-[2rem] bg-gradient-to-r from-[#ff007a] to-[#7a00ff] text-white font-black uppercase tracking-[0.2em] shadow-2xl shadow-pink-500/20 hover:scale-[1.02] transition-all flex items-center justify-center gap-4">
                <span>Update Fabric of Reality</span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
        </div>
    </form>
</div>
@endsection
