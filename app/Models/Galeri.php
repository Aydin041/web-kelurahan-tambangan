<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    use HasFactory;

    protected $table = 'galeri';

    protected $fillable = [
        'judul',
        'kategori',
        'proker_id',
        'foto',
        'tanggal_kegiatan',
        'status',
        'is_dummy',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'is_dummy' => 'boolean',
        ];
    }

    public function proker(): BelongsTo
    {
        return $this->belongsTo(Proker::class, 'proker_id');
    }

    public function scopeTayang(Builder $query): Builder
    {
        return $query->where('status', 'tayang');
    }

    public function fotoUrl(): ?string
    {
        if (blank($this->foto)) {
            return null;
        }

        if (str_starts_with($this->foto, 'img/')) {
            return asset($this->foto);
        }

        return asset('uploads/'.$this->foto);
    }
}
