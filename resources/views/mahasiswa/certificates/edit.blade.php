@extends('layouts.mahasiswa')
@section('title', 'Edit Sertifikat')
@section('page-title', 'Edit Sertifikat')

@section('content')
<div class="py-4 max-w-xl">

    <div class="card">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-semibold text-gray-900">Edit Sertifikat</h2>
                <p class="text-sm text-gray-500">Perubahan akan dikirim ulang untuk verifikasi</p>
            </div>
        </div>

        {{-- Rejection reason --}}
        @if($certificate->isRejected() && $certificate->rejection_reason)
            <div class="mb-5 p-3 bg-red-50 rounded-lg border border-red-100">
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-red-700">Alasan Penolakan</p>
                        <p class="text-sm text-red-600 mt-0.5">{{ $certificate->rejection_reason }}</p>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('mahasiswa.certificates.update', $certificate) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>
                <label for="name" class="form-label">Nama Sertifikat <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name"
                       value="{{ old('name', $certificate->name) }}"
                       class="form-input @error('name') border-red-500 @enderror"
                       placeholder="Contoh: Sertifikat TOEFL ITP 2024">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Issuer --}}
            <div>
                <label for="issuer" class="form-label">Penyelenggara / Penerbit <span class="text-red-500">*</span></label>
                <input type="text" name="issuer" id="issuer"
                       value="{{ old('issuer', $certificate->issuer) }}"
                       class="form-input @error('issuer') border-red-500 @enderror"
                       placeholder="Contoh: ETS, Google, Coursera">
                @error('issuer')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Level --}}
            <div>
                <label class="form-label">Tingkatan <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-2 mt-1">
                    @foreach($levels as $key => $data)
                        @php
                            $colors = [
                                'lokal'         => 'border-gray-300 peer-checked:border-gray-600 peer-checked:bg-gray-50',
                                'regional'      => 'border-blue-200 peer-checked:border-blue-600 peer-checked:bg-blue-50',
                                'nasional'      => 'border-purple-200 peer-checked:border-purple-600 peer-checked:bg-purple-50',
                                'internasional' => 'border-orange-200 peer-checked:border-orange-600 peer-checked:bg-orange-50',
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
                                   class="peer sr-only"
                                   {{ old('level', $certificate->level) === $key ? 'checked' : '' }}>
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
                <label for="file" class="form-label">Ganti File Sertifikat</label>
                @if($certificate->file)
                    <div class="mb-2 flex items-center gap-2 p-2.5 bg-gray-50 rounded-lg">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <a href="{{ asset('storage/'.$certificate->file) }}" target="_blank"
                           class="text-xs text-primary-600 hover:underline">File saat ini</a>
                        <span class="text-xs text-gray-400 ml-auto">Upload baru untuk mengganti</span>
                    </div>
                @endif
                <div class="border-2 border-dashed border-gray-200 rounded-lg p-4 text-center hover:border-primary-300 transition-colors">
                    <label for="file" class="cursor-pointer">
                        <svg class="w-6 h-6 text-gray-300 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <span class="text-sm text-primary-600 font-medium">Pilih file baru</span>
                        <p class="text-xs text-gray-400 mt-0.5">JPG, PNG, PDF – maks. 5MB</p>
                    </label>
                    <input type="file" name="file" id="file" accept=".jpg,.jpeg,.png,.pdf"
                           class="hidden" onchange="showFileName(this)">
                </div>
                <p class="text-xs text-gray-400 mt-1" id="file-name"></p>
                @error('file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Warning --}}
            <div class="flex items-start gap-3 p-3 bg-yellow-50 rounded-lg">
                <svg class="w-4 h-4 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="text-xs text-yellow-700">Setelah disimpan, status sertifikat akan kembali ke <strong>Menunggu</strong> untuk diverifikasi ulang.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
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
