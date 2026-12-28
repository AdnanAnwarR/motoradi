<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'label',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = self::where('key', $key)->first();

        return $setting !== null ? $setting->value : $default;
    }

    public static function setValue(string $key, mixed $value, ?string $label = null): self
    {
        return self::updateOrCreate(
            ['key' => $key],
            array_filter([
                'value' => $value,
                'label' => $label,
            ], fn ($v) => $v !== null || $key === $key)
        );
    }

    public static function minStockThreshold(): int
    {
        return max(0, (int) self::getValue('min_stock_threshold', 3));
    }
}
