<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\WorkLocation;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username_machine',
        'password_machine',
        'is_login_device',
        'location',
        'is_active',
        'shif_id',
        'is_location_dinamis'
    ];

    public $timestamps = false;

    public $appends = [
        'location_name'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'password_machine',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'employee_id', 'id');
    }


    public function getIzin()
    {
        return $this->hasMany(PengajuanIzin::class, 'user_id', 'id');
    }

    public function waActivity()
    {
        return $this->hasMany(WaActivity::class, 'user_id', 'id');
    }

    public function waPlanActivity()
    {
        return $this->hasMany(WaActivity::class, 'user_id', 'id');
    }

    public function shif()
    {
        return $this->hasOne(ShifKerja::class, 'id', 'shif_id');
    }


    public function getLocationNameAttribute()
    {
        return $this->getLocation ? $this->getLocation->location_name : '';
    }

    public function getLocation()
    {
        return $this->hasOne(
            WorkLocation::class,
            'location_id',
            'location',
        );
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
