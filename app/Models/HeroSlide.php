<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class HeroSlide extends Model
{
    protected $table = 'hero_slides';

    protected $fillable = [
        'user_id',
        'judul',
        'subjudul',
        'gambar',
        'teks_alt',
        'urutan',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('urutan')->latest('created_at')->orderByDesc('id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function gambar(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): ?string {
                $path = trim((string) $value);
                if ($path === '') {
                    return null;
                }

                if (Str::startsWith($path, ['http://', 'https://', '/'])) {
                    return $path;
                }

                if (Str::startsWith($path, 'images/')) {
                    return asset($path);
                }

                return asset('storage/' . ltrim($path, '/'));
            }
        );
    }
}
