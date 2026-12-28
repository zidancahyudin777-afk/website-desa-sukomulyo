<?php

namespace App\Models;

use App\Support\KontenPublik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Berita extends Model
{
    protected $table = 'berita';

    protected $fillable = [
        'slug',
        'user_id',
        'penulis',
        'sumber',
        'judul',
        'kategori',
        'excerpt',
        'konten',
        'catatan_resmi',
        'gambar',
        'published_at',
        'is_demo',
        'is_published',
        'is_utama',
    ];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
            'is_published' => 'boolean',
            'is_utama' => 'boolean',
            'published_at' => 'datetime',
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
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->latest('created_at')
            ->orderByDesc('id');
    }

    public function getGambarAttribute(?string $value): string
    {
        if (! $value) {
            return KontenPublik::placeholder(
                strtoupper($this->kategori ?? 'BERITA DESA'),
                Str::limit($this->judul, 42),
                'Desa Sukomulyo • Kecamatan Sepaku'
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

    public function getRingkasanAttribute(): ?string
    {
        return $this->excerpt;
    }

    public function getIsiAttribute(): array
    {
        return array_values(array_filter(
            preg_split("/\r\n\r\n|\n\n/", (string) $this->konten) ?: []
        ));
    }

    public function getKategoriSlugAttribute(): string
    {
        return Str::slug($this->kategori ?? 'umum');
    }

    public function getTanggalAttribute(): string
    {
        if ($this->is_demo) {
            return 'Contoh Publikasi (DEMO)';
        }

        return $this->published_at?->locale('id')->translatedFormat('d F Y') ?? '-';
    }

    public function getPenulisAttribute(?string $value): string
    {
        if ($value) {
            return $value;
        }

        return $this->user?->name ?? 'Pemerintah Desa Sukomulyo';
    }

    public function getSumberAttribute(?string $value): string
    {
        if ($value) {
            return $value;
        }

        return $this->is_demo
            ? 'Dokumentasi Pratinjau Portal Pemerintah Desa Sukomulyo'
            : 'Portal Resmi Pemerintah Desa Sukomulyo';
    }

    public function getCatatanResmiAttribute(?string $value): ?string
    {
        if ($value) {
            return $value;
        }

        return $this->is_demo
            ? 'Konten ini berstatus DEMO (Contoh Pratinjau Struktur Halaman). Berita resmi kegiatan Pemerintah Desa Sukomulyo akan ditampilkan sesuai rilis dokumentasi kantor desa.'
            : null;
    }

    public function getUrlAttribute(): string
    {
        return route('berita.show', ['slug' => $this->slug]);
    }
}
