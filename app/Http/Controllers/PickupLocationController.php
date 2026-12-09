<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PickupLocation;
use App\Models\Vehicle;
use App\Models\Message;
use App\Models\UserHistory;
use App\Models\RegionFilter;
use Illuminate\Http\Request;

class PickupLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        if ($user->role !== "Admin" && $user->role !== "Superadmin") {
            abort(403);
        }

        $pickupLocations = PickupLocation::with('vehicles')->orderBy("created_at", "desc")->paginate(10);
        

        $recommendedLocations = PickupLocation::with('vehicles')->where('max_vehicle', '>=', '0')->limit(3)->get();
        $areas = RegionFilter::orderBy('name')->pluck('name');
        $suggestedLocations = PickupLocation::with('vehicles')->orderBy('created_at', 'asc')->paginate(10);
        return view("pages.admin.pickup-location.index", compact(["pickupLocations", "recommendedLocations", "areas", "suggestedLocations"]));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();
        if ($user->role !== "Admin" && $user->role !== "Superadmin") {
            abort(403);
        }
        return view("pages.admin.pickup-location.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->role !== "Admin" && $user->role !== "Superadmin") {
            abort(403);
        }
        $data = $request->validate([
            "name" => "required",
            "description" => "nullable",
            "address" => "required",
            "latitude" => "required",
            "longitude" => "required",
            // "max_vehicle" => "required",
        ]);

        PickupLocation::create($data);

        UserHistory::record(
            "Pickup Location",
            "menambahkan pickup location " . $data['name']
        );

        return redirect()->route("pickup-location.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = auth()->user();
        if ($user->role !== "Admin" && $user->role !== "Superadmin") {
            abort(403);
        }

        $pickupLocation = PickupLocation::findOrFail($id);
        $vehicle = $pickupLocation->vehicles->where('status', 'Active')->count();
        return view("pages.admin.pickup-location.show", compact(["pickupLocation", "vehicle", "user"]));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = auth()->user();
        if ($user->role !== "Admin" && $user->role !== "Superadmin") {
            abort(403);
        }

        // $vehicles = Vehicle::where("owner_id", $user->id)->get();
        $pickupLocation = PickupLocation::findOrFail($id);
        return view("pages.admin.pickup-location.edit", compact(
            // [
            "pickupLocation"
            // , "vehicles"
            // ]
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = auth()->user();
        if ($user->role !== "Admin" && $user->role !== "Superadmin") {
            abort(403);
        }

        $data = $request->validate([
            "max_vehicle" => 'nullable',
        ]);

        $pickupLocation = PickupLocation::findOrFail($id);
        // $pickupLocation = Vehicle::where('owner_id', $user->id)->findOrFail($id);
        $pickupLocation->fill($data);
        if ($pickupLocation->isDirty()){
            $pickupLocation->save();
            UserHistory::record(
                "Lokasi Pengambilan",
                $user->name . "mengubah pickup location " . $pickupLocation->name
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = auth()->user();
        if ($user->role !== "Admin" && $user->role !== "Superadmin"){
            abort(403);
        }

        $pickupLocation = PickupLocation::findOrFail($id);

        UserHistory::record(
            "Lokasi Pengambilan",
            $user->name . " telah menghapus lokasi pengambilan " . $pickupLocation->name,
        );

        $pickupLocation->delete();

        return redirect()->route('pickup-location.index');
    }



    public function manage(string $id)
    {
        $user = auth()->user();
        if ($user->role !== 'Admin' && $user->role !== 'Superadmin') {
            abort(403);
        }

            $pickupLocation = PickupLocation::findOrFail($id);

        return view("pages.admin.pickup-location.manage", compact(["pickupLocation"]));
    }

    public function addmanage(Request $request, string $id)
    {
        $user = auth()->user();
        if ($user->role !== 'Admin' && $user->role !== 'Superadmin') {
            abort(403);
        }

        $data = $request->validate([
            "address" => "required",
            "latitude" => "required",
            "longitude" => "required",
            "max_vehicle" => "integer|required",
        ]);
        
        $pickupLocation = PickupLocation::findOrFail($id);

        $vehicleCount = Vehicle::where("pickup_location_id", $pickupLocation->id)->count();

        if ($data['max_vehicle'] < $vehicleCount) {
            return back()->with("error", "Kapasitas telah penuh");
        }

        $pickupLocation->fill($data);
        if ($pickupLocation->isDirty()){
            $pickupLocation->save();
            UserHistory::record(
                "Lokasi Pengambilan",
                "Mengubah manajemen lokasi pengambilan " . $pickupLocation->name
            );
        }
        return redirect()->route("pickup-location.show", $id);
    }

    public function profile(string $id)
    {
        $user = auth()->user();
        if ($user->role !== 'Admin' && $user->role !== 'Superadmin') {
            abort(403);
        }

        $pickupLocation = PickupLocation::findOrFail($id);

        return view("pages.admin.pickup-location.edit", compact(["pickupLocation"]));
    }

    public function addprofile(Request $request, string $id)
    {
        $user = auth()->user();
        if ($user->role !== 'Admin' && $user->role !== 'Superadmin') {
            abort(403);
        }

        $data = $request->validate([
            "name" => "required",
            "description" => "nullable",
        ]);

        $pickupLocation = PickupLocation::findOrFail($id);

        $pickupLocation->update($data);
        return redirect()->route("pickup-location.show", $id);
    }

    public function status(Request $request, string $id)
    {
        $user = auth()->user();
        if ($user->role !== 'Admin' && $user->role !== 'Superadmin') {
            abort(403);
        }
        $data = $request->validate([
            'status' => 'required|in:Active,Inactive',
        ]);

            $pickupLocation = PickupLocation::findOrFail($id);

        $pickupLocation->fill($data);
        if ($pickupLocation->isDirty()){
            UserHistory::record(
                "Lokasi Pengambilan",
                "Mengubah status lokasi pengambilan " . $pickupLocation->name
            );
            $pickupLocation->save();
        }

        return back();

    }
}
