<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class WargaUser extends Authenticatable
{
    protected $table = 'warga_users';

    protected $fillable = [
        'name',
        'email',
        'google_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function permohonanSurat(): HasMany
    {
        return $this->hasMany(PermohonanSurat::class, 'warga_id');
    }

    public function pengaduanWarga(): HasMany
    {
        return $this->hasMany(PengaduanWarga::class, 'warga_id');
    }
}
