<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrmawaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|max:255|unique:users,email',
            'password'          => 'required|string|min:8',
            'fakultas_id'       => 'nullable|exists:master_fakultas,id',
            'jenis_ormawa_id'   => 'nullable|exists:master_jenis_ormawa,id',
            'deskripsi_singkat' => 'nullable|string|max:1000',
            'status_akun'       => 'required|in:pending,verified,rejected',
            'logo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'sk_kepengurusan'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'Nama organisasi wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.unique'          => 'Email ini sudah terdaftar oleh organisasi lain.',
            'password.required'     => 'Password akun wajib diisi.',
            'password.min'          => 'Password minimal harus 8 karakter.',
            'logo.image'            => 'Berkas logo harus berupa gambar (JPG, JPEG, PNG).',
            'logo.max'              => 'Ukuran berkas logo maksimal 2 MB.',
            'sk_kepengurusan.mimes' => 'Berkas SK kepengurusan harus berupa PDF, JPG, atau PNG.',
            'sk_kepengurusan.max'   => 'Ukuran berkas SK kepengurusan maksimal 5 MB.',
        ];
    }
}
