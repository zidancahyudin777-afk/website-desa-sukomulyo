<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Support\KategoriKonten;
use App\Traits\UploadGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class GaleriController extends Controller
{
    use UploadGambar;

    public function index(Request $request)
    {
        $kategoriList = KategoriKonten::labels('galeri');
        $kategoriAktif = trim((string) $request->query('kategori', ''));

        $query = Galeri::query()->latest('created_at')->orderByDesc('id');

        if ($kategoriAktif !== '' && in_array($kategoriAktif, $kategoriList, true)) {
            $query->where('kategori', $kategoriAktif);
        } else {
            $kategoriAktif = '';
        }

        return view('admin.galeri.index', [
            'galeri' => $query->paginate(15)->withQueryString(),
            'kategoriList' => $kategoriList,
            'kategoriAktif' => $kategoriAktif,
        ]);
    }

    public function create()
    {
        return view('admin.galeri.create', [
            'galeri' => new Galeri([
                'kategori' => KategoriKonten::labels('galeri')[0],
                'urutan' => 0,
                'is_published' => true,
            ]),
            'kategoriList' => KategoriKonten::labels('galeri'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $uploadedPath = null;

        try {
            DB::transaction(function () use ($request, $validated, &$uploadedPath) {
                if ($request->hasFile('gambar')) {
                    $uploadedPath = $this->upload($request->file('gambar'), 'galeri');
                }

                Galeri::create([
                    'user_id' => Auth::id(),
                    'judul' => trim($validated['judul']),
                    'kategori' => $validated['kategori'],
                    'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
                    'gambar' => $uploadedPath ?? '',
                    'urutan' => (int) ($validated['urutan'] ?? 0),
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
            ->route('admin.galeri.index')
            ->with('admin_status', KategoriKonten::pesanSukses('galeri', 'ditambahkan'));
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', [
            'galeri' => $galeri,
            'kategoriList' => KategoriKonten::labels('galeri'),
        ]);
    }

    public function update(Request $request, Galeri $galeri)
    {
        $validated = $this->validasi($request);
        $oldPath = $galeri->getRawOriginal('gambar');
        $newPath = null;

        try {
            DB::transaction(function () use ($request, $galeri, $validated, $oldPath, &$newPath) {
                if ($request->hasFile('gambar')) {
                    $newPath = $this->upload($request->file('gambar'), 'galeri');
                }

                $galeri->update([
                    'judul' => trim($validated['judul']),
                    'kategori' => $validated['kategori'],
                    'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
                    'gambar' => $newPath ?? ($oldPath ?? ''),
                    'urutan' => (int) ($validated['urutan'] ?? 0),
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
            ->route('admin.galeri.index')
            ->with('admin_status', KategoriKonten::pesanSukses('galeri', 'diperbarui'));
    }

    public function destroy(Galeri $galeri)
    {
        $oldPath = $galeri->getRawOriginal('gambar');
        $galeri->delete();
        $this->hapus($oldPath);

        return redirect()
            ->route('admin.galeri.index')
            ->with('admin_status', KategoriKonten::pesanSukses('galeri', 'dihapus'));
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'in:' . implode(',', KategoriKonten::labels('galeri'))],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'judul.required' => 'Judul dokumentasi wajib diisi.',
            'judul.max' => 'Judul dokumentasi maksimal 180 karakter.',
            'kategori.required' => 'Kategori galeri wajib dipilih.',
            'kategori.in' => 'Kategori galeri tidak valid.',
            'deskripsi.max' => 'Keterangan maksimal 500 karakter.',
            'urutan.integer' => 'Urutan harus berupa angka.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
