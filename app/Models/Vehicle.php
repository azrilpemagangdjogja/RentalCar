<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $table = "vehicles";
    protected $fillable = [
        "owner_id",
        "type_id",
        "pickup_location_id",
        "profile",
        "brand",
        "plate_number",
        "model",
        "color",
        "year",
        "description",
        "location",
        "fuel_type",
        "engine_capacity",
        "transmission_id",
        "seats",
        "deposit_amount",
        "price_amount",
        "status",
    ];

    public function owner(){
        return $this->belongsTo(User::class);
    }

    public function pickupLocation(){
        return $this->belongsTo(PickupLocation::class);
    }

    public function type(){
        return $this->belongsTo(VehicleType::class);
    }

    public function transmission(){
        return $this->belongsTo(VehicleTransmission::class, 'transmission_id');
    }

    public function vehicleTime(){
        return $this->belongsToMany(RentalTime::class, 'vehicle_times', 'vehicle_id', 'time_id');
    }

    public function vehicleDocument(){
        return $this->hasOne(VehicleDocument::class, 'vehicle_id');
    }

    public function approvalJoin(){
        return $this->hasOne(ApprovalJoinVehicle::class, 'vehicle_id');
    }

    public function MyCart(){
        return $this->hasMany(MyCart::class, 'vehicle_id');
    }

    public function transaction(){
        return $this->hasMany(Transaction::class);
    }
}
