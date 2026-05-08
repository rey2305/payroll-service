<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\User;

class Employee extends Model
{
    protected $fillable = [
        'user_id', // 🔥 penting
        'nama',
        'nik',
        'jabatan',
        'gaji_pokok',
    ];

    /**
     * 🔗 Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 🔗 Relasi ke attendance
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * 🔗 Relasi ke payroll
     */
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }
}