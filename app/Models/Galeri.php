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

    public const KATEGORI = [
        'kesehatan' => 'Kesehatan',
        'pendidikan' => 'Pendidikan',
        'lingkungan' => 'Lingkungan',
        'komunitas' => 'Komunitas',
        'perumahan' => 'Perumahan',
        'ekonomi' => 'Ekonomi',
        'umum' => 'Umum',
    ];

    public const STATUS = [
        'tayang' => 'Tayang',
        'sembunyi' => 'Sembunyi',
    ];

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
        public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->judul)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'G';
    }
}

    public function proker(): BelongsTo
    {
        return $this->belongsTo(Proker::class, 'proker_id');
        public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->judul)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'G';
    }
}

    public function scopeTayang(Builder $query): Builder
    {
        return $query->where('status', 'tayang');
        public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->judul)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'G';
    }
}

    public function fotoUrl(): ?string
    {
        if (blank($this->foto)) {
            return null;
            public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->judul)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'G';
    }
}

        if (str_starts_with($this->foto, 'img/')) {
            return asset($this->foto);
            public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->judul)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'G';
    }
}

        return asset('uploads/'.$this->foto);
        public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->judul)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'G';
    }
}
    public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->judul)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'G';
    }
}
