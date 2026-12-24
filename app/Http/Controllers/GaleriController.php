<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Support\KategoriKonten;
use App\Support\KontenPublik;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::where('is_published', true)->orderBy('urutan')->get();

        return view('pages.galeri.index', [
            'galeri' => $galeri,
            'kategoriGaleri' => KategoriKonten::filterPublik('galeri'),
            'adaFotoAsli' => KontenPublik::fotoAsli(),
        ]);
    }
}
