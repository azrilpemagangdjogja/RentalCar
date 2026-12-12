<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupLocation extends Model
{
    protected $table = "pickup_locations";
    protected $fillable = [
        "name",
        "address",
        "latitude",
        "longitude",
        "description",
        "status",
        "max_vehicle",
        "storage_enabled",
        // "main_photo",
        // "documentary_photo_1",
        // "documentary_photo_2",
        // "documentary_photo_3",
        // "documentary_photo_4",
    ];

    public function vehicles(){
        return $this->hasMany(Vehicle::class, "pickup_location_id");
    }

    public function staff(){
        return $this->hasMany(User::class, 'pickup_location_id');
    }

    public function ApprovalJoinVehicle(){
        return $this->hasMany(ApprovalJoinVehicle::class, 'location_id');
    }

    public function transaction(){
        return $this->hasMany(Transaction::class);
    }
}
