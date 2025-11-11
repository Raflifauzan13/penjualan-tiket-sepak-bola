<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\tiket;
use App\Models\tiket_order;
use Illuminate\Http\Request;
use App\Models\tiket_tersedia;

class tiket_ordercontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiket_orders = tiket_order::with(['user', 'tiket'])->orderBy('order_date', 'desc')->get();
        return view('admin.keloladataordertiket.index', compact('tiket_orders'));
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
        $request->validate([
            'payment_status' => 'required|in:pending,paid,rejected',
        ]);

        $tiketOrder = tiket_order::findOrFail($id);

        if ($request->payment_status === 'paid' && $tiketOrder->payment_status !== 'paid') {
            // Kurangi stok tiket tersedia ketika admin approve pembayaran
            $tiketTersedia = tiket_tersedia::find($tiketOrder->selected_tiket_tersedia_id);
            if ($tiketTersedia && $tiketTersedia->stok > 0) {
                $tiketTersedia->decrement('stok', 1);

                $tiket = tiket::create([
                    'id_tiket_order' => $tiketOrder->id,
                    'id_tiket_tersedia' => $tiketOrder->selected_tiket_tersedia_id,
                    'tanggal_pembelian' => now(),
                    'harga_yang_dibayarkan' => $tiketOrder->total_amount,
                    'status' => 'belum terpakai',
                ]);
            } else {
                return redirect()->back()->with('error', 'Stok tiket habis, tidak dapat mengapprove pembayaran.');
            }
        } elseif ($request->payment_status !== 'paid' && $tiketOrder->payment_status === 'paid') {
            $tiketTersedia = tiket_tersedia::find($tiketOrder->selected_tiket_tersedia_id);
            if ($tiketTersedia) {
                $tiketTersedia->increment('stok', 1);
            }

            tiket::where('id_tiket_order', $tiketOrder->id)->delete();
        }

        $tiketOrder->update([
            'payment_status' => $request->payment_status,
        ]);

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
