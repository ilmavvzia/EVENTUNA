<?php

namespace App\Http\Request;

use Illuminate\Foundation\Http\FormRequest;

class CancellationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alasan_pembatalan' => ['required', 'string', 'min:10', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan_pembatalan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan_pembatalan.min'      => 'Alasan pembatalan minimal 10 karakter.',
        ];
    }
};