<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Cetak {{ $cetakMeta['judul_surat'] ?? 'Surat Keterangan' }} — {{ $surat->kode_referensi }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 22mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px 16px;
            background: #eef2f6;
            color: #111827;
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 12pt;
            line-height: 1.55;
        }

        .print-toolbar {
            max-width: 210mm;
            margin: 0 auto 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 14px;
        }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid #193b65;
            background: #193b65;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #193b65;
            text-decoration: none;
            font-weight: 600;
        }

        .sheet {
            max-width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 20mm 22mm;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        }

        .kop {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 10px;
            border-bottom: 3px double #111827;
            margin-bottom: 18px;
        }

        .kop-logo {
            width: 68px;
            height: 78px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .kop-text {
            flex: 1;
            text-align: center;
            padding-right: 68px;
        }

        .kop-line-1 {
            font-size: 12pt;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .kop-line-2 {
            font-size: 13pt;
            font-weight: 700;
            text-transform: uppercase;
        }

        .kop-line-3 {
            font-size: 15pt;
            font-weight: 700;
            text-transform: uppercase;
        }

        .kop-alamat {
            font-size: 9.5pt;
            margin-top: 2px;
        }

        .judul-wrap {
            text-align: center;
            margin: 18px 0 20px;
        }

        .judul-surat {
            font-size: 13.5pt;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0;
        }

        .nomor-surat {
            font-size: 11.5pt;
            margin: 4px 0 0;
        }

        .paragraf {
            text-align: justify;
            text-indent: 28px;
            margin: 0 0 14px;
        }

        .tabel-data {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 16px 24px;
        }

        .tabel-data td {
            padding: 3px 4px;
            vertical-align: top;
        }

        .tabel-data .col-label {
            width: 34%;
        }

        .tabel-data .col-sep {
            width: 3%;
        }

        .ttd-wrap {
            margin-top: 32px;
            display: flex;
            justify-content: flex-end;
        }

        .ttd-box {
            width: 72mm;
            text-align: center;
        }

        .ttd-space {
            height: 24mm;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 9pt;
            font-style: italic;
        }

        .ttd-nama {
            font-weight: 700;
            text-decoration: underline;
        }

        .materai-box {
            display: inline-block;
            border: 1px dashed #64748b;
            padding: 4px 10px;
            font-size: 8.5pt;
            color: #475569;
            font-style: normal;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .sheet {
                max-width: none;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .ttd-space {
                color: transparent;
            }
        }
    </style>
</head>
<body>
    @php
        $logoAsset = file_exists(public_path('images/logo/logo-desa.png'))
            ? asset('images/logo/logo-desa.png')
            : (file_exists(public_path('images/logo/logo-ppu.png'))
                ? asset('images/logo/logo-ppu.png')
                : asset('images/logo/logo-ppu.svg'));
        $fieldLabels = collect($jenisSurat[$surat->jenis_surat]['fields'] ?? [])->pluck('label', 'nama');
    @endphp

    <div class="print-toolbar no-print">
        <a href="{{ route('admin.surat.show', $surat) }}" class="btn-back">&larr; Kembali ke Detail Permohonan</a>
        <button type="button" class="btn-print" onclick="window.print()">Cetak Surat</button>
    </div>

    <article class="sheet">
        <header class="kop">
            <img src="{{ $logoAsset }}" alt="Lambang Kabupaten Penajam Paser Utara" class="kop-logo">
            <div class="kop-text">
                <div class="kop-line-1">Pemerintah Kabupaten Penajam Paser Utara</div>
                <div class="kop-line-2">Kecamatan Sepaku</div>
                <div class="kop-line-3">Pemerintah Desa Sukomulyo</div>
                <div class="kop-alamat">Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Kalimantan Timur</div>
            </div>
        </header>

        <div class="judul-wrap">
            <h1 class="judul-surat">{{ $cetakMeta['judul_surat'] ?? 'SURAT KETERANGAN' }}</h1>
            <p class="nomor-surat">
                Nomor: {{ ($cetakValues['nomor_surat'] ?? '') !== '' ? $cetakValues['nomor_surat'] : ($cetakMeta['format_nomor'] ?? '-') }}
            </p>
        </div>

        <p class="paragraf">{!! nl2br(e($cetakValues['redaksi_pembuka'] ?? '')) !!}</p>

        <table class="tabel-data">
            <tr>
                <td class="col-label">Nama Lengkap</td>
                <td class="col-sep">:</td>
                <td><strong>{{ $surat->nama_lengkap }}</strong></td>
            </tr>
            <tr>
                <td class="col-label">NIK</td>
                <td class="col-sep">:</td>
                <td>{{ $surat->nik_encrypted }}</td>
            </tr>
            <tr>
                <td class="col-label">Wilayah Dusun</td>
                <td class="col-sep">:</td>
                <td>{{ $surat->dusun }}</td>
            </tr>
            <tr>
                <td class="col-label">Alamat</td>
                <td class="col-sep">:</td>
                <td>{{ $surat->alamat }}</td>
            </tr>
            @php
                $dataTampilCetak = $surat->dataTambahanTampil();
            @endphp
            @if (count($dataTampilCetak) > 0)
                @foreach ($dataTampilCetak as $fieldKey => $fieldVal)
                    <tr>
                        <td class="col-label">{{ $fieldLabels[$fieldKey] ?? ucwords(str_replace('_', ' ', $fieldKey)) }}</td>
                        <td class="col-sep">:</td>
                        <td>{{ $fieldVal }}</td>
                    </tr>
                @endforeach
            @endif
            <tr>
                <td class="col-label">Keperluan</td>
                <td class="col-sep">:</td>
                <td>{!! nl2br(e($cetakValues['keperluan'] ?? $surat->keperluan)) !!}</td>
            </tr>
        </table>

        <p class="paragraf">{!! nl2br(e($cetakValues['redaksi_penutup'] ?? '')) !!}</p>

        <div class="ttd-wrap">
            <div class="ttd-box">
                <div>Sukomulyo, {{ $tanggalFormatted }}</div>
                <div>{{ $cetakValues['jabatan_penandatangan'] ?? 'Kepala Desa Sukomulyo' }}</div>
                <div class="ttd-space">
                    @if (! empty($cetakMeta['ruang_materai']))
                        <span class="materai-box">Materai jika diperlukan</span>
                    @else
                        (Tanda Tangan &amp; Stempel)
                    @endif
                </div>
                <div class="ttd-nama">{{ $cetakValues['nama_penandatangan'] ?? 'Mustain B., S.Pd.I' }}</div>
            </div>
        </div>
    </article>
</body>
</html>
