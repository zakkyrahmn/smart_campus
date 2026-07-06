<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'name'   => ['required', 'string', 'max:255'],
            'issuer' => ['required', 'string', 'max:255'],
            'level'  => ['required', 'in:lokal,regional,nasional,internasional'],
            'file'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'Nama sertifikat wajib diisi.',
            'issuer.required' => 'Penyelenggara wajib diisi.',
            'level.required'  => 'Tingkatan wajib dipilih.',
            'level.in'        => 'Tingkatan tidak valid.',
            'file.mimes'      => 'File harus berformat JPG, PNG, atau PDF.',
            'file.max'        => 'Ukuran file maksimal 5MB.',
        ];
    }
}
