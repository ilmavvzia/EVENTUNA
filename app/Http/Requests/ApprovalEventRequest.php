<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'catatan_penolakan' => 'required|string|min:5|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_penolakan.required' => 'Wajib menyertakan alasan penolakan.',
            'catatan_penolakan.min'      => 'Alasan penolakan minimal 5 karakter.',
            'catatan_penolakan.max'      => 'Alasan penolakan maksimal 1000 karakter.',
        ];
    }
}
