<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    /**
     * Catat aktivitas admin terhadap data sensitif tanpa menyimpan NIK/HP/kontak plaintext.
     */
    public static function catat(string $aksi, ?Model $model = null, ?string $ringkasan = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'aksi' => $aksi,
            'model_type' => $model ? $model::class : null,
            'model_id' => $model?->getKey(),
            'ringkasan' => $ringkasan,
            'ip_address' => request()?->ip(),
        ]);
    }
}
