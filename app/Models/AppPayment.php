<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppPayment extends Model
{
    protected $table = 'app_payments';

    protected $fillable = [
        'fee_amount',
        'qris_photo',
        'merchant_name',
        'fee_type',
        'fee_payers',
    ];
}
