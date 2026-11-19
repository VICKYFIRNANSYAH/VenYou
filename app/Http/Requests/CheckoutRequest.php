<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Pilihan slot yang dibawa dari halaman detail venue ke halaman pembayaran. */
class CheckoutRequest extends FormRequest
{
    protected $redirectRoute = 'venues.index';

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'court_id' => ['required', 'integer', 'exists:courts,id'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->toDateString()],
            'start_hour' => ['required', 'integer', 'between:0,23'],
            'duration' => ['required', 'integer', 'between:1,4'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            '*.required' => 'Pilihan jadwal tidak lengkap. Silakan pilih slot dari halaman venue.',
            'date.after_or_equal' => 'Tanggal main tidak boleh sudah lewat.',
            'date.before_or_equal' => 'Pemesanan hanya bisa untuk '.config('venyou.booking_window_days', 7).' hari ke depan.',
        ];
    }
}
