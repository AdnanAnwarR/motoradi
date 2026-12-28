<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'metadata',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'login' => 'Masuk sistem',
            'logout' => 'Keluar sistem',
            'tambah_unit' => 'Tambah unit',
            'ubah_unit' => 'Ubah unit',
            'hapus_unit' => 'Hapus unit',
            'booking_unit' => 'Booking unit',
            'batal_booking' => 'Batalkan booking',
            'transaksi_baru' => 'Transaksi penjualan',
            'ubah_pengaturan' => 'Ubah pengaturan',
            'tambah_pengguna' => 'Tambah pengguna',
            'ubah_pengguna' => 'Ubah pengguna',
            'hapus_pengguna' => 'Hapus pengguna',
            default => str_replace('_', ' ', ucfirst($this->action)),
        };
    }

    public static function record(
        string $action,
        string $description,
        ?Model $subject = null,
        array $metadata = [],
        ?int $userId = null
    ): self {
        return self::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'metadata' => $metadata ?: null,
            'ip_address' => request()?->ip(),
        ]);
    }
}
