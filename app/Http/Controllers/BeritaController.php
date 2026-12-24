<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Support\KontenPublik;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = KontenPublik::kategori();

        // Whitelist kategori: nilai di luar daftar dianggap "all".
        $kategoriAktif = (string) $request->query('kategori', 'all');
        if (! in_array($kategoriAktif, KontenPublik::slugKategori(), true)) {
            $kategoriAktif = 'all';
        }

        $query = Berita::published();

        if ($kategoriAktif !== 'all') {
            $labelKategori = collect($kategoriList)->firstWhere('slug', $kategoriAktif)['label'] ?? null;
            if ($labelKategori) {
                $query->where('kategori', $labelKategori);
            }
        }

        $paginator = $query->paginate(9)->withQueryString();
        $beritaUtama = Berita::published()->where('is_utama', true)->first()
            ?? Berita::published()->first();

        return view('pages.berita.index', [
            'kategoriList' => $kategoriList,
            'kategoriAktif' => $kategoriAktif,
            'beritaUtama' => $beritaUtama,
            'paginator' => $paginator,
            'pengumuman' => KontenPublik::pengumuman(),
            'adaFotoAsli' => KontenPublik::fotoAsli(),
        ]);
    }

    public function show(string $slug)
    {
        $artikel = Berita::where('slug', $slug)->published()->firstOrFail();

        $terkait = Berita::published()
            ->where('slug', '!=', $slug)
            ->orderByRaw('CASE WHEN kategori = ? THEN 0 ELSE 1 END', [$artikel->kategori])
            ->take(3)
            ->get();

        return view('pages.berita.show', [
            'artikel' => $artikel,
            'beritaTerkait' => $terkait,
            'kategoriList' => KontenPublik::kategori(),
        ]);
    }
}
