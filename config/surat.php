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
    ],
];
