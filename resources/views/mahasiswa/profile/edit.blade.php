@extends('layouts.mahasiswa')
@section('title', 'Edit Profil')
@section('page-title', 'Edit Profil')

@section('content')
<div class="py-4 max-w-3xl">

    {{-- Profile Completion --}}
    <div class="card mb-6">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-semibold text-gray-900">Kelengkapan Profil</h3>
                <p class="text-sm text-gray-500">Isi semua kolom untuk memaksimalkan visibilitas kamu</p>
            </div>
            <span class="text-2xl font-bold text-primary-600">{{ $profile->completion_percentage ?? 0 }}%</span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-2.5">
            <div class="bg-primary-500 h-2.5 rounded-full transition-all duration-700"
                 style="width: {{ $profile->completion_percentage ?? 0 }}%"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('mahasiswa.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Photo + Basic Info --}}
        <div class="card mb-6">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Informasi Dasar</h2>

            {{-- Photo --}}
            <div class="flex items-center gap-6 mb-6">
                <div class="relative">
                    <div class="w-20 h-20 rounded-full bg-primary-100 overflow-hidden flex items-center justify-center" id="photo-preview-container">
                        @if($profile->photo)
                            <img src="{{ asset('storage/'.$profile->photo) }}" class="w-full h-full object-cover" id="photo-preview" alt="Foto profil">
                        @else
                            <span class="text-primary-700 font-bold text-2xl" id="photo-initial">{{ substr($user->name, 0, 1) }}</span>
                            <img src="" class="w-full h-full object-cover hidden" id="photo-preview" alt="Foto profil">
                        @endif
                    </div>
                </div>
                <div>
                    <label class="form-label">Foto Profil</label>
                    <input type="file" name="photo" id="photo-input" accept="image/*"
                           class="block text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer"
                           onchange="previewPhoto(this)">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP – maks. 2MB</p>
                    @error('photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Name --}}
                <div class="sm:col-span-2">
                    <label for="name" class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                           class="form-input @error('name') border-red-500 @enderror" placeholder="Masukkan nama lengkap">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- NIM --}}
                <div>
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" name="nim" id="nim" value="{{ old('nim', $profile->nim) }}"
                           class="form-input @error('nim') border-red-500 @enderror" placeholder="Nomor Induk Mahasiswa">
                    @error('nim')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Program Studi --}}
                <div>
                    <label for="program_studi" class="form-label">Program Studi</label>
                    <input type="text" name="program_studi" id="program_studi" value="{{ old('program_studi', $profile->program_studi) }}"
                           class="form-input @error('program_studi') border-red-500 @enderror" placeholder="Contoh: Teknik Informatika">
                    @error('program_studi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Angkatan --}}
                <div>
                    <label for="angkatan" class="form-label">Angkatan</label>
                    <input type="number" name="angkatan" id="angkatan" value="{{ old('angkatan', $profile->angkatan) }}"
                           class="form-input @error('angkatan') border-red-500 @enderror" placeholder="{{ date('Y') - 2 }}" min="2000" max="{{ date('Y') + 1 }}">
                    @error('angkatan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="form-label">Nomor HP</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $profile->phone) }}"
                           class="form-input @error('phone') border-red-500 @enderror" placeholder="08xxxxxxxxxx">
                    @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Bio --}}
                <div class="sm:col-span-2">
                    <label for="bio" class="form-label">Bio / Tentang Saya</label>
                    <textarea name="bio" id="bio" rows="4"
                              class="form-input @error('bio') border-red-500 @enderror"
                              placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', $profile->bio) }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Maksimal 1000 karakter</p>
                    @error('bio')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Social / Links --}}
        <div class="card mb-6">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Link & Media Sosial</h2>
            <div class="space-y-4">
                {{-- LinkedIn --}}
                <div>
                    <label for="linkedin" class="form-label">LinkedIn</label>
                    <div class="flex rounded-lg border border-gray-300 shadow-sm focus-within:border-primary-500 focus-within:ring focus-within:ring-primary-200 focus-within:ring-opacity-50 overflow-hidden">
                        <span class="inline-flex items-center px-3 bg-gray-50 border-r border-gray-300 text-gray-500 text-sm">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </span>
                        <input type="url" name="linkedin" id="linkedin" value="{{ old('linkedin', $profile->linkedin) }}"
                               class="flex-1 px-3 py-2 text-sm border-0 focus:ring-0 rounded-none bg-white"
                               placeholder="https://linkedin.com/in/username">
                    </div>
                    @error('linkedin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- GitHub --}}
                <div>
                    <label for="github" class="form-label">GitHub</label>
                    <div class="flex rounded-lg border border-gray-300 shadow-sm focus-within:border-primary-500 focus-within:ring focus-within:ring-primary-200 focus-within:ring-opacity-50 overflow-hidden">
                        <span class="inline-flex items-center px-3 bg-gray-50 border-r border-gray-300 text-gray-500 text-sm">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                        </span>
                        <input type="url" name="github" id="github" value="{{ old('github', $profile->github) }}"
                               class="flex-1 px-3 py-2 text-sm border-0 focus:ring-0 rounded-none bg-white"
                               placeholder="https://github.com/username">
                    </div>
                    @error('github')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Perubahan
            </button>
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('photo-preview');
            const initial = document.getElementById('photo-initial');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (initial) initial.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
