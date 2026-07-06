<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:100'],
            'level' => ['required', 'in:Beginner,Intermediate,Advanced,Expert'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama skill wajib diisi.',
            'name.max'       => 'Nama skill maksimal 100 karakter.',
            'level.required' => 'Level skill wajib dipilih.',
            'level.in'       => 'Level tidak valid.',
            'proof.mimes'    => 'Bukti harus berformat JPG, PNG, atau PDF.',
            'proof.max'      => 'Ukuran file maksimal 2MB.',
        ];
    }
}
