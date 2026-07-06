@extends('layouts.admin')
@section('title', 'Tambah Opportunity')
@section('page-title', 'Tambah Opportunity')

@section('content')
<div class="py-4 max-w-2xl">
    <a href="{{ route('admin.opportunities.index') }}" class="text-sm text-gray-500 hover:text-primary-600 mb-4 inline-block">← Kembali</a>

    <div class="card">
        <form method="POST" action="{{ route('admin.opportunities.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="form-label">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-input" required>
                @error('title')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                    <select name="category" class="form-input" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Penyelenggara <span class="text-red-500">*</span></label>
                    <input type="text" name="organizer" value="{{ old('organizer') }}" class="form-input" required>
                </div>
            </div>

            <div>
                <label class="form-label">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" class="form-input" required>{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" value="{{ old('location') }}" class="form-input" placeholder="Contoh: Jakarta, Online">
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Deadline Daftar</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" class="form-input">
                </div>
            </div>

            <div>
                <label class="form-label">Link Pendaftaran</label>
                <input type="url" name="link" value="{{ old('link') }}" class="form-input" placeholder="https://...">
                @error('link')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked
                       class="rounded border-gray-300 text-primary-600">
                <label for="is_active" class="text-sm text-gray-700">Tampilkan ke mahasiswa</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Simpan Opportunity</button>
                <a href="{{ route('admin.opportunities.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
