@extends('layouts.customer')

@section('title', 'Pilih Kursi Anda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20" x-data="{ 
    selectedSeats: [],
    toggleSeat(id, nomor) {
        if (this.selectedSeats.includes(id)) {
            this.selectedSeats = this.selectedSeats.filter(s => s !== id);
        } else {
            if (this.selectedSeats.length < 8) {
                this.selectedSeats.push(id);
            } else {
                alert('Maksimal 8 tiket per transaksi');
            }
        }
    }
}">
    <div class="mb-16">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('concert.show', $schedule->concert->id) }}" class="p-2 rounded-full bg-white/5 border border-white/10 hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h2 class="text-sm font-black text-[#ff007a] uppercase tracking-[0.3em] leading-none">Pilihan Tata Letak Venue</h2>
        </div>
        <h1 class="text-5xl md:text-7xl font-black mb-4 uppercase italic tracking-tighter">{{ $schedule->concert->judul }}</h1>
        <p class="text-xl text-gray-500 font-medium">
            <span class="text-white">{{ $schedule->venue }}</span> • {{ \Carbon\Carbon::parse($schedule->tanggal)->format('l, d F Y') }} • {{ substr($schedule->jam_tayang, 0, 5) }}
        </p>
    </div>

    <div class="flex flex-col xl:flex-row gap-16 items-start">
        <!-- Stage & Seat Map -->
        <div class="flex-1 w-full glass p-12 md:p-20 rounded-[3rem] border-white/5 relative overflow-hidden">
            <!-- Decorative Glow -->
            <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-[#ff007a]/20 blur-[120px] rounded-full -z-10"></div>
            
            <!-- Stage -->
            <div class="relative mb-24">
                <div class="w-full h-4 bg-gradient-to-r from-transparent via-white/20 to-transparent rounded-full blur-sm"></div>
                <div class="mt-4 text-center">
                    <span class="text-[10px] font-black text-white/40 uppercase tracking-[0.5em]">Panggung Utama</span>
                </div>
                <!-- Stage Spotlights Simulation -->
                <div class="absolute -top-20 left-1/4 w-[1px] h-40 bg-gradient-to-b from-[#ff007a]/0 via-[#ff007a]/40 to-[#ff007a]/0 rotate-12 blur-md"></div>
                <div class="absolute -top-20 right-1/4 w-[1px] h-40 bg-gradient-to-b from-[#7a00ff]/0 via-[#7a00ff]/40 to-[#7a00ff]/0 -rotate-12 blur-md"></div>
            </div>

            <!-- Seats Grid -->
            <div class="grid grid-cols-5 md:grid-cols-10 gap-4 sm:gap-6 max-w-3xl mx-auto">
                @foreach($schedule->kursis as $kursi)
                    <button 
                        type="button"
                        @click="toggleSeat({{ $kursi->id }}, '{{ $kursi->nomor_kursi }}')"
                        class="aspect-square rounded-2xl flex items-center justify-center text-xs font-black transition-all duration-300 relative group
                        {{ $kursi->status == 'booked' ? 'bg-white/5 text-white/10 border border-white/5 cursor-not-allowed opacity-40' : 'bg-white/10 text-white/60 border border-white/10 hover:border-white/40 hover:scale-110 shadow-lg' }}"
                        :class="selectedSeats.includes({{ $kursi->id }}) ? '!bg-gradient-to-br !from-[#ff007a] !to-[#7a00ff] !border-transparent !text-white !scale-110 !shadow-[0_0_25px_rgba(255,0,122,0.5)] z-10' : ''"
                        {{ $kursi->status == 'booked' ? 'disabled' : '' }}
                    >
                        {{ $kursi->nomor_kursi }}
                        @if($kursi->status == 'available')
                            <div class="absolute inset-0 rounded-2xl bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Legend -->
            <div class="mt-20 flex flex-wrap justify-center gap-8 text-[10px] font-black uppercase tracking-widest">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-white/10 border border-white/10"></div>
                    <span class="text-gray-500">Tersedia</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-gradient-to-r from-[#ff007a] to-[#7a00ff]"></div>
                    <span class="text-white">Dipilih</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-white/5 opacity-40"></div>
                    <span class="text-gray-500">Terjual Habis</span>
                </div>
            </div>
        </div>

        <!-- Checkout Card -->
        <div class="w-full xl:w-[400px]">
            <div class="glass p-10 rounded-[3rem] border-white/10 sticky top-32 shadow-2xl shadow-black/50">
                <h2 class="text-2xl font-black mb-8 uppercase italic tracking-tighter">Ringkasan Pesanan</h2>
                
                <div class="space-y-6 mb-10 pb-10 border-b border-white/5">
                    <div class="flex justify-between items-end">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Acara</span>
                        <span class="text-sm font-black text-white text-right">{{ $schedule->concert->judul }}</span>
                    </div>
                    <div class="flex justify-between items-end">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Harga</span>
                        <span class="text-sm font-black text-white">IDR {{ number_format($schedule->harga_tiket, 0, ',', '.') }} / seat</span>
                    </div>
                    <div class="flex justify-between items-end">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Tiket</span>
                        <span class="text-lg font-black gradient-text" x-text="selectedSeats.length">0</span>
                    </div>
                </div>

                <div class="mb-12">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-black text-white uppercase tracking-[0.2em]">Total Investasi</span>
                        <span class="text-[10px] text-gray-500 italic">Termasuk Pajak</span>
                    </div>
                    <div class="text-5xl font-black tracking-tighter" x-text="'IDR ' + (selectedSeats.length * {{ $schedule->harga_tiket }}/1000).toLocaleString('id-ID') + 'K'">
                        IDR 0K
                    </div>
                </div>

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                    <template x-for="id in selectedSeats" :key="id">
                        <input type="hidden" name="seats[]" :value="id">
                    </template>
                    
                    <button 
                        type="submit" 
                        class="w-full py-5 rounded-2xl bg-white text-black font-black uppercase tracking-widest hover:bg-[#ff007a] hover:text-white transition-all duration-300 disabled:opacity-20 disabled:cursor-not-allowed group flex items-center justify-center gap-3 overflow-hidden relative"
                        :disabled="selectedSeats.length === 0"
                    >
                        <span class="relative z-10">Amankan Tiket</span>
                        <svg class="w-5 h-5 relative z-10 transition-transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </button>
                </form>

                <p class="mt-6 text-[10px] text-center text-gray-500 font-bold uppercase tracking-widest leading-relaxed">
                    Dengan melanjutkan, Anda menyetujui <br> <a href="#" class="text-white hover:underline">Syarat Layanan</a> & <a href="#" class="text-white hover:underline">Kebijakan Pengembalian Dana</a> kami
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
