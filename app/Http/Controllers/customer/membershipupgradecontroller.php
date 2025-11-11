<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\membership_plan;
use App\Models\membership;
use App\Models\membership_order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\UploadedFile;

class MembershipUpgradeController extends Controller
{
    public function index()
    {
        $plans = membership_plan::all();
        $membership = membership::where('id_user', Auth::id())->first();
        $isMemberActive = (bool) $membership;

        $pendingOrder = membership_order::where('id_user', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->first();

        return view('user.membership.index', compact('plans', 'membership', 'isMemberActive', 'pendingOrder'));
    }

    public function checkout($id_mp, Request $request)
    {    
        $plan = Membership_plan::findOrFail($id_mp);

        return view('user.membership.upgrade', compact('plan'));
    }

    public function storeOrder(Request $request)
    {
        // Validate basic inputs
        $rules = [
            'id_mp' => 'required|exists:membership_plans,id',
            'payment_method' => 'required|string',
        ];

        // If bank transfer require proof, otherwise proof is optional
        if ($request->input('payment_method') === 'bank_transfer' || $request->input('payment_method') === 'transfer_bank') {
            $rules['payment_proof'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        } else {
            $rules['payment_proof'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        }

        $validated = $request->validate($rules);

        $file = $request->file('payment_proof');
        $fileName = null;
        if ($file instanceof UploadedFile && $file->isValid()) {
            $fileName = 'membership_order_' . uniqid() . '.' . $file->extension();
            $file->move(public_path('image'), $fileName);
        }

        membership_order::create([
            'id_user' => Auth::id(),
            'id_mp' => $validated['id_mp'],
            'payment_method' => $validated['payment_method'],
            'payment_proof' => $fileName,
            'status' => 'pending',
            'order_date' => now(),
        ]);

        return redirect()->to('/membershipupgrade')
            ->with('success', 'Pesanan membership berhasil dikirim. Tunggu verifikasi admin.');
    }
}
