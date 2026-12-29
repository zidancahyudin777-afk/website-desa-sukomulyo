<?php

namespace App\Policies;

use App\Models\PengaduanWarga;
use App\Models\WargaUser;

class LaporanPolicy
{
    public function view(WargaUser $warga, PengaduanWarga $laporan): bool
    {
        return $laporan->warga_id !== null && (int) $laporan->warga_id === (int) $warga->id;
    }
}
