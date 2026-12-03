<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;
    use MencatatAktivitas;

    protected $table = 'aspirasi';

    public const KATEGORI = [
        'Infrastruktur',
        'Kebersihan dan lingkungan',
        'Keamanan',
        'Layanan publik',
        'Usaha dan UMKM',
        'Lainnya',
    ];

    public const STATUS = [
        'baru' => 'Baru',
        'dibaca' => 'Dibaca',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'nama',
        'rw',
        'kategori',
        'pesan',
        'status',
        'ip_hash',
    ];

    public static function buatIpHash(string $ip): string
    {
        return hash_hmac('sha256', $ip, (string) config('app.key'));
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }
}
