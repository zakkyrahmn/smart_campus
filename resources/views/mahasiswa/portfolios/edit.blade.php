@extends('layouts.mahasiswa')
@section('title', 'Edit Portfolio')
@section('page-title', 'Edit Portfolio')

@section('content')
<div class="py-4 max-w-2xl">

    <div class="card">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-semibold text-gray-900">Edit Portfolio</h2>
                <p class="text-sm text-gray-500">Perubahan akan dikirim ulang untuk verifikasi admin</p>
            </div>
        </div>

        {{-- Rejection note --}}
        @if($portfolio->isRejected() && $portfolio->rejection_reason)
            <div class="mb-5 p-3 bg-red-50 rounded-lg border border-red-100">
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-red-700">Alasan Penolakan</p>
                        <p class="text-sm text-red-600 mt-0.5">{{ $portfolio->rejection_reason }}</p>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('mahasiswa.portfolios.update', $portfolio) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label for="title" class="form-label">Judul Project <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title"
                       value="{{ old('title', $portfolio->title) }}"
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
                                'personal'  => ['border' => 'peer-checked:border-gray-600 peer-checked:bg-gray-50', 'text' => 'text-gray-700'],
                                'freelance' => ['border' => 'peer-checked:border-blue-600 peer-checked:bg-blue-50', 'text' => 'text-blue-700'],
                                'industri'  => ['border' => 'peer-checked:border-green-600 peer-checked:bg-green-50', 'text' => 'text-green-700'],
                            ];
                            $c = $colors[$key] ?? $colors['personal'];
                        @endphp
                        <label class="relative cursor-pointer">
                            <input type="radio" name="category" value="{{ $key }}"
                                   class="peer sr-only"
                                   {{ old('category', $portfolio->category) === $key ? 'checked' : '' }}>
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
                          placeholder="Jelaskan tentang project ini...">{{ old('description', $portfolio->description) }}</textarea>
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
                               value="{{ old('github_link', $portfolio->github_link) }}"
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
                               value="{{ old('demo_link', $portfolio->demo_link) }}"
                               class="flex-1 px-3 py-2 text-sm border-0 focus:ring-0 rounded-none bg-white"
                               placeholder="https://...">
                    </div>
                    @error('demo_link')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Screenshot --}}
            <div>
                <label for="screenshot" class="form-label">Ganti Screenshot</label>
                @if($portfolio->screenshot)
                    <div class="mb-2 rounded-xl overflow-hidden border border-gray-200 relative group cursor-pointer"
                         onclick="document.getElementById('screenshot').click()">
                        <img src="{{ asset('storage/'.$portfolio->screenshot) }}"
                             alt="Screenshot saat ini" class="w-full h-40 object-cover" id="screenshot-preview">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="text-white text-sm font-medium">Klik untuk ganti</span>
                        </div>
                    </div>
                @else
                    <div class="border-2 border-dashed border-gray-200 rounded-lg p-4 text-center hover:border-primary-300 transition-colors mb-2">
                        <img id="screenshot-preview" src="" alt="" class="hidden w-full h-40 object-cover rounded mb-2">
                        <label for="screenshot" class="cursor-pointer">
                            <svg class="w-6 h-6 text-gray-300 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm text-primary-600 font-medium">Upload screenshot</span>
                            <p class="text-xs text-gray-400 mt-0.5">JPG, PNG, WEBP – maks. 3MB</p>
                        </label>
                    </div>
                @endif
                <input type="file" name="screenshot" id="screenshot" accept="image/*"
                       class="hidden" onchange="previewScreenshot(this)">
                @error('screenshot')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Warning --}}
            <div class="flex items-start gap-3 p-3 bg-yellow-50 rounded-lg">
                <svg class="w-4 h-4 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="text-xs text-yellow-700">Setelah disimpan, status portfolio akan kembali ke <strong>Menunggu</strong> untuk diverifikasi ulang oleh admin.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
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
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
