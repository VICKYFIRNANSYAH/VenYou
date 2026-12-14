<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Filter katalog & halaman detail (GET). Nilai yang tidak valid TIDAK menggagalkan halaman:
 * cukup diabaikan dan diganti nilai bawaan, sehingga URL buatan sendiri tidak pernah memicu error 500.
 */
class VenueCatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:80'],
            'sport' => ['nullable', 'in:all,futsal,badminton,basket,mini-soccer'],
            'city' => ['nullable', 'string', 'max:60'],
            'max_price' => ['nullable', 'integer', 'min:0', 'max:5000000'],
            'facility' => ['nullable', 'string', 'max:30'],
            'sort' => ['nullable', 'in:recommended,rating,price_asc,price_desc,nearest'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->toDateString()],
            'time_session' => ['nullable', 'in:all,morning,afternoon,night'],
            'duration' => ['nullable', 'integer', 'between:1,4'],
            'start_hour' => ['nullable', 'date_format:H:i'],
            'available' => ['nullable', 'boolean'],
        ];
    }

    /** Sengaja tidak melempar error: filter tidak valid dibuang (lihat filters()). */
    protected function failedValidation(Validator $validator): void
    {
        //
    }

    /**
     * Filter final = nilai bawaan + hanya nilai yang lolos validasi.
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        $valid = $this->validator->valid();

        // Lokasi hanya dipakai bila lintang dan bujur sama-sama valid.
        $hasLocation = isset($valid['lat'], $valid['lng']);
        $sort = $valid['sort'] ?? 'recommended';

        return [
            'lat' => $hasLocation ? (float) $valid['lat'] : null,
            'lng' => $hasLocation ? (float) $valid['lng'] : null,
            'q' => $valid['q'] ?? null,
            'sport' => $valid['sport'] ?? 'all',
            'city' => $valid['city'] ?? 'all',
            'max_price' => $valid['max_price'] ?? null,
            'facility' => $valid['facility'] ?? null,
            'sort' => $sort === 'nearest' && ! $hasLocation ? 'recommended' : $sort,
            'date' => $valid['date'] ?? now()->toDateString(),
            'time_session' => $valid['time_session'] ?? 'all',
            'duration' => (int) ($valid['duration'] ?? 1),
            'start_hour' => $valid['start_hour'] ?? '19:00',
            'available' => (bool) ($valid['available'] ?? false),
        ];
    }
}
