<?php

namespace App\Http\Controllers\customer;

use App\Models\pertandingan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon; // tambahkan ini

class userdashboardcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil waktu sekarang
        $pertandingans = pertandingan::all();

        return view('user.dashboard', compact('pertandingans'));
    }

    public function profil()
    {
        $user = auth()->user();
        return view('user.profil.index', compact('user'));
    }

    public function changepassword()
    {
        return view('user.profil.change');
    }

    public function updateprofil(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = auth()->user();

        // Update name
        $user->name = $request->name;
        $user->save();

        return redirect()->route('user.profil')->with('success', 'Nama berhasil diubah.');
    }

    public function updatepassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'password'              => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        // Cek apakah password lama sesuai
        if (!\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        // Update password baru
        $user->password = \Hash::make($request->password);
        $user->save();

        return redirect()->route('user.profil')->with('success', 'Kata sandi berhasil diubah.');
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
