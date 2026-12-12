<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyCart extends Model
{
    protected $table = 'my_carts';

    protected $fillable = [
        'user_id',
        'vehicle_id',
    ];

    public function customer(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}
