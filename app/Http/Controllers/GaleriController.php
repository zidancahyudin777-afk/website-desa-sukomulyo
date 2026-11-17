<?php

namespace App\Http\Controllers;

use App\Support\KontenPublik;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = KontenPublik::galeri();

        return view('pages.galeri.index', [
            'galeri' => $galeri,
            'kategoriGaleri' => [
                ['slug' => 'all', 'label' => 'Semua'],
                ['slug' => 'pemerintahan', 'label' => 'Pemerintahan Desa'],
                ['slug' => 'kegiatan-masyarakat', 'label' => 'Kegiatan Masyarakat'],
                ['slug' => 'pembangunan', 'label' => 'Pembangunan Desa'],
                ['slug' => 'sosial-dan-budaya', 'label' => 'Sosial dan Budaya'],
            ],
            'adaFotoAsli' => KontenPublik::fotoAsli(),
        ]);
    }
}
