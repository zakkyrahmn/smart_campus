<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'action'           => ['required', 'in:approve,reject'],
            'rejection_reason' => ['required_if:action,reject', 'nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'action.required'              => 'Aksi wajib dipilih.',
            'action.in'                    => 'Aksi tidak valid.',
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi saat menolak.',
        ];
    }
}
