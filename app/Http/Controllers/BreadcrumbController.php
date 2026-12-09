<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UserHistory;
use Illuminate\Http\Request;
use App\Models\Breadcrumb;

class BreadcrumbController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $breadcrumb = Breadcrumb::first();
        return view('pages.admin.breadcrumb.index', compact('breadcrumb'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $breadcrumb = Breadcrumb::first();
        return view('pages.admin.breadcrumb.edit', compact('breadcrumb'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $user = auth()->user();
        if ($user->role !== 'Superadmin') {
            abort(403, 'Unauthorized action.');
        }

        $breadcrumb = Breadcrumb::first();
        
        $data = $request->validate([
            'user_history' => 'required|string',
            'user_history_description' => 'required|string',
            'mitra_pickup_location' => 'required|string',
            'mitra_pickup_location_description' => 'required|string',
            'mitra_vehicle_index' => 'required|string',
            'mitra_vehicle_index_description' => 'required|string',
            'mitra_vehicle_create' => 'required|string',
            'mitra_vehicle_create_description' => 'required|string',
            'mitra_vehicle_show' => 'required|string',
            'mitra_vehicle_show_description' => 'required|string',
            'mitra_vehicle_edit' => 'required|string',
            'mitra_vehicle_edit_description' => 'required|string'
        ]);

        if ($breadcrumb) {
            abort(403, 'Breadcrumb already exists. Please edit the existing breadcrumb instead.');
        } else {
            Breadcrumb::create($data);
            UserHistory::record(
                auth()->user()->id,
                'Membuat breadcrumb untuk halaman user'
            );
        }

        return redirect()->route('breadcrumb.index')->with('success', 'Breadcrumb updated successfully.');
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
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = auth()->user();
        if ($user->role !== 'Superadmin') {
            abort(403, 'Unauthorized action.');
        }

        $breadcrumb = Breadcrumb::findOrFail($id);
        $data = $request->validate([
            'user_history' => 'required|string',
            'user_history_description' => 'required|string',
            'mitra_pickup_location' => 'required|string',
            'mitra_pickup_location_description' => 'required|string',
            'mitra_vehicle_index' => 'required|string',
            'mitra_vehicle_index_description' => 'required|string',
            'mitra_vehicle_create' => 'required|string',
            'mitra_vehicle_create_description' => 'required|string',
            'mitra_vehicle_show' => 'required|string',
            'mitra_vehicle_show_description' => 'required|string',
            'mitra_vehicle_edit' => 'required|string',
            'mitra_vehicle_edit_description' => 'required|string'
        ]);

        $breadcrumb->update($data);

        UserHistory::record(
            auth()->user()->id,
            'Memperbarui breadcrumb untuk halaman user'
        );
        
        return redirect()->route('breadcrumb.index')->with('success', 'Breadcrumb updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
