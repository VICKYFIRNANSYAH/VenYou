<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'rating.integer' => 'Rating tidak valid.',
            'rating.between' => 'Rating harus antara 1 sampai 5 bintang.',
            'comment.required' => 'Tulis ulasan Anda terlebih dahulu.',
            'comment.min' => 'Ulasan minimal 10 karakter agar bermanfaat bagi pemain lain.',
            'comment.max' => 'Ulasan maksimal 1000 karakter.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->comment)) {
            $this->merge(['comment' => trim(strip_tags($this->comment))]);
        }
    }
}
