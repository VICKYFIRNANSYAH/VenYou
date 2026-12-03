<?php

namespace App\Support;

/**
 * Membaca titik koordinat dari input admin: koordinat desimal, koordinat derajat (DMS),
 * atau berbagai bentuk tautan Google Maps. Titik pin tempat selalu diutamakan
 * di atas titik tengah kamera (@lat,lng), karena kamera bisa digeser jauh dari lokasi.
 */
class GoogleMapsLocation
{
    /** Host yang boleh dibuka server saat mengikuti shortlink (mencegah server dipakai membuka URL sembarang). */
    private const ALLOWED_HOSTS = '/(^|\.)(google\.(com(\.[a-z]{2})?|co\.[a-z]{2}|[a-z]{2})|goo\.gl|g\.co)$/i';

    /**
     * @return array{lat: float, lng: float}|null
     */
    public static function parse(string $text): ?array
    {
        $text = trim(rawurldecode(str_replace('+', ' ', $text)));

        if ($text === '') {
            return null;
        }

        foreach ([
            fn () => self::fromDms($text),
            // Koordinat diketik langsung: "-7.2458, 112.7378"
            fn () => self::match('/^(-?\d{1,3}(?:\.\d+)?)\s*[,\s]\s*(-?\d{1,3}(?:\.\d+)?)$/', $text),
            // Pin tempat pada tautan /maps/place/...data=...!3d{lat}!4d{lng}
            fn () => self::match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $text),
            // Tautan rute: titik TERAKHIR di segmen /dir/ adalah tujuan
            fn () => self::fromDirections($text),
            // Parameter pencarian: ?q= / ?query= / ?ll= / ?destination= / ?daddr=
            fn () => self::match('/[?&](?:q|query|ll|destination|daddr)=\s*(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/', $text),
            // Titik tengah kamera, hanya bila tidak ada petunjuk lain
            fn () => self::match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $text),
            // Pasangan desimal di mana saja (tidak memotong angka yang lebih panjang)
            fn () => self::match('/(?<![\d.])(-?\d{1,3}\.\d{3,})\s*[,\s]\s*(-?\d{1,3}\.\d{3,})(?![\d.])/', $text),
        ] as $attempt) {
            if (($pair = $attempt()) !== null) {
                return self::normalize($pair[0], $pair[1]);
            }
        }

        return null;
    }

    /** Apakah server boleh membuka URL ini (hanya https ke domain Google). */
    public static function isAllowedUrl(string $url): bool
    {
        $parts = parse_url($url);

        return ($parts['scheme'] ?? '') === 'https'
            && isset($parts['host'])
            && preg_match(self::ALLOWED_HOSTS, $parts['host']) === 1;
    }

    /** Ubah Location relatif menjadi URL lengkap berdasarkan URL sebelumnya. */
    public static function absolute(string $location, string $base): string
    {
        if (preg_match('#^https?://#i', $location)) {
            return $location;
        }

        $b = parse_url($base);
        $origin = ($b['scheme'] ?? 'https').'://'.($b['host'] ?? '');

        return str_starts_with($location, '/') ? $origin.$location : $origin.'/'.$location;
    }

    /** @return array{0: float, 1: float}|null */
    private static function match(string $pattern, string $text): ?array
    {
        return preg_match($pattern, $text, $m) ? [(float) $m[1], (float) $m[2]] : null;
    }

    /** @return array{0: float, 1: float}|null */
    private static function fromDirections(string $text): ?array
    {
        if (! preg_match('~/dir/([^@?]*)~', $text, $segment)) {
            return null;
        }

        if (! preg_match_all('/(-?\d{1,3}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/', $segment[1], $all, PREG_SET_ORDER)) {
            return null;
        }

        $last = end($all);

        return [(float) $last[1], (float) $last[2]];
    }

    /** Format derajat dari panel Google Maps: 7°14'44.9"S 112°44'16.1"E */
    private static function fromDms(string $text): ?array
    {
        $dms = '(\d{1,3})\s*°\s*(\d{1,2})\s*[\'′]\s*(\d{1,2}(?:\.\d+)?)\s*(?:"|″|\'\')?\s*([NSEW])';

        if (! preg_match('/'.$dms.'[\s,]+'.$dms.'/iu', $text, $m)) {
            return null;
        }

        $first = self::dmsToDecimal($m[1], $m[2], $m[3], $m[4]);
        $second = self::dmsToDecimal($m[5], $m[6], $m[7], $m[8]);

        // Urutan bisa "S ... E" atau "E ... S"
        return in_array(strtoupper($m[4]), ['N', 'S'], true) ? [$first, $second] : [$second, $first];
    }

    private static function dmsToDecimal(string $deg, string $min, string $sec, string $hemisphere): float
    {
        $value = (float) $deg + (float) $min / 60 + (float) $sec / 3600;

        return in_array(strtoupper($hemisphere), ['S', 'W'], true) ? -$value : $value;
    }

    /** @return array{lat: float, lng: float}|null */
    private static function normalize(float $lat, float $lng): ?array
    {
        // "112.7378, -7.2458" (bujur dulu): latitude tidak mungkin > 90, jadi tukar.
        if (abs($lat) > 90 && abs($lng) <= 90) {
            [$lat, $lng] = [$lng, $lat];
        }

        if (abs($lat) > 90 || abs($lng) > 180 || ($lat == 0.0 && $lng == 0.0)) {
            return null;
        }

        return ['lat' => round($lat, 7), 'lng' => round($lng, 7)];
    }
}
