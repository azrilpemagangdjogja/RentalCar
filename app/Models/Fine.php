<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $table = "fines";

    protected $fillable = [
        'transaction_id',
        'rental_price',
        'fine_amount',
        'customer_remaining_balance',
        'status',
        'fine_reason',
        'damage_photo',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}
