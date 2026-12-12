<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = "transactions";

    protected $fillable = [
        'customer_id',
        'mitra_id',
        'violator_id',
        'vehicle_id',
        'location_id',
        'payment_photo',
        'rental_time',
        'fee_amount',
        'fee_type',
        'fee_payer',
        'fee_income',
        'rental_price',
        'total_price',
        'mitra_income',
        'status',
        'start_date',
        'end_date',
        'rejected_reason',
    ];

    public function customer(){
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function location(){
        return $this->belongsTo(PickupLocation::class, 'location_id');
    }

    public function fine(){
        return $this->hasOne(Fine::class);
    }

    public function refund(){
        return $this->hasOne(Refund::class);
    }
}
