<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaduanWarga extends Model
{
    protected $table = 'pengaduan_warga';

    protected $fillable = [
        'nomor_tiket',
        'kategori_laporan',
        'judul_laporan',
        'lokasi',
        'isi_laporan',
        'nama_pelapor',
        'kontak_encrypted',
        'status',
        'tanggapan_admin',
        'ip_hash',
        'persetujuan_pada',
    ];

    protected $hidden = [
        'kontak_encrypted',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'kontak_encrypted' => 'encrypted',
            'persetujuan_pada' => 'datetime',
        ];
    }
}
