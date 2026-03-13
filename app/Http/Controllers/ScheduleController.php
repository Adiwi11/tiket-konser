<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Concert;
use App\Models\Kursi;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('concert')->latest()->paginate(10);
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $concerts = Concert::all();
        return view('admin.schedules.create', compact('concerts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'concert_id' => 'required|exists:concerts,id',
            'venue' => 'required',
            'tanggal' => 'required|date',
            'jam_tayang' => 'required',
            'harga_tiket' => 'required|integer',
        ]);

        $schedule = Schedule::create($request->all());

        // Auto create kursis (A1-E10)
        $rows = ['A', 'B', 'C', 'D', 'E'];
        foreach ($rows as $row) {
            for ($i = 1; $i <= 10; $i++) {
                Kursi::create([
                    'schedule_id' => $schedule->id,
                    'nomor_kursi' => $row . $i,
                    'status' => 'available',
                ]);
            }
        }

        return redirect()->route('admin.schedules.index')->with('success', 'Experience slot successfully allocated.');
    }

    public function edit(Schedule $schedule)
    {
        $concerts = Concert::all();
        return view('admin.schedules.edit', compact('schedule', 'concerts'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'concert_id' => 'required|exists:concerts,id',
            'venue' => 'required',
            'tanggal' => 'required|date',
            'jam_tayang' => 'required',
            'harga_tiket' => 'required|integer',
        ]);

        $schedule->update($request->all());

        return redirect()->route('admin.schedules.index')->with('success', 'Experience slot successfully updated.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Experience slot successfully removed.');
    }
}
