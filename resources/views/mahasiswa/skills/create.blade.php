@extends('layouts.mahasiswa')
@section('title', 'Tambah Skill')
@section('page-title', 'Tambah Skill')

@section('content')
<div class="py-4 max-w-xl">

    <div class="card">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-semibold text-gray-900">Tambah Skill Baru</h2>
                <p class="text-sm text-gray-500">Skill akan dikirim ke admin untuk diverifikasi</p>
            </div>
        </div>

        <form method="POST" action="{{ route('mahasiswa.skills.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Skill Name --}}
            <div>
                <label for="name" class="form-label">Nama Skill <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name"
                       value="{{ old('name') }}"
                       class="form-input @error('name') border-red-500 @enderror"
                       placeholder="Contoh: Laravel, React, UI/UX Design">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Level --}}
            <div>
                <label for="level" class="form-label">Level <span class="text-red-500">*</span></label>
                <select name="level" id="level"
                        class="form-input @error('level') border-red-500 @enderror">
                    <option value="">-- Pilih Level --</option>
                    @foreach($levels as $level)
                        <option value="{{ $level }}" {{ old('level') === $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
                @error('level')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror

                {{-- Level description --}}
                <div class="mt-2 grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                    <div class="p-2 bg-gray-50 rounded-lg">
                        <p class="font-medium text-gray-700">Beginner</p>
                        <p class="text-gray-400 mt-0.5">Baru mengenal</p>
                    </div>
                    <div class="p-2 bg-blue-50 rounded-lg">
                        <p class="font-medium text-blue-700">Intermediate</p>
                        <p class="text-blue-400 mt-0.5">Sudah bisa pakai</p>
                    </div>
                    <div class="p-2 bg-purple-50 rounded-lg">
                        <p class="font-medium text-purple-700">Advanced</p>
                        <p class="text-purple-400 mt-0.5">Mahir & berpengalaman</p>
                    </div>
                    <div class="p-2 bg-orange-50 rounded-lg">
                        <p class="font-medium text-orange-700">Expert</p>
                        <p class="text-orange-400 mt-0.5">Sangat ahli</p>
                    </div>
                </div>
            </div>

            {{-- Proof --}}
            <div>
                <label for="proof" class="form-label">Bukti Skill</label>
                <div class="mt-1 border-2 border-dashed border-gray-200 rounded-lg p-4 text-center hover:border-primary-300 transition-colors">
                    <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <label for="proof" class="cursor-pointer">
                        <span class="text-sm text-primary-600 font-medium hover:text-primary-700">Klik untuk upload</span>
                        <span class="text-sm text-gray-400"> atau drag & drop</span>
                    </label>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, PDF – maks. 2MB</p>
                    <input type="file" name="proof" id="proof" accept=".jpg,.jpeg,.png,.pdf"
                           class="hidden" onchange="showFileName(this)">
                </div>
                <p class="text-xs text-gray-400 mt-1" id="file-name"></p>
                @error('proof')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Info box --}}
            <div class="flex items-start gap-3 p-3 bg-blue-50 rounded-lg">
                <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs text-blue-700">Skill yang disetujui admin akan menambah poin kamu. Lampirkan bukti (screenshot, sertifikat) untuk mempercepat verifikasi.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Skill
                </button>
                <a href="{{ route('mahasiswa.skills.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function showFileName(input) {
    const el = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        el.textContent = '📎 ' + input.files[0].name;
        el.className = 'text-xs text-primary-600 mt-1';
    } else {
        el.textContent = '';
    }
}
</script>
@endsection
