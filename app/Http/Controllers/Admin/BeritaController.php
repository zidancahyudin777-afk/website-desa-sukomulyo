<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Support\KategoriKonten;
use App\Traits\UploadGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class BeritaController extends Controller
{
    use UploadGambar;

    public const KATEGORI_LIST = [
        'Berita',
        'Pengumuman',
        'Pemerintahan',
        'Pembangunan',
        'Kegiatan Masyarakat',
        'Sosial dan Budaya',
    ];

    public function index(Request $request)
    {
        $kategoriAktif = trim((string) $request->query('kategori', ''));

        $query = Berita::query()
            ->orderByDesc('published_at')
            ->latest('created_at')
            ->orderByDesc('id');

        if ($kategoriAktif !== '' && in_array($kategoriAktif, self::KATEGORI_LIST, true)) {
            $query->where('kategori', $kategoriAktif);
        } else {
            $kategoriAktif = '';
        }

        $berita = $query->paginate(15)->withQueryString();

        return view('admin.berita.index', [
            'berita' => $berita,
            'kategoriList' => self::KATEGORI_LIST,
            'kategoriAktif' => $kategoriAktif,
        ]);
    }

    public function create()
    {
        return view('admin.berita.create', [
            'berita' => new Berita(['kategori' => 'Berita', 'is_published' => true]),
            'kategoriList' => self::KATEGORI_LIST,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        $isPublished = $request->boolean('is_published');
        $isUtama = $request->boolean('is_utama');
        $publishedAt = $validated['published_at'] ?? ($isPublished ? now() : null);

        $uploadedPath = null;

        try {
            DB::transaction(function () use ($request, $validated, $isPublished, $isUtama, $publishedAt, &$uploadedPath) {
                if ($request->hasFile('gambar')) {
                    $uploadedPath = $this->upload($request->file('gambar'), 'berita');
                }

                Berita::create([
                    'slug' => $this->buatSlugUnik($validated['judul']),
                    'user_id' => Auth::id(),
                    'penulis' => Auth::user()?->name ?? 'Admin Desa',
                    'judul' => trim($validated['judul']),
                    'kategori' => $validated['kategori'],
                    'excerpt' => isset($validated['excerpt']) ? trim($validated['excerpt']) : null,
                    'konten' => trim($validated['konten']),
                    'gambar' => $uploadedPath,
                    'published_at' => $publishedAt,
                    'is_published' => $isPublished,
                    'is_utama' => $isUtama,
                    'is_demo' => false,
                ]);
            });
        } catch (Throwable $e) {
            if ($uploadedPath) {
                $this->hapus($uploadedPath);
            }
            throw $e;
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('admin_status', KategoriKonten::pesanSukses('berita', 'ditambahkan'));
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', [
            'berita' => $berita,
            'kategoriList' => self::KATEGORI_LIST,
        ]);
    }

    public function update(Request $request, Berita $berita)
    {
        $validated = $this->validasi($request);

        $isPublished = $request->boolean('is_published');
        $isUtama = $request->boolean('is_utama');
        $publishedAt = $validated['published_at'] ?? ($isPublished ? ($berita->published_at ?? now()) : $berita->published_at);

        $oldPath = $berita->getRawOriginal('gambar');
        $newPath = null;

        try {
            DB::transaction(function () use ($request, $berita, $validated, $isPublished, $isUtama, $publishedAt, $oldPath, &$newPath) {
                if ($request->hasFile('gambar')) {
                    $newPath = $this->upload($request->file('gambar'), 'berita');
                }

                $berita->update([
                    'judul' => trim($validated['judul']),
                    'kategori' => $validated['kategori'],
                    'excerpt' => isset($validated['excerpt']) ? trim($validated['excerpt']) : null,
                    'konten' => trim($validated['konten']),
                    'gambar' => $newPath ?? $oldPath,
                    'published_at' => $publishedAt,
                    'is_published' => $isPublished,
                    'is_utama' => $isUtama,
                    'is_demo' => false,
                ]);
            });

            if ($newPath && $oldPath && $newPath !== $oldPath) {
                $this->hapus($oldPath);
            }
        } catch (Throwable $e) {
            if ($newPath) {
                $this->hapus($newPath);
            }
            throw $e;
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('admin_status', KategoriKonten::pesanSukses('berita', 'diperbarui'));
    }

    public function destroy(Berita $berita)
    {
        $oldPath = $berita->getRawOriginal('gambar');
        $berita->delete();
        $this->hapus($oldPath);

        return redirect()
            ->route('admin.berita.index')
            ->with('admin_status', KategoriKonten::pesanSukses('berita', 'dihapus'));
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'in:' . implode(',', self::KATEGORI_LIST)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
            'is_utama' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'judul.max' => 'Judul berita maksimal 180 karakter.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'excerpt.max' => 'Ringkasan maksimal 500 karakter.',
            'konten.required' => 'Isi berita wajib diisi.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'published_at.date' => 'Format tanggal publikasi tidak valid.',
        ]);
    }

    private function buatSlugUnik(string $judul): string
    {
        $base = Str::slug($judul) ?: 'berita';
        $slug = $base;
        $counter = 2;

        while (Berita::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
