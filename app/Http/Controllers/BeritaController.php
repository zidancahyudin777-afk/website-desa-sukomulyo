<?php

namespace App\Http\Controllers;

use App\Support\KontenPublik;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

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

        $semua = KontenPublik::berita();
        $terfilter = array_values(array_filter(
            $semua,
            fn ($b) => $kategoriAktif === 'all' || $b['kategori_slug'] === $kategoriAktif
        ));

        $halaman = max(1, (int) $request->query('page', 1));
        $paginator = new LengthAwarePaginator(
            array_slice($terfilter, ($halaman - 1) * KontenPublik::PER_HALAMAN, KontenPublik::PER_HALAMAN),
            count($terfilter),
            KontenPublik::PER_HALAMAN,
            $halaman,
            ['path' => route('berita.index'), 'query' => $kategoriAktif === 'all' ? [] : ['kategori' => $kategoriAktif]]
        );

        $beritaUtama = collect($semua)->firstWhere('is_utama', true) ?? ($semua[0] ?? null);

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
        $artikel = KontenPublik::cariBerita($slug);
        abort_if($artikel === null, 404);

        $terkait = collect(KontenPublik::berita())
            ->reject(fn ($b) => $b['slug'] === $slug)
            ->sortByDesc(fn ($b) => $b['kategori_slug'] === $artikel['kategori_slug'])
            ->take(3)
            ->values()
            ->all();

        return view('pages.berita.show', [
            'artikel' => $artikel,
            'beritaTerkait' => $terkait,
            'kategoriList' => KontenPublik::kategori(),
        ]);
    }
}
