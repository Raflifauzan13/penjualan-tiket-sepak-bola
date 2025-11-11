<?php

namespace App\Http\Controllers\customer;

use App\Models\pertandingan;
use App\Models\tiket_order;
use App\Models\tiket;
use App\Models\tiket_tersedia;
use App\Models\membership;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class belitiketcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pertandingans = pertandingan::all();
        return view('user.jadwal.index', compact('pertandingans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $pertandingan = pertandingan::with('tiket_tersedia.kategori')->findOrFail($id);
        return view('user.jadwal.create', compact('pertandingan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pertandingan_id' => 'required|exists:pertandingans,id',
            'selected_tiket' => 'required|exists:tiket_tersedias,id',
        ]);

        $pertandingan = pertandingan::findOrFail($request->pertandingan_id);
        $user = Auth::user();
        $now = Carbon::now();

        $existingTicket = tiket::whereHas('tiket_order', function($q) use ($user) {
            $q->where('id_user', $user->id);
        })->whereHas('tiket_tersedia', function($q) use ($pertandingan) {
            $q->where('id_pertandingan', $pertandingan->id);
        })->exists();

        if ($existingTicket) {
            return back()->withErrors(['selected_tiket' => 'Anda sudah memiliki tiket untuk pertandingan ini.']);
        }

        $tiketTersedia = tiket_tersedia::findOrFail($request->selected_tiket);
        if ($tiketTersedia->stok < 1) {
            return back()->withErrors(['selected_tiket' => 'Stok tiket habis']);
        }

        $isEarlyBird = $now->between($pertandingan->early_bird_start, $pertandingan->early_bird_end);
        $discountPercent = 0;
        if ($user && method_exists($user, 'hasActiveMembership') && $user->hasActiveMembership()) {
            $activeMembership = $user->memberships()
                ->where('start_date', '<=', $now)
                ->where('end_date', '>=', $now)
                ->first();
            if ($activeMembership && $activeMembership->membership_plan) {
                $discountPercent = $activeMembership->membership_plan->discount_percent ?? 0;
            }
        }

        $originalPrice = $tiketTersedia->harga;
        $discountedPrice = $originalPrice;
        if ($discountPercent > 0 && $isEarlyBird) {
            $discountedPrice = $originalPrice - ($originalPrice * ($discountPercent / 100));
        }

        $tiketOrder = tiket_order::create([
            'id_user' => $user->id,
            'order_date' => $now,
            'payment_method' => 'manual',
            'payment_status' => 'pending',
            'total_amount' => $discountedPrice,
            'selected_tiket_tersedia_id' => $tiketTersedia->id,
        ]);

        return redirect()->route('customer.yourtiket.index')->with('success', 'Order berhasil dibuat. Silakan tunggu konfirmasi dari admin untuk pembayaran.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pertandingan = pertandingan::with('tiket_tersedia.kategori')->findOrFail($id);
        $tiketOrder = null;
        $snap_token = '';

        return view('user.jadwal.create', compact('pertandingan', 'tiketOrder', 'snap_token'));
    }



    // edit, update, destroy tetap kosong untuk sekarang
    public function edit(string $id) { }
    public function update(Request $request, string $id) { }
    public function destroy(string $id) { }
}
