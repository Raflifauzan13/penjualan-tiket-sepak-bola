<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\tiket;
use App\Models\tiket_order;
use App\Models\pertandingan;
use App\Models\membership;

class dashboardcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Summary metrics
        $usersCount = User::count();
        $ticketsCount = tiket::count();
        $revenueTotal = (float) tiket::sum('harga_yang_dibayarkan');
        $todayRevenue = (float) tiket::whereDate('tanggal_pembelian', Carbon::today())->sum('harga_yang_dibayarkan');

        // Tickets grouped by status
        $ticketsByStatus = tiket::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Upcoming matches
        $upcomingMatches = pertandingan::where('tanggal_dan_waktu', '>=', Carbon::now())
            ->orderBy('tanggal_dan_waktu')
            ->take(5)
            ->get();

        // Recent orders
        $recentOrders = tiket_order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Active members (current date within membership start/end)
        $activeMembers = membership::whereDate('start_date', '<=', Carbon::today())
            ->whereDate('end_date', '>=', Carbon::today())
            ->count();

        // Sales per match (tickets sold and revenue grouped by pertandingan)
        $salesByMatch = DB::table('tikets')
            ->join('tiket_tersedias', 'tikets.id_tiket_tersedia', '=', 'tiket_tersedias.id')
            ->join('pertandingans', 'tiket_tersedias.id_pertandingan', '=', 'pertandingans.id')
            ->select(
                'pertandingans.id',
                'pertandingans.tim_home',
                'pertandingans.tim_away',
                DB::raw('COUNT(tikets.kode_tiket) as tickets_sold'),
                DB::raw('SUM(tikets.harga_yang_dibayarkan) as revenue')
            )
            ->groupBy('pertandingans.id', 'pertandingans.tim_home', 'pertandingans.tim_away')
            ->orderBy('tickets_sold', 'desc')
            ->get();

        $salesLabels = $salesByMatch->map(function ($r) {
            return $r->tim_home . ' vs ' . $r->tim_away;
        })->toArray();
        $salesData = $salesByMatch->pluck('tickets_sold')->map(function ($v) { return (int)$v; })->toArray();
        $salesRevenue = $salesByMatch->pluck('revenue')->map(function ($v) { return (float)$v; })->toArray();

        return view('admin.dashboard', compact(
            'usersCount', 'ticketsCount', 'revenueTotal', 'todayRevenue', 'ticketsByStatus', 'upcomingMatches', 'recentOrders', 'activeMembers', 'salesLabels', 'salesData', 'salesRevenue'
        ));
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
