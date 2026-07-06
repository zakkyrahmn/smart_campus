<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'nim'           => ['nullable', 'string', 'max:20'],
            'program_studi' => ['nullable', 'string', 'max:100'],
            'angkatan'      => ['nullable', 'integer', 'min:2000', 'max:' . (date('Y') + 1)],
            'bio'           => ['nullable', 'string', 'max:1000'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'linkedin'      => ['nullable', 'url', 'max:255'],
            'github'        => ['nullable', 'url', 'max:255'],
            'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'angkatan.integer' => 'Angkatan harus berupa tahun.',
            'angkatan.min'     => 'Angkatan tidak valid.',
            'linkedin.url'     => 'LinkedIn harus berupa URL valid.',
            'github.url'       => 'GitHub harus berupa URL valid.',
            'photo.image'      => 'Foto harus berupa gambar.',
            'photo.max'        => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
