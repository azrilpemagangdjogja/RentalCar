<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $table = "refunds";
    protected $filable = [
        'transaction_id',
        'total_refund',
        'status',
        'invalid_reason',
        'invalid_photo',
    ];

    public function transaction(){
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}
