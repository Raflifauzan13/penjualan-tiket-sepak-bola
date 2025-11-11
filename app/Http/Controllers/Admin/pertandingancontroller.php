<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\pertandingan;
use Illuminate\Http\Request;

class pertandingancontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = \App\Models\Pertandingan::query();

    // Jika user melakukan pencarian
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('tim_home', 'LIKE', "%$search%")
              ->orWhere('tim_away', 'LIKE', "%$search%")
              ->orWhere('nama_stadium', 'LIKE', "%$search%");
        });
    }

    // Urutkan berdasarkan waktu pertandingan terdekat dari sekarang
    $query->orderByRaw("ABS(TIMESTAMPDIFF(SECOND, NOW(), tanggal_dan_waktu)) ASC");

    $pertandingans = $query->get();

    return view('admin.keloladatapertandingan.index', compact('pertandingans'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pertandingans = pertandingan::all();
        return view('admin.keloladatapertandingan.create', compact('pertandingans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'tim_home' => 'required|string|max:50',
        'tim_away' => 'required|string|max:50',
        'nama_stadium' => 'required|string|max:100',
        'tanggal_dan_waktu' => 'required|date',
        'early_bird_start' => 'required|date',
        'early_bird_end' => 'required|date|after:early_bird_start',
        'normal_sale_start' => 'required|date',
        'normal_sale_end' => 'required|date|after:normal_sale_start',
    ]);

    Pertandingan::create($validated);

    return redirect()->route('pertandingan.index')->with('success', 'Data pertandingan berhasil ditambahkan!');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $pertandingan = Pertandingan::findOrFail($id);
    return view('admin.keloladatapertandingan.edit', compact('pertandingan'));
}

public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'tim_home' => 'required|string|max:50',
        'tim_away' => 'required|string|max:50',
        'nama_stadium' => 'required|string|max:100',
        'tanggal_dan_waktu' => 'required|date',
        'early_bird_start' => 'required|date',
        'early_bird_end' => 'required|date|after:early_bird_start',
        'normal_sale_start' => 'required|date',
        'normal_sale_end' => 'required|date|after:normal_sale_start',
    ]);

    $pertandingan = Pertandingan::findOrFail($id);
    $pertandingan->update($validated);

    return redirect()->route('pertandingan.index')->with('success', 'Data pertandingan berhasil diperbarui!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pertandingans = pertandingan::find($id);
        $pertandingans->delete();
        return redirect()->route('pertandingan.index')->with('success', 'data pertandingan berhasil di hapus');
    }
}
