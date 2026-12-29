<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanWarga extends Model
{
    protected $table = 'pengaduan_warga';

    protected $fillable = [
        'warga_id',
        'nomor_tiket',
        'kategori_laporan',
        'judul_laporan',
        'lokasi',
        'isi_laporan',
        'lampiran_path',
        'nama_pelapor',
        'kontak_encrypted',
        'status',
        'tanggapan_admin',
        'ip_hash',
        'persetujuan_pada',
    ];

    protected $hidden = [
        'kontak_encrypted',
        'lampiran_path',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'warga_id' => 'integer',
            'kontak_encrypted' => 'encrypted',
            'persetujuan_pada' => 'datetime',
        ];
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(WargaUser::class, 'warga_id');
    }
}
