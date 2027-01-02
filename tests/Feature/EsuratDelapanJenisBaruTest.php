<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\PermohonanSurat;
use App\Models\User;
use App\Models\WargaUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EsuratDelapanJenisBaruTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function basePayload(string $jenisSlug): array
    {
        return [
            'jenis_surat' => $jenisSlug,
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '6409040101950001',
            'no_hp' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01, Dusun I, Desa Sukomulyo',
            'keperluan' => 'Keperluan administrasi kependudukan warga Desa Sukomulyo.',
            'ktp' => UploadedFile::fake()->image('ktp-asli.jpg', 600, 400),
            'kk' => UploadedFile::fake()->create('kk-asli.pdf', 120, 'application/pdf'),
            'persetujuan' => '1',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function dataPemohonUmum(bool $denganKewarganegaraan = true): array
    {
        $data = [
            'tempat_tanggal_lahir' => 'Penajam, 17 Agustus 1995',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'status_perkawinan' => 'Belum Kawin',
            'pekerjaan' => 'Wiraswasta',
        ];

        if ($denganKewarganegaraan) {
            $data['kewarganegaraan'] = 'WNI';
        }

        return $data;
    }

    public function test_kematian_tidak_aktif_dan_total_24_jenis_surat_terdaftar(): void
    {
        $jenis = config('surat.jenis', []);

        $this->assertCount(24, $jenis);
        $this->assertArrayNotHasKey('kematian', $jenis);
        $this->assertArrayNotHasKey('surat_kematian', $jenis);
        $this->assertArrayNotHasKey('pdam', $jenis);
        $this->assertArrayNotHasKey('penghasilan_wali', $jenis);

        $this->post(route('esurat.store'), $this->basePayload('kematian'))
            ->assertSessionHasErrors(['jenis_surat']);
    }

    public function test_delapan_jenis_surat_baru_upload_privat_lacak_cetak_dan_filter_admin(): void
    {
        Storage::fake('private');
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);
        $warga = WargaUser::create([
            'name' => 'Budi Warga',
            'email' => 'budi.warga@example.test',
            'password' => 'Password123!',
        ]);

        $kasus = [
            'sktm_sekolah' => [
                'judul_cetak' => 'SURAT KETERANGAN TIDAK MAMPU (SEKOLAH)',
                'nama' => 'Surat Keterangan Tidak Mampu (Sekolah)',
                'data_tambahan' => array_merge($this->dataPemohonUmum(true), [
                    'diberikan_untuk' => 'Pengajuan Beasiswa KIP Kuliah',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Pengajuan Beasiswa KIP Kuliah',
            ],
            'sktm_umum' => [
                'judul_cetak' => 'SURAT KETERANGAN TIDAK MAMPU (UMUM)',
                'nama' => 'Surat Keterangan Tidak Mampu (Umum)',
                'data_tambahan' => $this->dataPemohonUmum(true),
                'files' => ['pengantar_rt', 'sktm_rt'],
                'cek_cetak' => 'Penajam, 17 Agustus 1995',
            ],
            'penghasilan_orang_tua' => [
                'judul_cetak' => 'SURAT KETERANGAN PENGHASILAN ORANG TUA',
                'nama' => 'Surat Keterangan Penghasilan Orang Tua',
                'data_tambahan' => array_merge($this->dataPemohonUmum(true), [
                    'penghasilan_per_bulan' => 'Rp 2.500.000',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Rp 2.500.000',
            ],
            'domisili_usaha' => [
                'judul_cetak' => 'SURAT KETERANGAN DOMISILI USAHA',
                'nama' => 'Surat Keterangan Domisili Usaha',
                'data_tambahan' => array_merge($this->dataPemohonUmum(true), [
                    'usaha_dimiliki' => 'Bengkel Maju Jaya',
                    'alamat_usaha' => 'Jl. Poros RT 02 Dusun I',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Bengkel Maju Jaya',
            ],
            'kehilangan' => [
                'judul_cetak' => 'SURAT KETERANGAN KEHILANGAN',
                'nama' => 'Surat Keterangan Kehilangan',
                'data_tambahan' => array_merge($this->dataPemohonUmum(true), [
                    'barang_hilang' => 'Dompet berisi KTP dan SIM C',
                ]),
                'files' => ['pengantar_rt', 'surat_kehilangan_polisi'],
                'cek_cetak' => 'Dompet berisi KTP dan SIM C',
            ],
            'kelahiran' => [
                'judul_cetak' => 'SURAT KETERANGAN KELAHIRAN',
                'nama' => 'Surat Keterangan Kelahiran',
                'data_tambahan' => [
                    'nama_bayi' => 'Aisyah Putri',
                    'jenis_kelamin_bayi' => 'Perempuan',
                    'tempat_dilahirkan' => 'Puskesmas Sepaku',
                    'hari_tanggal_lahir' => 'Senin, 12 Januari 2026',
                    'jam_lahir' => '08:30 WITA',
                    'anak_ke' => '1',
                    'berat_bayi' => '3,2 kg',
                    'panjang_bayi' => '49 cm',
                    'nama_ayah' => 'Budi Santoso',
                    'nama_ibu' => 'Siti Rahma',
                    'alamat_orang_tua' => 'RT 01, Dusun I, Desa Sukomulyo',
                ],
                'files' => ['pengantar_rt', 'surat_lahir_bidan'],
                'cek_cetak' => 'Aisyah Putri',
            ],
            'pindah' => [
                'judul_cetak' => 'SURAT KETERANGAN PINDAH',
                'nama' => 'Surat Keterangan Pindah',
                'data_tambahan' => array_merge($this->dataPemohonUmum(true), [
                    'alamat_tujuan_pindah' => 'Jl. Merdeka RT 05, Balikpapan',
                    'alasan_pindah' => 'Pekerjaan',
                    'jumlah_anggota_pindah' => '3',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Jl. Merdeka RT 05, Balikpapan',
            ],
            'belum_pernah_nikah' => [
                'judul_cetak' => 'SURAT KETERANGAN BELUM PERNAH NIKAH',
                'nama' => 'Surat Keterangan Belum Pernah Nikah',
                'data_tambahan' => $this->dataPemohonUmum(false),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Belum Kawin',
            ],
        ];

        $ipIndex = 10;
        foreach ($kasus as $slug => $spec) {
            $ipIndex++;
            $payload = $this->basePayload($slug);
            $payload['data_tambahan'] = $spec['data_tambahan'];
            foreach ($spec['files'] as $kodeFile) {
                $payload[$kodeFile] = UploadedFile::fake()->create("{$kodeFile}-rahasia.pdf", 100, 'application/pdf');
            }

            $this->actingAs($warga, 'warga')
                ->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$ipIndex}"])
                ->post(route('esurat.store'), $payload)
                ->assertRedirect(route('esurat.index'))
                ->assertSessionHas('esurat_success');

            $surat = PermohonanSurat::where('jenis_surat', $slug)->latest('id')->firstOrFail();
            $this->assertSame($warga->id, $surat->warga_id);

            // Verifikasi berkas tersimpan privat dengan UUID, bukan public
            Storage::disk('private')->assertExists($surat->ktp_path);
            Storage::disk('private')->assertExists($surat->kk_path);
            foreach ($spec['files'] as $kodeFile) {
                $path = $surat->berkasPath($kodeFile);
                $this->assertNotNull($path, "Path {$kodeFile} untuk {$slug} harus terisi");
                $this->assertStringNotContainsString("{$kodeFile}-rahasia", $path);
                Storage::disk('private')->assertExists($path);
                Storage::disk('public')->assertMissing($path);
            }

            // Lacak tamu menampilkan nama jenis surat manusiawi
            $this->get(route('layanan.status-permohonan', ['kode' => $surat->kode_referensi]))
                ->assertOk()
                ->assertSee($spec['nama']);

            // Detail warga tidak membocorkan path berkas privat
            $this->actingAs($warga, 'warga')
                ->get(route('warga.riwayat.surat', $surat->id))
                ->assertOk()
                ->assertSee($spec['cek_cetak'])
                ->assertDontSee('esurat/pengantar_rt/');

            // Cetak admin menampilkan judul surat & data sesuai slug, tanpa bocor path berkas
            $this->actingAs($admin, 'web')
                ->get(route('admin.surat.cetak', $surat))
                ->assertOk()
                ->assertSee($spec['judul_cetak'])
                ->assertSee($spec['cek_cetak'])
                ->assertDontSee('esurat/pengantar_rt/')
                ->assertDontSee($surat->ktp_path);

            // Filter admin per jenis surat bekerja
            $this->actingAs($admin, 'web')
                ->get(route('admin.surat.index', ['jenis' => $slug]))
                ->assertOk()
                ->assertSee($surat->kode_referensi);
        }
    }

    public function test_regresi_lima_jenis_surat_lama_tetap_berfungsi_tanpa_pengantar_rt(): void
    {
        Storage::fake('private');

        $limaLama = [
            'sku' => [
                'nama_usaha' => 'Warung Sederhana',
                'jenis_usaha' => 'Perdagangan / Warung',
                'lokasi_usaha' => 'RT 01 Dusun I',
            ],
            'sktm' => [
                'tujuan_sktm' => 'Bantuan Sosial',
            ],
            'domisili' => [
                'status_tinggal' => 'Penduduk Tetap',
            ],
            'skck' => [
                'tujuan_skck' => 'Melamar pekerjaan',
            ],
            'umum' => [
                'keterangan_tambahan' => 'Pengantar administrasi',
            ],
        ];

        foreach ($limaLama as $slug => $dataTambahan) {
            $payload = $this->basePayload($slug);
            $payload['data_tambahan'] = $dataTambahan;

            $this->post(route('esurat.store'), $payload)
                ->assertRedirect(route('esurat.index'))
                ->assertSessionHas('esurat_success');

            $this->assertDatabaseHas('permohonan_surat', ['jenis_surat' => $slug]);
        }
    }

    public function test_validasi_bahasa_indonesia_tidak_mentah_untuk_field_dan_berkas_baru(): void
    {
        Storage::fake('private');

        $response = $this->post(route('esurat.store'), [
            'jenis_surat' => 'kehilangan',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '6409040101950001',
            'no_hp' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01, Dusun I, Desa Sukomulyo',
            'keperluan' => 'Pengurusan surat keterangan kehilangan dokumen.',
            'persetujuan' => '1',
        ]);

        $response->assertSessionHasErrors([
            'ktp',
            'kk',
            'pengantar_rt',
            'surat_kehilangan_polisi',
            'data_tambahan.barang_hilang',
        ]);

        $errors = session('errors')->all();
        foreach ($errors as $msg) {
            $this->assertStringNotContainsString('validation.', $msg);
        }
    }

    public function test_otorisasi_unduh_berkas_tambahan_privat_dan_audit_log(): void
    {
        Storage::fake('private');

        $admin = User::factory()->create(['is_admin' => true]);
        $nonAdmin = User::factory()->create(['is_admin' => false]);

        $payload = $this->basePayload('kehilangan');
        $payload['data_tambahan'] = array_merge($this->dataPemohonUmum(true), [
            'barang_hilang' => 'BPKB Motor',
        ]);
        $payload['pengantar_rt'] = UploadedFile::fake()->create('rt.pdf', 80, 'application/pdf');
        $payload['surat_kehilangan_polisi'] = UploadedFile::fake()->create('polisi.pdf', 80, 'application/pdf');

        $this->post(route('esurat.store'), $payload)->assertRedirect(route('esurat.index'));

        $surat = PermohonanSurat::where('jenis_surat', 'kehilangan')->firstOrFail();
        $urlPolisi = route('admin.berkas.unduh', ['modul' => 'surat', 'id' => $surat->id, 'kolom' => 'surat_kehilangan_polisi']);
        $urlIlegal = route('admin.berkas.unduh', ['modul' => 'surat', 'id' => $surat->id, 'kolom' => 'kolom_palsu']);

        // Tamu -> redirect login admin
        $this->get($urlPolisi)->assertRedirect(route('admin.login'));

        // Non-admin -> 403
        $this->actingAs($nonAdmin)->get($urlPolisi)->assertForbidden();

        // Admin -> 200 & tercatat di audit log
        $this->actingAs($admin)->get($urlPolisi)->assertOk();
        $this->assertDatabaseHas('audit_logs', [
            'aksi' => 'unduh_berkas',
            'model_id' => $surat->id,
        ]);
        $log = AuditLog::where('aksi', 'unduh_berkas')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString('SURAT_KEHILANGAN_POLISI', (string) $log->ringkasan);

        // Kolom tidak dikenal -> 404
        $this->actingAs($admin)->get($urlIlegal)->assertNotFound();
    }

    public function test_panel_syarat_surat_di_beranda_ringkas_dan_daftar_lengkap_di_halaman_esurat(): void
    {
        $home = $this->get(route('home'));
        $home->assertOk()
            ->assertSee('24 jenis surat tersedia secara daring.')
            ->assertSee('Lihat semua jenis surat dan persyaratan');

        // Hanya 5 baris ringkas di beranda, bukan 24 baris penuh
        $this->assertSame(5, substr_count($home->getContent(), 'class="home-syarat-row"'));

        // Daftar lengkap 13 jenis tetap tampil di halaman E-Surat
        $esurat = $this->get(route('esurat.index'));
        $esurat->assertOk();
        foreach (config('surat.jenis', []) as $definisi) {
            $esurat->assertSee($definisi['nama']);
        }
    }

    public function test_total_upload_melebihi_batas_aman_ditolak_dengan_pesan_indonesia_tanpa_berkas_yatim(): void
    {
        Storage::fake('private');

        // 4 berkas masing-masing 1800 KB (< 2 MB per berkas), tetapi total 7200 KB (> batas aman 6144 KB / 6 MB)
        $payload = [
            'jenis_surat' => 'kehilangan',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '6409040101950001',
            'no_hp' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01, Dusun I, Desa Sukomulyo',
            'keperluan' => 'Pengurusan surat kehilangan dokumen penting warga.',
            'data_tambahan' => array_merge($this->dataPemohonUmum(true), [
                'barang_hilang' => 'STNK Motor',
            ]),
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 1800, 'application/pdf'),
            'kk' => UploadedFile::fake()->create('kk.pdf', 1800, 'application/pdf'),
            'pengantar_rt' => UploadedFile::fake()->create('rt.pdf', 1800, 'application/pdf'),
            'surat_kehilangan_polisi' => UploadedFile::fake()->create('polisi.pdf', 1800, 'application/pdf'),
            'persetujuan' => '1',
        ];

        $response = $this->post(route('esurat.store'), $payload);
        $response->assertSessionHasErrors(['berkas_total']);

        $pesan = session('errors')->first('berkas_total');
        $this->assertStringContainsString('melebihi batas aman 6 MB', $pesan);
        $this->assertStringNotContainsString('validation.', $pesan);

        // Pastikan tidak ada data tersimpan maupun berkas yatim di disk private
        $this->assertDatabaseCount('permohonan_surat', 0);
        $this->assertSame([], Storage::disk('private')->allFiles());
    }
}
