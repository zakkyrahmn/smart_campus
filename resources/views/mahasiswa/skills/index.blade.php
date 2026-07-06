@extends('layouts.mahasiswa')
@section('title', 'Skill Saya')
@section('page-title', 'Skill Saya')

@section('content')
<div class="py-4">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="text-sm text-gray-500 mt-0.5">Kelola dan tambahkan skill yang kamu miliki</p>
        </div>
        <a href="{{ route('mahasiswa.skills.create') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Skill
        </a>
    </div>

    @if($skills->isEmpty())
        <div class="card flex flex-col items-center justify-center py-16 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium mb-1">Belum ada skill</p>
            <p class="text-sm text-gray-400 mb-4">Tambahkan skill pertamamu untuk meningkatkan poin!</p>
            <a href="{{ route('mahasiswa.skills.create') }}" class="btn-primary">Tambah Skill Sekarang</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($skills as $skill)
                @php
                    $levelColors = [
                        'Beginner'     => 'bg-gray-100 text-gray-700',
                        'Intermediate' => 'bg-blue-100 text-blue-700',
                        'Advanced'     => 'bg-purple-100 text-purple-700',
                        'Expert'       => 'bg-orange-100 text-orange-700',
                    ];
                    $levelColor = $levelColors[$skill->level] ?? 'bg-gray-100 text-gray-700';
                @endphp
                <div class="card hover:shadow-md transition-shadow relative overflow-hidden">
                    {{-- Status indicator strip --}}
                    <div class="absolute top-0 left-0 right-0 h-1 rounded-t-xl
                        {{ $skill->isApproved() ? 'bg-green-400' : ($skill->isRejected() ? 'bg-red-400' : 'bg-yellow-400') }}">
                    </div>

                    <div class="flex items-start justify-between mt-1">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 truncate">{{ $skill->name }}</h3>
                            <div class="flex items-center gap-2 mt-1.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $levelColor }}">
                                    {{ $skill->level }}
                                </span>
                                @if($skill->isApproved())
                                    <span class="badge-approved">✓ Disetujui</span>
                                @elseif($skill->isRejected())
                                    <span class="badge-rejected">✗ Ditolak</span>
                                @else
                                    <span class="badge-pending">⏳ Menunggu</span>
                                @endif
                            </div>
                        </div>
                        {{-- Actions --}}
                        @if(!$skill->isApproved())
                            <div class="flex items-center gap-1 ml-2 flex-shrink-0">
                                <a href="{{ route('mahasiswa.skills.edit', $skill) }}"
                                   class="p-1.5 text-gray-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('mahasiswa.skills.destroy', $skill) }}"
                                      onsubmit="return confirm('Hapus skill ini?')">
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

                    {{-- Rejection reason --}}
                    @if($skill->isRejected() && $skill->rejection_reason)
                        <div class="mt-3 p-2.5 bg-red-50 rounded-lg border border-red-100">
                            <p class="text-xs text-red-600 font-medium mb-0.5">Alasan penolakan:</p>
                            <p class="text-xs text-red-700">{{ $skill->rejection_reason }}</p>
                        </div>
                    @endif

                    {{-- Proof link --}}
                    @if($skill->proof)
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            <a href="{{ asset('storage/'.$skill->proof) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 text-xs text-primary-600 hover:text-primary-700">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                                Lihat Bukti
                            </a>
                        </div>
                    @endif

                    {{-- Approved info --}}
                    @if($skill->isApproved() && $skill->approved_at)
                        <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-xs text-gray-400">Disetujui {{ $skill->approved_at->format('d M Y') }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
