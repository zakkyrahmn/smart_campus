@extends('layouts.admin')
@section('title', 'Edit Reward')
@section('page-title', 'Edit Reward')

@section('content')
<div class="py-4 max-w-2xl">
    <a href="{{ route('admin.rewards.index') }}" class="text-sm text-gray-500 hover:text-primary-600 mb-4 inline-block">← Kembali</a>

    <div class="card">
        <form method="POST" action="{{ route('admin.rewards.update', $reward) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="form-label">Nama Reward <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $reward->name) }}" class="form-input" required>
                @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="3" class="form-input" required>{{ old('description', $reward->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Poin Dibutuhkan <span class="text-red-500">*</span></label>
                    <input type="number" name="points_required" value="{{ old('points_required', $reward->points_required) }}" min="1" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $reward->stock) }}" min="0" class="form-input" required>
                </div>
            </div>

            <div>
                <label class="form-label">Gambar Reward</label>
                @if($reward->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$reward->image) }}" class="h-24 w-auto rounded-lg object-cover" alt="">
                        <p class="text-xs text-gray-400 mt-1">Upload baru untuk mengganti gambar</p>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="form-input">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $reward->is_active ? 'checked' : '' }}
                       class="rounded border-gray-300 text-primary-600">
                <label for="is_active" class="text-sm text-gray-700">Aktifkan reward ini</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui Reward</button>
                <a href="{{ route('admin.rewards.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
