<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class LogAktivitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktivitas';

    public const AKSI = [
        'tambah' => 'Tambah',
        'ubah' => 'Ubah',
        'hapus' => 'Hapus',
        'masuk' => 'Masuk',
    ];

    protected $fillable = [
        'user_id',
        'aksi',
        'objek',
        'objek_id',
        'ringkasan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function catat(
        string $aksi,
        string $objek,
        ?int $objekId,
        string $ringkasan,
        ?int $userId = null
    ): void {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }

        static::create([
            'user_id' => $userId ?? Auth::id(),
            'aksi' => $aksi,
            'objek' => $objek,
            'objek_id' => $objekId,
            'ringkasan' => $ringkasan,
        ]);
    }
}
