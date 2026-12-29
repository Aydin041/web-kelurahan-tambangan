<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Umkm extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'owner_name',
        'description',
        'address',
        'rt',
        'rw',
        'whatsapp',
        'opening_hours',
        'latitude',
        'longitude',
        'menu_url',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(UmkmPhoto::class)->orderByDesc('is_cover')->orderBy('sort_order');
    }

    public function coverPhoto(): HasOne
    {
        return $this->hasOne(UmkmPhoto::class)->where('is_cover', true);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public static function normalizeWhatsapp(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->whatsapp) {
            return null;
        }

        return 'https://wa.me/'.$this->whatsapp;
    }

    public function getRtRwAttribute(): ?string
    {
        if (! $this->rt && ! $this->rw) {
            return null;
        }

        $rt = $this->rt ? 'RT '.str_pad($this->rt, 2, '0', STR_PAD_LEFT) : null;
        $rw = $this->rw ? 'RW '.str_pad($this->rw, 2, '0', STR_PAD_LEFT) : null;

        return trim(implode(' / ', array_filter([$rt, $rw])));
    }
}
