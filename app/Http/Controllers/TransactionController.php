<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AppPayment;
use App\Models\Refund;
use App\Models\RentalTime;
use App\Models\Transaction;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionController extends Controller
{

    public function adminIndex()
    {
        $user = auth()->user();

        if ($user->role !== "Superadmin" && $user->role !== "Admin") {
            abort(403);
        }

        $transactions = Transaction::orderByRaw("
            CASE
                WHEN status = 'Waiting' THEN 0
                WHEN status = 'In Progress' THEN 1
                WHEN status = 'Unpaid' THEN 2
                WHEN status = 'Pending' THEN 3 ELSE 4
            END
        ")->latest()->paginate(25);

        return view('pages.admin.approval.transaction.index', compact('transactions'));
    }

    public function staffIndex()
    {
        $user = auth()->user();

        if ($user->role !== "Staff") {
            abort(403);
        }

        $transactions = Transaction::where('location_id', $user->pickup_location_id)->orderByRaw("
            CASE
                WHEN status = 'Awaiting Pickup' THEN 0
                WHEN status = 'Awaiting Return' THEN 1
                WHEN status = 'Expired' THEN 2
                WHEN status = 'Not Coming' THEN 3 ELSE 4
            END
        ")->latest()->paginate(25);

        return view('pages.staff.transaction.index', compact('transactions'));
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->role !== "User") {
            abort(403);
        }

        if ($user->mitra_status == "Verified") {
            $transactions = Transaction::where('mitra_id', $user->id)->orderByRaw("
            CASE
                WHEN status = 'Pending' THEN 0
                WHEN status = 'In Progress' THEN 1
                WHEN status = 'Unpaid' THEN 2
                WHEN status = 'Waiting' THEN 3 ELSE 4
            END
        ")->latest()->get();
            return view('pages.mitra.transaction.index', compact('transactions'));
        } else {
            $transactions = Transaction::where('customer_id', $user->id)->orderByRaw("
            CASE
                WHEN status = 'Unpaid' THEN 0
                WHEN status = 'Upcoming' THEN 1
                WHEN status = 'Pending' THEN 2 ELSE 3
            END
        ")->latest()->get();
        }

        return view('pages.customer.transaction.index', compact('transactions'));
    }

    public function detailPayment(string $id)
    {
        $user = auth()->user();

        if ($user->role !== "User") {
            abort(403);
        }

        $payment = AppPayment::latest()->first();
        $transaction = Transaction::where('customer_id', $user->id)->findOrFail($id);
        return view('pages.customer.transaction.payment', compact(['payment', 'transaction']));
    }

    public function ordering(string $vehicle)
    {
        $user = auth()->user();

        if ($user->role !== "User") {
            abort(403);
        }

        $vehicle = Vehicle::findOrFail($vehicle);
        $paymentSetting = AppPayment::first();
        $availableTime = $vehicle->vehicleTime()->get();
        $feePayer = $paymentSetting->fee_payers;
        $feeType = $paymentSetting->fee_type;
        $feeAmount = $paymentSetting->fee_amount;
        $transactionCheck = Transaction::where('vehicle_id', $vehicle->id)->where('customer_id', $user->id)->where(function ($query) {
            $query->whereNot('status', 'Completed')
                ->WhereNot('status', 'Rejected')
                ->WhereNot('status', 'Not Coming')
                ->WhereNot('status', 'Cancelled');
        })->exists();

        $transaction = Transaction::where('vehicle_id', $vehicle->id)->where('customer_id', $user->id)->latest()->first();



        if ($feeType == "Percentage") {
            $feeIncome = ($feeAmount / 100) * $vehicle->price_amount;
            if ($feePayer == "Mitra") {
                $mitraIncome = $vehicle->price_amount - $feeIncome;
            } else {
                $mitraIncome = $vehicle->price_amount;
            }
        } else {
            $feeIncome = $feeAmount;
            if ($feePayer == "Mitra") {
                $mitraIncome = $vehicle->price_amount - $feeIncome;
            } else {
                $mitraIncome = $vehicle->price_amount;
            }
        }

        if ($transactionCheck) {
            $feePayer = $transaction->fee_payer;
            $feeType = $transaction->fee_type;
            $feeAmount = $transaction->fee_amount;
            $feeIncome = $transaction->fee_income;
            $mitraIncome = $transaction->mitra_income;
        }

        $totalAmount = $mitraIncome + $feeIncome;
        if ($transaction->violator_id !== null){
            $violator = User::findOrFail($transaction->violator_id);
            return view('pages.customer.transaction.show', compact(['vehicle', 'user', 'availableTime', 'feePayer', 'feeAmount', 'feeType', 'feeIncome', 'totalAmount', 'transactionCheck', 'transaction', 'violator']));
        }
        return view('pages.customer.transaction.show', compact(['vehicle', 'user', 'availableTime', 'feePayer', 'feeAmount', 'feeType', 'feeIncome', 'totalAmount', 'transactionCheck', 'transaction']));
    }

    public function userOrdering(string $id)
    {
        $user = auth()->user();
        if ($user->role !== "User") {
            abort(403);
        }

        $transaction = Transaction::findOrFail($id);
        $vehicle = Vehicle::findOrFail($transaction->vehicle_id);

        if ($transaction->violator_id !== null){
            $violator = User::findOrFail($transaction->violator_id);
            return view('pages.customer.transaction.show', compact(['transaction', 'vehicle', 'violator']));
        }
        return view('pages.customer.transaction.show', compact(['transaction', 'vehicle']));
    }

    public function mitraOrdering(string $id)
    {
        $user = auth()->user();
        if ($user->mitra_status !== "Verified") {
            abort(403);
        }

        $transaction = Transaction::findOrFail($id);
        $vehicle = Vehicle::findOrFail($transaction->vehicle_id);

        return view('pages.mitra.transaction.show', compact(['transaction', 'vehicle']));
    }


    public function staffOrdering(string $id)
    {
        $user = auth()->user();
        if ($user->role !== "Staff") {
            abort(403);
        }

        $transaction = Transaction::findOrFail($id);
        
        $vehicle = Vehicle::findOrFail($transaction->vehicle_id);

        if ($transaction->violator_id !== null){
            $violator = User::findOrFail($transaction->violator_id);
            return view('pages.admin.approval.transaction.show', compact(['transaction', 'vehicle', 'violator']));
        }
        return view('pages.staff.transaction.show', compact(['transaction', 'vehicle', 'violator']));
    }

    public function adminOrdering(string $id)
    {
        $user = auth()->user();
        if ($user->role !== "Admin" && $user->role !== "Superadmin") {
            abort(403);
        }

        $transaction = Transaction::findOrFail($id);
        
        
        $vehicle = Vehicle::findOrFail($transaction->vehicle_id);

        if ($transaction->violator_id !== null){
            $violator = User::findOrFail($transaction->violator_id);
            return view('pages.admin.approval.transaction.show', compact(['transaction', 'vehicle', 'violator']));
        }
        return view('pages.admin.approval.transaction.show', compact(['transaction', 'vehicle']));
    }

    public function order(Request $request, string $vehicle)
    {
        // dd($request);
        $user = auth()->user();
        if ($user->role !== "User") {
            abort(403);
        }

        $data = $request->validate([
            "start_date" => "required|date|after_or_equal:" . now()->addHours(4)->format('Y-m-d H:i:s') . "|before_or_equal:" . now()->addDays(7)->addHours(4)->format('Y-m-d H:i:s'),
            "rental_time" => "required",
        ]);

        $startDate = Carbon::parse($data['start_date']);
        $endDate = $startDate->copy()->addDays((int) $data['rental_time']);

        $theVehicle = Vehicle::findOrFail($vehicle);
        $fee = AppPayment::first();
        $transactionCheck = Transaction::where('vehicle_id', $theVehicle->id)->where('customer_id', $user->id)->where(function ($query) {
            $query->where('status', 'Pending')
                ->orWhere('status', 'Waiting')
                ->orWhere('status', 'In Progress')
                ->orWhere('status', 'Unpaid');
        })->exists();
        if ($transactionCheck) {
            return back()->with('doubletransaction', 'Anda sudah memesan kendaraan ini sebelumnya');
        }

        $feeAmount = $fee->fee_amount;
        $feeType = $fee->fee_type;
        $feePayer = $fee->fee_payers;

        if ($feeType == "Percentage") {
            $feeIncome = ($feeAmount / 100) * ($theVehicle->price_amount * $data['rental_time']);
            if ($feePayer == "Mitra") {
                $mitraIncome = ($theVehicle->price_amount * $data['rental_time']) - $feeIncome;
            } else {
                $mitraIncome = $theVehicle->price_amount * $data['rental_time'];
            }
        } else {
            $feeIncome = $feeAmount;
            if ($feePayer == "Mitra") {
                $mitraIncome = ($theVehicle->price_amount * $data['rental_time']) - $feeIncome;
            } else {
                $mitraIncome = $theVehicle->price_amount * $data['rental_time'];
            }
        }


        $transaction = Transaction::create([
            'customer_id' => $user->id,
            'mitra_id' => $theVehicle->owner->id,
            'vehicle_id' => $theVehicle->id,
            'location_id' => $theVehicle->pickupLocation->id,
            'fee_amount' => $fee->fee_amount,
            'fee_type' => $feeType,
            'fee_payer' => $feePayer,
            'fee_income' => $feeIncome,
            'rental_price' => $theVehicle->price_amount,
            'total_price' => $mitraIncome + $feeIncome,
            'mitra_income' => $mitraIncome,
            'start_date' => $data['start_date'],
            'end_date' => $endDate,
            'rental_time' => $data['rental_time'],
        ]);

        return back();
    }

    public function mitraApproval(string $id)
    {
        $user = auth()->user();

        if ($user->mitra_status !== "Verified") {
            abort(403);
        }

        $transaction = Transaction::where('mitra_id', $user->id)->findOrFail($id);
        $transaction->status = "Unpaid";
        $transaction->save();

        return redirect()->route('transaction.index');
    }

    public function adminApproval(string $id)
    {
        $user = auth()->user();

        if ($user->role !== "Superadmin" && $user->role !== "Admin") {
            abort(403);
        }

        $transaction = Transaction::where('status', 'Waiting')->findOrFail($id);
        $transaction->status = 'Upcoming';
        $transaction->save();

        return redirect()->route('transaction.admin.index');
    }


    public function staffApproval(Request $request, string $id)
    {
        $user = auth()->user();
        if ($user->role !== "Staff") {
            abort(403);
        }

        $data = $request->validate([
            'coming_photo' => 'required|image|mimes:webp,jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('coming_photo')) {
            $data['coming_photo'] = $request->file('coming_photo')->store('coming_photo', 'public');
        } else {
            return back()->with('nullphoto', 'foto tidak tersedia');
        }

        $transaction = Transaction::where('status', 'Awaiting Pickup')->findOrFail($id);
        $transaction->status = 'In Progress';
        $transaction->coming_photo = $data['coming_photo'];
        $transaction->save();

        return redirect()->route('transaction.staff.index');
    }

    public function staffApproving(string $id)
    {
        $user = auth()->user();
        if ($user->role !== "Staff") {
            abort(403);
        }

        $transaction = Transaction::findOrFail($id);
        $vehicle = Vehicle::findOrFail($transaction->vehicle_id);

        return view('pages.staff.transaction.approving', compact(['transaction', 'vehicle']));
    }

    public function checkout(Request $request, string $id)
    {
        $user = auth()->user();

        if ($user->role !== 'User') {
            abort(403);
        }

        $transaction = Transaction::where('customer_id', $user->id)->where('status', 'Unpaid')->findOrFail($id);
        $data = $request->validate([
            'payment_photo' => 'required|image|mimes:webp,jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('payment_photo')) {
            $data['payment_photo'] = $request->file('payment_photo')->store('payment_photo', 'public');
        } else {
            return back()->with('nullphoto', 'foto tidak tersedia');
        }

        $transaction->payment_photo = $data['payment_photo'];
        $transaction->status = 'Waiting';
        $transaction->save();

        return redirect()->route('transaction.index');
    }

    public function notComing(string $id, string $user)
    {
        $users = auth()->user();

        if ($users->role !== 'Staff') {
            abort(403);
        }

        $transaction = Transaction::findOrFail($id);
        $transaction->violator_id = $user;
        $transaction->save();

        Refund::create([
            'transaction_id' => $transaction->id,
            'total_refund' => $transaction->total_price - $transaction->fee_income,
        ]);

        return redirect()->route('transaction.staff.index');
    }
}
