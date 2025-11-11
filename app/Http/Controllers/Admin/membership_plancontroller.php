<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\membership_plan;
use Illuminate\Http\Request;

class membership_plancontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $membership_plans = membership_plan::all();
        return view('admin.datamembershipplan.index', compact('membership_plans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $membership_plans = membership_plan::all();
        return view('admin.datamembershipplan.create', compact('membership_plans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:3|max:100',
            'harga' => 'required',
            'durasi_perbulan' => 'required',
            'discount_percent' => 'required',
            'early_access_day' => 'required',
        ]);

        membership_plan::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'durasi_perbulan' => $request->durasi_perbulan,
            'discount_percent' => $request->discount_percent,
            'early_access_day' => $request->early_access_day,
        ]);

        return redirect()->route('datamembershipplan.index')->with('success', 'data berhasil di tambahkan');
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
        $membership_plans = membership_plan::findOrFail($id);
        return view('admin.datamembershipplan.edit', compact('membership_plans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    // Validasi input
    $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'durasi_perbulan' => 'required|integer',
        'discount_percent' => 'required|numeric',
        'early_access_day' => 'required|integer',
    ]);

    // Ambil data berdasarkan ID
    $membership_plan = membership_plan::findOrFail($id);

    // Update data
    $membership_plan->update([
        'nama' => $request->nama,
        'harga' => $request->harga,
        'durasi_perbulan' => $request->durasi_perbulan,
        'discount_percent' => $request->discount_percent,
        'early_access_day' => $request->early_access_day,
    ]);

    // Redirect kembali ke halaman index dengan pesan sukses
    return redirect()->route('datamembershipplan.index')
                     ->with('success', 'Data membership plan berhasil diperbarui.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $membership_plans = membership_plan::find($id);
        $membership_plans->delete();
        return redirect()->route('datamembershipplan.index')->with('success', 'data membership plan dihapus');
    }
}
