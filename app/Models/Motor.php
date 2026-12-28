<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Motor extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'year',
        'color',
        'plate_number',
        'chassis_number',
        'engine_number',
        'mileage',
        'has_stnk',
        'has_bpkb',
        'has_faktur',
        'has_spare_key',
        'tax_expiry_date',
        'condition_notes',
        'purchase_price',
        'repair_cost',
        'sale_price',
        'photo_path',
        'status',
        'booked_by',
        'booked_at',
        'booking_notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'mileage' => 'integer',
            'has_stnk' => 'boolean',
            'has_bpkb' => 'boolean',
            'has_faktur' => 'boolean',
            'has_spare_key' => 'boolean',
            'tax_expiry_date' => 'date',
            'purchase_price' => 'integer',
            'repair_cost' => 'integer',
            'sale_price' => 'integer',
            'booked_at' => 'datetime',
        ];
    }

    public function bookedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booked_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'subject_id')
            ->where('subject_type', self::class)
            ->latest();
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->brand} {$this->model}");
    }

    public function getTotalModalAttribute(): int
    {
        return $this->purchase_price + $this->repair_cost;
    }

    public function getEstimatedProfitAttribute(): int
    {
        return $this->sale_price - $this->total_modal;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'ready' => 'Ready',
            'booked' => 'Booked',
            'terjual' => 'Terjual',
            default => ucfirst($this->status),
        };
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        if (str_starts_with($this->photo_path, 'http://') || str_starts_with($this->photo_path, 'https://')) {
            return $this->photo_path;
        }

        return Storage::disk('public')->url($this->photo_path);
    }
}
