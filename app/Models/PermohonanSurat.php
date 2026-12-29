<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanSurat extends Model
{
    protected $table = 'permohonan_surat';

    protected $fillable = [
        'warga_id',
        'kode_referensi',
        'jenis_surat',
        'nama_lengkap',
        'nik_encrypted',
        'nik_hash',
        'no_hp_encrypted',
        'dusun',
        'alamat',
        'keperluan',
        'ktp_path',
        'kk_path',
        'data_tambahan',
        'cetak_data',
        'status',
        'catatan_petugas',
        'ip_hash',
        'persetujuan_pada',
    ];

    protected $hidden = [
        'nik_encrypted',
        'nik_hash',
        'no_hp_encrypted',
        'ktp_path',
        'kk_path',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'warga_id' => 'integer',
            'nik_encrypted' => 'encrypted',
            'no_hp_encrypted' => 'encrypted',
            'data_tambahan' => 'array',
            'cetak_data' => 'array',
            'persetujuan_pada' => 'datetime',
        ];
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(WargaUser::class, 'warga_id');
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
