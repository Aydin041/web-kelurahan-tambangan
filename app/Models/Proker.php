<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proker extends Model
{
    use HasFactory;

    protected $table = 'proker';

    public const KATEGORI = [
        'kesehatan' => 'Kesehatan',
        'pendidikan' => 'Pendidikan',
        'lingkungan' => 'Lingkungan',
        'komunitas' => 'Komunitas',
        'perumahan' => 'Perumahan',
        'ekonomi' => 'Ekonomi',
    ];

    protected $fillable = [
        'slug',
        'judul',
        'kategori',
        'ringkasan',
        'tujuan',
        'isi',
        'foto_sampul',
        'tanggal_mulai',
        'tanggal_selesai',
        'urutan',
        'status',
        'is_dummy',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'urutan' => 'integer',
            'is_dummy' => 'boolean',
        ];
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class, 'proker_id');
    }

    public function scopeTayang(Builder $query): Builder
    {
        return $query->where('status', 'tayang');
    }

    public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function fotoUrl(): ?string
    {
        if (blank($this->foto_sampul)) {
            return null;
        }

        if (str_starts_with($this->foto_sampul, 'img/')) {
            return asset($this->foto_sampul);
        }

        return asset('uploads/'.$this->foto_sampul);
    }
}
