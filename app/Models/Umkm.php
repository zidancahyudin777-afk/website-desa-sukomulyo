<?php

namespace App\Models;

use App\Support\KontenPublik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Umkm extends Model
{
    protected $table = 'umkm';

    protected $fillable = [
        'slug',
        'user_id',
        'nama_usaha',
        'pemilik',
        'deskripsi',
        'gambar',
        'kategori',
        'kontak',
        'alamat',
        'is_demo',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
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

        return file_exists(public_path('images/umkm/' . $raw))
            || Storage::disk('public')->exists($raw);
    }

    public function getGambarAttribute(?string $value): string
    {
        if (! $value) {
            return KontenPublik::placeholder(
                'KATALOG UMKM',
                Str::limit($this->nama_usaha, 42),
                'Produk Usaha Mikro Desa Suko Mulyo'
            );
        }

        if (Str::startsWith($value, 'images/')) {
            return asset($value);
        }

        if (file_exists(public_path('images/umkm/' . $value))) {
            return asset('images/umkm/' . $value);
        }

        return asset('storage/' . ltrim($value, '/'));
    }

    public function getJudulAttribute(): string
    {
        return $this->nama_usaha;
    }

    public function getPelakuAttribute(): ?string
    {
        return $this->pemilik;
    }

    public function getKategoriSlugAttribute(): string
    {
        return match ($this->kategori) {
            'Kuliner & Olahan Pangan' => 'kuliner',
            'Hasil Pertanian & Perkebunan' => 'pertanian',
            'Kerajinan & Jasa' => 'kerajinan',
            default => Str::slug($this->kategori ?? 'umum'),
        };
    }
}
