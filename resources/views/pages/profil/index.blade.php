@extends('layouts.app')

@section('title', 'Profil Desa')
@section('meta_description', 'Profil resmi Pemerintah Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Kalimantan Timur. Sejarah desa, visi dan misi SUKOMULYO MANTAP, struktur organisasi pemerintahan desa, data wilayah, dan peta lokasi.')

@php
    /* Periksa otomatis apakah terdapat foto asli kantor desa di public/images/profil/ */
    $profilFiles = glob(public_path('images/profil/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
    $profilImage = count($profilFiles) ? asset('images/profil/' . basename($profilFiles[0])) : null;

    /* B. Data Visi & Misi Resmi Pemerintah Desa Sukomulyo */
    $visiUtama = 'SUKOMULYO MANTAP';
    $visiPenjelasan = 'Mandiri, Amanah, Nyaman, Transparan, Agamis, dan Profesional';
    $akronimMantap = [
        ['huruf' => 'M', 'kata' => 'Mandiri', 'makna' => 'Kemandirian desa dan perekonomian kerakyatan'],
        ['huruf' => 'A', 'kata' => 'Amanah', 'makna' => 'Penyelenggaraan pemerintahan yang dapat dipercaya'],
        ['huruf' => 'N', 'kata' => 'Nyaman', 'makna' => 'Lingkungan usaha dan kehidupan warga yang kondusif'],
        ['huruf' => 'T', 'kata' => 'Transparan', 'makna' => 'Keterbukaan informasi dan akuntabilitas program desa'],
        ['huruf' => 'A', 'kata' => 'Agamis', 'makna' => 'Penguatan nilai keagamaan dan spiritualitas sosial'],
        ['huruf' => 'P', 'kata' => 'Profesional', 'makna' => 'Tata kelola pelayanan dan SDM yang berkompeten'],
    ];

    $misiDesa = $misiDesa ?? [
        'Memantapkan sistem pemerintahan desa secara amanah, transparan, dan profesional dalam menjalankan program pemerintah untuk membangun desa.',
        'Memantapkan sistem perekonomian kerakyatan untuk bersaing di dunia usaha dan dunia industri (DUDI) secara mandiri dan nyaman.',
        'Memantapkan sistem pemberdayaan sumber daya manusia (SDM) berkualitas dalam mengembangkan skill dan kemampuan untuk membawa perubahan dari sektor pembangunan, perekonomian, pendidikan, seni budaya, dan kesehatan yang profesional.',
        'Memantapkan sistem kelembagaan pemerintah desa dan keagamaan dalam membangun spiritualitas kehidupan sosial bermasyarakat.',
    ];

    /* C. Struktur Organisasi dan Tata Kerja (SOTK) Pemerintah Desa Sukomulyo */
    $pimpinanDesa = [
        'kepala_desa' => [
            'jabatan' => 'Kepala Desa',
            'nama' => 'Mustain B., S.Pd.I',
            'keterangan' => 'Kepala Pemerintah Desa Sukomulyo',
        ],
        'sekretaris_desa' => [
            'jabatan' => 'Sekretaris Desa',
            'nama' => 'Aries Eko Prasetyo',
            'keterangan' => 'Koordinator Sekretariat & Administrasi Pemerintahan Desa',
        ],
    ];

    /* Unsur Sekretariat Desa: Kepala Urusan (Kaur) beserta Staf */
    $unsurSekretariat = [
        [
            'jabatan' => 'Kaur TU dan Umum',
            'nama' => 'Wulan Sari, SE',
            'bidang' => 'Tata Usaha, Administrasi Surat & Umum',
            'staf_jabatan' => 'Staf Kaur TU dan Umum',
            'staf_nama' => 'Wifaul Hamida, S.Kom',
        ],
        [
            'jabatan' => 'Kaur Keuangan',
            'nama' => 'Defi Maya Oktasari, S.IP',
            'bidang' => 'Pengelolaan Keuangan & Penatausahaan APBDes',
            'staf_jabatan' => 'Staf Kaur Keuangan',
            'staf_nama' => 'Siti Safina',
        ],
        [
            'jabatan' => 'Kaur Perencanaan',
            'nama' => 'Lilik Uswatun Khasanah, SE',
            'bidang' => 'Perencanaan Program, RPJMDes & RKPDes',
            'staf_jabatan' => 'Staf Kaur Perencanaan',
            'staf_nama' => "Muhammad Syafi'i",
        ],
    ];

    /* Unsur Pelaksana Teknis: Kepala Seksi (Kasi) beserta Staf */
    $unsurPelaksanaTeknis = [
        [
            'jabatan' => 'Kasi Pemerintahan',
            'nama' => 'Supadi, A.Md',
            'bidang' => 'Tata Praja Pemerintahan, Kependudukan & Pertanahan',
            'staf_jabatan' => 'Staf Kasi Pemerintahan',
            'staf_nama' => 'Himmah Fikroni, ST',
        ],
        [
            'jabatan' => 'Kasi Kesejahteraan',
            'nama' => null,
            'bidang' => 'Pembangunan, Pemberdayaan & Kesejahteraan Masyarakat',
            'staf_jabatan' => 'Staf Kasi Kesejahteraan',
            'staf_nama' => 'Intan Rival Purnama',
        ],
        [
            'jabatan' => 'Kasi Pelayanan',
            'nama' => 'Suwanto',
            'bidang' => 'Pelayanan Administrasi Terpadu, Kemasyarakatan & Keagamaan',
            'staf_jabatan' => null,
            'staf_nama' => null,
        ],
    ];

    /* Unsur Pelaksana Kewilayahan: Kepala Dusun */
    $unsurKewilayahan = [
        [
            'jabatan' => 'Kepala Dusun I',
            'nama' => 'Anik Ekawati',
            'wilayah' => 'Pelaksana Kewilayahan Dusun I Desa Sukomulyo',
        ],
        [
            'jabatan' => 'Kepala Dusun II',
            'nama' => 'Sunarto',
            'wilayah' => 'Pelaksana Kewilayahan Dusun II Desa Sukomulyo',
        ],
        [
            'jabatan' => 'Kepala Dusun III',
            'nama' => 'Novi Andari',
            'wilayah' => 'Pelaksana Kewilayahan Dusun III Desa Sukomulyo',
        ],
    ];

    /* Ringkasan Informasi Geografis & Demografi */
    $ringkasanWilayah = $ringkasanWilayah ?? [
        [
            'kategori' => 'Geografis Wilayah',
            'judul' => 'Luas Wilayah Desa',
            'nilai' => 'Menunggu Data Resmi',
            'keterangan' => 'Data luas keseluruhan wilayah daratan Desa Sukomulyo (Ha / km²).',
        ],
        [
            'kategori' => 'Pembagian Administratif',
            'judul' => 'Satuan Dusun / RW & RT',
            'nilai' => '3 Dusun (Dusun I, II & III)',
            'keterangan' => 'Terdiri atas wilayah Dusun I, Dusun II, dan Dusun III di Desa Sukomulyo.',
        ],
        [
            'kategori' => 'Demografi Penduduk',
            'judul' => 'Jumlah Penduduk',
            'nilai' => 'Menunggu Data Resmi',
            'keterangan' => 'Total warga terdaftar berdasarkan rekapitulasi kependudukan desa.',
        ],
        [
            'kategori' => 'Keluarga',
            'judul' => 'Jumlah Kepala Keluarga (KK)',
            'nilai' => 'Menunggu Data Resmi',
            'keterangan' => 'Total Kepala Keluarga yang tercatat dalam administrasi Desa Sukomulyo.',
        ],
    ];
@endphp

@section('content')

    {{-- ================================================================
         1. PAGE HERO & BREADCRUMB
         ================================================================ --}}
    {{-- ================================================================
         1. PAGE HERO & BREADCRUMB
         ================================================================ --}}
    <x-page-header
        title="Profil Pemerintah Desa Sukomulyo"
        :lead="'Informasi resmi mengenai sejarah desa (4 Oktober 1982 – sekarang), visi dan misi \"SUKOMULYO MANTAP\", Struktur Organisasi dan Tata Kerja (SOTK) Pemerintah Desa, serta data wilayah di Kecamatan Sepaku, Kabupaten Penajam Paser Utara.'"
        :breadcrumbs="[['label' => 'Profil Desa']]"
    />

    {{-- Sub-navigasi Bagian Halaman --}}
    <nav class="desa-subnav" aria-label="Navigasi bagian profil desa">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="#sejarah" class="desa-subnav-link">Sejarah Desa</a></li>
                <li><a href="#visi-misi" class="desa-subnav-link">Visi &amp; Misi</a></li>
                <li><a href="#struktur-pemerintahan" class="desa-subnav-link">Struktur Pemerintahan</a></li>
                <li><a href="#data-wilayah" class="desa-subnav-link">Demografi &amp; Geografis</a></li>
                <li><a href="#peta-wilayah" class="desa-subnav-link">Peta Wilayah</a></li>
            </ul>
        </div>
    </nav>

    {{-- ================================================================
         2. SEJARAH SINGKAT DESA
         ================================================================ --}}
    <section id="sejarah" class="home-section" aria-labelledby="sejarah-title">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-7 reveal">
                    <span class="home-eyebrow">Sejarah Singkat</span>
                    <h2 id="sejarah-title" class="home-section-title mb-3">Sejarah Desa Sukomulyo</h2>
                    <p class="editorial-lead mb-3" style="max-width: 65ch;">
                        Desa Sukomulyo merupakan desa yang berada di Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur. Desa ini memiliki sejarah yang berkaitan dengan perkembangan kawasan transmigrasi di wilayah Sepaku dan Semoi.
                    </p>
                    <p class="editorial-lead mb-0" style="max-width: 65ch;">
                        Desa Sukomulyo sebelumnya dikenal dengan nama Desa Semoi III dan kemudian mengalami perubahan nama berdasarkan SK Gubernur Kalimantan Timur Nomor 10 Tahun 1999 tanggal 5 Maret 1999.
                    </p>
                </div>

                <div class="col-lg-5 reveal">
                    <dl class="desa-history-facts mb-0">
                        <div class="desa-history-fact">
                            <dt>Nama Sebelumnya</dt>
                            <dd>Desa Semoi III</dd>
                        </div>
                        <div class="desa-history-fact">
                            <dt>Perubahan Nama</dt>
                            <dd>SK Gubernur Kalimantan Timur No. 10 Tahun 1999, 5 Maret 1999</dd>
                        </div>
                        <div class="desa-history-fact">
                            <dt>Hari Jadi Desa</dt>
                            <dd class="is-highlight">4 Oktober 1982</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         3. VISI DAN MISI
         ================================================================ --}}
    <section id="visi-misi" class="home-section home-section--soft" aria-labelledby="visimisi-title">
        <div class="container">
            <x-section-header
                eyebrow="Arah Pembangunan"
                title="Visi dan Misi Pemerintah Desa"
                id="visimisi-title"
                desc="Landasan penyelenggaraan pemerintahan, perekonomian kerakyatan, pemberdayaan SDM, dan kemasyarakatan." />

            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-5 reveal">
                    <div class="profil-visi-panel mb-4">
                        <span class="home-eyebrow text-gold">Visi Pemerintah Desa</span>
                        <blockquote class="profil-visi-quote">"{{ $visiUtama }}"</blockquote>
                        <p class="profil-visi-sub">{{ $visiPenjelasan }}</p>
                    </div>

                    <div class="profil-mantap-grid">
                        @foreach ($akronimMantap as $item)
                            <div class="profil-mantap-item">
                                <span class="profil-mantap-letter" aria-hidden="true">{{ $item['huruf'] }}</span>
                                <div>
                                    <strong class="d-block small text-navy">{{ $item['kata'] }}</strong>
                                    <span class="text-muted-gov d-block" style="font-size: 0.82rem; line-height: 1.4;">{{ $item['makna'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-7 reveal">
                    <h3 class="h5 font-editorial text-navy mb-3">4 Butir Misi Strategis</h3>
                    <ol class="profil-misi-list">
                        @foreach ($misiDesa as $misi)
                            <li>
                                <strong class="profil-misi-title">Misi {{ sprintf('%02d', $loop->iteration) }}</strong>
                                <p class="profil-misi-text">{{ $misi }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         4. STRUKTUR PEMERINTAHAN DESA (SOTK HIERARKIS)
         ================================================================ --}}
    @php
        $inisial = function (?string $nama): string {
            if (! $nama) return '—';
            $parts = preg_split('/\s+/u', trim($nama)) ?: [];
            return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
        };
    @endphp
    <section id="struktur-pemerintahan" class="home-section" aria-labelledby="struktur-title">
        <div class="container">
            <x-section-header
                eyebrow="Organisasi & Tata Kerja"
                title="Struktur Pemerintahan Desa Sukomulyo"
                id="struktur-title"
                desc="Susunan pimpinan, sekretariat, pelaksana teknis, dan pelaksana kewilayahan Desa Sukomulyo." />

            {{-- Pimpinan Puncak: 3 Panel Horizontal --}}
            <div class="profil-lead-grid reveal">
                <article class="profil-lead-item is-gold">
                    <span class="profil-avatar" aria-hidden="true">{{ $inisial($pimpinanDesa['kepala_desa']['nama']) }}</span>
                    <div>
                        <span class="desa-official-role">{{ $pimpinanDesa['kepala_desa']['jabatan'] }}</span>
                        <h3 class="desa-official-name">{{ $pimpinanDesa['kepala_desa']['nama'] }}</h3>
                        <p class="desa-official-meta">{{ $pimpinanDesa['kepala_desa']['keterangan'] }}</p>
                    </div>
                </article>

                <article class="profil-lead-item">
                    <span class="profil-avatar" aria-hidden="true">{{ $inisial($pimpinanDesa['sekretaris_desa']['nama']) }}</span>
                    <div>
                        <span class="desa-official-role">{{ $pimpinanDesa['sekretaris_desa']['jabatan'] }}</span>
                        <h3 class="desa-official-name">{{ $pimpinanDesa['sekretaris_desa']['nama'] }}</h3>
                        <p class="desa-official-meta">{{ $pimpinanDesa['sekretaris_desa']['keterangan'] }}</p>
                    </div>
                </article>

                <article class="profil-lead-item">
                    <span class="profil-avatar is-soft" aria-hidden="true">BP</span>
                    <div>
                        <span class="desa-official-role">Badan Permusyawaratan Desa (BPD)</span>
                        <h3 class="desa-official-name">Lembaga Permusyawaratan Desa</h3>
                        <p class="desa-official-meta">Mitra kerja pemerintahan &amp; pengawasan desa</p>
                    </div>
                </article>
            </div>

            {{-- Unsur Sekretariat Desa --}}
            <div class="profil-sotk-panel reveal">
                <div class="profil-sotk-panel-head">
                    <div>
                        <span class="desa-info-card-kicker mb-0">Unsur Sekretariat Desa</span>
                        <h3 class="h5 font-editorial text-navy mb-0">Kepala Urusan (Kaur) &amp; Staf Sekretariat</h3>
                    </div>
                    <span class="small text-muted-gov">Koordinasi Sekretaris Desa</span>
                </div>
                <div class="profil-sotk-rows">
                    @foreach ($unsurSekretariat as $unit)
                        <div class="profil-sotk-person">
                            <span class="profil-avatar is-soft" aria-hidden="true">{{ $inisial($unit['nama']) }}</span>
                            <div>
                                <span class="desa-official-role">{{ $unit['jabatan'] }}</span>
                                <h4 class="desa-official-name">{{ $unit['nama'] }}</h4>
                                <p class="desa-official-meta">{{ $unit['bidang'] }}</p>
                                @if ($unit['staf_nama'])
                                    <div class="profil-sotk-staff-line">
                                        {{ $unit['staf_jabatan'] }}: <strong>{{ $unit['staf_nama'] }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Unsur Pelaksana Teknis --}}
            <div class="profil-sotk-panel reveal">
                <div class="profil-sotk-panel-head">
                    <div>
                        <span class="desa-info-card-kicker mb-0">Unsur Pelaksana Teknis</span>
                        <h3 class="h5 font-editorial text-navy mb-0">Kepala Seksi (Kasi) &amp; Staf Pelaksana Teknis</h3>
                    </div>
                    <span class="small text-muted-gov">Pelaksana Operasional &amp; Layanan</span>
                </div>
                <div class="profil-sotk-rows">
                    @foreach ($unsurPelaksanaTeknis as $unit)
                        <div class="profil-sotk-person">
                            <span class="profil-avatar is-soft" aria-hidden="true">{{ $inisial($unit['nama']) }}</span>
                            <div>
                                <span class="desa-official-role">{{ $unit['jabatan'] }}</span>
                                <h4 class="desa-official-name {{ $unit['nama'] ? '' : 'text-muted-gov' }}">
                                    {{ $unit['nama'] ?? 'Jabatan ' . $unit['jabatan'] . ' (Belum tercantum)' }}
                                </h4>
                                <p class="desa-official-meta">{{ $unit['bidang'] }}</p>
                                @if ($unit['staf_nama'])
                                    <div class="profil-sotk-staff-line">
                                        {{ $unit['staf_jabatan'] }}: <strong>{{ $unit['staf_nama'] }}</strong>
                                    </div>
                                @else
                                    <div class="profil-sotk-staff-line">Pelayanan langsung oleh Kepala Seksi Pelayanan</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Unsur Pelaksana Kewilayahan --}}
            <div class="profil-sotk-panel mb-0 reveal">
                <div class="profil-sotk-panel-head">
                    <div>
                        <span class="desa-info-card-kicker mb-0">Unsur Pelaksana Kewilayahan</span>
                        <h3 class="h5 font-editorial text-navy mb-0">Kepala Dusun (Dusun I, Dusun II, dan Dusun III)</h3>
                    </div>
                    <span class="small text-muted-gov">Koordinasi Wilayah Dusun</span>
                </div>
                <div class="profil-sotk-rows">
                    @foreach ($unsurKewilayahan as $kadus)
                        <div class="profil-sotk-person">
                            <span class="profil-avatar is-soft" aria-hidden="true">{{ $inisial($kadus['nama']) }}</span>
                            <div>
                                <span class="desa-official-role">{{ $kadus['jabatan'] }}</span>
                                <h4 class="desa-official-name">{{ $kadus['nama'] }}</h4>
                                <p class="desa-official-meta">{{ $kadus['wilayah'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         5. DEMOGRAFI & GEOGRAFIS (STRIP METRIK + 2 TABEL RAPI)
         TODO: Isi placeholder batas wilayah, luas, dan demografi dengan data resmi desa
         ================================================================ --}}
    <section id="data-wilayah" class="home-section home-section--soft" aria-labelledby="wilayah-title">
        <div class="container">
            <x-section-header
                eyebrow="Demografi & Geografis"
                title="Data Wilayah dan Kependudukan"
                id="wilayah-title"
                desc="Ringkasan kondisi geografis, batas administratif, dan kependudukan Desa Sukomulyo." />

            {{-- Strip 4 Metrik Ringkas --}}
            <div class="profil-kpi-strip reveal">
                @foreach ($ringkasanWilayah as $info)
                    <div class="profil-kpi-cell">
                        <div class="profil-kpi-value">
                            {{ str_starts_with($info['nilai'], 'Menunggu') ? '—' : $info['nilai'] }}
                        </div>
                        <div class="profil-kpi-label">{{ $info['judul'] }}</div>
                        @if (str_starts_with($info['nilai'], 'Menunggu'))
                            <span class="small text-muted-gov d-block mt-1">Menunggu verifikasi data</span>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Tabel Geografis & Demografi --}}
            <div class="row g-4">
                <div class="col-lg-6 reveal">
                    <div class="desa-table-card h-100">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th colspan="2">Data Geografis &amp; Batas Wilayah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-muted-gov" style="width: 42%;">Batas Sebelah Utara</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Batas Sebelah Selatan</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Batas Sebelah Timur</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Batas Sebelah Barat</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Luas Wilayah Desa</td>
                                    <td class="fw-medium">Menunggu data resmi (Ha / km&sup2;)</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Wilayah Kecamatan / Kabupaten</td>
                                    <td class="fw-medium">Kec. Sepaku, Kab. Penajam Paser Utara</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-6 reveal">
                    <div class="desa-table-card h-100">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th colspan="2">Data Demografi &amp; Kependudukan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-muted-gov" style="width: 45%;">Jumlah Penduduk Total</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Penduduk Laki-Laki</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Penduduk Perempuan</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Jumlah Kepala Keluarga (KK)</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Mata Pencaharian Dominan</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Periode Pemutakhiran Data</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         6. PETA WILAYAH DESA (7/12 Peta + 5/12 Panel Info)
         ================================================================ --}}
    <section id="peta-wilayah" class="home-section" aria-labelledby="peta-title">
        <div class="container">
            <x-section-header
                eyebrow="Lokasi & Kewilayahan"
                title="Peta Wilayah & Orientasi Lokasi"
                id="peta-title"
                desc="Lokasi umum Kecamatan Sepaku, Kabupaten Penajam Paser Utara." />

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7 reveal">
                    <div class="desa-map-frame h-100 d-flex flex-column">
                        <iframe
                            class="desa-map-embed flex-grow-1"
                            style="height: 340px;"
                            title="Peta Umum Wilayah Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Kalimantan Timur"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q=Kecamatan+Sepaku+Kabupaten+Penajam+Paser+Utara+Kalimantan+Timur&output=embed">
                        </iframe>
                        <div class="desa-profile-badge-bar d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span class="small">Lokasi umum Kecamatan Sepaku</span>
                            <a href="https://www.google.com/maps/search/?api=1&query=Kecamatan+Sepaku+Penajam+Paser+Utara+Kalimantan+Timur" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-primary text-decoration-none">
                                Buka di Google Maps &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 reveal">
                    <div class="home-office h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="desa-info-card-kicker">Keterangan Lokasi</span>
                            <h3 class="h5 text-navy mb-3">Kantor Pemerintah Desa Sukomulyo</h3>
                            <dl class="mb-4">
                                <dt>Wilayah Administratif</dt>
                                <dd>Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur</dd>
                                <dt>Status Titik Koordinat</dt>
                                <dd>Menunggu verifikasi titik koordinat resmi Kantor Desa</dd>
                                <dt>Alamat Lengkap Kantor</dt>
                                <dd class="mb-0">Menunggu data alamat resmi</dd>
                            </dl>
                        </div>

                        <div class="pt-3 hairline-top">
                            <a href="{{ route('home') }}#layanan-publik" class="btn btn-gov-primary w-100">
                                Akses Layanan Desa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection