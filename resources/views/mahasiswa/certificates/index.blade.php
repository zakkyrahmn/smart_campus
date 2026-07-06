@extends('layouts.mahasiswa')
@section('title', 'Sertifikat Saya')
@section('page-title', 'Sertifikat Saya')

@section('content')
<div class="py-4">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-500">Kelola sertifikat dan prestasi kamu</p>
        <a href="{{ route('mahasiswa.certificates.create') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Upload Sertifikat
        </a>
    </div>

    @if($certificates->isEmpty())
        <div class="card flex flex-col items-center justify-center py-16 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium mb-1">Belum ada sertifikat</p>
            <p class="text-sm text-gray-400 mb-4">Upload sertifikatmu untuk mendapatkan poin ekstra!</p>
            <a href="{{ route('mahasiswa.certificates.create') }}" class="btn-primary">Upload Sertifikat</a>
        </div>
    @else
        {{-- Stats bar --}}
        @php
            $approved = $certificates->where('status', 'approved')->count();
            $pending  = $certificates->where('status', 'pending')->count();
            $rejected = $certificates->where('status', 'rejected')->count();
        @endphp
        <div class="grid grid-cols-3 gap-3 mb-5">
            <div class="card p-4 text-center border-green-100">
                <p class="text-xl font-bold text-green-600">{{ $approved }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Disetujui</p>
            </div>
            <div class="card p-4 text-center border-yellow-100">
                <p class="text-xl font-bold text-yellow-600">{{ $pending }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Menunggu</p>
            </div>
            <div class="card p-4 text-center border-red-100">
                <p class="text-xl font-bold text-red-600">{{ $rejected }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Ditolak</p>
            </div>
        </div>

        <div class="space-y-3">
            @foreach($certificates as $cert)
                @php
                    $levelColors = [
                        'lokal'         => ['bg' => 'bg-gray-100',   'text' => 'text-gray-700',   'border' => 'border-gray-200'],
                        'regional'      => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700',   'border' => 'border-blue-200'],
                        'nasional'      => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'border' => 'border-purple-200'],
                        'internasional' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'border' => 'border-orange-200'],
                    ];
                    $lc = $levelColors[$cert->level] ?? $levelColors['lokal'];
                @endphp
                <div class="card hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-4">
                        {{-- Icon --}}
                        <div class="w-12 h-12 {{ $lc['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 {{ $lc['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-semibold text-gray-900 truncate">{{ $cert->name }}</h3>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $lc['bg'] }} {{ $lc['text'] }}">
                                    {{ $cert->level_label }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 mt-0.5">{{ $cert->issuer }}</p>
                            <div class="flex items-center gap-3 mt-1.5">
                                @if($cert->isApproved())
                                    <span class="badge-approved">✓ Disetujui • +{{ $cert->points }} poin</span>
                                @elseif($cert->isRejected())
                                    <span class="badge-rejected">✗ Ditolak</span>
                                @else
                                    <span class="badge-pending">⏳ Menunggu Verifikasi</span>
                                @endif
                                @if($cert->file)
                                    <a href="{{ asset('storage/'.$cert->file) }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-xs text-primary-600 hover:underline">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        Lihat File
                                    </a>
                                @endif
                            </div>
                            @if($cert->isRejected() && $cert->rejection_reason)
                                <p class="text-xs text-red-600 mt-1.5 bg-red-50 rounded px-2 py-1">⚠ {{ $cert->rejection_reason }}</p>
                            @endif
                        </div>

                        {{-- Actions --}}
                        @if(!$cert->isApproved())
                            <div class="flex items-center gap-1 flex-shrink-0">
                                <a href="{{ route('mahasiswa.certificates.edit', $cert) }}"
                                   class="p-1.5 text-gray-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('mahasiswa.certificates.destroy', $cert) }}"
                                      onsubmit="return confirm('Hapus sertifikat ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
