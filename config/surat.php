<?php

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
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Fallback Cetak Surat (untuk record lama / jenis tidak dikenal)
    |--------------------------------------------------------------------------
    */
    'cetak_default' => [
        'judul_surat' => 'SURAT KETERANGAN',
        'format_nomor' => '470 / ... / DS-SM / ' . date('Y'),
        'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa:',
        'redaksi_penutup' => 'Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
        'cetak_fields' => $cetakFieldsStandar(
            '470 / ... / DS-SM / ' . date('Y'),
            'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa:',
            'Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.'
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Definisi Terpusat Jenis Surat, Field Dinamis, Syarat Berkas, & Metadata Cetak
    |--------------------------------------------------------------------------
    | Digunakan oleh form publik E-Surat, validasi controller, cetak resmi, dan panel admin.
    | 5 jenis lama dipertahankan utuh + 8 jenis baru yang persyaratannya lengkap dari Docs.
    */
    'jenis' => [
        'sku' => [
            'nama' => 'Surat Keterangan Usaha (SKU)',
            'judul_surat' => 'SURAT KETERANGAN USAHA',
            'format_nomor' => '503 / ... / DS-SM / ' . date('Y'),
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
                '503 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN TIDAK MAMPU',
            'format_nomor' => '401 / ... / DS-SM / ' . date('Y'),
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
                '401 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN DOMISILI',
            'format_nomor' => '470 / ... / DS-SM / ' . date('Y'),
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
                '470 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT PENGANTAR SKCK',
            'format_nomor' => '331 / ... / DS-SM / ' . date('Y'),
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
                '331 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT PENGANTAR',
            'format_nomor' => '470 / ... / DS-SM / ' . date('Y'),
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
                '470 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN TIDAK MAMPU (SEKOLAH)',
            'format_nomor' => '401 / ... / DS-SM / ' . date('Y'),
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
                '401 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN TIDAK MAMPU (UMUM)',
            'format_nomor' => '401 / ... / DS-SM / ' . date('Y'),
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini benar-benar berdomisili di Desa Sukomulyo dan tergolong keluarga tidak mampu:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Tidak Mampu (Umum) ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk keperluan keringanan biaya layanan umum, kesehatan, atau bantuan sosial dengan pengantar SKTM RT/RW.',
            'fields' => $fieldsPemohonUmum(true),
            'cetak_fields' => $cetakFieldsStandar(
                '401 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN PENGHASILAN ORANG TUA',
            'format_nomor' => '401 / ... / DS-SM / ' . date('Y'),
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
                '401 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN DOMISILI USAHA',
            'format_nomor' => '503 / ... / DS-SM / ' . date('Y'),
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
                '503 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN KEHILANGAN',
            'format_nomor' => '331 / ... / DS-SM / ' . date('Y'),
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini telah melaporkan kehilangan barang/dokumen:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Kehilangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk pengurusan penggantian dokumen atau keterangan resmi kehilangan barang dengan surat kehilangan kepolisian.',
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
                '331 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN KELAHIRAN',
            'format_nomor' => '472.11 / ... / DS-SM / ' . date('Y'),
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
                '472.11 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN PINDAH',
            'format_nomor' => '475 / ... / DS-SM / ' . date('Y'),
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
                '475 / ... / DS-SM / ' . date('Y'),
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
            'judul_surat' => 'SURAT KETERANGAN BELUM PERNAH NIKAH',
            'format_nomor' => '474.2 / ... / DS-SM / ' . date('Y'),
            'redaksi_pembuka' => 'Yang bertanda tangan di bawah ini Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, menerangkan dengan sebenarnya bahwa warga tersebut di bawah ini berstatus belum pernah menikah:',
            'redaksi_penutup' => 'Demikian Surat Keterangan Belum Pernah Nikah ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            'deskripsi' => 'Untuk keperluan administrasi pernikahan di KUA, melamar pekerjaan, atau persyaratan instansi.',
            'fields' => $fieldsPemohonUmum(false),
            'cetak_fields' => $cetakFieldsStandar(
                '474.2 / ... / DS-SM / ' . date('Y'),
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
    ],
];
