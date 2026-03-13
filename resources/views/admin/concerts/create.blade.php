@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <a href="{{ route('admin.concerts.index') }}" class="group inline-flex items-center text-gray-500 hover:text-white transition-colors mb-6">
        <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center mr-4 group-hover:bg-white/10 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </div>
        <span class="text-xs font-black uppercase tracking-widest">Back to Curation</span>
    </a>
    <h1 class="text-4xl font-black uppercase italic tracking-tighter">Deploy <span class="gradient-text">New Event</span></h1>
</div>

<div class="glass rounded-[3rem] border-white/5 p-12 max-w-5xl">
    <form action="{{ route('admin.concerts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Event Identity</label>
                <div class="relative group">
                    <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="e.g. Neon Nights 2026" class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('judul') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Vibe / Genre</label>
                <div class="relative group">
                    <input type="text" name="genre" value="{{ old('genre') }}" required placeholder="e.g. Melodic Techno, Indie Pop" class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('genre') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Duration (Mins)</label>
                <div class="relative group">
                    <input type="number" name="durasi" value="{{ old('durasi') }}" required placeholder="120" class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('durasi') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Hype Rating (0-10)</label>
                <div class="relative group">
                    <input type="number" step="0.1" name="rating" value="{{ old('rating') }}" required placeholder="9.5" class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('rating') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-4">
            <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Event Manifesto</label>
            <div class="relative group">
                <textarea name="deskripsi" required rows="4" placeholder="Describe the immersive experience..." class="bg-white/5 border border-white/5 rounded-[2rem] px-8 py-6 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10 leading-relaxed">{{ old('deskripsi') }}</textarea>
            </div>
            @error('deskripsi') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-4">
            <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Key Visual (Poster)</label>
            <div class="relative group">
                <input type="file" name="poster" class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10 file:mr-6 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-white/10 file:text-white hover:file:bg-white/20">
            </div>
            <p class="text-[10px] text-gray-600 font-bold uppercase tracking-wider ml-4 mt-2 italic">Recommended size: 1200x1800px (JPG/PNG)</p>
            @error('poster') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full py-6 rounded-[2rem] bg-gradient-to-r from-[#ff007a] to-[#7a00ff] text-white font-black uppercase tracking-[0.2em] shadow-2xl shadow-pink-500/20 hover:scale-[1.02] transition-all flex items-center justify-center gap-4">
                <span>Deploy to Universe</span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </button>
        </div>
    </form>
</div>
@endsection
