<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KaryaWarga;
use App\Support\KategoriKonten;
use App\Traits\UploadGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class KaryaWargaController extends Controller
{
    use UploadGambar;

    public function index(Request $request)
    {
        $kategoriList = KategoriKonten::labels('karya-warga');
        $kategoriAktif = trim((string) $request->query('kategori', ''));

        $query = KaryaWarga::query()->latest('created_at')->orderByDesc('id');

        if ($kategoriAktif !== '' && in_array($kategoriAktif, $kategoriList, true)) {
            $query->where('kategori', $kategoriAktif);
        } else {
            $kategoriAktif = '';
        }

        return view('admin.karya-warga.index', [
            'karya' => $query->paginate(15)->withQueryString(),
            'kategoriList' => $kategoriList,
            'kategoriAktif' => $kategoriAktif,
        ]);
    }

    public function create()
    {
        return view('admin.karya-warga.create', [
            'karya' => new KaryaWarga([
                'kategori' => KategoriKonten::labels('karya-warga')[0],
                'is_published' => true,
            ]),
            'kategoriList' => KategoriKonten::labels('karya-warga'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $uploadedPath = null;

        try {
            DB::transaction(function () use ($request, $validated, &$uploadedPath) {
                if ($request->hasFile('gambar')) {
                    $uploadedPath = $this->upload($request->file('gambar'), 'karya-warga');
                }

                KaryaWarga::create([
                    'slug' => $this->buatSlugUnik($validated['judul']),
                    'user_id' => Auth::id(),
                    'judul' => trim($validated['judul']),
                    'pembuat' => isset($validated['pembuat']) ? trim($validated['pembuat']) : null,
                    'kategori' => $validated['kategori'],
                    'deskripsi' => trim($validated['deskripsi']),
                    'tahun' => isset($validated['tahun']) ? trim($validated['tahun']) : null,
                    'gambar' => $uploadedPath,
                    'is_published' => $request->boolean('is_published'),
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
            ->route('admin.karya.index')
            ->with('admin_status', KategoriKonten::pesanSukses('karya-warga', 'ditambahkan'));
    }

    public function edit(KaryaWarga $karya)
    {
        return view('admin.karya-warga.edit', [
            'karya' => $karya,
            'kategoriList' => KategoriKonten::labels('karya-warga'),
        ]);
    }

    public function update(Request $request, KaryaWarga $karya)
    {
        $validated = $this->validasi($request);
        $oldPath = $karya->getRawOriginal('gambar');
        $newPath = null;

        try {
            DB::transaction(function () use ($request, $karya, $validated, $oldPath, &$newPath) {
                if ($request->hasFile('gambar')) {
                    $newPath = $this->upload($request->file('gambar'), 'karya-warga');
                }

                $karya->update([
                    'judul' => trim($validated['judul']),
                    'pembuat' => isset($validated['pembuat']) ? trim($validated['pembuat']) : null,
                    'kategori' => $validated['kategori'],
                    'deskripsi' => trim($validated['deskripsi']),
                    'tahun' => isset($validated['tahun']) ? trim($validated['tahun']) : null,
                    'gambar' => $newPath ?? $oldPath,
                    'is_published' => $request->boolean('is_published'),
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
            ->route('admin.karya.index')
            ->with('admin_status', KategoriKonten::pesanSukses('karya-warga', 'diperbarui'));
    }

    public function destroy(KaryaWarga $karya)
    {
        $oldPath = $karya->getRawOriginal('gambar');
        $karya->delete();
        $this->hapus($oldPath);

        return redirect()
            ->route('admin.karya.index')
            ->with('admin_status', KategoriKonten::pesanSukses('karya-warga', 'dihapus'));
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'pembuat' => ['nullable', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'in:' . implode(',', KategoriKonten::labels('karya-warga'))],
            'deskripsi' => ['required', 'string'],
            'tahun' => ['nullable', 'string', 'max:10'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'judul.required' => 'Judul karya wajib diisi.',
            'judul.max' => 'Judul karya maksimal 180 karakter.',
            'kategori.required' => 'Kategori karya wajib dipilih.',
            'kategori.in' => 'Kategori karya tidak valid.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function buatSlugUnik(string $judul): string
    {
        $base = Str::slug($judul) ?: 'karya-warga';
        $slug = $base;
        $counter = 2;

        while (KaryaWarga::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
