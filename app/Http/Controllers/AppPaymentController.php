<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppPayment;

class AppPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payment = AppPayment::first();
        return view('pages.admin.app-payment.index', compact('payment'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $payment = AppPayment::first();
        return view('pages.admin.app-payment.edit', compact('payment'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== "Superadmin") {
            abort(403);
        }

        $data = $request->validate([
            'merchant_name' => 'required',
            'fee_type' => 'required|in:Fixed,Percentage',
            'fee_payers' => 'required|in:Customer,Mitra',
            'fee_amount' => 'required',
            'qris_photo' => 'nullable|image|mimes:webp,jpg,jpeg,png|max:2048',
        ]);

        $payment = AppPayment::exists();
        if (!$payment) {
            if (!isset($data['qris_photo'])){
                return back()->with('qris_firs', 'Foto Qris dibutuhkan');
            }
            if ($request->hasFile('qris_photo')) {
                $data['qris_photo'] = $request->file('qris_photo')->store('qris_payment', 'public');
            }
            AppPayment::create($data);
            $payment = AppPayment::first();
        } else {
            if ($request->hasFile('qris_photo')) {
                $data['qris_photo'] = $request->file('qris_photo')->store('qris_payment', 'public');
            }
            AppPayment::first()->update($data);
            $payment = AppPayment::first();
        }

        return redirect()->route('app-payment.index');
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
