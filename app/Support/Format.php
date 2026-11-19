<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Helper format tampilan yang dipakai bersama oleh semua halaman.
 * Menjaga format angka/uang/tanggal tetap seragam antar anggota tim.
 */
class Format
{
    /** Rp 1.250.000 */
    public static function rupiah(float|int|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }

    /** Rp 12,4 jt / Rp 1,2 M / Rp 850 rb — untuk kartu statistik yang sempit. */
    public static function rupiahCompact(float|int|string|null $amount): string
    {
        $value = (float) $amount;
        $abs = abs($value);

        return match (true) {
            $abs >= 1_000_000_000 => 'Rp '.self::trim($value / 1_000_000_000).' M',
            $abs >= 1_000_000 => 'Rp '.self::trim($value / 1_000_000).' jt',
            $abs >= 1_000 => 'Rp '.self::trim($value / 1_000).' rb',
            default => 'Rp '.number_format($value, 0, ',', '.'),
        };
    }

    /** Kamis, 19 November 2026 (selalu bahasa Indonesia, tidak bergantung APP_LOCALE). */
    public static function dateLong(CarbonInterface|string $date): string
    {
        return Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM Y');
    }

    /** 19 Nov */
    public static function dateShort(CarbonInterface|string $date): string
    {
        return Carbon::parse($date)->locale('id')->isoFormat('D MMM');
    }

    /** 19 -> "19:00" */
    public static function hour(int $hour): string
    {
        return sprintf('%02d:00', $hour);
    }

    /** 1.248 */
    public static function number(float|int|string|null $value): string
    {
        return number_format((float) $value, 0, ',', '.');
    }

    private static function trim(float $value): string
    {
        return rtrim(rtrim(number_format($value, 1, ',', '.'), '0'), ',');
    }
}
