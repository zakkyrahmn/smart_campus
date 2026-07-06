<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'category'    => ['required', 'in:personal,freelance,industri'],
            'screenshot'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'github_link' => ['nullable', 'url', 'max:255'],
            'demo_link'   => ['nullable', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul project wajib diisi.',
            'description.required' => 'Deskripsi project wajib diisi.',
            'description.min'      => 'Deskripsi minimal 20 karakter.',
            'category.required'    => 'Kategori wajib dipilih.',
            'category.in'          => 'Kategori tidak valid.',
            'screenshot.image'     => 'Screenshot harus berupa gambar.',
            'screenshot.max'       => 'Ukuran screenshot maksimal 3MB.',
            'github_link.url'      => 'Link GitHub harus berupa URL valid.',
            'demo_link.url'        => 'Link demo harus berupa URL valid.',
        ];
    }
}
