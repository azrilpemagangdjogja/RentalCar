<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MyCart;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MyCartController extends Controller
{
    public function index(){
        $user = auth()->user();
        if ($user->role !== "User"){
            abort(403);
        }
        $carts = MyCart::where('user_id', $user->id)->get();
        return view('pages.customer.my-cart.index', compact('carts'));
    }

    public function add(string $vehicle){
        $user = auth()->user();
        if ($user->role !== "User"){
            abort(403);
        }
        $theVehicle = Vehicle::where('id', $vehicle)->first();
        $cartCheck = MyCart::where('user_id', $user->id)->where('vehicle_id', $theVehicle->id)->exists();
        // if ($cartCheck){
        //     return back()->with('doublecart', 'Anda sudah menambahkan barang ini ke keranjang');
        // }

        MyCart::create([
            "user_id" => $user->id,
            "vehicle_id" => $theVehicle->id,
        ]);

        return redirect()->route('my-cart.index');
    }

    public function delete(string $id){
        $user = auth()->user();
        if ($user->role !== "User"){
            abort(403);
        }

        $mycart = MyCart::where('user_id', $user->id)->findOrFail($id);
        $mycart->delete();

        return redirect()->route('my-cart.index');
    }
}
