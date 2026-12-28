<?php

namespace App\Http\Controllers;

use App\Models\KaryaWarga;
use App\Models\Umkm;
use App\Models\Wisata;
use App\Support\KategoriKonten;

class PotensiController extends Controller
{
    public function wisata()
    {
        $items = Wisata::where('is_published', true)->latest('created_at')->orderByDesc('id')->get();

        return view('pages.wisata.index', [
            'items' => $items,
            'adaFotoAsli' => $items->contains(fn ($item) => $item->is_real_photo),
            'kategoriList' => KategoriKonten::filterPublik('wisata'),
        ]);
    }

    public function umkm()
    {
        $items = Umkm::where('is_published', true)->latest('created_at')->orderByDesc('id')->get();

        return view('pages.umkm.index', [
            'items' => $items,
            'adaFotoAsli' => $items->contains(fn ($item) => $item->is_real_photo),
            'kategoriList' => KategoriKonten::filterPublik('umkm'),
        ]);
    }

    public function karya()
    {
        $items = KaryaWarga::where('is_published', true)->latest('created_at')->orderByDesc('id')->get();

        return view('pages.karya-warga.index', [
            'items' => $items,
            'adaFotoAsli' => $items->contains(fn ($item) => $item->is_real_photo),
            'kategoriList' => KategoriKonten::filterPublik('karya-warga'),
        ]);
    }
}
