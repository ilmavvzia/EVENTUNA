<?php

namespace App\Http\Requests;

use Illuminate\Foundation\FormRequest;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_kehadiran' => ['required', 'in:hadir,tidak_hadir,belum_hadir'],
        ];
    }

    public function messages(): array
    {
        return [
            'status_kehadiran.required' => 'Status kehadiran peserta wajib diisi.',
            'status_kehadiran.in'       => 'Status kehadiran tidak valid.',
        ];
    }
};