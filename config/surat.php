<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Definisi Terpusat Jenis Surat, Field Dinamis, dan Syarat Berkas E-Surat
    |--------------------------------------------------------------------------
    | Digunakan oleh form publik E-Surat, validasi controller, dan panel admin.
    */
    'jenis' => [
        'sku' => [
            'nama' => 'Surat Keterangan Usaha (SKU)',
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
