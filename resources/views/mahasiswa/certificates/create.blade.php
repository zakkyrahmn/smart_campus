@extends('layouts.mahasiswa')
@section('title', 'Upload Sertifikat')
@section('page-title', 'Upload Sertifikat')

@section('content')
<div class="py-4 max-w-xl">

    <div class="card">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-semibold text-gray-900">Upload Sertifikat Baru</h2>
                <p class="text-sm text-gray-500">Sertifikat akan diverifikasi oleh admin</p>
            </div>
        </div>

        <form method="POST" action="{{ route('mahasiswa.certificates.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Name --}}
            <div>
                <label for="name" class="form-label">Nama Sertifikat <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name"
                       value="{{ old('name') }}"
                       class="form-input @error('name') border-red-500 @enderror"
                       placeholder="Contoh: Sertifikat TOEFL ITP 2024">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Issuer --}}
            <div>
                <label for="issuer" class="form-label">Penyelenggara / Penerbit <span class="text-red-500">*</span></label>
                <input type="text" name="issuer" id="issuer"
                       value="{{ old('issuer') }}"
                       class="form-input @error('issuer') border-red-500 @enderror"
                       placeholder="Contoh: ETS, Google, Coursera, Kemendikbud">
                @error('issuer')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Level --}}
            <div>
                <label class="form-label">Tingkatan <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-2 mt-1">
                    @foreach($levels as $key => $data)
                        @php
                            $colors = [
                                'lokal'         => 'border-gray-300 hover:border-gray-500 peer-checked:border-gray-600 peer-checked:bg-gray-50',
                                'regional'      => 'border-blue-200 hover:border-blue-400 peer-checked:border-blue-600 peer-checked:bg-blue-50',
                                'nasional'      => 'border-purple-200 hover:border-purple-400 peer-checked:border-purple-600 peer-checked:bg-purple-50',
                                'internasional' => 'border-orange-200 hover:border-orange-400 peer-checked:border-orange-600 peer-checked:bg-orange-50',
                            ];
                            $textColors = [
                                'lokal'         => 'text-gray-700',
                                'regional'      => 'text-blue-700',
                                'nasional'      => 'text-purple-700',
                                'internasional' => 'text-orange-700',
                            ];
                        @endphp
                        <label class="relative cursor-pointer">
                            <input type="radio" name="level" value="{{ $key }}"
                                   class="peer sr-only" {{ old('level') === $key ? 'checked' : '' }}>
                            <div class="border-2 rounded-xl p-3 transition-all {{ $colors[$key] }}">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-sm {{ $textColors[$key] }}">{{ $data['label'] }}</span>
                                    <span class="text-xs font-semibold {{ $textColors[$key] }}">+{{ $data['points'] }} poin</span>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('level')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- File --}}
            <div>
                <label for="file" class="form-label">File Sertifikat</label>
                <div class="mt-1 border-2 border-dashed border-gray-200 rounded-lg p-5 text-center hover:border-primary-300 transition-colors">
                    <svg class="w-10 h-10 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <label for="file" class="cursor-pointer">
                        <span class="text-sm text-primary-600 font-medium hover:text-primary-700">Klik untuk upload</span>
                        <span class="text-sm text-gray-400"> atau drag & drop</span>
                    </label>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, PDF – maks. 5MB</p>
                    <input type="file" name="file" id="file" accept=".jpg,.jpeg,.png,.pdf"
                           class="hidden" onchange="showFileName(this)">
                </div>
                <p class="text-xs text-gray-400 mt-1" id="file-name"></p>
                @error('file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Info --}}
            <div class="flex items-start gap-3 p-3 bg-blue-50 rounded-lg">
                <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs text-blue-700">Sertifikat internasional memberikan poin tertinggi (10 poin). Pastikan file yang diupload jelas dan terbaca.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    Upload Sertifikat
                </button>
                <a href="{{ route('mahasiswa.certificates.index') }}" class="btn-secondary">Batal</a>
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
    }
}
</script>
@endsection
