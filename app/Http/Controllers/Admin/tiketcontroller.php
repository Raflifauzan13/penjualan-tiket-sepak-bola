<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\tiket;
use App\Models\tiket_order;
use App\Models\tiket_tersedia;
use App\Models\User;
use Illuminate\Http\Request;

class tiketcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiket_tersedia = tiket_tersedia::all();
        $tiket_order = tiket_order::all();
        $users = User::all();
        $tikets = tiket::all();
        return view('admin.keloladatatiket.index', compact('tikets','tiket_tersedia', 'tiket_order', 'users' ));
    }

    // Halaman scan untuk scanner
    public function scan()
    {
        // Jika Anda ingin scanner melihat data tiket terbatas, ambil data yang dibutuhkan saja
        $tikets = tiket::select('kode_tiket','status')->get();
        return view('tiket.scan', compact('tikets'));
    }

    /**
     * Verify scanned kode and mark ticket as used if valid.
     */
    public function verifyScan(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
        ]);

        $kode = $request->input('kode');

        $tiket = tiket::where('kode_tiket', $kode)->with('tiket_tersedia.pertandingan')->first();

        if (! $tiket) {
            return redirect()->back()->with('error', 'Kode tiket tidak ditemukan.');
        }

        // Check if match already finished -> expire ticket
        $pertandingan = optional($tiket->tiket_tersedia)->pertandingan;
        if ($pertandingan) {
            $matchTime = \Carbon\Carbon::parse($pertandingan->tanggal_dan_waktu);
            if (now()->greaterThan($matchTime)) {
                $tiket->status = 'expired';
                $tiket->save();
                return redirect()->back()->with('error', 'Tiket sudah kedaluwarsa (pertandingan telah selesai).');
            }
        }

        if ($tiket->status === 'terpakai') {
            return redirect()->back()->with('error', 'Tiket sudah digunakan sebelumnya.');
        }

        if ($tiket->status === 'expired') {
            return redirect()->back()->with('error', 'Tiket sudah kedaluwarsa.');
        }

        // Mark as used
        $tiket->status = 'terpakai';
        $tiket->save();

        return redirect()->back()->with('success', 'Verifikasi berhasil: tiket ditandai TERPAKAI.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
