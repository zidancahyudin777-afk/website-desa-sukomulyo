<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermohonanSurat extends Model
{
    protected $table = 'permohonan_surat';

    protected $fillable = [
        'kode_referensi',
        'jenis_surat',
        'nama_lengkap',
        'nik_encrypted',
        'nik_hash',
        'no_hp_encrypted',
        'dusun',
        'alamat',
        'keperluan',
        'status',
        'catatan_petugas',
        'ip_hash',
        'persetujuan_pada',
    ];

    protected $hidden = [
        'nik_encrypted',
        'nik_hash',
        'no_hp_encrypted',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'nik_encrypted' => 'encrypted',
            'no_hp_encrypted' => 'encrypted',
            'persetujuan_pada' => 'datetime',
        ];
    }

    public function maskedNik(): string
    {
        $nik = (string) $this->nik_encrypted;
        if (strlen($nik) < 8) {
            return '****************';
        }

        return substr($nik, 0, 4) . str_repeat('*', max(0, strlen($nik) - 8)) . substr($nik, -4);
    }
}
