<?php

$tahunWita = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Makassar')))->format('Y');

$cetakFieldsStandar = static fn (string $formatNomor, string $pembuka, string $penutup): array => [
    [
        'key' => 'nomor_surat',
        'label' => 'Nomor Surat Resmi',
        'tipe' => 'text',
        'wajib' => true,
        'max_length' => 100,
        'default' => '',
        'placeholder' => $formatNomor,
    ],
    [
        'key' => 'tanggal_surat',
        'label' => 'Tanggal Surat',
        'tipe' => 'date',
        'wajib' => true,
        'max_length' => 20,
        'default' => '',
        'placeholder' => '',
    ],
    [
        'key' => 'redaksi_pembuka',
        'label' => 'Redaksi Pembuka',
        'tipe' => 'textarea',
        'wajib' => true,
        'max_length' => 1000,
        'default' => $pembuka,
        'placeholder' => '',
    ],
    [
        'key' => 'keperluan',
        'label' => 'Keperluan / Uraian Keterangan',
        'tipe' => 'textarea',
        'wajib' => true,
        'max_length' => 1000,
        'default' => '',
        'placeholder' => 'Diisi otomatis dari keperluan pemohon, dapat disesuaikan.',
    ],
    [
        'key' => 'redaksi_penutup',
        'label' => 'Redaksi Penutup',
        'tipe' => 'textarea',
        'wajib' => true,
        'max_length' => 1000,
        'default' => $penutup,
        'placeholder' => '',
    ],
    [
        'key' => 'jabatan_penandatangan',
        'label' => 'Jabatan Penandatangan',
        'tipe' => 'text',
        'wajib' => true,
        'max_length' => 120,
        'default' => 'Kepala Desa Sukomulyo',
        'placeholder' => 'Kepala Desa Sukomulyo',
    ],
    [
        'key' => 'nama_penandatangan',
        'label' => 'Nama Penandatangan',
        'tipe' => 'text',
        'wajib' => true,
        'max_length' => 120,
        'default' => 'Mustain B., S.Pd.I',
        'placeholder' => 'Mustain B., S.Pd.I',
    ],
];

$fieldsPemohonUmum = static function (bool $denganKewarganegaraan = true): array {
    $fields = [
        [
            'nama' => 'tempat_tanggal_lahir',
            'label' => 'Tempat / Tanggal Lahir',
            'tipe' => 'text',
            'wajib' => true,
            'placeholder' => 'Contoh: Penajam, 17 Agustus 1995',
        ],
        [
            'nama' => 'jenis_kelamin',
            'label' => 'Jenis Kelamin',
            'tipe' => 'select',
            'wajib' => true,
            'opsi' => ['Laki-laki', 'Perempuan'],
        ],
        [
            'nama' => 'agama',
            'label' => 'Agama',
            'tipe' => 'select',
            'wajib' => true,
            'opsi' => ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'],
        ],
        [
            'nama' => 'status_perkawinan',
            'label' => 'Status Perkawinan',
            'tipe' => 'select',
            'wajib' => true,
            'opsi' => ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'],
        ],
        [
            'nama' => 'pekerjaan',
            'label' => 'Pekerjaan',
            'tipe' => 'text',
            'wajib' => true,
            'placeholder' => 'Contoh: Petani / Wiraswasta / Pelajar',
        ],
    ];

    if ($denganKewarganegaraan) {
        $fields[] = [
            'nama' => 'kewarganegaraan',
            'label' => 'Kewarganegaraan',
            'tipe' => 'text',
            'wajib' => true,
            'placeholder' => 'Contoh: WNI',
        ];
    }

    return $fields;
};

$berkasUmum = [
    ['kode' => 'pengantar_rt', 'label' => 'Surat Pengantar RT/RW', 'wajib' => true],
    ['kode' => 'kk', 'label' => 'Foto / Scan Kartu Keluarga (KK)', 'wajib' => true],
    ['kode' => 'ktp', 'label' => 'Foto / Scan KTP Pemohon', 'wajib' => true],
];

return [
    /*
    |--------------------------------------------------------------------------
    | Nomor WhatsApp Admin (opsional, dari env ADMIN_WHATSAPP)
    |--------------------------------------------------------------------------
    | Format angka internasional tanpa tanda +, mis. 6281234567890.
    | Jika kosong/tidak valid, tombol WhatsApp tidak akan ditampilkan.
    */
    'admin_whatsapp' => env('ADMIN_WHATSAPP'),

    /*
    |--------------------------------------------------------------------------
    | Batas Total Ukuran Unggahan per Pengajuan E-Surat (dalam KB)
    |--------------------------------------------------------------------------
    | Per berkas tetap maksimal 2048 KB (2 MB). Batas total 6144 KB (6 MB)
    | menjaga agar permintaan multi-berkas tetap aman di bawah batas server hosting.
    */
    'max_total_upload_kb' => 6144,

    /*
    |--------------------------------------------------------------------------
    | Whitelist Kode Berkas Privat E-Surat & Label Manusiawi
    |--------------------------------------------------------------------------
    */
    'berkas_labels' => [
        'ktp' => 'Berkas KTP',
        'kk' => 'Berkas Kartu Keluarga (KK)',
        'pengantar_rt' => 'Surat Pengantar RT/RW',
        'sktm_rt' => 'Surat Keterangan Tidak Mampu dari RT/RW',
        'surat_kehilangan_polisi' => 'Surat Kehilangan dari Kepolisian',
        'surat_lahir_bidan' => 'Surat Keterangan Lahir dari RS/Bidan',
        'materai' => 'Foto Materai Rp10.000 (Opsional, dibawa saat penandatanganan/pengambilan bila diminta instansi tujuan)',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Fallback Cetak Surat (untuk record lama / jenis tidak dikenal)
    |--------------------------------------------------------------------------
    */
    'cetak_default' => [
        'judul_surat' => 'SURAT KETERANGAN',
        'format_nomor' => '470 / ... / DS-SM / ' . $tahunWita,
        'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa:',
        'redaksi_penutup' => 'Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
        'cetak_fields' => $cetakFieldsStandar(
            '470 / ... / DS-SM / ' . $tahunWita,
            'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa:',
            'Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Kategori Pengelompokan Jenis Surat (Dropdown, Beranda, E-Surat, & Admin)
    |--------------------------------------------------------------------------
    */
    'kategori' => [
        'umum' => 'Umum',
        'kependudukan' => 'Kependudukan',
        'pernikahan' => 'Pernikahan',
        'pertanahan' => 'Pertanahan',
        'lainnya' => 'Lainnya',
    ],

    /*
    |--------------------------------------------------------------------------
    | Definisi Terpusat Jenis Surat, Field Dinamis, Syarat Berkas, & Metadata Cetak
    |--------------------------------------------------------------------------
    | Digunakan oleh form publik E-Surat, validasi controller, cetak resmi, dan panel admin.
    | Total 24 jenis surat dikelompokkan dalam 5 kategori (Umum, Kependudukan, Pernikahan, Pertanahan, Lainnya).
    */
    'jenis' => [
        'sku' => [
            'nama' => 'Surat Keterangan Usaha (SKU)',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT KETERANGAN USAHA',
            'format_nomor' => '503 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini benar-benar memiliki dan menjalankan usaha di wilayah Desa Sukomulyo:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Usaha ini dibuat dengan sebenarnya agar dapat dipergunakan untuk keperluan administrasi usaha sebagaimana mestinya.',
            'deskripsi' => 'Untuk keperluan administrasi perizinan usaha mikro/kecil, perbankan, atau lembaga keuangan.',
            'fields' => [
                [
                    'nama' => 'nama_usaha',
                    'label' => 'Nama Usaha',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Warung Sembako Maju Jaya',
                ],
                [
                    'nama' => 'jenis_usaha',
                    'label' => 'Bidang / Jenis Usaha',
                    'tipe' => 'select',
                    'wajib' => true,
                    'opsi' => [
                        'Perdagangan / Warung',
                        'Pertanian / Perkebunan',
                        'Kuliner / Olahan Pangan',
                        'Kerajinan / Jasa',
                        'Lainnya',
                    ],
                ],
                [
                    'nama' => 'lokasi_usaha',
                    'label' => 'Lokasi / Alamat Usaha',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: RT 02, Dusun I, Desa Sukomulyo',
                ],
            ],
            'cetak_fields' => $cetakFieldsStandar(
                '503 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini benar-benar memiliki dan menjalankan usaha di wilayah Desa Sukomulyo:',
                'Demikian Surat Keterangan Usaha ini dibuat dengan sebenarnya agar dapat dipergunakan untuk keperluan administrasi usaha sebagaimana mestinya.'
            ),
            'syarat_berkas' => [
                ['kode' => 'ktp', 'label' => 'Foto / Scan KTP Pemohon', 'wajib' => true],
                ['kode' => 'kk', 'label' => 'Foto / Scan Kartu Keluarga (KK)', 'wajib' => true],
            ],
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat pengantar RT setempat',
                'Keterangan jenis dan lokasi usaha',
            ],
        ],

        'sktm' => [
            'nama' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT KETERANGAN TIDAK MAMPU',
            'format_nomor' => '401 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini berdomisili di Desa Sukomulyo dan tergolong keluarga kurang mampu:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Tidak Mampu ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk keperluan pengajuan bantuan pendidikan, keringanan biaya kesehatan, atau layanan sosial.',
            'fields' => [
                [
                    'nama' => 'tujuan_sktm',
                    'label' => 'Peruntukan SKTM',
                    'tipe' => 'select',
                    'wajib' => true,
                    'opsi' => [
                        'Bantuan Pendidikan / Beasiswa',
                        'Keringanan Biaya Kesehatan / BPJS',
                        'Bantuan Sosial',
                        'Lainnya',
                    ],
                ],
                [
                    'nama' => 'jumlah_tanggungan',
                    'label' => 'Jumlah Tanggungan Keluarga',
                    'tipe' => 'number',
                    'wajib' => false,
                    'placeholder' => 'Contoh: 3',
                ],
            ],
            'cetak_fields' => $cetakFieldsStandar(
                '401 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini berdomisili di Desa Sukomulyo dan tergolong keluarga kurang mampu:',
                'Demikian Surat Keterangan Tidak Mampu ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => [
                ['kode' => 'ktp', 'label' => 'Foto / Scan KTP Pemohon', 'wajib' => true],
                ['kode' => 'kk', 'label' => 'Foto / Scan Kartu Keluarga (KK)', 'wajib' => true],
            ],
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat pengantar RT setempat',
                'Uraian tujuan penggunaan SKTM',
            ],
        ],

        'domisili' => [
            'nama' => 'Surat Keterangan Domisili',
            'kategori' => 'kependudukan',
            'judul_surat' => 'SURAT KETERANGAN DOMISILI',
            'format_nomor' => '470 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini benar-benar berdomisili di wilayah Desa Sukomulyo:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Domisili ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk menerangkan tempat tinggal warga di wilayah Desa Sukomulyo, Kecamatan Sepaku.',
            'fields' => [
                [
                    'nama' => 'status_tinggal',
                    'label' => 'Status Tempat Tinggal',
                    'tipe' => 'select',
                    'wajib' => true,
                    'opsi' => [
                        'Penduduk Tetap',
                        'Penduduk Sementara / Kontrak',
                    ],
                ],
                [
                    'nama' => 'lama_tinggal',
                    'label' => 'Lama Tinggal (Opsional)',
                    'tipe' => 'text',
                    'wajib' => false,
                    'placeholder' => 'Contoh: 5 tahun',
                ],
            ],
            'cetak_fields' => $cetakFieldsStandar(
                '470 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini benar-benar berdomisili di wilayah Desa Sukomulyo:',
                'Demikian Surat Keterangan Domisili ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => [
                ['kode' => 'ktp', 'label' => 'Foto / Scan KTP Pemohon', 'wajib' => true],
                ['kode' => 'kk', 'label' => 'Foto / Scan Kartu Keluarga (KK)', 'wajib' => true],
            ],
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat pengantar RT setempat',
            ],
        ],

        'skck' => [
            'nama' => 'Surat Pengantar SKCK',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT PENGANTAR SKCK',
            'format_nomor' => '331 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan bahwa warga tersebut di bawah ini berkelakuan baik dan diberikan pengantar untuk pengurusan Surat Keterangan Catatan Kepolisian (SKCK):',
            'redaksi_penutup' => 'Demikian Surat Pengantar SKCK ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Pengantar dari Pemerintah Desa untuk penerbitan Surat Keterangan Catatan Kepolisian.',
            'fields' => [
                [
                    'nama' => 'tujuan_skck',
                    'label' => 'Keperluan Pembuatan SKCK',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Melamar pekerjaan / pendaftaran CPNS',
                ],
            ],
            'cetak_fields' => $cetakFieldsStandar(
                '331 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan bahwa warga tersebut di bawah ini berkelakuan baik dan diberikan pengantar untuk pengurusan Surat Keterangan Catatan Kepolisian (SKCK):',
                'Demikian Surat Pengantar SKCK ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => [
                ['kode' => 'ktp', 'label' => 'Foto / Scan KTP Pemohon', 'wajib' => true],
                ['kode' => 'kk', 'label' => 'Foto / Scan Kartu Keluarga (KK)', 'wajib' => true],
            ],
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat pengantar RT setempat',
            ],
        ],

        'umum' => [
            'nama' => 'Surat Pengantar Umum',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT PENGANTAR',
            'format_nomor' => '470 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa:',
            'redaksi_penutup' => 'Demikian Surat Pengantar ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Keperluan administrasi kependudukan atau pengantar resmi lainnya sesuai kebutuhan warga.',
            'fields' => [
                [
                    'nama' => 'keterangan_tambahan',
                    'label' => 'Detail Tambahan Surat (Opsional)',
                    'tipe' => 'textarea',
                    'wajib' => false,
                    'placeholder' => 'Tuliskan detail tambahan bila diperlukan...',
                ],
            ],
            'cetak_fields' => $cetakFieldsStandar(
                '470 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa:',
                'Demikian Surat Pengantar ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => [
                ['kode' => 'ktp', 'label' => 'Foto / Scan KTP Pemohon', 'wajib' => true],
                ['kode' => 'kk', 'label' => 'Foto / Scan Kartu Keluarga (KK)', 'wajib' => true],
            ],
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Uraian keperluan surat',
            ],
        ],

        /* =====================================================================
         * 8 JENIS SURAT BARU (PERSYARATAN LENGKAP DARI DOCS KELOMPOK)
         * ===================================================================== */

        'sktm_sekolah' => [
            'nama' => 'Surat Keterangan Tidak Mampu (Sekolah)',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT KETERANGAN TIDAK MAMPU (SEKOLAH)',
            'format_nomor' => '401 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini berdomisili di Desa Sukomulyo dan berasal dari keluarga kurang mampu untuk keperluan pendidikan/sekolah:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Tidak Mampu (Sekolah) ini dibuat dengan sebenarnya untuk dapat dipergunakan dalam pengurusan administrasi pendidikan sebagaimana mestinya.',
            'deskripsi' => 'Untuk keperluan pengajuan beasiswa, KIP, atau keringanan biaya sekolah/pendidikan.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'diberikan_untuk',
                    'label' => 'Diberikan untuk Keperluan',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Pengajuan Beasiswa / KIP Kuliah di Universitas ...',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '401 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini berdomisili di Desa Sukomulyo dan berasal dari keluarga kurang mampu untuk keperluan pendidikan/sekolah:',
                'Demikian Surat Keterangan Tidak Mampu (Sekolah) ini dibuat dengan sebenarnya untuk dapat dipergunakan dalam pengurusan administrasi pendidikan sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Surat Pengantar RT/RW',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Fotokopi / foto KTP pemohon',
            ],
        ],

        'sktm_umum' => [
            'nama' => 'Surat Keterangan Tidak Mampu (Umum)',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT KETERANGAN TIDAK MAMPU (UMUM)',
            'format_nomor' => '401 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini benar-benar berdomisili di Desa Sukomulyo dan tergolong keluarga tidak mampu:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Tidak Mampu (Umum) ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk keperluan keringanan biaya layanan umum, kesehatan, atau bantuan sosial dengan pengantar SKTM RT/RW.',
            'fields' => $fieldsPemohonUmum(true),
            'cetak_fields' => $cetakFieldsStandar(
                '401 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini benar-benar berdomisili di Desa Sukomulyo dan tergolong keluarga tidak mampu:',
                'Demikian Surat Keterangan Tidak Mampu (Umum) ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => array_merge($berkasUmum, [
                ['kode' => 'sktm_rt', 'label' => 'Surat Keterangan Tidak Mampu dari RT/RW', 'wajib' => true],
            ]),
            'syarat' => [
                'Surat Pengantar RT/RW',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Fotokopi / foto KTP pemohon',
                'Surat Keterangan Tidak Mampu dari RT/RW',
            ],
        ],

        'penghasilan_orang_tua' => [
            'nama' => 'Surat Keterangan Penghasilan Orang Tua',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT KETERANGAN PENGHASILAN ORANG TUA',
            'format_nomor' => '401 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya penghasilan per bulan dari warga tersebut di bawah ini:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Penghasilan Orang Tua ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk menerangkan rata-rata penghasilan orang tua per bulan bagi keperluan pendidikan atau administrasi lainnya.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'penghasilan_per_bulan',
                    'label' => 'Penghasilan per Bulan',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Rp 2.500.000',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '401 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya penghasilan per bulan dari warga tersebut di bawah ini:',
                'Demikian Surat Keterangan Penghasilan Orang Tua ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Surat Pengantar RT/RW',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Fotokopi / foto KTP pemohon',
            ],
        ],

        'domisili_usaha' => [
            'nama' => 'Surat Keterangan Domisili Usaha',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT KETERANGAN DOMISILI USAHA',
            'format_nomor' => '503 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini memiliki dan menjalankan usaha yang berdomisili di wilayah Desa Sukomulyo:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Domisili Usaha ini dibuat dengan sebenarnya agar dapat dipergunakan untuk keperluan administrasi usaha sebagaimana mestinya.',
            'deskripsi' => 'Untuk menerangkan lokasi/domisili usaha warga di wilayah Desa Sukomulyo.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'usaha_dimiliki',
                    'label' => 'Usaha yang Dimiliki',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Bengkel Motor / Warung Sembako',
                ],
                [
                    'nama' => 'alamat_usaha',
                    'label' => 'Alamat Usaha',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Jl. Poros RT 02, Dusun I, Desa Sukomulyo',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '503 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini memiliki dan menjalankan usaha yang berdomisili di wilayah Desa Sukomulyo:',
                'Demikian Surat Keterangan Domisili Usaha ini dibuat dengan sebenarnya agar dapat dipergunakan untuk keperluan administrasi usaha sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Surat Pengantar RT/RW',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Fotokopi / foto KTP pemohon',
            ],
        ],

        'kehilangan' => [
            'nama' => 'Surat Keterangan Kehilangan',
            'kategori' => 'lainnya',
            'judul_surat' => 'SURAT KETERANGAN KEHILANGAN',
            'format_nomor' => '331 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini telah melaporkan kehilangan barang/dokumen:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Kehilangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Khusus keterangan kehilangan barang atau dokumen umum dengan surat kehilangan kepolisian (untuk kehilangan KK gunakan Surat Keterangan Hilang Kartu Keluarga).',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'barang_hilang',
                    'label' => 'Barang yang Hilang',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: KTP asli / Kartu ATM / STNK kendaraan',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '331 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini telah melaporkan kehilangan barang/dokumen:',
                'Demikian Surat Keterangan Kehilangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => array_merge($berkasUmum, [
                ['kode' => 'surat_kehilangan_polisi', 'label' => 'Surat Kehilangan dari Kepolisian', 'wajib' => true],
            ]),
            'syarat' => [
                'Surat Pengantar RT/RW',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Fotokopi / foto KTP pemohon',
                'Surat Kehilangan dari Kepolisian',
            ],
        ],

        'kelahiran' => [
            'nama' => 'Surat Keterangan Kelahiran',
            'kategori' => 'kependudukan',
            'judul_surat' => 'SURAT KETERANGAN KELAHIRAN',
            'format_nomor' => '472.11 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa telah lahir seorang anak dengan keterangan sebagai berikut:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Kelahiran ini dibuat dengan sebenarnya untuk dapat dipergunakan dalam pengurusan administrasi kependudukan/Akta Kelahiran sebagaimana mestinya.',
            'deskripsi' => 'Untuk pengurusan Akta Kelahiran dan pembaruan Kartu Keluarga berdasarkan surat lahir dari RS/Bidan.',
            'fields' => [
                [
                    'nama' => 'nama_bayi',
                    'label' => 'Nama Bayi',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Nama lengkap bayi',
                ],
                [
                    'nama' => 'jenis_kelamin_bayi',
                    'label' => 'Jenis Kelamin Bayi',
                    'tipe' => 'select',
                    'wajib' => true,
                    'opsi' => ['Laki-laki', 'Perempuan'],
                ],
                [
                    'nama' => 'tempat_dilahirkan',
                    'label' => 'Tempat Dilahirkan',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Puskesmas Sepaku / RSUD Penajam',
                ],
                [
                    'nama' => 'hari_tanggal_lahir',
                    'label' => 'Hari / Tanggal Lahir',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Senin, 12 Januari 2026',
                ],
                [
                    'nama' => 'jam_lahir',
                    'label' => 'Jam Lahir',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: 08:30 WITA',
                ],
                [
                    'nama' => 'anak_ke',
                    'label' => 'Anak Ke-',
                    'tipe' => 'number',
                    'wajib' => true,
                    'placeholder' => 'Contoh: 1',
                ],
                [
                    'nama' => 'berat_bayi',
                    'label' => 'Berat Bayi',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: 3,2 kg',
                ],
                [
                    'nama' => 'panjang_bayi',
                    'label' => 'Panjang Bayi',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: 49 cm',
                ],
                [
                    'nama' => 'nama_ayah',
                    'label' => 'Nama Ayah',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Nama lengkap ayah sesuai KTP/KK',
                ],
                [
                    'nama' => 'nama_ibu',
                    'label' => 'Nama Ibu',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Nama lengkap ibu sesuai KTP/KK',
                ],
                [
                    'nama' => 'alamat_orang_tua',
                    'label' => 'Alamat Orang Tua',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: RT 01, Dusun I, Desa Sukomulyo',
                ],
            ],
            'cetak_fields' => $cetakFieldsStandar(
                '472.11 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa telah lahir seorang anak dengan keterangan sebagai berikut:',
                'Demikian Surat Keterangan Kelahiran ini dibuat dengan sebenarnya untuk dapat dipergunakan dalam pengurusan administrasi kependudukan/Akta Kelahiran sebagaimana mestinya.'
            ),
            'syarat_berkas' => array_merge($berkasUmum, [
                ['kode' => 'surat_lahir_bidan', 'label' => 'Surat Keterangan Lahir dari RS/Bidan', 'wajib' => true],
            ]),
            'syarat' => [
                'Surat Pengantar RT/RW',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Fotokopi / foto KTP pemohon',
                'Surat Keterangan Lahir dari RS/Bidan',
            ],
        ],

        'pindah' => [
            'nama' => 'Surat Keterangan Pindah',
            'kategori' => 'kependudukan',
            'judul_surat' => 'SURAT KETERANGAN PINDAH',
            'format_nomor' => '475 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini bermaksud pindah domisili dari wilayah Desa Sukomulyo:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Pindah ini dibuat dengan sebenarnya untuk dapat dipergunakan dalam pengurusan kepindahan penduduk sebagaimana mestinya.',
            'deskripsi' => 'Untuk pengurusan perpindahan penduduk keluar dari wilayah Desa Sukomulyo.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'alamat_tujuan_pindah',
                    'label' => 'Alamat Tujuan Pindah',
                    'tipe' => 'textarea',
                    'wajib' => true,
                    'placeholder' => 'Tuliskan alamat lengkap tujuan pindah (RT/RW, Desa/Kelurahan, Kecamatan, Kab/Kota, Provinsi)',
                ],
                [
                    'nama' => 'alasan_pindah',
                    'label' => 'Alasan Pindah',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Pekerjaan / Pendidikan / Mengikuti keluarga',
                ],
                [
                    'nama' => 'jumlah_anggota_pindah',
                    'label' => 'Jumlah Anggota Keluarga yang Pindah',
                    'tipe' => 'number',
                    'wajib' => true,
                    'placeholder' => 'Contoh: 3',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '475 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini bermaksud pindah domisili dari wilayah Desa Sukomulyo:',
                'Demikian Surat Keterangan Pindah ini dibuat dengan sebenarnya untuk dapat dipergunakan dalam pengurusan kepindahan penduduk sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Surat Pengantar RT/RW',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Fotokopi / foto KTP pemohon',
            ],
        ],

        'belum_pernah_nikah' => [
            'nama' => 'Surat Keterangan Belum Pernah Nikah',
            'kategori' => 'pernikahan',
            'judul_surat' => 'SURAT KETERANGAN BELUM PERNAH NIKAH',
            'format_nomor' => '474.2 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini berstatus belum pernah menikah:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Belum Pernah Nikah ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk keperluan administrasi pernikahan di KUA, melamar pekerjaan, atau persyaratan instansi.',
            'fields' => $fieldsPemohonUmum(false),
            'cetak_fields' => $cetakFieldsStandar(
                '474.2 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini berstatus belum pernah menikah:',
                'Demikian Surat Keterangan Belum Pernah Nikah ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Surat Pengantar RT/RW',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Fotokopi / foto KTP pemohon',
            ],
        ],

        /* =====================================================================
         * 11 JENIS SURAT BARU (GOOGLE DOCS KELOMPOK TAB 1 — TOTAL 24 JENIS)
         * ===================================================================== */

        'rekomendasi_beasiswa' => [
            'nama' => 'Surat Rekomendasi Beasiswa',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT REKOMENDASI BEASISWA',
            'format_nomor' => '420 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, memberikan rekomendasi kepada warga tersebut di bawah ini untuk mengajukan program beasiswa pendidikan:',
            'redaksi_penutup' => 'Demikian Surat Rekomendasi Beasiswa ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Rekomendasi Pemerintah Desa bagi pelajar atau mahasiswa yang mengajukan program beasiswa.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'nama_beasiswa',
                    'label' => 'Nama Program Beasiswa / Instansi',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Beasiswa Kaltim Tuntas / KIP Kuliah',
                ],
                [
                    'nama' => 'asal_sekolah_kampus',
                    'label' => 'Asal Sekolah / Perguruan Tinggi',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: SMAN 1 Sepaku / Universitas ...',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '420 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, memberikan rekomendasi kepada warga tersebut di bawah ini untuk mengajukan program beasiswa pendidikan:',
                'Demikian Surat Rekomendasi Beasiswa ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => [
                ['kode' => 'ktp', 'label' => 'Foto / Scan KTP Pemohon', 'wajib' => true],
                ['kode' => 'kk', 'label' => 'Foto / Scan Kartu Keluarga (KK)', 'wajib' => true],
            ],
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
            ],
        ],

        'pernyataan_tanggungan' => [
            'nama' => 'Surat Pernyataan Tanggungan',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT PERNYATAAN TANGGUNGAN',
            'format_nomor' => '470 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa warga tersebut di bawah ini menanggung biaya hidup/pendidikan anak yang tercantum berikut:',
            'redaksi_penutup' => 'Demikian Surat Pernyataan Tanggungan ini dibuat dengan sebenarnya dan diketahui oleh Pemerintah Desa Sukomulyo untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Pernyataan resmi tanggungan anak/keluarga untuk keperluan administrasi pendidikan, tunjangan, atau instansi.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'nama_anak',
                    'label' => 'Nama Anak / Tanggungan',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Tuliskan nama lengkap anak yang menjadi tanggungan',
                ],
                [
                    'nama' => 'hubungan_keluarga',
                    'label' => 'Hubungan Keluarga (Opsional)',
                    'tipe' => 'text',
                    'wajib' => false,
                    'placeholder' => 'Contoh: Anak Kandung',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '470 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa warga tersebut di bawah ini menanggung biaya hidup/pendidikan anak yang tercantum berikut:',
                'Demikian Surat Pernyataan Tanggungan ini dibuat dengan sebenarnya dan diketahui oleh Pemerintah Desa Sukomulyo untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
                'Fotokopi / foto KTP pemohon',
            ],
        ],

        'pernyataan_status' => [
            'nama' => 'Surat Pernyataan Status Perkawinan',
            'kategori' => 'pernikahan',
            'judul_surat' => 'SURAT PERNYATAAN STATUS PERKAWINAN',
            'format_nomor' => '474.2 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya mengenai status perkawinan yang bersangkutan (Belum Pernah Menikah, Janda, Duda, atau Sudah Menikah) sebagaimana tercantum berikut:',
            'redaksi_penutup' => 'Demikian Surat Pernyataan Status Perkawinan ini dibuat dengan sebenarnya dan diketahui oleh Pemerintah Desa Sukomulyo untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Pernyataan resmi status perkawinan yang dinyatakan (Belum Pernah Menikah, Janda, Duda, atau Sudah Menikah) untuk keperluan administrasi.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'status_dinyatakan',
                    'label' => 'Status Perkawinan yang Dinyatakan',
                    'tipe' => 'select',
                    'wajib' => true,
                    'opsi' => ['Belum Pernah Menikah', 'Janda', 'Duda', 'Sudah Menikah'],
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '474.2 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya mengenai status perkawinan yang bersangkutan (Belum Pernah Menikah, Janda, Duda, atau Sudah Menikah) sebagaimana tercantum berikut:',
                'Demikian Surat Pernyataan Status Perkawinan ini dibuat dengan sebenarnya dan diketahui oleh Pemerintah Desa Sukomulyo untuk dapat dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
                'Fotokopi / foto KTP pemohon',
            ],
        ],

        'pernyataan_berpisah' => [
            'nama' => 'Surat Pernyataan Berpisah',
            'kategori' => 'pernikahan',
            'judul_surat' => 'SURAT PERNYATAAN BERPISAH',
            'format_nomor' => '474.2 / ... / DS-SM / ' . $tahunWita,
            'ruang_materai' => true,
            'catatan_form' => 'Keterangan: Surat ini adalah surat pernyataan berpisah tempat tinggal atau hidup terpisah, bukan akta cerai dan bukan putusan pengadilan.',
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa warga tersebut di bawah ini telah berpisah tempat tinggal atau hidup terpisah dengan pasangannya. Surat pernyataan ini bukan akta cerai dan bukan putusan pengadilan:',
            'redaksi_penutup' => 'Demikian Surat Pernyataan Berpisah tempat tinggal atau hidup terpisah ini dibuat dengan sebenarnya (bukan akta cerai dan bukan putusan pengadilan) serta diketahui oleh Pemerintah Desa Sukomulyo untuk dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Surat pernyataan berpisah tempat tinggal atau hidup terpisah (bukan akta cerai dan bukan putusan pengadilan).',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'nama_pasangan',
                    'label' => 'Nama Pasangan',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Nama lengkap pasangan sesuai KTP/KK',
                ],
                [
                    'nama' => 'tanggal_berpisah',
                    'label' => 'Tanggal Berpisah',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: 15 Mei 2024',
                ],
                [
                    'nama' => 'keterangan_berpisah',
                    'label' => 'Keterangan Tambahan (Opsional)',
                    'tipe' => 'textarea',
                    'wajib' => false,
                    'placeholder' => 'Keterangan singkat tambahan bila diperlukan',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '474.2 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa warga tersebut di bawah ini telah berpisah tempat tinggal atau hidup terpisah dengan pasangannya. Surat pernyataan ini bukan akta cerai dan bukan putusan pengadilan:',
                'Demikian Surat Pernyataan Berpisah tempat tinggal atau hidup terpisah ini dibuat dengan sebenarnya (bukan akta cerai dan bukan putusan pengadilan) serta diketahui oleh Pemerintah Desa Sukomulyo untuk dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => array_merge($berkasUmum, [
                ['kode' => 'materai', 'label' => 'Foto Materai Rp10.000 (Opsional; materai dibawa saat penandatanganan/pengambilan bila diminta instansi tujuan)', 'wajib' => false],
            ]),
            'syarat' => [
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
                'Fotokopi / foto KTP pemohon',
                'Materai Rp10.000 dibawa saat penandatanganan atau pengambilan bila diminta instansi tujuan',
            ],
        ],

        'pernyataan_nikah_siri' => [
            'nama' => 'Surat Pernyataan Nikah Siri',
            'kategori' => 'pernikahan',
            'judul_surat' => 'SURAT PERNYATAAN NIKAH SIRI',
            'format_nomor' => '474.2 / ... / DS-SM / ' . $tahunWita,
            'ruang_materai' => true,
            'catatan_form' => 'Keterangan: Ini adalah surat pernyataan, bukan buku atau akta nikah, dan perkawinan belum tercatat di Dukcapil.',
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa warga tersebut di bawah ini telah melangsungkan pernikahan secara agama (nikah siri) dan perkawinan tersebut belum tercatat di Dukcapil. Dokumen ini adalah surat pernyataan, bukan buku atau akta nikah:',
            'redaksi_penutup' => 'Demikian Surat Pernyataan Nikah Siri ini dibuat dengan sebenarnya (bukan buku atau akta nikah, dan perkawinan belum tercatat di Dukcapil) serta diketahui oleh Pemerintah Desa Sukomulyo untuk dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Surat pernyataan nikah secara agama (bukan buku atau akta nikah, dan perkawinan belum tercatat di Dukcapil).',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'nama_pasangan',
                    'label' => 'Nama Pasangan',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Nama lengkap pasangan sesuai KTP/KK',
                ],
                [
                    'nama' => 'tanggal_nikah_siri',
                    'label' => 'Tanggal Pelaksanaan Nikah Siri',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: 10 Agustus 2023',
                ],
                [
                    'nama' => 'tempat_nikah_siri',
                    'label' => 'Tempat Pelaksanaan Nikah Siri',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Desa Sukomulyo, Kecamatan Sepaku',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '474.2 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa warga tersebut di bawah ini telah melangsungkan pernikahan secara agama (nikah siri) dan perkawinan tersebut belum tercatat di Dukcapil. Dokumen ini adalah surat pernyataan, bukan buku atau akta nikah:',
                'Demikian Surat Pernyataan Nikah Siri ini dibuat dengan sebenarnya (bukan buku atau akta nikah, dan perkawinan belum tercatat di Dukcapil) serta diketahui oleh Pemerintah Desa Sukomulyo untuk dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => array_merge($berkasUmum, [
                ['kode' => 'materai', 'label' => 'Foto Materai Rp10.000 (Opsional; materai dibawa saat penandatanganan/pengambilan bila diminta instansi tujuan)', 'wajib' => false],
            ]),
            'syarat' => [
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
                'Fotokopi / foto KTP pemohon',
                'Materai Rp10.000 dibawa saat penandatanganan atau pengambilan bila diminta instansi tujuan',
            ],
        ],

        'pernyataan_tidak_memiliki_kk_ijazah' => [
            'nama' => 'Surat Pernyataan Tidak Memiliki KK / Ijazah',
            'kategori' => 'kependudukan',
            'judul_surat' => 'SURAT PERNYATAAN TIDAK MEMILIKI KK / IJAZAH',
            'format_nomor' => '470 / ... / DS-SM / ' . $tahunWita,
            'ruang_materai' => true,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya dokumen mana yang belum atau tidak dimiliki oleh pemohon (Kartu Keluarga (KK) atau Ijazah) sesuai keterangan berikut:',
            'redaksi_penutup' => 'Demikian Surat Pernyataan Tidak Memiliki KK / Ijazah ini dibuat dengan sebenarnya dan diketahui oleh Pemerintah Desa Sukomulyo untuk dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Pernyataan resmi yang menegaskan dokumen mana yang tidak dimiliki pemohon, yaitu Kartu Keluarga (KK) atau Ijazah.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'dokumen_tidak_dimiliki',
                    'label' => 'Dokumen yang Tidak Dimiliki (KK atau Ijazah)',
                    'tipe' => 'select',
                    'wajib' => true,
                    'opsi' => ['Kartu Keluarga (KK)', 'Ijazah', 'Kartu Keluarga (KK) dan Ijazah'],
                ],
                [
                    'nama' => 'alasan_tidak_memiliki',
                    'label' => 'Alasan / Keterangan',
                    'tipe' => 'textarea',
                    'wajib' => true,
                    'placeholder' => 'Jelaskan secara singkat alasan tidak memiliki dokumen tersebut',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '470 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya dokumen mana yang belum atau tidak dimiliki oleh pemohon (Kartu Keluarga (KK) atau Ijazah) sesuai keterangan berikut:',
                'Demikian Surat Pernyataan Tidak Memiliki KK / Ijazah ini dibuat dengan sebenarnya dan diketahui oleh Pemerintah Desa Sukomulyo untuk dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => array_merge($berkasUmum, [
                ['kode' => 'materai', 'label' => 'Foto Materai Rp10.000 (Opsional; materai dibawa saat penandatanganan/pengambilan bila diminta instansi tujuan)', 'wajib' => false],
            ]),
            'syarat' => [
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
                'Fotokopi / foto KTP pemohon',
                'Materai Rp10.000 dibawa saat penandatanganan atau pengambilan bila diminta instansi tujuan',
            ],
        ],

        'pernyataan_tidak_memiliki_slip_gaji' => [
            'nama' => 'Surat Pernyataan Tidak Memiliki Slip Gaji',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT PERNYATAAN TIDAK MEMILIKI SLIP GAJI',
            'format_nomor' => '401 / ... / DS-SM / ' . $tahunWita,
            'ruang_materai' => true,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa orang tua dari pemohon bekerja pada sektor non-formal sehingga tidak memiliki slip gaji resmi, dengan keterangan sebagai berikut:',
            'redaksi_penutup' => 'Demikian Surat Pernyataan Tidak Memiliki Slip Gaji ini dibuat dengan sebenarnya dan diketahui oleh Pemerintah Desa Sukomulyo untuk dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Pernyataan bagi orang tua pekerja sektor non-formal yang tidak memiliki slip gaji resmi.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'nama_orang_tua',
                    'label' => 'Nama Orang Tua',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Nama lengkap ayah/ibu sesuai KTP/KK',
                ],
                [
                    'nama' => 'pekerjaan_orang_tua',
                    'label' => 'Pekerjaan Orang Tua',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Petani / Buruh Harian / Pedagang',
                ],
                [
                    'nama' => 'perkiraan_penghasilan_orang_tua',
                    'label' => 'Perkiraan Penghasilan Orang Tua per Bulan',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Rp 2.000.000',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '401 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa orang tua dari pemohon bekerja pada sektor non-formal sehingga tidak memiliki slip gaji resmi, dengan keterangan sebagai berikut:',
                'Demikian Surat Pernyataan Tidak Memiliki Slip Gaji ini dibuat dengan sebenarnya dan diketahui oleh Pemerintah Desa Sukomulyo untuk dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => array_merge($berkasUmum, [
                ['kode' => 'materai', 'label' => 'Foto Materai Rp10.000 (Opsional; materai dibawa saat penandatanganan/pengambilan bila diminta instansi tujuan)', 'wajib' => false],
            ]),
            'syarat' => [
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
                'Fotokopi / foto KTP pemohon',
                'Materai Rp10.000 dibawa saat penandatanganan atau pengambilan bila diminta instansi tujuan',
            ],
        ],

        'sktm_listrik_kuliah' => [
            'nama' => 'Surat Keterangan Tidak Mampu (Listrik / Kuliah)',
            'kategori' => 'umum',
            'judul_surat' => 'SURAT KETERANGAN TIDAK MAMPU (LISTRIK / KULIAH)',
            'format_nomor' => '401 / ... / DS-SM / ' . $tahunWita,
            'ruang_materai' => true,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini tergolong keluarga kurang mampu untuk tujuan keringanan listrik atau keperluan kuliah:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Tidak Mampu (Listrik / Kuliah) ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk pengajuan keringanan listrik (PLN) atau keperluan kuliah (UKT/beasiswa); wajib memilih salah satu tujuan.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'tujuan_penggunaan',
                    'label' => 'Tujuan Penggunaan (Pilih Salah Satu)',
                    'tipe' => 'select',
                    'wajib' => true,
                    'opsi' => [
                        'Keringanan Listrik (PLN)',
                        'Keperluan Kuliah / UKT / Beasiswa',
                    ],
                ],
                [
                    'nama' => 'keterangan_tujuan',
                    'label' => 'Detail Tujuan (Opsional)',
                    'tipe' => 'text',
                    'wajib' => false,
                    'placeholder' => 'Contoh: ID Pelanggan PLN / Nama Perguruan Tinggi',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '401 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini tergolong keluarga kurang mampu untuk tujuan keringanan listrik atau keperluan kuliah:',
                'Demikian Surat Keterangan Tidak Mampu (Listrik / Kuliah) ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.'
            ),
            'syarat_berkas' => array_merge($berkasUmum, [
                ['kode' => 'materai', 'label' => 'Foto Materai Rp10.000 (Opsional; materai dibawa saat penandatanganan/pengambilan bila diminta instansi tujuan)', 'wajib' => false],
            ]),
            'syarat' => [
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
                'Fotokopi / foto KTP pemohon',
                'Materai Rp10.000 dibawa saat penandatanganan atau pengambilan bila diminta instansi tujuan',
            ],
        ],

        'rumah_tidak_layak' => [
            'nama' => 'Surat Keterangan Rumah Tidak Layak Huni',
            'kategori' => 'pertanahan',
            'judul_surat' => 'SURAT KETERANGAN RUMAH TIDAK LAYAK HUNI',
            'format_nomor' => '401 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa tempat tinggal warga tersebut di bawah ini termasuk kategori Rumah Tidak Layak Huni (RTLH):',
            'redaksi_penutup' => 'Demikian Surat Keterangan Rumah Tidak Layak Huni ini dibuat dengan sebenarnya untuk keperluan pengajuan bantuan perbaikan rumah sebagaimana mestinya.',
            'deskripsi' => 'Untuk keperluan pengajuan program bantuan perbaikan Rumah Tidak Layak Huni (RTLH).',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'kondisi_rumah',
                    'label' => 'Kondisi Rumah Saat Ini',
                    'tipe' => 'textarea',
                    'wajib' => true,
                    'placeholder' => 'Jelaskan kondisi atap, dinding, lantai, atau kerusakan rumah',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '401 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa tempat tinggal warga tersebut di bawah ini termasuk kategori Rumah Tidak Layak Huni (RTLH):',
                'Demikian Surat Keterangan Rumah Tidak Layak Huni ini dibuat dengan sebenarnya untuk keperluan pengajuan bantuan perbaikan rumah sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
            ],
        ],

        'perubahan_pekerjaan' => [
            'nama' => 'Surat Keterangan Perubahan Pekerjaan',
            'kategori' => 'kependudukan',
            'judul_surat' => 'SURAT KETERANGAN PERUBAHAN PEKERJAAN',
            'format_nomor' => '470 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini mengalami perubahan data pekerjaan:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Perubahan Pekerjaan ini dibuat dengan sebenarnya untuk keperluan pembaruan data KTP/KK di Dinas Dukcapil sebagaimana mestinya.',
            'deskripsi' => 'Pengantar pembaruan kolom pekerjaan pada KTP elektronik dan Kartu Keluarga.',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'pekerjaan_sebelumnya',
                    'label' => 'Pekerjaan Sebelumnya (di KTP/KK)',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Pelajar / Mahasiswa',
                ],
                [
                    'nama' => 'pekerjaan_sekarang',
                    'label' => 'Pekerjaan Sekarang',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => 'Contoh: Karyawan Swasta / Wiraswasta',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '470 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini mengalami perubahan data pekerjaan:',
                'Demikian Surat Keterangan Perubahan Pekerjaan ini dibuat dengan sebenarnya untuk keperluan pembaruan data KTP/KK di Dinas Dukcapil sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
            ],
        ],

        'hilang_kk' => [
            'nama' => 'Surat Keterangan Hilang Kartu Keluarga (KK)',
            'kategori' => 'kependudukan',
            'judul_surat' => 'SURAT KETERANGAN HILANG KARTU KELUARGA',
            'format_nomor' => '471.1 / ... / DS-SM / ' . $tahunWita,
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa Kartu Keluarga (KK) milik warga tersebut di bawah ini dilaporkan hilang:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Hilang Kartu Keluarga ini dibuat dengan sebenarnya untuk keperluan pengurusan penerbitan kembali Kartu Keluarga di Dinas Dukcapil sebagaimana mestinya.',
            'deskripsi' => 'Khusus keterangan kehilangan Kartu Keluarga (KK) untuk pengurusan penerbitan ulang KK di Dukcapil (bukan barang umum).',
            'fields' => array_merge($fieldsPemohonUmum(true), [
                [
                    'nama' => 'nomor_kk',
                    'label' => 'Nomor Kartu Keluarga (KK)',
                    'tipe' => 'text',
                    'wajib' => true,
                    'placeholder' => '16 digit Nomor KK',
                ],
                [
                    'nama' => 'alasan_hilang_kk',
                    'label' => 'Alasan / Kronologi Kehilangan KK',
                    'tipe' => 'textarea',
                    'wajib' => true,
                    'placeholder' => 'Jelaskan secara singkat penyebab atau perkiraan waktu kehilangan KK',
                ],
            ]),
            'cetak_fields' => $cetakFieldsStandar(
                '471.1 / ... / DS-SM / ' . $tahunWita,
                'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa Kartu Keluarga (KK) milik warga tersebut di bawah ini dilaporkan hilang:',
                'Demikian Surat Keterangan Hilang Kartu Keluarga ini dibuat dengan sebenarnya untuk keperluan pengurusan penerbitan kembali Kartu Keluarga di Dinas Dukcapil sebagaimana mestinya.'
            ),
            'syarat_berkas' => $berkasUmum,
            'syarat' => [
                'Fotokopi / foto KTP pemohon',
                'Fotokopi / foto Kartu Keluarga (KK)',
                'Surat Pengantar RT/RW',
            ],
        ],
    ],
];
