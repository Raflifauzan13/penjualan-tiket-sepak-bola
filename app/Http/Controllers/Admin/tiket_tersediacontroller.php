<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\kategori;
use App\Models\pertandingan;
use Illuminate\Http\Request;
use App\Models\tiket_tersedia;
class tiket_tersediacontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiket_tersedias = Tiket_Tersedia::with(['pertandingan', 'kategori'])->get();
        return view('admin.keloladatatikettersedia.index', compact('tiket_tersedias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pertandingans = pertandingan::all();
        $kategoris = kategori::all();
        
        return view('admin.keloladatatikettersedia.create', compact('pertandingans', 'kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pertandingan' => 'required',
            'id_kategori' => 'required',
            'harga' => 'required|min:6',
            'stok' => 'required|min:3|max:5',
        ]);

        tiket_tersedia::create([
            'id_pertandingan' => $request->id_pertandingan,
            'id_kategori' => $request->id_kategori,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('tikettersedia.index')->with('success', 'data tiket tersedia berhasil di tambahkan');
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
        $tiket_tersedias = tiket_tersedia::find($id);
        $pertandingans = pertandingan::all();
        $kategoris = kategori::all();

        return view('admin.keloladatatikettersedia.edit', compact('tiket_tersedias', 'pertandingans', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_pertandingan' => 'required',
            'id_kategori' => 'required',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0'
        ]);

        $tiket = tiket_tersedia::findOrFail($id);
    $tiket->update($request->all());

    return redirect()->route('tikettersedia.index')->with('success', 'Data tiket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tiket_tersedias = tiket_tersedia::find($id);

        // Check if there are any tiket_orders referencing this tiket_tersedia
        $hasOrders = \App\Models\tiket_order::where('selected_tiket_tersedia_id', $id)->exists();

        if ($hasOrders) {
            return redirect()->route('tikettersedia.index')->with('error', 'Tidak dapat menghapus tiket tersedia karena masih ada order terkait.');
        }

        $tiket_tersedias->delete();
        return redirect()->route('tikettersedia.index')->with('success', 'data tiket tersedia berhasil di hapus');
    }
}
