<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait UploadGambar
{
    /**
     * Simpan file gambar ke disk 'public' pada folder tujuan dengan nama unik.
     * Mengembalikan path relatif terhadap disk 'public' (mis. "berita/judul-20261224120000.jpg").
     */
    protected function upload(UploadedFile $file, string $folder): string
    {
        $folder = trim($folder, '/');
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slug = Str::slug($baseName) ?: 'gambar';
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = $slug . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(4)) . '.' . $ext;

        return $file->storeAs($folder, $filename, 'public');
    }

    /**
     * Hapus file gambar dari disk 'public' jika ada dan bukan aset statis di public/images/.
     */
    protected function hapus(?string $path): void
    {
        if (! $path || Str::startsWith($path, 'images/')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
