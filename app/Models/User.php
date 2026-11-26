<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;

    protected $table = 'user';

    // PK bukan angka auto-increment, tapi kode varchar(5) seperti U0001.
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $keyType = 'string';

    // Tabel user di ERD tidak punya kolom created_at / updated_at.
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_user',
        'username',
        'email',
        'password',
        'telp',
    ];

    protected $hidden = ['password'];

    // Password otomatis di-hash waktu disimpan (mis. waktu register).
    protected $casts = [
        'password' => 'hashed',
    ];

    // Satu user bisa booking berkali-kali.
    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class, 'id_user', 'id_user');
    }
}
