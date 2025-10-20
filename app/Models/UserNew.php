<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserNew extends Authenticatable
{
    use HasFactory;

    protected $table = 'users_new'; // pastikan ini sesuai nama tabel

    /**
     * Kolom yang bisa diisi secara massal
     */
    protected $fillable = [
        'name',
        'gender',          // jenis kelamin
        'birthdate',
        'email',
        'phone',
        'profile_photo',   // path foto profil
        'address',         // alamat lengkap
        'city',            // kota
        'postal_code',     // kode pos
        'password'
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi
     */
    protected $hidden = [
        'password',
        'remember_token',  // opsional, kalau pakai session auth
    ];

    /**
     * Tipe data casting (opsional, untuk tanggal)
     */
    protected $casts = [
        'birthdate' => 'date',
    ];
}
