<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // Kolum yang boleh diisi (mass assignable)
    protected $fillable = [
        'no_kp', // Foreign key merujuk ke jadual users
        'no_telefon',
        'nama',
        'simptom',
        'tarikh',
        'masa',
        'attendance',
        'doktor',  // Untuk kehadiran janji temu
    ];

    /**
     * Hubungan ke model User.
     * Janji temu ini dimiliki oleh seorang pengguna.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'no_kad_pengenalan', 'no_kad_pengenalan');
    }


}
