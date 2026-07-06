@extends('layouts.admin')
@section('title', 'Edit Opportunity')
@section('page-title', 'Edit Opportunity')

@section('content')
<div class="py-4 max-w-2xl">
    <a href="{{ route('admin.opportunities.index') }}" class="text-sm text-gray-500 hover:text-primary-600 mb-4 inline-block">← Kembali</a>

    <div class="card">
        <form method="POST" action="{{ route('admin.opportunities.update', $opportunity) }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="form-label">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $opportunity->title) }}" class="form-input" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                    <select name="category" class="form-input" required>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $opportunity->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Penyelenggara <span class="text-red-500">*</span></label>
                    <input type="text" name="organizer" value="{{ old('organizer', $opportunity->organizer) }}" class="form-input" required>
                </div>
            </div>

            <div>
                <label class="form-label">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" class="form-input" required>{{ old('description', $opportunity->description) }}</textarea>
            </div>

            <div>
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $opportunity->location) }}" class="form-input">
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $opportunity->start_date?->format('Y-m-d')) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $opportunity->end_date?->format('Y-m-d')) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Deadline Daftar</label>
                    <input type="date" name="deadline" value="{{ old('deadline', $opportunity->deadline?->format('Y-m-d')) }}" class="form-input">
                </div>
            </div>

            <div>
                <label class="form-label">Link Pendaftaran</label>
                <input type="url" name="link" value="{{ old('link', $opportunity->link) }}" class="form-input">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $opportunity->is_active ? 'checked' : '' }}
                       class="rounded border-gray-300 text-primary-600">
                <label for="is_active" class="text-sm text-gray-700">Tampilkan ke mahasiswa</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui Opportunity</button>
                <a href="{{ route('admin.opportunities.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
