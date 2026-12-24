<?php

namespace App\Models;

use App\Support\KontenPublik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KaryaWarga extends Model
{
    protected $table = 'karya_warga';

    protected $fillable = [
        'slug',
        'user_id',
        'judul',
        'pembuat',
        'deskripsi',
        'gambar',
        'kategori',
        'tahun',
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

        return file_exists(public_path('images/karya-warga/' . $raw))
            || Storage::disk('public')->exists($raw);
    }

    public function getGambarAttribute(?string $value): string
    {
        if (! $value) {
            return KontenPublik::placeholder(
                'KARYA WARGA',
                Str::limit($this->judul, 42),
                'Kreativitas Masyarakat Desa Suko Mulyo'
            );
        }

        if (Str::startsWith($value, 'images/')) {
            return asset($value);
        }

        if (file_exists(public_path('images/karya-warga/' . $value))) {
            return asset('images/karya-warga/' . $value);
        }

        return asset('storage/' . ltrim($value, '/'));
    }

    public function getKreatorAttribute(): ?string
    {
        return $this->pembuat;
    }

    public function getKategoriSlugAttribute(): string
    {
        return match ($this->kategori) {
            'Seni & Budaya' => 'seni-budaya',
            'Inovasi & Teknologi Tepat Guna' => 'inovasi',
            'Kriya & Kerajinan' => 'kerajinan',
            default => Str::slug($this->kategori ?? 'umum'),
        };
    }
}
