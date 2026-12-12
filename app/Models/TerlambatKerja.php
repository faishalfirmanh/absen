<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TerlambatKerja extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'terlambat_jam',
        'attendance_id',
    ];

    public function absen()
    {
        return $this->hasOne(Attendance::class, 'id_absen', 'attendance_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'employee_id', 'id');
    }
}
