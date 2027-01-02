<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LayananController;
use App\Models\PermohonanSurat;
use App\Support\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SuratController extends Controller
{
    public const STATUS_LIST = [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public function index(Request $request)
    {
        $jenisSurat = config('surat.jenis', LayananController::JENIS_SURAT);
        $statusAktif = trim((string) $request->query('status', ''));
        $jenisAktif = trim((string) $request->query('jenis', ''));
        $kataKunci = trim((string) $request->query('q', ''));

        $query = PermohonanSurat::query()->latest('created_at')->orderByDesc('id');

        if ($statusAktif !== '' && array_key_exists($statusAktif, self::STATUS_LIST)) {
            $query->where('status', $statusAktif);
        } else {
            $statusAktif = '';
        }

        if ($jenisAktif === 'lainnya') {
            $query->where(function ($q) use ($jenisSurat) {
                $q->whereNull('jenis_surat')
                    ->orWhereNotIn('jenis_surat', array_keys($jenisSurat));
            });
        } elseif ($jenisAktif !== '' && array_key_exists($jenisAktif, $jenisSurat)) {
            $query->where('jenis_surat', $jenisAktif);
        } else {
            $jenisAktif = '';
        }

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('nama_lengkap', 'like', '%' . $kataKunci . '%')
                    ->orWhere('kode_referensi', 'like', '%' . $kataKunci . '%');
            });
        }

        $kategoriMap = config('surat.kategori', [
            'umum' => 'Umum',
            'kependudukan' => 'Kependudukan',
            'pernikahan' => 'Pernikahan',
            'pertanahan' => 'Pertanahan',
            'lainnya' => 'Lainnya',
        ]);
        $jenisSuratPerKategori = [];
        foreach ($kategoriMap as $kodeKategori => $labelKategori) {
            $jenisSuratPerKategori[$kodeKategori] = [
                'label' => $labelKategori,
                'items' => [],
            ];
        }
        foreach ($jenisSurat as $slug => $item) {
            $kat = (string) ($item['kategori'] ?? 'lainnya');
            if (! array_key_exists($kat, $jenisSuratPerKategori)) {
                $kat = 'lainnya';
            }
            $jenisSuratPerKategori[$kat]['items'][$slug] = $item;
        }

        return view('admin.surat.index', [
            'daftarSurat' => $query->paginate(15)->withQueryString(),
            'statusList' => self::STATUS_LIST,
            'jenisSurat' => $jenisSurat,
            'jenisSuratPerKategori' => $jenisSuratPerKategori,
            'statusAktif' => $statusAktif,
            'jenisAktif' => $jenisAktif,
            'kataKunci' => $kataKunci,
        ]);
    }

    public function show(PermohonanSurat $surat)
    {
        AuditLogger::catat('lihat_surat', $surat, "Melihat detail permohonan {$surat->kode_referensi}");

        [$cetakMeta, $cetakFields, $cetakValues] = $this->resolveCetakData($surat);

        return view('admin.surat.show', [
            'surat' => $surat,
            'statusList' => self::STATUS_LIST,
            'jenisSurat' => config('surat.jenis', LayananController::JENIS_SURAT),
            'cetakMeta' => $cetakMeta,
            'cetakFields' => $cetakFields,
            'cetakValues' => $cetakValues,
        ]);
    }

    public function simpanCetakData(Request $request, PermohonanSurat $surat)
    {
        [, $cetakFields] = $this->resolveCetakData($surat);
        $allowedKeys = array_column($cetakFields, 'key');

        $rawInput = $request->input('cetak', []);
        if (! is_array($rawInput)) {
            throw ValidationException::withMessages([
                'cetak' => 'Format data cetak tidak valid.',
            ]);
        }

        $unknownKeys = array_diff(array_keys($rawInput), $allowedKeys);
        if ($unknownKeys !== []) {
            throw ValidationException::withMessages([
                'cetak' => 'Terdapat field cetak yang tidak dikenal: ' . implode(', ', $unknownKeys) . '.',
            ]);
        }

        $rules = [];
        $messages = [];
        foreach ($cetakFields as $field) {
            $key = $field['key'];
            $max = (int) ($field['max_length'] ?? 255);
            $fieldRules = [! empty($field['wajib']) ? 'required' : 'nullable'];

            if (($field['tipe'] ?? 'text') === 'date') {
                $fieldRules[] = 'date';
                $messages["cetak.{$key}.date"] = "{$field['label']} harus berupa tanggal yang valid.";
            } else {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:' . $max;
                $messages["cetak.{$key}.max"] = "{$field['label']} maksimal {$max} karakter.";
            }

            $rules["cetak.{$key}"] = $fieldRules;
            $messages["cetak.{$key}.required"] = "{$field['label']} wajib diisi.";
        }

        $validated = $request->validate($rules, $messages);

        $saved = [];
        foreach ($cetakFields as $field) {
            $key = $field['key'];
            $val = $validated['cetak'][$key] ?? null;
            $saved[$key] = is_string($val) ? trim($val) : $val;
        }

        $surat->update(['cetak_data' => $saved]);

        AuditLogger::catat('update_cetak_surat', $surat, "Memperbarui data cetak surat {$surat->kode_referensi}");

        return back()->with('admin_status', "Data cetak surat {$surat->kode_referensi} berhasil disimpan.");
    }

    public function cetak(PermohonanSurat $surat)
    {
        [$cetakMeta, $cetakFields, $cetakValues] = $this->resolveCetakData($surat);

        AuditLogger::catat('cetak_surat', $surat, "Membuka halaman cetak surat {$surat->kode_referensi}");

        $tanggalFormatted = '-';
        if (! empty($cetakValues['tanggal_surat'])) {
            try {
                $tanggalFormatted = Carbon::parse($cetakValues['tanggal_surat'], 'Asia/Makassar')->locale('id')->translatedFormat('d F Y');
            } catch (\Throwable) {
                $tanggalFormatted = (string) $cetakValues['tanggal_surat'];
            }
        }

        return view('admin.surat.cetak', [
            'surat' => $surat,
            'jenisSurat' => config('surat.jenis', LayananController::JENIS_SURAT),
            'cetakMeta' => $cetakMeta,
            'cetakFields' => $cetakFields,
            'cetakValues' => $cetakValues,
            'tanggalFormatted' => $tanggalFormatted,
        ]);
    }

    /**
     * @return array{0: array<string, mixed>, 1: list<array<string, mixed>>, 2: array<string, string>}
     */
    private function resolveCetakData(PermohonanSurat $surat): array
    {
        $defaultMeta = config('surat.cetak_default', []);
        $allJenis = config('surat.jenis', []);
        $slug = (string) $surat->jenis_surat;
        // Whitelist slug jenis surat ke template cetak agar isi tidak tertukar
        $jenisMeta = ($slug !== '' && array_key_exists($slug, $allJenis) && is_array($allJenis[$slug]))
            ? $allJenis[$slug]
            : [];
        $meta = array_merge($defaultMeta, $jenisMeta);
        $fields = $meta['cetak_fields'] ?? $defaultMeta['cetak_fields'] ?? [];
        $stored = is_array($surat->cetak_data) ? $surat->cetak_data : [];

        $values = [];
        foreach ($fields as $field) {
            $key = $field['key'];
            if (array_key_exists($key, $stored) && $stored[$key] !== null && $stored[$key] !== '') {
                $values[$key] = (string) $stored[$key];
                continue;
            }

            if ($key === 'keperluan') {
                $values[$key] = (string) ($surat->keperluan ?? '');
            } elseif ($key === 'tanggal_surat') {
                $values[$key] = now('Asia/Makassar')->format('Y-m-d');
            } else {
                $values[$key] = (string) ($field['default'] ?? '');
            }
        }

        // Sinkronkan tahun pada format nomor surat contoh dengan tahun tanggal surat secara dinamis (WITA)
        $tahunSurat = now('Asia/Makassar')->format('Y');
        if (! empty($values['tanggal_surat'])) {
            try {
                $tahunSurat = Carbon::parse($values['tanggal_surat'], 'Asia/Makassar')->format('Y');
            } catch (\Throwable) {
                $tahunSurat = now('Asia/Makassar')->format('Y');
            }
        }

        if (! empty($meta['format_nomor']) && is_string($meta['format_nomor'])) {
            $meta['format_nomor'] = preg_replace('/\b\d{4}\b$/', $tahunSurat, $meta['format_nomor']) ?? $meta['format_nomor'];
        }

        foreach ($fields as &$field) {
            if (($field['key'] ?? '') === 'nomor_surat' && ! empty($field['placeholder']) && is_string($field['placeholder'])) {
                $field['placeholder'] = preg_replace('/\b\d{4}\b$/', $tahunSurat, $field['placeholder']) ?? $field['placeholder'];
            }
        }
        unset($field);

        return [$meta, $fields, $values];
    }

    public function update(Request $request, PermohonanSurat $surat)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(self::STATUS_LIST))],
            'catatan_petugas' => ['required_if:status,ditolak', 'nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status permohonan wajib dipilih.',
            'status.in' => 'Status permohonan tidak valid.',
            'catatan_petugas.required_if' => 'Catatan petugas wajib diisi jika permohonan ditolak.',
            'catatan_petugas.max' => 'Catatan petugas maksimal 1000 karakter.',
        ]);

        $catatan = isset($validated['catatan_petugas'])
            ? strip_tags(trim($validated['catatan_petugas']))
            : null;

        $surat->update([
            'status' => $validated['status'],
            'catatan_petugas' => $catatan !== '' ? $catatan : null,
        ]);

        AuditLogger::catat('update_surat', $surat, "Mengubah status {$surat->kode_referensi} menjadi {$surat->status}");

        return back()->with('admin_status', "Status permohonan {$surat->kode_referensi} berhasil diperbarui.");
    }
}
