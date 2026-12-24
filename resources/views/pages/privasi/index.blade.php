@extends('layouts.app')

@section('title', 'Kebijakan Privasi')
@section('meta_description', 'Kebijakan Privasi dan perlindungan data pribadi warga pada Portal Resmi Pemerintah Desa Suko Mulyo sesuai UU No. 27 Tahun 2022 (UU PDP).')

@section('content')

    <x-page-header
        title="Kebijakan Privasi"
        lead="Penjelasan mengenai pengumpulan, penggunaan, penyimpanan, dan perlindungan data pribadi warga pada Portal Resmi Pemerintah Desa Suko Mulyo."
        :breadcrumbs="[['label' => 'Kebijakan Privasi']]"
    />

    <section class="home-section" aria-labelledby="privasi-heading">
        <div class="container">
            <div class="berita-article-prose reveal">
                <span class="home-eyebrow">Perlindungan Data Pribadi</span>
                <h2 id="privasi-heading" class="home-section-title mb-4">Komitmen Pemerintah Desa Suko Mulyo</h2>

                <div class="mb-4 pb-4 hairline-bottom">
                    <h3 class="h5 font-editorial text-navy mb-2">1. Data Pribadi yang Dikumpulkan</h3>
                    <p class="mb-2">Saat menggunakan layanan administrasi daring, kami dapat mengumpulkan data berikut:</p>
                    <ul class="mb-0">
                        <li><strong>Layanan E-Surat:</strong> nama lengkap, Nomor Induk Kependudukan (NIK), nomor telepon/WhatsApp, wilayah dusun, alamat lengkap, dan uraian keperluan surat.</li>
                        <li><strong>Layanan E-Lapor:</strong> kategori laporan, lokasi kejadian, judul dan uraian laporan, nama pelapor (opsional), serta kontak pelapor.</li>
                    </ul>
                </div>

                <div class="mb-4 pb-4 hairline-bottom">
                    <h3 class="h5 font-editorial text-navy mb-2">2. Tujuan Penggunaan Data</h3>
                    <p class="mb-0">
                        Data yang Anda kirimkan digunakan semata-mata untuk verifikasi identitas, pemrosesan permohonan surat keterangan (E-Surat), serta peninjauan dan tindak lanjut laporan atau aspirasi masyarakat (E-Lapor) oleh perangkat desa yang berwenang.
                    </p>
                </div>

                <div class="mb-4 pb-4 hairline-bottom">
                    <h3 class="h5 font-editorial text-navy mb-2">3. Dasar Hukum &amp; Persetujuan</h3>
                    <p class="mb-0">
                        Pemrosesan data pribadi dilaksanakan berdasarkan persetujuan eksplisit Anda saat mengajukan formulir layanan dan dalam rangka pelaksanaan tugas pelayanan publik Pemerintah Desa sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP).
                    </p>
                </div>

                <div class="mb-4 pb-4 hairline-bottom">
                    <h3 class="h5 font-editorial text-navy mb-2">4. Penyimpanan &amp; Keamanan Data</h3>
                    <p class="mb-0">
                        Data sensitif seperti NIK, nomor telepon, dan kontak pelapor disimpan dalam bentuk terenkripsi pada sistem. Akses ke data tersebut dibatasi hanya untuk administrator resmi Pemerintah Desa dan setiap akses maupun perubahan status dicatat dalam log audit sistem.
                    </p>
                </div>

                <div class="mb-4 pb-4 hairline-bottom">
                    <h3 class="h5 font-editorial text-navy mb-2">5. Masa Retensi &amp; Hak Warga</h3>
                    <p class="mb-0">
                        Data pribadi pada permohonan atau laporan yang telah selesai atau ditolak akan dianonimkan secara berkala setelah melewati masa retensi (bawaan 365 hari). Warga berhak meminta konfirmasi, perbaikan, atau penghapusan data pribadi dengan datang langsung ke Kantor Desa Suko Mulyo membawa identitas resmi.
                    </p>
                </div>

                <div>
                    <h3 class="h5 font-editorial text-navy mb-2">6. Kontak Pengelola Data</h3>
                    <p class="mb-0">
                        Pertanyaan atau permintaan terkait perlindungan data pribadi dapat disampaikan langsung kepada Sekretariat Pemerintah Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur.
                    </p>
                </div>
            </div>
        </div>
    </section>

@endsection
