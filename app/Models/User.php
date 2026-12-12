<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'profile',
    'telp',
    'role',
    'mitra_status',
    'pickup_location_id',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'owner_id');
    }

    public function approvementVehicles()
    {
        return $this->hasMany(ApprovalVehicle::class, 'owner_id');
    }

    public function pickupLocation()
    {
        return $this->belongsTo(PickupLocation::class, 'pickup_location_id');
    }

    public function mitraIdentity()
    {
        return $this->hasOne(MitraIdentity::class, 'user_id');
    }

    public function messageSender(){
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messageReceiver(){
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function applicantMitra(){
        return $this->hasOne(ApprovalMitraIdentity::class, 'applicant_id');
    }

    public function reviewerMitra(){
        return $this->hasMany(ApprovalMitraIdentity::class, 'reviewer_id');
    }

    public function applicantVehicle(){
        return $this->hasMany(ApprovalVehicle::class, 'owner_id');
    }

    public function applicantJoinVehicle(){
        return $this->hasMany(ApprovalJoinVehicle::class, 'applicant_id');
    }

    public function userHistory(){
        return $this->hasMany(UserHistory::class, 'user_id');
    }

    public function MyCart(){
        return $this->hasMany(MyCart::class, 'user_id');
    }

    public function transaction(){
        return $this->hasMany(Transaction::class);
    }
}
