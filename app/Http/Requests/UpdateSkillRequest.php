<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        $skill = $this->route('skill');
        return auth()->check() && $skill->user_id === auth()->id();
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
            'level.required' => 'Level skill wajib dipilih.',
            'proof.mimes'    => 'Bukti harus berformat JPG, PNG, atau PDF.',
            'proof.max'      => 'Ukuran file maksimal 2MB.',
        ];
    }
}
