<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConcertController extends Controller
{
    public function index(Request $request)
    {
        $query = Concert::query();

        if ($request->has('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $concerts = $query->latest()->paginate(10);
        return view('admin.concerts.index', compact('concerts'));
    }

    public function create()
    {
        return view('admin.concerts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'genre' => 'required',
            'durasi' => 'required|integer',
            'rating' => 'required|numeric',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Concert::create($data);

        return redirect()->route('admin.concerts.index')->with('success', 'Event identity successfully deployed.');
    }

    public function show($id)
    {
        $concert = Concert::with('schedules')->findOrFail($id);
        return view('customer.concerts.show', compact('concert'));
    }

    public function edit(Concert $concert)
    {
        return view('admin.concerts.edit', compact('concert'));
    }

    public function update(Request $request, Concert $concert)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'genre' => 'required',
            'durasi' => 'required|integer',
            'rating' => 'required|numeric',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('poster')) {
            if ($concert->poster) {
                Storage::disk('public')->delete($concert->poster);
            }
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $concert->update($data);

        return redirect()->route('admin.concerts.index')->with('success', 'Event identity successfully updated.');
    }

    public function destroy(Concert $concert)
    {
        if ($concert->poster) {
            Storage::disk('public')->delete($concert->poster);
        }
        $concert->delete();

        return redirect()->route('admin.concerts.index')->with('success', 'Event identity successfully purged.');
    }
}
