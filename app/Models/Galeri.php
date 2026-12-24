<?php

namespace App\Models;

use App\Support\KontenPublik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Galeri extends Model
{
    protected $table = 'galeri';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'gambar',
        'kategori',
        'urutan',
        'is_demo',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
            'is_published' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->orderBy('urutan');
    }

    public function getIsRealPhotoAttribute(): bool
    {
        $raw = $this->getRawOriginal('gambar');
        if (! is_string($raw) || $raw === '') {
            return false;
        }

        if (Str::startsWith($raw, 'images/')) {
            return file_exists(public_path($raw));
        }

        return file_exists(public_path('images/berita/' . $raw))
            || Storage::disk('public')->exists($raw);
    }

    public function getGambarAttribute(?string $value): string
    {
        if (! $value) {
            return KontenPublik::placeholder(
                'GALERI ' . strtoupper($this->kategori ?? 'DESA'),
                Str::limit($this->judul, 42),
                'Dokumentasi Pemerintah Desa Suko Mulyo • Kec. Sepaku'
            );
        }

        if (Str::startsWith($value, 'images/')) {
            return asset($value);
        }

        if (file_exists(public_path('images/berita/' . $value))) {
            return asset('images/berita/' . $value);
        }

        return asset('storage/' . ltrim($value, '/'));
    }

    public function getKategoriSlugAttribute(): string
    {
        return Str::slug($this->kategori ?? 'umum');
    }

    public function getKategoriLabelAttribute(): string
    {
        return $this->kategori ?? 'Umum';
    }

    public function getKeteranganAttribute(): ?string
    {
        return $this->deskripsi;
    }
}
