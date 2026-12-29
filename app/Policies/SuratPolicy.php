<?php

namespace App\Policies;

use App\Models\PermohonanSurat;
use App\Models\WargaUser;

class SuratPolicy
{
    public function view(WargaUser $warga, PermohonanSurat $surat): bool
    {
        return $surat->warga_id !== null && (int) $surat->warga_id === (int) $warga->id;
    }
}
