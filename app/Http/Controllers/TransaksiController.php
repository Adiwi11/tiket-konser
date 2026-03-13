<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Schedule;
use App\Models\Kursi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::where('user_id', auth()->id())
            ->with(['schedule.concert', 'details'])
            ->latest()
            ->get();
        return view('customer.tickets.index', compact('transaksis'));
    }

    public function create($schedule_id)
    {
        $schedule = Schedule::with('concert', 'kursis')->findOrFail($schedule_id);
        return view('customer.bookings.create', compact('schedule'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seats' => 'required|array|min:1',
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);
        $total_harga = count($request->seats) * $schedule->harga_tiket;

        try {
            DB::beginTransaction();

            $transaksi = Transaksi::create([
                'user_id' => auth()->id(),
                'schedule_id' => $schedule->id,
                'total_harga' => $total_harga,
                'status_pembayaran' => 'success', // Auto success for simulation
                'kode_booking' => 'BK-' . strtoupper(Str::random(8)),
            ]);

            foreach ($request->seats as $seat_id) {
                $kursi = Kursi::where('schedule_id', $schedule->id)
                    ->where('id', $seat_id)
                    ->where('status', 'available')
                    ->firstOrFail();

                $kursi->update(['status' => 'booked']);

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'nomor_kursi' => $kursi->nomor_kursi,
                    'harga' => $schedule->harga_tiket,
                ]);
            }

            DB::commit();
            return redirect()->route('tiket.index')->with('success', 'Pemesanan berhasil! Tiket Anda telah diterbitkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Critical error during allocation: ' . $e->getMessage());
        }
    }
}
