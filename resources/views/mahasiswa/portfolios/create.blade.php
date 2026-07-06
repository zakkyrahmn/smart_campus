@extends('layouts.mahasiswa')
@section('title', 'Tambah Portfolio')
@section('page-title', 'Tambah Portfolio')

@section('content')
<div class="py-4 max-w-2xl">

    <div class="card">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-semibold text-gray-900">Tambah Portfolio Baru</h2>
                <p class="text-sm text-gray-500">Ceritakan project yang pernah kamu kerjakan</p>
            </div>
        </div>

        <form method="POST" action="{{ route('mahasiswa.portfolios.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Title --}}
            <div>
                <label for="title" class="form-label">Judul Project <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title"
                       value="{{ old('title') }}"
                       class="form-input @error('title') border-red-500 @enderror"
                       placeholder="Contoh: E-Commerce Website dengan Laravel">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Category --}}
            <div>
                <label class="form-label">Kategori Project <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-3 gap-3 mt-1">
                    @foreach($categories as $key => $data)
                        @php
                            $colors = [
                                'personal'  => ['border' => 'peer-checked:border-gray-600 peer-checked:bg-gray-50', 'text' => 'text-gray-700', 'icon_bg' => 'bg-gray-100'],
                                'freelance' => ['border' => 'peer-checked:border-blue-600 peer-checked:bg-blue-50', 'text' => 'text-blue-700', 'icon_bg' => 'bg-blue-100'],
                                'industri'  => ['border' => 'peer-checked:border-green-600 peer-checked:bg-green-50', 'text' => 'text-green-700', 'icon_bg' => 'bg-green-100'],
                            ];
                            $c = $colors[$key] ?? $colors['personal'];
                        @endphp
                        <label class="relative cursor-pointer">
                            <input type="radio" name="category" value="{{ $key }}"
                                   class="peer sr-only"
                                   {{ old('category') === $key ? 'checked' : '' }}>
                            <div class="border-2 border-gray-200 rounded-xl p-3 text-center transition-all hover:border-gray-300 {{ $c['border'] }}">
                                <p class="font-medium text-sm {{ $c['text'] }}">{{ $data['label'] }}</p>
                                <p class="text-xs font-semibold {{ $c['text'] }} mt-0.5">+{{ $data['points'] }} poin</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="form-label">Deskripsi Project <span class="text-red-500">*</span></label>
                <textarea name="description" id="description" rows="4"
                          class="form-input @error('description') border-red-500 @enderror"
                          placeholder="Jelaskan tentang project ini: teknologi yang digunakan, fitur utama, tantangan yang dihadapi, dll. (minimal 20 karakter)">{{ old('description') }}</textarea>
                @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Links --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="github_link" class="form-label">Link GitHub</label>
                    <div class="flex rounded-lg border border-gray-300 shadow-sm focus-within:border-primary-500 focus-within:ring focus-within:ring-primary-200 focus-within:ring-opacity-50 overflow-hidden">
                        <span class="inline-flex items-center px-3 bg-gray-50 border-r border-gray-300 text-gray-500 text-sm">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                        </span>
                        <input type="url" name="github_link" id="github_link"
                               value="{{ old('github_link') }}"
                               class="flex-1 px-3 py-2 text-sm border-0 focus:ring-0 rounded-none bg-white"
                               placeholder="https://github.com/...">
                    </div>
                    @error('github_link')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="demo_link" class="form-label">Link Demo / Live</label>
                    <div class="flex rounded-lg border border-gray-300 shadow-sm focus-within:border-primary-500 focus-within:ring focus-within:ring-primary-200 focus-within:ring-opacity-50 overflow-hidden">
                        <span class="inline-flex items-center px-3 bg-gray-50 border-r border-gray-300 text-gray-500 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </span>
                        <input type="url" name="demo_link" id="demo_link"
                               value="{{ old('demo_link') }}"
                               class="flex-1 px-3 py-2 text-sm border-0 focus:ring-0 rounded-none bg-white"
                               placeholder="https://...">
                    </div>
                    @error('demo_link')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Screenshot --}}
            <div>
                <label for="screenshot" class="form-label">Screenshot Project</label>
                <div class="mt-1 border-2 border-dashed border-gray-200 rounded-lg overflow-hidden hover:border-primary-300 transition-colors">
                    <div class="p-5 text-center" id="screenshot-placeholder">
                        <svg class="w-10 h-10 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <label for="screenshot" class="cursor-pointer">
                            <span class="text-sm text-primary-600 font-medium hover:text-primary-700">Upload screenshot</span>
                        </label>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP – maks. 3MB</p>
                    </div>
                    <img id="screenshot-preview" src="" alt="" class="hidden w-full h-48 object-cover cursor-pointer"
                         onclick="document.getElementById('screenshot').click()">
                    <input type="file" name="screenshot" id="screenshot" accept="image/*"
                           class="hidden" onchange="previewScreenshot(this)">
                </div>
                @error('screenshot')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Info --}}
            <div class="flex items-start gap-3 p-3 bg-blue-50 rounded-lg">
                <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs text-blue-700">Project industri memberikan poin tertinggi (8 poin). Sertakan link GitHub atau demo untuk mempermudah verifikasi admin.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Portfolio
                </button>
                <a href="{{ route('mahasiswa.portfolios.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewScreenshot(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('screenshot-preview');
            const placeholder = document.getElementById('screenshot-placeholder');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
