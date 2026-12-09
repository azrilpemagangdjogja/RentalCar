<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Breadcrumb extends Model
{
    protected $table = 'breadcrumbs';

    protected $fillable = [
        'user_history',
        'user_history_description',
        'mitra_pickup_location',
        'mitra_pickup_location_description',
        'mitra_vehicle_index',
        'mitra_vehicle_index_description',
        'mitra_vehicle_create',
        'mitra_vehicle_create_description',
        'mitra_vehicle_show',
        'mitra_vehicle_show_description',
        'mitra_vehicle_edit',
        'mitra_vehicle_edit_description'
    ];
}
