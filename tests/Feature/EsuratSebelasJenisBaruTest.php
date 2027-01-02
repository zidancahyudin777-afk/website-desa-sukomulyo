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

class EsuratSebelasJenisBaruTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function basePayload(string $slug): array
    {
        return [
            'jenis_surat' => $slug,
            'nama_lengkap' => 'Ahmad Fauzi',
            'nik' => '6409040101960005',
            'no_hp' => '081234567895',
            'dusun' => 'Dusun II',
            'alamat' => 'RT 02, Dusun II, Desa Sukomulyo',
            'keperluan' => 'Keperluan administrasi resmi warga Desa Sukomulyo.',
            'ktp' => UploadedFile::fake()->image('ktp-pemohon.jpg', 600, 400),
            'kk' => UploadedFile::fake()->create('kk-pemohon.pdf', 100, 'application/pdf'),
            'persetujuan' => '1',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function dataPemohonUmum(): array
    {
        return [
            'tempat_tanggal_lahir' => 'Sepaku, 10 Mei 1996',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'status_perkawinan' => 'Kawin',
            'pekerjaan' => 'Wiraswasta',
            'kewarganegaraan' => 'WNI',
        ];
    }

    public function test_sebelas_jenis_surat_baru_upload_privat_lacak_cetak_dan_dashboard_admin(): void
    {
        Storage::fake('private');
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);
        $warga = WargaUser::create([
            'name' => 'Ahmad Warga',
            'email' => 'ahmad.warga@example.test',
            'password' => 'Password123!',
        ]);

        $kasus = [
            'rekomendasi_beasiswa' => [
                'nama' => 'Surat Rekomendasi Beasiswa',
                'judul_cetak' => 'SURAT REKOMENDASI BEASISWA',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'nama_beasiswa' => 'Beasiswa Kaltim Tuntas',
                    'asal_sekolah_kampus' => 'Universitas Mulawarman',
                ]),
                'files' => [],
                'cek_cetak' => 'Beasiswa Kaltim Tuntas',
            ],
            'pernyataan_tanggungan' => [
                'nama' => 'Surat Pernyataan Tanggungan',
                'judul_cetak' => 'SURAT PERNYATAAN TANGGUNGAN',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'nama_anak' => 'Rizky Pratama',
                    'hubungan_keluarga' => 'Anak Kandung',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Rizky Pratama',
            ],
            'pernyataan_status' => [
                'nama' => 'Surat Pernyataan Status Perkawinan',
                'judul_cetak' => 'SURAT PERNYATAAN STATUS PERKAWINAN',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'status_dinyatakan' => 'Belum Pernah Menikah',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Belum Pernah Menikah',
            ],
            'pernyataan_berpisah' => [
                'nama' => 'Surat Pernyataan Berpisah',
                'judul_cetak' => 'SURAT PERNYATAAN BERPISAH',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'nama_pasangan' => 'Pasangan Uji',
                    'tanggal_berpisah' => '15 Mei 2024',
                ]),
                'files' => ['pengantar_rt', 'materai'],
                'cek_cetak' => '15 Mei 2024',
            ],
            'pernyataan_nikah_siri' => [
                'nama' => 'Surat Pernyataan Nikah Siri',
                'judul_cetak' => 'SURAT PERNYATAAN NIKAH SIRI',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'nama_pasangan' => 'Pasangan Siri Uji',
                    'tanggal_nikah_siri' => '10 Agustus 2023',
                    'tempat_nikah_siri' => 'Desa Sukomulyo',
                ]),
                'files' => ['pengantar_rt', 'materai'],
                'cek_cetak' => '10 Agustus 2023',
            ],
            'pernyataan_tidak_memiliki_kk_ijazah' => [
                'nama' => 'Surat Pernyataan Tidak Memiliki KK / Ijazah',
                'judul_cetak' => 'SURAT PERNYATAAN TIDAK MEMILIKI KK / IJAZAH',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'dokumen_tidak_dimiliki' => 'Ijazah',
                    'alasan_tidak_memiliki' => 'Hilang saat pindah rumah beberapa tahun lalu',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Hilang saat pindah rumah beberapa tahun lalu',
            ],
            'pernyataan_tidak_memiliki_slip_gaji' => [
                'nama' => 'Surat Pernyataan Tidak Memiliki Slip Gaji',
                'judul_cetak' => 'SURAT PERNYATAAN TIDAK MEMILIKI SLIP GAJI',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'nama_orang_tua' => 'Slamet Riyadi',
                    'pekerjaan_orang_tua' => 'Petani',
                    'perkiraan_penghasilan_orang_tua' => 'Rp 1.800.000',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Slamet Riyadi',
            ],
            'sktm_listrik_kuliah' => [
                'nama' => 'Surat Keterangan Tidak Mampu (Listrik / Kuliah)',
                'judul_cetak' => 'SURAT KETERANGAN TIDAK MAMPU (LISTRIK / KULIAH)',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'tujuan_penggunaan' => 'Keringanan Listrik (PLN)',
                    'keterangan_tujuan' => 'ID Pelanggan 520100112233',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Keringanan Listrik (PLN)',
            ],
            'rumah_tidak_layak' => [
                'nama' => 'Surat Keterangan Rumah Tidak Layak Huni',
                'judul_cetak' => 'SURAT KETERANGAN RUMAH TIDAK LAYAK HUNI',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'kondisi_rumah' => 'Atap seng bocor dan dinding papan lapuk',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Atap seng bocor dan dinding papan lapuk',
            ],
            'perubahan_pekerjaan' => [
                'nama' => 'Surat Keterangan Perubahan Pekerjaan',
                'judul_cetak' => 'SURAT KETERANGAN PERUBAHAN PEKERJAAN',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'pekerjaan_sebelumnya' => 'Pelajar / Mahasiswa',
                    'pekerjaan_sekarang' => 'Karyawan Swasta',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => 'Karyawan Swasta',
            ],
            'hilang_kk' => [
                'nama' => 'Surat Keterangan Hilang Kartu Keluarga (KK)',
                'judul_cetak' => 'SURAT KETERANGAN HILANG KARTU KELUARGA',
                'data_tambahan' => array_merge($this->dataPemohonUmum(), [
                    'nomor_kk' => '6409040101100099',
                    'alasan_hilang_kk' => 'Tercecer saat pengurusan administrasi di kecamatan',
                ]),
                'files' => ['pengantar_rt'],
                'cek_cetak' => '6409040101100099',
            ],
        ];

        $ipIndex = 30;
        foreach ($kasus as $slug => $spec) {
            $ipIndex++;
            $payload = $this->basePayload($slug);
            $payload['data_tambahan'] = $spec['data_tambahan'];
            foreach ($spec['files'] as $kodeFile) {
                $payload[$kodeFile] = UploadedFile::fake()->create("{$kodeFile}-rahasia.pdf", 80, 'application/pdf');
            }

            $this->actingAs($warga, 'warga')
                ->withServerVariables(['REMOTE_ADDR' => "10.0.1.{$ipIndex}"])
                ->post(route('esurat.store'), $payload)
                ->assertRedirect(route('esurat.index'))
                ->assertSessionHas('esurat_success');

            $surat = PermohonanSurat::where('jenis_surat', $slug)->latest('id')->firstOrFail();

            Storage::disk('private')->assertExists($surat->ktp_path);
            Storage::disk('private')->assertExists($surat->kk_path);
            foreach ($spec['files'] as $kodeFile) {
                $path = $surat->berkasPath($kodeFile);
                $this->assertNotNull($path);
                $this->assertStringNotContainsString("{$kodeFile}-rahasia", $path);
                Storage::disk('private')->assertExists($path);
                Storage::disk('public')->assertMissing($path);
            }

            // Lacak tamu tampilkan nama manusiawi dan TIDAK membocorkan data_tambahan sensitif
            $this->get(route('layanan.status-permohonan', ['kode' => $surat->kode_referensi]))
                ->assertOk()
                ->assertSee($spec['nama'])
                ->assertDontSee($spec['cek_cetak']);

            // Cetak admin tampilkan judul & data khusus tanpa bocor path berkas
            $cetakRes = $this->actingAs($admin, 'web')
                ->get(route('admin.surat.cetak', $surat))
                ->assertOk()
                ->assertSee($spec['judul_cetak'])
                ->assertSee($spec['cek_cetak'])
                ->assertDontSee($surat->ktp_path);

            if ($slug === 'pernyataan_nikah_siri') {
                $cetakRes->assertSee('bukan buku atau akta nikah')
                    ->assertSee('belum tercatat di Dukcapil')
                    ->assertSee('Materai jika diperlukan');
            }

            if ($slug === 'pernyataan_berpisah') {
                $cetakRes->assertSee('bukan akta cerai dan bukan putusan pengadilan')
                    ->assertSee('Materai jika diperlukan');
            }
        }

        // Pastikan data_tambahan sensitif tidak masuk audit_logs.ringkasan
        foreach (AuditLog::all() as $log) {
            $this->assertStringNotContainsString('6409040101100099', (string) $log->ringkasan);
            $this->assertStringNotContainsString('Pasangan Siri Uji', (string) $log->ringkasan);
        }

        // Pastikan berkas materai bisa diunduh admin-only
        $suratBerpisah = PermohonanSurat::where('jenis_surat', 'pernyataan_berpisah')->firstOrFail();
        $urlMaterai = route('admin.berkas.unduh', ['modul' => 'surat', 'id' => $suratBerpisah->id, 'kolom' => 'materai']);
        $this->actingAs($admin, 'web')->get($urlMaterai)->assertOk();

        // Dashboard admin tampilkan nama lengkap jenis terbaru (bukan slug mentah hilang_kk)
        $this->actingAs($admin, 'web')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Surat Keterangan Hilang Kartu Keluarga (KK)')
            ->assertDontSee('>hilang_kk<', false);
    }

    public function test_validasi_field_wajib_jenis_baru_berbahasa_indonesia(): void
    {
        Storage::fake('private');

        $response = $this->post(route('esurat.store'), [
            'jenis_surat' => 'hilang_kk',
            'nama_lengkap' => 'Ahmad Fauzi',
            'nik' => '6409040101960005',
            'no_hp' => '081234567895',
            'dusun' => 'Dusun II',
            'alamat' => 'RT 02, Dusun II, Desa Sukomulyo',
            'keperluan' => 'Pengurusan penerbitan kembali Kartu Keluarga hilang.',
            'persetujuan' => '1',
        ]);

        $response->assertSessionHasErrors([
            'ktp',
            'kk',
            'pengantar_rt',
            'data_tambahan.nomor_kk',
            'data_tambahan.alasan_hilang_kk',
        ]);

        foreach (session('errors')->all() as $pesan) {
            $this->assertStringNotContainsString('validation.', $pesan);
        }
    }
}
