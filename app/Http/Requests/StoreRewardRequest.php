<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRewardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'            => ['required', 'string', 'max:255'],
            'description'     => ['required', 'string'],
            'points_required' => ['required', 'integer', 'min:1'],
            'stock'           => ['required', 'integer', 'min:0'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'       => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'            => 'Nama reward wajib diisi.',
            'description.required'     => 'Deskripsi reward wajib diisi.',
            'points_required.required' => 'Poin yang dibutuhkan wajib diisi.',
            'points_required.min'      => 'Poin minimal 1.',
            'stock.required'           => 'Stok wajib diisi.',
            'stock.min'                => 'Stok tidak boleh negatif.',
            'image.image'              => 'File harus berupa gambar.',
            'image.max'                => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
