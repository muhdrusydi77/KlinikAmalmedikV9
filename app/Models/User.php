<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Penjaga autentikasi
    protected $guard = 'web';

    /**
     * Atribut yang dapat diisi (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'no_kad_pengenalan',
        'umur',
        'no_telefon',
        'jantina',
        'alamat',
        'status_perkahwinan',
        'warganegara',
        'bangsa',
        'email',
        'username',
        'password',
    ];

    /**
     * Atribut yang harus disembunyikan untuk serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Mendefinisikan atribut yang perlu dikonversi.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Rute untuk pemberitahuan menggunakan Vonage.
     *
     * @param mixed $notification
     * @return string|null
     */
    public function routeNotificationForVonage($notification)
    {
        return $this->no_telefon;
    }

    /**
     * Hubungan dengan model Appointment.
     * Seorang pengguna memiliki banyak janji temu (One-to-Many).
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'no_kad_pengenalan', 'no_kad_pengenalan');
    }

    public function attendance()
    {
        return $this->hasMany(StatusKehadiran::class, 'no_kad_pengenalan', 'no_kad_pengenalan');
    }
}
