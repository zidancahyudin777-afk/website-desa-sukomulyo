<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Support\KategoriKonten;
use App\Traits\UploadGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class UmkmController extends Controller
{
    use UploadGambar;

    public function index(Request $request)
    {
        $kategoriList = KategoriKonten::labels('umkm');
        $kategoriAktif = trim((string) $request->query('kategori', ''));

        $query = Umkm::query()->latest('created_at')->orderByDesc('id');

        if ($kategoriAktif !== '' && in_array($kategoriAktif, $kategoriList, true)) {
            $query->where('kategori', $kategoriAktif);
        } else {
            $kategoriAktif = '';
        }

        return view('admin.umkm.index', [
            'umkm' => $query->paginate(15)->withQueryString(),
            'kategoriList' => $kategoriList,
            'kategoriAktif' => $kategoriAktif,
        ]);
    }

    public function create()
    {
        return view('admin.umkm.create', [
            'umkm' => new Umkm([
                'kategori' => KategoriKonten::labels('umkm')[0],
                'is_published' => true,
            ]),
            'kategoriList' => KategoriKonten::labels('umkm'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $uploadedPath = null;

        try {
            DB::transaction(function () use ($request, $validated, &$uploadedPath) {
                if ($request->hasFile('gambar')) {
                    $uploadedPath = $this->upload($request->file('gambar'), 'umkm');
                }

                Umkm::create([
                    'slug' => $this->buatSlugUnik($validated['nama_usaha']),
                    'user_id' => Auth::id(),
                    'nama_usaha' => trim($validated['nama_usaha']),
                    'pemilik' => isset($validated['pemilik']) ? trim($validated['pemilik']) : null,
                    'kategori' => $validated['kategori'],
                    'deskripsi' => trim($validated['deskripsi']),
                    'kontak' => isset($validated['kontak']) ? trim($validated['kontak']) : null,
                    'alamat' => isset($validated['alamat']) ? trim($validated['alamat']) : null,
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
            ->route('admin.umkm.index')
            ->with('admin_status', KategoriKonten::pesanSukses('umkm', 'ditambahkan'));
    }

    public function edit(Umkm $umkm)
    {
        return view('admin.umkm.edit', [
            'umkm' => $umkm,
            'kategoriList' => KategoriKonten::labels('umkm'),
        ]);
    }

    public function update(Request $request, Umkm $umkm)
    {
        $validated = $this->validasi($request);
        $oldPath = $umkm->getRawOriginal('gambar');
        $newPath = null;

        try {
            DB::transaction(function () use ($request, $umkm, $validated, $oldPath, &$newPath) {
                if ($request->hasFile('gambar')) {
                    $newPath = $this->upload($request->file('gambar'), 'umkm');
                }

                $umkm->update([
                    'nama_usaha' => trim($validated['nama_usaha']),
                    'pemilik' => isset($validated['pemilik']) ? trim($validated['pemilik']) : null,
                    'kategori' => $validated['kategori'],
                    'deskripsi' => trim($validated['deskripsi']),
                    'kontak' => isset($validated['kontak']) ? trim($validated['kontak']) : null,
                    'alamat' => isset($validated['alamat']) ? trim($validated['alamat']) : null,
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
            ->route('admin.umkm.index')
            ->with('admin_status', KategoriKonten::pesanSukses('umkm', 'diperbarui'));
    }

    public function destroy(Umkm $umkm)
    {
        $oldPath = $umkm->getRawOriginal('gambar');
        $umkm->delete();
        $this->hapus($oldPath);

        return redirect()
            ->route('admin.umkm.index')
            ->with('admin_status', KategoriKonten::pesanSukses('umkm', 'dihapus'));
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_usaha' => ['required', 'string', 'max:180'],
            'pemilik' => ['nullable', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'in:' . implode(',', KategoriKonten::labels('umkm'))],
            'deskripsi' => ['required', 'string'],
            'kontak' => ['nullable', 'string', 'max:120'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'nama_usaha.required' => 'Nama usaha / produk UMKM wajib diisi.',
            'nama_usaha.max' => 'Nama usaha maksimal 180 karakter.',
            'kategori.required' => 'Kategori UMKM wajib dipilih.',
            'kategori.in' => 'Kategori UMKM tidak valid.',
            'deskripsi.required' => 'Deskripsi usaha wajib diisi.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function buatSlugUnik(string $namaUsaha): string
    {
        $base = Str::slug($namaUsaha) ?: 'umkm';
        $slug = $base;
        $counter = 2;

        while (Umkm::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
