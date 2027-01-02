<?php

namespace App\Console\Commands;

use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use Illuminate\Console\Command;

class BersihkanDataWarga extends Command
{
    protected $signature = 'pdp:bersihkan {--hari=365 : Masa retensi data dalam hari} {--dry-run : Simulasi tanpa mengubah database}';

    protected $description = 'Anonimisasi data pribadi warga pada E-Surat dan E-Lapor yang telah selesai/ditolak melewati masa retensi UU PDP.';

    public function handle(): int
    {
        $hari = max(1, (int) $this->option('hari'));
        $batas = now('Asia/Makassar')->subDays($hari);
        $dryRun = (bool) $this->option('dry-run');

        $suratQuery = PermohonanSurat::query()
            ->whereIn('status', ['selesai', 'ditolak'])
            ->where('updated_at', '<', $batas)
            ->where(function ($q) {
                $q->whereNotNull('nik_encrypted')
                    ->orWhereNotNull('no_hp_encrypted')
                    ->orWhereNotNull('nik_hash');
            });

        $laporQuery = PengaduanWarga::query()
            ->whereIn('status', ['selesai', 'ditolak'])
            ->where('updated_at', '<', $batas)
            ->whereNotNull('kontak_encrypted');

        $jumlahSurat = $suratQuery->count();
        $jumlahLapor = $laporQuery->count();

        if ($dryRun) {
            $this->info("[DRY-RUN] Batas retensi: {$hari} hari (sebelum {$batas->format('Y-m-d H:i:s')} WITA).");
            $this->line("- Permohonan E-Surat yang akan dianonimkan: {$jumlahSurat}");
            $this->line("- Pengaduan E-Lapor yang akan dianonimkan: {$jumlahLapor}");

            return self::SUCCESS;
        }

        $suratDiproses = $suratQuery->update([
            'nama_lengkap' => 'Warga (anonim)',
            'nik_encrypted' => null,
            'nik_hash' => null,
            'no_hp_encrypted' => null,
            'alamat' => 'Dianonimkan sesuai masa retensi',
        ]);

        $laporDiproses = $laporQuery->update([
            'nama_pelapor' => 'Warga (anonim)',
            'kontak_encrypted' => null,
        ]);

        $this->info("Anonimisasi selesai (retensi {$hari} hari): {$suratDiproses} E-Surat, {$laporDiproses} E-Lapor.");

        return self::SUCCESS;
    }
}
