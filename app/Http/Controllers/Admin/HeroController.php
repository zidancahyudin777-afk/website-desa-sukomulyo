<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Support\KategoriKonten;
use App\Traits\UploadGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class HeroController extends Controller
{
    use UploadGambar;

    public function index()
    {
        $slides = HeroSlide::query()
            ->orderBy('urutan')
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.hero.index', [
            'slides' => $slides,
        ]);
    }

    public function create()
    {
        return view('admin.hero.create', [
            'hero' => new HeroSlide([
                'urutan' => 0,
                'is_published' => true,
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request, true);
        $uploadedPath = null;

        try {
            DB::transaction(function () use ($request, $validated, &$uploadedPath) {
                $uploadedPath = $this->upload($request->file('gambar'), 'hero');

                HeroSlide::create([
                    'user_id' => Auth::id(),
                    'judul' => $this->bersihkanTeks($validated['judul'] ?? null),
                    'subjudul' => $this->bersihkanTeks($validated['subjudul'] ?? null),
                    'teks_alt' => $this->bersihkanTeks($validated['teks_alt'] ?? null),
                    'gambar' => $uploadedPath,
                    'urutan' => (int) ($validated['urutan'] ?? 0),
                    'is_published' => $request->boolean('is_published'),
                ]);
            });
        } catch (Throwable $e) {
            if ($uploadedPath) {
                $this->hapus($uploadedPath);
            }
            throw $e;
        }

        return redirect()
            ->route('admin.hero.index')
            ->with('admin_status', KategoriKonten::pesanSukses('hero', 'ditambahkan'));
    }

    public function edit(HeroSlide $hero)
    {
        return view('admin.hero.edit', [
            'hero' => $hero,
        ]);
    }

    public function update(Request $request, HeroSlide $hero)
    {
        $validated = $this->validasi($request, false);
        $oldPath = $hero->getRawOriginal('gambar');
        $newPath = null;

        try {
            DB::transaction(function () use ($request, $hero, $validated, $oldPath, &$newPath) {
                if ($request->hasFile('gambar')) {
                    $newPath = $this->upload($request->file('gambar'), 'hero');
                }

                $hero->update([
                    'judul' => $this->bersihkanTeks($validated['judul'] ?? null),
                    'subjudul' => $this->bersihkanTeks($validated['subjudul'] ?? null),
                    'teks_alt' => $this->bersihkanTeks($validated['teks_alt'] ?? null),
                    'gambar' => $newPath ?? $oldPath,
                    'urutan' => (int) ($validated['urutan'] ?? 0),
                    'is_published' => $request->boolean('is_published'),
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
            ->route('admin.hero.index')
            ->with('admin_status', KategoriKonten::pesanSukses('hero', 'diperbarui'));
    }

    public function destroy(HeroSlide $hero)
    {
        $oldPath = $hero->getRawOriginal('gambar');
        $hero->delete();
        $this->hapus($oldPath);

        return redirect()
            ->route('admin.hero.index')
            ->with('admin_status', KategoriKonten::pesanSukses('hero', 'dihapus'));
    }

    private function validasi(Request $request, bool $isCreate): array
    {
        $gambarRule = $isCreate
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

        return $request->validate([
            'gambar' => $gambarRule,
            'judul' => ['nullable', 'string', 'max:120'],
            'subjudul' => ['nullable', 'string', 'max:200'],
            'teks_alt' => ['nullable', 'string', 'max:160'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'gambar.required' => 'Foto hero wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 4 MB.',
            'judul.max' => 'Judul hero maksimal 120 karakter.',
            'subjudul.max' => 'Subjudul hero maksimal 200 karakter.',
            'teks_alt.max' => 'Teks alternatif maksimal 160 karakter.',
            'urutan.integer' => 'Urutan tampil harus berupa angka.',
            'urutan.min' => 'Urutan tampil minimal 0.',
        ]);
    }

    private function bersihkanTeks(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }
}
