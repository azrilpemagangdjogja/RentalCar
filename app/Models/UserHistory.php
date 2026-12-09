<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class UserHistory extends Model
{
    protected $table = 'user_histories';
    protected $fillable = [
        'user_id',  
        'activity',
        'description',
        'ip_address',
        'user_agent',
    ];

    public static function record($activity, $description){
        self::create([
            "user_id" => auth()->user()->id,

            "activity" => $activity,
            "description" => $description,
            "ip_address" => request()->ip(),
            "user_agent" => request()->header('User-Agent'),
        ]);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
