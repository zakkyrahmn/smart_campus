<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOpportunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category'    => ['required', 'in:magang,seminar,workshop,kompetisi,volunteer'],
            'organizer'   => ['required', 'string', 'max:255'],
            'location'    => ['nullable', 'string', 'max:255'],
            'start_date'  => ['nullable', 'date'],
            'end_date'    => ['nullable', 'date', 'after_or_equal:start_date'],
            'deadline'    => ['nullable', 'date'],
            'link'        => ['nullable', 'url', 'max:255'],
            'is_active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'Judul opportunity wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'category.required'  => 'Kategori wajib dipilih.',
            'category.in'        => 'Kategori tidak valid.',
            'organizer.required' => 'Penyelenggara wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'link.url'           => 'Link harus berupa URL valid.',
        ];
    }
}
