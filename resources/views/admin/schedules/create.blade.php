@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <a href="{{ route('admin.schedules.index') }}" class="group inline-flex items-center text-gray-500 hover:text-white transition-colors mb-6">
        <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center mr-4 group-hover:bg-white/10 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </div>
        <span class="text-xs font-black uppercase tracking-widest">Back to Timeline</span>
    </a>
    <h1 class="text-4xl font-black uppercase italic tracking-tighter">Allocate <span class="gradient-text">New Slot</span></h1>
</div>

<div class="glass rounded-[3rem] border-white/5 p-12 max-w-5xl">
    <form action="{{ route('admin.schedules.store') }}" method="POST" class="space-y-10">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Select Concert</label>
                <div class="relative group">
                    <select name="concert_id" required class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10 appearance-none">
                        <option value="" class="bg-[#111114]">-- Choose Event --</option>
                        @foreach($concerts as $concert)
                            <option value="{{ $concert->id }}" class="bg-[#111114]">{{ $concert->judul }}</option>
                        @endforeach
                    </select>
                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                @error('concert_id') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Hall / Venue</label>
                <div class="relative group">
                    <input type="text" name="venue" required placeholder="e.g. Grand Arena Hall" class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                </div>
                @error('venue') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Experience Date</label>
                <div class="relative group">
                    <input type="date" name="tanggal" required class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10 [color-scheme:dark]">
                </div>
                @error('tanggal') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Start Time (HRS)</label>
                <div class="relative group">
                    <input type="time" name="jam_tayang" required class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10 [color-scheme:dark]">
                </div>
                @error('jam_tayang') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-4">
                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-4">Entry Investment (Price)</label>
                <div class="relative group">
                    <input type="number" name="harga_tiket" required placeholder="e.g. 500000" class="bg-white/5 border border-white/5 rounded-2xl px-6 py-4 w-full focus:outline-none focus:border-[#ff007a]/50 text-sm font-medium transition-all group-hover:bg-white/10">
                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-500 font-black text-[10px]">IDR</div>
                </div>
                @error('harga_tiket') <p class="text-red-500 text-[10px] font-bold uppercase tracking-tight ml-4 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full py-6 rounded-[2rem] bg-gradient-to-r from-[#ff007a] to-[#7a00ff] text-white font-black uppercase tracking-[0.2em] shadow-2xl shadow-pink-500/20 hover:scale-[1.02] transition-all flex items-center justify-center gap-4">
                <span>Finalize Allocation</span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </button>
            <div class="mt-8 flex items-center justify-center gap-2 text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-[10px] font-bold uppercase tracking-widest italic">System will automatically generate seat matrix (Zone A1 - E10)</p>
            </div>
        </div>
    </form>
</div>
@endsection
