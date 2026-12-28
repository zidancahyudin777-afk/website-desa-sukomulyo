<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use App\Support\KategoriKonten;
use App\Traits\UploadGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class WisataController extends Controller
{
    use UploadGambar;

    public function index(Request $request)
    {
        $kategoriList = KategoriKonten::labels('wisata');
        $kategoriAktif = trim((string) $request->query('kategori', ''));

        $query = Wisata::query()->latest('created_at')->orderByDesc('id');

        if ($kategoriAktif !== '' && in_array($kategoriAktif, $kategoriList, true)) {
            $query->where('kategori', $kategoriAktif);
        } else {
            $kategoriAktif = '';
        }

        return view('admin.wisata.index', [
            'wisata' => $query->paginate(15)->withQueryString(),
            'kategoriList' => $kategoriList,
            'kategoriAktif' => $kategoriAktif,
        ]);
    }

    public function create()
    {
        return view('admin.wisata.create', [
            'wisata' => new Wisata([
                'kategori' => KategoriKonten::labels('wisata')[0],
                'is_published' => true,
            ]),
            'kategoriList' => KategoriKonten::labels('wisata'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $uploadedPath = null;

        try {
            DB::transaction(function () use ($request, $validated, &$uploadedPath) {
                if ($request->hasFile('gambar')) {
                    $uploadedPath = $this->upload($request->file('gambar'), 'wisata');
                }

                Wisata::create([
                    'slug' => $this->buatSlugUnik($validated['nama']),
                    'user_id' => Auth::id(),
                    'nama' => trim($validated['nama']),
                    'kategori' => $validated['kategori'],
                    'alamat' => isset($validated['alamat']) ? trim($validated['alamat']) : null,
                    'deskripsi' => trim($validated['deskripsi']),
                    'jam_operasional' => isset($validated['jam_operasional']) ? trim($validated['jam_operasional']) : null,
                    'harga_tiket' => isset($validated['harga_tiket']) ? trim($validated['harga_tiket']) : null,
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
            ->route('admin.wisata.index')
            ->with('admin_status', KategoriKonten::pesanSukses('wisata', 'ditambahkan'));
    }

    public function edit(Wisata $wisata)
    {
        return view('admin.wisata.edit', [
            'wisata' => $wisata,
            'kategoriList' => KategoriKonten::labels('wisata'),
        ]);
    }

    public function update(Request $request, Wisata $wisata)
    {
        $validated = $this->validasi($request);
        $oldPath = $wisata->getRawOriginal('gambar');
        $newPath = null;

        try {
            DB::transaction(function () use ($request, $wisata, $validated, $oldPath, &$newPath) {
                if ($request->hasFile('gambar')) {
                    $newPath = $this->upload($request->file('gambar'), 'wisata');
                }

                $wisata->update([
                    'nama' => trim($validated['nama']),
                    'kategori' => $validated['kategori'],
                    'alamat' => isset($validated['alamat']) ? trim($validated['alamat']) : null,
                    'deskripsi' => trim($validated['deskripsi']),
                    'jam_operasional' => isset($validated['jam_operasional']) ? trim($validated['jam_operasional']) : null,
                    'harga_tiket' => isset($validated['harga_tiket']) ? trim($validated['harga_tiket']) : null,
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
            ->route('admin.wisata.index')
            ->with('admin_status', KategoriKonten::pesanSukses('wisata', 'diperbarui'));
    }

    public function destroy(Wisata $wisata)
    {
        $oldPath = $wisata->getRawOriginal('gambar');
        $wisata->delete();
        $this->hapus($oldPath);

        return redirect()
            ->route('admin.wisata.index')
            ->with('admin_status', KategoriKonten::pesanSukses('wisata', 'dihapus'));
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'in:' . implode(',', KategoriKonten::labels('wisata'))],
            'alamat' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'jam_operasional' => ['nullable', 'string', 'max:120'],
            'harga_tiket' => ['nullable', 'string', 'max:120'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama destinasi wisata wajib diisi.',
            'nama.max' => 'Nama destinasi wisata maksimal 180 karakter.',
            'kategori.required' => 'Kategori wisata wajib dipilih.',
            'kategori.in' => 'Kategori wisata tidak valid.',
            'deskripsi.required' => 'Deskripsi destinasi wisata wajib diisi.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function buatSlugUnik(string $nama): string
    {
        $base = Str::slug($nama) ?: 'wisata';
        $slug = $base;
        $counter = 2;

        while (Wisata::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
