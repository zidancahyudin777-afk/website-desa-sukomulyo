<?php

namespace App\Http\Controllers;

use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LayananController extends Controller
{
    public const JENIS_SURAT = [
        'sku' => [
            'nama' => 'Surat Keterangan Usaha (SKU)',
            'deskripsi' => 'Untuk keperluan administrasi perizinan usaha mikro/kecil, perbankan, atau lembaga keuangan.',
            'syarat' => ['Fotokopi / foto KTP pemohon', 'Fotokopi / foto Kartu Keluarga (KK)', 'Surat pengantar RT setempat', 'Keterangan jenis dan lokasi usaha'],
        ],
        'sktm' => [
            'nama' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'deskripsi' => 'Untuk keperluan pengajuan bantuan pendidikan, keringanan biaya kesehatan, atau layanan sosial.',
            'syarat' => ['Fotokopi / foto KTP pemohon', 'Fotokopi / foto Kartu Keluarga (KK)', 'Surat pengantar RT setempat', 'Uraian tujuan penggunaan SKTM'],
        ],
        'domisili' => [
            'nama' => 'Surat Keterangan Domisili',
            'deskripsi' => 'Untuk menerangkan tempat tinggal warga di wilayah Desa Sukomulyo, Kecamatan Sepaku.',
            'syarat' => ['Fotokopi / foto KTP pemohon', 'Fotokopi / foto Kartu Keluarga (KK)', 'Surat pengantar RT setempat'],
        ],
        'skck' => [
            'nama' => 'Surat Pengantar SKCK',
            'deskripsi' => 'Pengantar dari Pemerintah Desa untuk penerbitan Surat Keterangan Catatan Kepolisian.',
            'syarat' => ['Fotokopi / foto KTP pemohon', 'Fotokopi / foto Kartu Keluarga (KK)', 'Surat pengantar RT setempat'],
        ],
        'umum' => [
            'nama' => 'Surat Pengantar Umum',
            'deskripsi' => 'Keperluan administrasi kependudukan atau pengantar resmi lainnya sesuai kebutuhan warga.',
            'syarat' => ['Fotokopi / foto KTP pemohon', 'Fotokopi / foto Kartu Keluarga (KK)', 'Uraian keperluan surat'],
        ],
    ];

    public const KATEGORI_LAPORAN = [
        'infrastruktur' => 'Infrastruktur & Jalan Lingkungan',
        'pelayanan' => 'Pelayanan Administrasi Desa',
        'kebersihan' => 'Kebersihan & Lingkungan',
        'keamanan' => 'Ketertiban & Keamanan',
        'sosial' => 'Sosial & Kemasyarakatan',
        'lainnya' => 'Saran & Aspirasi Lainnya',
    ];

    private function bersihkanTeks(?string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags((string) $value)) ?? '');
    }

    private function kodeAcak(string $prefix): string
    {
        return $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
    }

    private function hashNilai(string $value): string
    {
        return hash_hmac('sha256', $value, (string) config('app.key'));
    }

    private function jenisSuratConfig(): array
    {
        return config('surat.jenis', self::JENIS_SURAT);
    }

    private function simpanBerkasPrivat(UploadedFile $file, string $folder): string
    {
        if (! extension_loaded('fileinfo')) {
            throw ValidationException::withMessages([
                'berkas' => 'Layanan verifikasi berkas (fileinfo) belum aktif di server. Hubungi administrator desa.',
            ]);
        }

        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $namaAcak = Str::uuid()->toString() . '.' . $ext;
        $folderBersih = trim($folder, '/');

        Storage::disk('private')->putFileAs($folderBersih, $file, $namaAcak);

        return $folderBersih . '/' . $namaAcak;
    }

    private function adminWhatsappNumber(): ?string
    {
        $raw = trim((string) config('surat.admin_whatsapp', ''));
        if ($raw === '') {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        if (! preg_match('/^[1-9][0-9]{8,15}$/', $digits)) {
            return null;
        }

        return $digits;
    }

    public function esurat()
    {
        return view('pages.e-surat.index', [
            'jenisSuratList' => $this->jenisSuratConfig(),
            'adminWhatsapp' => $this->adminWhatsappNumber(),
        ]);
    }

    public function submitEsurat(Request $request)
    {
        // Proteksi anti-bot honeypot
        if ($request->filled('website_url')) {
            abort(422, 'Permintaan tidak valid.');
        }

        $jenisConfig = $this->jenisSuratConfig();
        $jenisSlug = (string) $request->input('jenis_surat', '');
        $definisi = $jenisConfig[$jenisSlug] ?? null;

        $rules = [
            'jenis_surat' => ['required', 'string', 'in:' . implode(',', array_keys($jenisConfig))],
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:120'],
            'nik' => ['required', 'digits:16'],
            'no_hp' => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'dusun' => ['required', 'string', 'in:Dusun I,Dusun II,Dusun III'],
            'alamat' => ['required', 'string', 'min:5', 'max:255'],
            'keperluan' => ['required', 'string', 'min:10', 'max:500'],
            'persetujuan' => ['accepted'],
        ];

        $messages = [
            'jenis_surat.required' => 'Jenis surat wajib dipilih.',
            'jenis_surat.in' => 'Jenis surat tidak valid.',
            'nama_lengkap.required' => 'Nama lengkap pemohon wajib diisi.',
            'nama_lengkap.min' => 'Nama lengkap pemohon minimal 3 karakter.',
            'nama_lengkap.max' => 'Nama lengkap pemohon maksimal 120 karakter.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid.',
            'dusun.required' => 'Wilayah dusun wajib dipilih.',
            'dusun.in' => 'Pilihan wilayah dusun tidak valid.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'alamat.min' => 'Alamat lengkap minimal 5 karakter.',
            'alamat.max' => 'Alamat lengkap maksimal 255 karakter.',
            'keperluan.required' => 'Keperluan surat wajib diisi.',
            'keperluan.min' => 'Uraian keperluan minimal 10 karakter.',
            'keperluan.max' => 'Uraian keperluan maksimal 500 karakter.',
            'persetujuan.accepted' => 'Anda harus menyetujui Kebijakan Privasi sebelum mengirim permohonan.',
        ];

        // Aturan syarat berkas dinamis dari config/surat.php (KTP, KK, dan berkas tambahan)
        $berkasLabels = config('surat.berkas_labels', [
            'ktp' => 'Berkas KTP',
            'kk' => 'Berkas Kartu Keluarga (KK)',
        ]);
        $syaratBerkas = collect($definisi['syarat_berkas'] ?? [])->keyBy('kode');
        $kodeBerkasAktif = array_values(array_unique(array_merge(
            ['ktp', 'kk'],
            $syaratBerkas->keys()->all()
        )));

        foreach ($kodeBerkasAktif as $kodeBerkas) {
            if (! array_key_exists($kodeBerkas, $berkasLabels)) {
                continue;
            }
            $wajib = (bool) ($syaratBerkas[$kodeBerkas]['wajib'] ?? false);
            $labelBerkas = $syaratBerkas[$kodeBerkas]['label'] ?? $berkasLabels[$kodeBerkas];
            $rules[$kodeBerkas] = [
                $wajib ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ];
            $messages[$kodeBerkas . '.required'] = $labelBerkas . ' wajib diunggah untuk jenis surat ini.';
            $messages[$kodeBerkas . '.file'] = $labelBerkas . ' tidak valid.';
            $messages[$kodeBerkas . '.mimes'] = 'Format ' . $labelBerkas . ' harus JPG, JPEG, PNG, atau PDF.';
            $messages[$kodeBerkas . '.max'] = 'Ukuran ' . $labelBerkas . ' maksimal 2 MB.';
        }

        // Aturan field dinamis per jenis surat dari config/surat.php
        foreach ($definisi['fields'] ?? [] as $field) {
            $namaField = $field['nama'];
            $key = 'data_tambahan.' . $namaField;
            $fieldRules = [! empty($field['wajib']) ? 'required' : 'nullable'];

            if (($field['tipe'] ?? 'text') === 'number') {
                $fieldRules[] = 'numeric';
            } elseif (($field['tipe'] ?? 'text') === 'select' && ! empty($field['opsi'])) {
                $fieldRules[] = 'string';
                $fieldRules[] = 'in:' . implode(',', $field['opsi']);
            } elseif (($field['tipe'] ?? 'text') === 'textarea') {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:500';
            } else {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:255';
            }

            $rules[$key] = $fieldRules;
            $messages[$key . '.required'] = $field['label'] . ' wajib diisi.';
            $messages[$key . '.in'] = 'Pilihan ' . $field['label'] . ' tidak valid.';
            $messages[$key . '.numeric'] = $field['label'] . ' harus berupa angka.';
            $messages[$key . '.string'] = $field['label'] . ' harus berupa teks.';
            $messages[$key . '.max'] = $field['label'] . ' terlalu panjang.';
        }

        $validated = $request->validate($rules, $messages);

        // Cek total ukuran seluruh berkas sebelum menyimpan apa pun ke storage (cegah error server & berkas yatim)
        $maxTotalKb = (int) config('surat.max_total_upload_kb', 6144);
        $maxTotalBytes = $maxTotalKb * 1024;
        $totalBytes = 0;
        foreach ($kodeBerkasAktif as $kodeBerkas) {
            if ($request->hasFile($kodeBerkas)) {
                $totalBytes += (int) ($request->file($kodeBerkas)?->getSize() ?? 0);
            }
        }
        if ($totalBytes > $maxTotalBytes) {
            $batasMb = rtrim(rtrim(number_format($maxTotalKb / 1024, 1, ',', ''), '0'), ',');
            throw ValidationException::withMessages([
                'berkas_total' => "Total ukuran seluruh berkas unggahan melebihi batas aman {$batasMb} MB. Mohon perkecil ukuran berkas Anda (maksimal 2 MB per berkas) lalu unggah kembali.",
            ]);
        }

        $savedPaths = [];
        try {
            $ktpPath = null;
            if ($request->hasFile('ktp')) {
                $ktpPath = $this->simpanBerkasPrivat($request->file('ktp'), 'esurat/ktp');
                $savedPaths[] = $ktpPath;
            }

            $kkPath = null;
            if ($request->hasFile('kk')) {
                $kkPath = $this->simpanBerkasPrivat($request->file('kk'), 'esurat/kk');
                $savedPaths[] = $kkPath;
            }

            $berkasTambahanPaths = [];
            foreach ($kodeBerkasAktif as $kodeBerkas) {
                if (in_array($kodeBerkas, ['ktp', 'kk'], true) || ! array_key_exists($kodeBerkas, $berkasLabels)) {
                    continue;
                }
                if ($request->hasFile($kodeBerkas)) {
                    $path = $this->simpanBerkasPrivat(
                        $request->file($kodeBerkas),
                        'esurat/' . $kodeBerkas
                    );
                    $berkasTambahanPaths[$kodeBerkas] = $path;
                    $savedPaths[] = $path;
                }
            }

            $dataTambahan = [];
            foreach ($definisi['fields'] ?? [] as $field) {
                $namaField = $field['nama'];
                $nilai = $validated['data_tambahan'][$namaField] ?? null;
                if ($nilai !== null && $nilai !== '') {
                    $dataTambahan[$namaField] = $this->bersihkanTeks((string) $nilai);
                }
            }
            if ($berkasTambahanPaths !== []) {
                $dataTambahan['_berkas'] = $berkasTambahanPaths;
            }

            $kode = $this->kodeAcak('SRT');

            $permohonan = PermohonanSurat::create([
                'warga_id' => auth('warga')->check() ? auth('warga')->id() : null,
                'kode_referensi' => $kode,
                'jenis_surat' => $validated['jenis_surat'],
                'nama_lengkap' => $this->bersihkanTeks($validated['nama_lengkap']),
                'nik_encrypted' => $validated['nik'],
                'nik_hash' => $this->hashNilai($validated['nik']),
                'no_hp_encrypted' => $this->bersihkanTeks($validated['no_hp']),
                'dusun' => $validated['dusun'],
                'alamat' => $this->bersihkanTeks($validated['alamat']),
                'keperluan' => $this->bersihkanTeks($validated['keperluan']),
                'ktp_path' => $ktpPath,
                'kk_path' => $kkPath,
                'data_tambahan' => $dataTambahan !== [] ? $dataTambahan : null,
                'status' => 'menunggu',
                'ip_hash' => $this->hashNilai((string) $request->ip()),
                'persetujuan_pada' => now(),
            ]);
        } catch (\Throwable $e) {
            foreach ($savedPaths as $orphanPath) {
                Storage::disk('private')->delete($orphanPath);
            }
            throw $e;
        }

        return redirect()
            ->route('esurat.index')
            ->with('esurat_success', [
                'kode' => $permohonan->kode_referensi,
                'jenis_surat' => $jenisConfig[$permohonan->jenis_surat]['nama'] ?? $permohonan->jenis_surat,
                'nama_lengkap' => $permohonan->nama_lengkap,
                'dusun' => $permohonan->dusun,
                'waktu' => ($permohonan->created_at?->format('d/m/Y H:i') ?? now()->format('d/m/Y H:i')) . ' WITA',
            ]);
    }

    public function statusPermohonan(Request $request)
    {
        $kodeInput = strtoupper(preg_replace('/[^A-Z0-9\-]/', '', trim((string) $request->query('kode', ''))) ?? '');

        $hasil = null;
        $tidakDitemukan = false;

        if ($kodeInput !== '') {
            $record = PermohonanSurat::where('kode_referensi', $kodeInput)->first();

            if ($record) {
                $statusLabels = [
                    'menunggu' => 'Menunggu Verifikasi',
                    'diproses' => 'Sedang Diproses',
                    'selesai' => 'Selesai',
                    'ditolak' => 'Ditolak',
                ];

                $jenisConfig = $this->jenisSuratConfig();
                $hasil = [
                    'kode' => $record->kode_referensi,
                    'jenis_surat' => $jenisConfig[$record->jenis_surat]['nama'] ?? $record->jenis_surat,
                    'nama_lengkap' => $record->nama_lengkap,
                    'dusun' => $record->dusun,
                    'status' => $statusLabels[$record->status] ?? ucfirst($record->status),
                    'tanggal' => $record->created_at ? $record->created_at->format('d/m/Y H:i') . ' WITA' : '-',
                    'catatan' => $record->catatan_petugas ?: 'Permohonan telah tercatat di sistem dan menunggu verifikasi berkas oleh perangkat desa.',
                ];
            } else {
                $tidakDitemukan = true;
            }
        }

        return view('pages.e-surat.tracking', [
            'kodeInput' => $kodeInput,
            'hasil' => $hasil,
            'tidakDitemukan' => $tidakDitemukan,
        ]);
    }

    public function elapor()
    {
        return view('pages.e-lapor.index', [
            'kategoriLaporan' => self::KATEGORI_LAPORAN,
            'adminWhatsapp' => $this->adminWhatsappNumber(),
        ]);
    }

    public function submitElapor(Request $request)
    {
        // Proteksi anti-bot honeypot
        if ($request->filled('website_url')) {
            abort(422, 'Permintaan tidak valid.');
        }

        $validated = $request->validate([
            'kategori_laporan' => ['required', 'string', 'in:' . implode(',', array_keys(self::KATEGORI_LAPORAN))],
            'judul_laporan' => ['required', 'string', 'min:5', 'max:150'],
            'lokasi' => ['required', 'string', 'min:3', 'max:180'],
            'isi_laporan' => ['required', 'string', 'min:15', 'max:1000'],
            'lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'nama_pelapor' => ['nullable', 'string', 'max:100'],
            'kontak_pelapor' => ['required', 'string', 'min:8', 'max:60'],
            'persetujuan' => ['accepted'],
        ], [
            'kategori_laporan.required' => 'Kategori laporan wajib dipilih.',
            'kategori_laporan.in' => 'Pilihan kategori laporan tidak valid.',
            'judul_laporan.required' => 'Judul laporan wajib diisi.',
            'judul_laporan.min' => 'Judul laporan minimal 5 karakter.',
            'judul_laporan.max' => 'Judul laporan maksimal 150 karakter.',
            'lokasi.required' => 'Lokasi kejadian wajib diisi.',
            'lokasi.min' => 'Lokasi kejadian minimal 3 karakter.',
            'lokasi.max' => 'Lokasi kejadian maksimal 180 karakter.',
            'isi_laporan.required' => 'Uraian laporan wajib diisi.',
            'isi_laporan.min' => 'Uraian laporan minimal 15 karakter agar mudah ditindaklanjuti.',
            'isi_laporan.max' => 'Uraian laporan maksimal 1000 karakter.',
            'lampiran.file' => 'Berkas lampiran tidak valid.',
            'lampiran.mimes' => 'Format lampiran harus JPG, JPEG, PNG, atau PDF.',
            'lampiran.max' => 'Ukuran lampiran maksimal 2 MB.',
            'nama_pelapor.max' => 'Nama pelapor maksimal 100 karakter.',
            'kontak_pelapor.required' => 'Nomor HP atau email kontak wajib diisi.',
            'kontak_pelapor.min' => 'Nomor HP atau email kontak minimal 8 karakter.',
            'kontak_pelapor.max' => 'Nomor HP atau email kontak maksimal 60 karakter.',
            'persetujuan.accepted' => 'Anda harus menyetujui Kebijakan Privasi sebelum mengirim laporan.',
        ]);

        $lampiranPath = $request->hasFile('lampiran')
            ? $this->simpanBerkasPrivat($request->file('lampiran'), 'elapor')
            : null;

        $tiket = $this->kodeAcak('LPR');

        $laporan = PengaduanWarga::create([
            'warga_id' => auth('warga')->check() ? auth('warga')->id() : null,
            'nomor_tiket' => $tiket,
            'kategori_laporan' => $validated['kategori_laporan'],
            'judul_laporan' => $this->bersihkanTeks($validated['judul_laporan']),
            'lokasi' => $this->bersihkanTeks($validated['lokasi']),
            'isi_laporan' => $this->bersihkanTeks($validated['isi_laporan']),
            'lampiran_path' => $lampiranPath,
            'nama_pelapor' => $this->bersihkanTeks($validated['nama_pelapor'] ?? null) ?: 'Warga (Anonim)',
            'kontak_encrypted' => $this->bersihkanTeks($validated['kontak_pelapor']),
            'status' => 'diterima',
            'ip_hash' => $this->hashNilai((string) $request->ip()),
            'persetujuan_pada' => now(),
        ]);

        return redirect()
            ->route('elapor.index')
            ->with('elapor_success', [
                'tiket' => $laporan->nomor_tiket,
                'judul' => $laporan->judul_laporan,
                'kategori' => self::KATEGORI_LAPORAN[$laporan->kategori_laporan],
            ]);
    }

    public function trackingElapor(Request $request)
    {
        $kodeInput = strtoupper(preg_replace('/[^A-Z0-9\-]/', '', trim((string) $request->query('tiket', ''))) ?? '');

        $hasil = null;
        $tidakDitemukan = false;

        if ($kodeInput !== '') {
            $record = PengaduanWarga::where('nomor_tiket', $kodeInput)->first();

            if ($record) {
                $statusLabels = [
                    'diterima' => 'Diterima',
                    'diproses' => 'Sedang Diproses',
                    'selesai' => 'Selesai',
                    'ditolak' => 'Ditolak',
                ];

                $hasil = [
                    'tiket' => $record->nomor_tiket,
                    'judul' => $record->judul_laporan,
                    'kategori' => self::KATEGORI_LAPORAN[$record->kategori_laporan] ?? $record->kategori_laporan,
                    'lokasi' => $record->lokasi,
                    'pelapor' => $record->nama_pelapor,
                    'status' => $statusLabels[$record->status] ?? ucfirst($record->status),
                    'tanggal' => $record->created_at ? $record->created_at->format('d/m/Y H:i') . ' WITA' : '-',
                    'catatan' => $record->tanggapan_admin ?: 'Laporan telah tersimpan di sistem dan menunggu peninjauan perangkat desa.',
                ];
            } else {
                $tidakDitemukan = true;
            }
        }

        return view('pages.e-lapor.tracking', [
            'kodeInput' => $kodeInput,
            'hasil' => $hasil,
            'tidakDitemukan' => $tidakDitemukan,
        ]);
    }
}
