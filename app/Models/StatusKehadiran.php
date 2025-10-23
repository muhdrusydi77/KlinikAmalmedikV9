<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusKehadiran extends Model
{
    use HasFactory;

    protected $fillable = [

        'nama',
        'no_kp',
        'simptom',
        'tarikh',
        'masa',

        'kehadiran',

    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'no_kad_pengenalan', 'no_kad_pengenalan');
    }

    public function attendance()
    {
        return $this->belongsTo(Appointment::class, 'no_kp', 'no_kp');
    }

}
