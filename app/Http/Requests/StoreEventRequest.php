<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasRole('ormawa');
    }

    public function rules(): array
    {
        return [
            'judul_event'                  => 'required|string|max:200',
            'kategori_id'                  => 'required|exists:master_kategori_event,id',
            'benefit_skp_id'               => 'required|exists:master_benefit_skp,id',
            'deskripsi'                    => 'required|string',
            'tanggal_mulai'                => 'required|date',
            'tanggal_selesai'              => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi_atau_platform'         => 'required|string|max:200',
            'kuota'                        => 'required|integer|min:1|max:10000',
            'link_pendaftaran'             => 'required|url|max:255',
            'poster_path'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rundowns'                     => 'required|array|min:1',
            'rundowns.*.waktu_mulai'       => 'required',
            'rundowns.*.waktu_selesai'     => 'required',
            'rundowns.*.nama_sesi'         => 'required|string|max:150',
            'rundowns.*.pemateri_atau_pic' => 'nullable|string|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'judul_event.required'              => 'Judul event wajib diisi.',
            'kategori_id.required'              => 'Kategori event wajib dipilih.',
            'kategori_id.exists'                => 'Kategori event tidak valid.',
            'benefit_skp_id.required'           => 'Benefit dan bobot SKP wajib dipilih.',
            'benefit_skp_id.exists'             => 'Benefit SKP tidak valid.',
            'deskripsi.required'                => 'Deskripsi kegiatan wajib diisi.',
            'tanggal_mulai.required'            => 'Tanggal mulai kegiatan wajib diisi.',
            'tanggal_selesai.after_or_equal'    => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'lokasi_atau_platform.required'     => 'Lokasi atau platform kegiatan wajib diisi.',
            'kuota.required'                    => 'Kuota peserta wajib diisi.',
            'kuota.integer'                     => 'Kuota peserta harus berupa angka.',
            'kuota.min'                         => 'Kuota peserta minimal 1 orang.',
            'link_pendaftaran.required'         => 'Tautan pendaftaran wajib diisi.',
            'link_pendaftaran.url'              => 'Format tautan pendaftaran harus berupa URL yang valid.',
            'poster_path.image'                 => 'Poster harus berupa gambar.',
            'poster_path.max'                   => 'Ukuran poster maksimal 2 MB.',
            'rundowns.required'                 => 'Rundown acara wajib ditambahkan.',
            'rundowns.min'                      => 'Tambahkan minimal satu sesi rundown.',
            'rundowns.*.waktu_mulai.required'   => 'Waktu mulai sesi wajib diisi.',
            'rundowns.*.waktu_selesai.required' => 'Waktu selesai sesi wajib diisi.',
            'rundowns.*.nama_sesi.required'     => 'Nama sesi wajib diisi.',
        ];
    }
}
