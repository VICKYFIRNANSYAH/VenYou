<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FindBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:20'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->input('code'))),
            'phone' => preg_replace('/[\s\-\.]/', '', (string) $this->input('phone')),
        ]);
    }
}
