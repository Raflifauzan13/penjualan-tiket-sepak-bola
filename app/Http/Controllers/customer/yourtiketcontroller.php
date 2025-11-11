<?php

namespace App\Http\Controllers\customer;

use App\Models\tiket_order;
use App\Models\tiket;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class yourtiketcontroller extends Controller
{
    /**
     * Display a listing of the user's tickets.
     */
    public function index()
    {
        $user = Auth::user();

        // First, update any expired tickets based on match time
        $this->expirePastMatchTickets($user->id);

        // Get all user's ticket orders (both pending and paid)
        $tiketOrders = tiket_order::with([
            'tiket.tiket_tersedia.pertandingan',
            'tiket.tiket_tersedia.kategori',
            'user.memberships.membership_plan'
        ])
        ->where('id_user', $user->id)
        ->whereHas('tiket.tiket_tersedia', function($q) {
            $q->whereNull('deleted_at');
        })
        ->orderBy('order_date', 'desc')
        ->get();

        return view('user.yourtiket.index', compact('tiketOrders'));
    }

    /**
     * Display the specified ticket detail.
     */
    public function show($id)
    {
        $user = Auth::user();

        // Get specific ticket with all related data - only approved orders
        $tiketOrder = tiket_order::with([
            'tiket.tiket_tersedia.pertandingan',
            'tiket.tiket_tersedia.kategori',
            'user'
        ])
        ->where('id_user', $user->id)
        ->where('id', $id)
        ->where('payment_status', 'paid') // Only approved orders
        ->whereHas('tiket.tiket_tersedia', function($q) {
            $q->whereNull('deleted_at');
        })
        ->firstOrFail();

    // We no longer generate a QR code; barcode is generated client-side from tiket kode
    return view('user.yourtiket.show', compact('tiketOrder'));
    }

    /**
     * Expire tickets for matches that have already passed
     */
    private function expirePastMatchTickets($userId)
    {
        // Get all user's tickets that are still "belum terpakai" but match has passed
        $expiredTickets = tiket::whereHas('tiket_order', function($query) use ($userId) {
            $query->where('id_user', $userId)
                  ->where('payment_status', 'paid');
        })
        ->where('status', 'belum terpakai')
        ->whereHas('tiket_tersedia.pertandingan', function($query) {
            $query->where('tanggal_dan_waktu', '<', Carbon::now());
        })
        ->get();

        // Update status to expired
        foreach ($expiredTickets as $ticket) {
            $ticket->status = 'expired';
            $ticket->save();
        }
    }
}
