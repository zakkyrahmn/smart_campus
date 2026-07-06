@extends('layouts.mahasiswa')
@section('title', $opportunity->title)
@section('page-title', 'Detail Opportunity')

@section('content')
<div class="py-4">

    <div class="max-w-3xl">

        {{-- Back --}}
        <a href="{{ route('mahasiswa.opportunities.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-primary-600 mb-5 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Opportunity
        </a>

        {{-- Main Card --}}
        <div class="card mb-4">

            {{-- Category + Status --}}
            @php
                $catColors = [
                    'magang'    => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700'],
                    'seminar'   => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
                    'workshop'  => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
                    'kompetisi' => ['bg' => 'bg-red-100',    'text' => 'text-red-700'],
                    'volunteer' => ['bg' => 'bg-green-100',  'text' => 'text-green-700'],
                ];
                $cc = $catColors[$opportunity->category] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
                $isExpired = $opportunity->isExpired();
            @endphp

            <div class="flex items-center gap-2 mb-4 flex-wrap">
                <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-semibold {{ $cc['bg'] }} {{ $cc['text'] }}">
                    {{ $opportunity->category_label }}
                </span>
                @if($isExpired)
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium bg-gray-100 text-gray-500">
                        ⏰ Sudah Berakhir
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium bg-green-100 text-green-700">
                        ✓ Masih Berlangsung
                    </span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="text-xl font-bold text-gray-900 mb-4">{{ $opportunity->title }}</h1>

            {{-- Meta Info --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">

                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Penyelenggara</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $opportunity->organizer }}</p>
                    </div>
                </div>

                @if($opportunity->location)
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Lokasi</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $opportunity->location }}</p>
                        </div>
                    </div>
                @endif

                @if($opportunity->start_date)
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Tanggal Pelaksanaan</p>
                            <p class="text-sm font-semibold text-gray-900">
                                {{ $opportunity->start_date->format('d M Y') }}
                                @if($opportunity->end_date && $opportunity->end_date != $opportunity->start_date)
                                    – {{ $opportunity->end_date->format('d M Y') }}
                                @endif
                            </p>
                        </div>
                    </div>
                @endif

                @if($opportunity->deadline)
                    <div class="flex items-center gap-3 p-3 {{ $isExpired ? 'bg-red-50' : 'bg-orange-50' }} rounded-lg">
                        <div class="w-8 h-8 {{ $isExpired ? 'bg-red-100' : 'bg-orange-100' }} rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 {{ $isExpired ? 'text-red-600' : 'text-orange-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs {{ $isExpired ? 'text-red-400' : 'text-orange-400' }}">Batas Pendaftaran</p>
                            <p class="text-sm font-semibold {{ $isExpired ? 'text-red-700' : 'text-orange-700' }}">
                                {{ $opportunity->deadline->format('d M Y') }}
                                @if(!$isExpired)
                                    <span class="text-xs font-normal">
                                        ({{ $opportunity->deadline->diffForHumans() }})
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Description --}}
            @if($opportunity->description)
                <div>
                    <h2 class="text-sm font-semibold text-gray-700 mb-2">Deskripsi</h2>
                    <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $opportunity->description }}</div>
                </div>
            @endif
        </div>

        {{-- CTA --}}
        @if($opportunity->link)
            <div class="card border-primary-100 {{ $isExpired ? 'opacity-60' : '' }}">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-0.5">
                            {{ $isExpired ? 'Pendaftaran Telah Ditutup' : 'Tertarik? Daftar Sekarang!' }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ $isExpired
                                ? 'Deadline pendaftaran untuk opportunity ini sudah lewat.'
                                : 'Klik tombol di samping untuk mengunjungi halaman pendaftaran resmi.' }}
                        </p>
                    </div>
                    @if(!$isExpired)
                        <a href="{{ $opportunity->link }}" target="_blank" rel="noopener noreferrer"
                           class="btn-primary flex-shrink-0">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            Daftar Sekarang
                        </a>
                    @endif
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
