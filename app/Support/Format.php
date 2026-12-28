<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class Format
{
    private const BULAN_PENDEK = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    public static function rupiah(int|float|string|null $amount): string
    {
        $value = (int) round((float) ($amount ?? 0));
        $prefix = $value < 0 ? '-Rp' : 'Rp';

        return $prefix.number_format(abs($value), 0, ',', '.');
    }

    public static function tanggal(CarbonInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }

        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        $bulan = self::BULAN_PENDEK[(int) $carbon->format('n')] ?? $carbon->format('M');

        return $carbon->format('j').' '.$bulan.' '.$carbon->format('Y');
    }

    public static function tanggalWaktu(CarbonInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }

        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);

        return self::tanggal($carbon).', '.$carbon->format('H:i');
    }

    public static function bulanSingkat(int $month): string
    {
        return self::BULAN_PENDEK[$month] ?? '';
    }

    public static function normalizePlate(string $plate): string
    {
        return strtoupper(preg_replace('/\s+/', ' ', trim($plate)));
    }
}
