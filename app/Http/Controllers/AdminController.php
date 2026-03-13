<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'concerts' => Concert::count(),
            'schedules' => Schedule::count(),
            'users' => User::where('role', 'customer')->count(),
            'transaksi' => Transaksi::count(),
            'total_pendapatan' => Transaksi::where('status_pembayaran', 'success')->sum('total_harga'),
        ];

        $recent_transactions = Transaksi::with(['user', 'schedule.concert'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_transactions'));
    }

    public function users()
    {
        $users = User::where('role', 'customer')->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function transaksi()
    {
        $transaksi = Transaksi::with(['user', 'schedule.concert'])->latest()->paginate(10);
        return view('admin.transaksi', compact('transaksi'));
    }

    public function updateStatus(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status_pembayaran' => $request->status,
        ]);

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }
}
