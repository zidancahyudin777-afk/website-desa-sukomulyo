<?php

namespace App\Models;

use App\Support\KontenPublik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Wisata extends Model
{
    protected $table = 'wisata';

    protected $fillable = [
        'slug',
        'user_id',
        'nama',
        'deskripsi',
        'gambar',
        'alamat',
        'kategori',
        'jam_operasional',
        'harga_tiket',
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

        return file_exists(public_path('images/wisata/' . $raw))
            || Storage::disk('public')->exists($raw);
    }

    public function getGambarAttribute(?string $value): string
    {
        if (! $value) {
            return KontenPublik::placeholder(
                strtoupper($this->kategori ?? 'DESTINASI WISATA'),
                Str::limit($this->nama, 42),
                'Desa Suko Mulyo • Kecamatan Sepaku'
            );
        }

        if (Str::startsWith($value, 'images/')) {
            return asset($value);
        }

        if (file_exists(public_path('images/wisata/' . $value))) {
            return asset('images/wisata/' . $value);
        }

        return asset('storage/' . ltrim($value, '/'));
    }

    public function getJudulAttribute(): string
    {
        return $this->nama;
    }

    public function getLokasiAttribute(): ?string
    {
        return $this->alamat;
    }

    public function getKategoriSlugAttribute(): string
    {
        return match ($this->kategori) {
            'Wisata Alam' => 'alam',
            'Wisata Edukasi' => 'edukasi',
            'Wisata Budaya' => 'budaya',
            default => Str::slug($this->kategori ?? 'umum'),
        };
    }
}
