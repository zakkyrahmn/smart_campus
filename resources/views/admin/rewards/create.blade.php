@extends('layouts.admin')
@section('title', 'Tambah Reward')
@section('page-title', 'Tambah Reward')

@section('content')
<div class="py-4 max-w-2xl">
    <a href="{{ route('admin.rewards.index') }}" class="text-sm text-gray-500 hover:text-primary-600 mb-4 inline-block">← Kembali</a>

    <div class="card">
        <form method="POST" action="{{ route('admin.rewards.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="form-label">Nama Reward <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="3" class="form-input" required>{{ old('description') }}</textarea>
                @error('description')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Poin Dibutuhkan <span class="text-red-500">*</span></label>
                    <input type="number" name="points_required" value="{{ old('points_required', 50) }}" min="1" class="form-input" required>
                    @error('points_required')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 10) }}" min="0" class="form-input" required>
                    @error('stock')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="form-label">Gambar Reward</label>
                <input type="file" name="image" accept="image/*" class="form-input">
                @error('image')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked
                       class="rounded border-gray-300 text-primary-600">
                <label for="is_active" class="text-sm text-gray-700">Aktifkan reward ini</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Simpan Reward</button>
                <a href="{{ route('admin.rewards.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
