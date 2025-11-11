<?php

namespace App\Http\Controllers\Admin;
use App\Models\membership_order;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\membership_plan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class membership_ordercontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $membership_orders = membership_order::all();
        return view('admin.keloladatamembership_order.index', compact('membership_orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Provide users and membership plans for the create form
        $users = User::all();
        $membership_plans = membership_plan::all();

        return view('admin.keloladatamembership_order.create', compact('users', 'membership_plans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'id_user' => 'required|exists:users,id',
            'id_mp' => 'required|exists:membership_plans,id',
            'payment_method' => 'required|string',
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:pending,approved,rejected',
            'order_date' => 'required|date',
        ];

        $validated = $request->validate($rules);

        $fileName = null;
        $file = $request->file('payment_proof');
        if ($file instanceof UploadedFile && $file->isValid()) {
            $fileName = 'membership_order_' . uniqid() . '.' . $file->extension();
            $file->move(public_path('image'), $fileName);
        }

        membership_order::create([
            'id_user' => $validated['id_user'],
            'id_mp' => $validated['id_mp'],
            'payment_method' => $validated['payment_method'],
            'payment_proof' => $fileName,
            'status' => $validated['status'],
            'order_date' => $validated['order_date'],
        ]);

        return redirect()->route('datamembershiporder.index')
            ->with('success', 'Transaksi membership order berhasil disimpan.');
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
        // Validate incoming status update
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $order = membership_order::findOrFail($id);
        $previousStatus = $order->status;

        $order->status = $request->input('status');
        $order->save();

        
        if ($previousStatus !== 'approved' && $order->status === 'approved') {
            $plan = membership_plan::find($order->id_mp);
            $durationMonths = $plan->durasi_perbulan ?? 1;

            $startDate = now()->toDateString();
            $endDate = now()->addMonths($durationMonths)->toDateString();

            // If user already has membership, update it; otherwise create
            $existing = \App\Models\membership::where('id_user', $order->id_user)->first();
            if ($existing) {
                $existing->update([
                    'id_mp' => $order->id_mp,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]);
            } else {
                \App\Models\membership::create([
                    'id_user' => $order->id_user,
                    'id_mp' => $order->id_mp,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]);
            }
        }

        return redirect()->route('datamembershiporder.index')
            ->with('success', 'Status membership order diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
