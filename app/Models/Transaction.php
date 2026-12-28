<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'motor_id',
        'sales_id',
        'processed_by',
        'buyer_name',
        'buyer_ktp',
        'buyer_kk',
        'buyer_phone',
        'buyer_address',
        'payment_method',
        'total_price',
        'dp_amount',
        'remaining_amount',
        'purchase_price_snapshot',
        'repair_cost_snapshot',
        'gross_profit',
        'transaction_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'integer',
            'dp_amount' => 'integer',
            'remaining_amount' => 'integer',
            'purchase_price_snapshot' => 'integer',
            'repair_cost_snapshot' => 'integer',
            'gross_profit' => 'integer',
            'transaction_date' => 'date',
        ];
    }

    public function motor(): BelongsTo
    {
        return $this->belongsTo(Motor::class);
    }

    public function sales(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_id');
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return $this->payment_method === 'kredit' ? 'Kredit' : 'Tunai';
    }
}
