@extends('layouts.mahasiswa')
@section('title', 'Opportunity')
@section('page-title', 'Opportunity')

@section('content')
<div class="py-4">

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('mahasiswa.opportunities.index') }}" class="mb-6">
        <div class="flex flex-col sm:flex-row gap-3">
            {{-- Search --}}
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul atau penyelenggara..."
                       class="form-input pl-10">
            </div>

            {{-- Category Filter --}}
            <select name="category" class="form-input sm:w-44" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            {{-- Search button --}}
            <button type="submit" class="btn-primary sm:w-auto whitespace-nowrap">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                </svg>
                Cari
            </button>
        </div>

        {{-- Active filters --}}
        @if(request('search') || request('category'))
            <div class="flex items-center gap-2 mt-3">
                <span class="text-xs text-gray-500">Filter aktif:</span>
                @if(request('search'))
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-primary-100 text-primary-700 rounded-full text-xs">
                        "{{ request('search') }}"
                        <a href="{{ route('mahasiswa.opportunities.index', array_merge(request()->except('search'), [])) }}" class="hover:text-primary-900">×</a>
                    </span>
                @endif
                @if(request('category'))
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-primary-100 text-primary-700 rounded-full text-xs">
                        {{ $categories[request('category')] ?? request('category') }}
                        <a href="{{ route('mahasiswa.opportunities.index', array_merge(request()->except('category'), [])) }}" class="hover:text-primary-900">×</a>
                    </span>
                @endif
                <a href="{{ route('mahasiswa.opportunities.index') }}" class="text-xs text-gray-400 hover:text-red-500">Reset semua</a>
            </div>
        @endif
    </form>

    {{-- Results count --}}
    <p class="text-sm text-gray-500 mb-4">
        Menampilkan <strong class="text-gray-900">{{ $opportunities->total() }}</strong> opportunity
    </p>

    @if($opportunities->isEmpty())
        <div class="card flex flex-col items-center justify-center py-16 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium mb-1">Tidak ada opportunity ditemukan</p>
            @if(request('search') || request('category'))
                <p class="text-sm text-gray-400 mb-3">Coba ubah filter pencarianmu</p>
                <a href="{{ route('mahasiswa.opportunities.index') }}" class="btn-secondary">Reset Filter</a>
            @else
                <p class="text-sm text-gray-400">Opportunity baru akan ditampilkan di sini</p>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($opportunities as $opp)
                @php
                    $catColors = [
                        'magang'    => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700',   'ring' => 'ring-blue-200'],
                        'seminar'   => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'ring' => 'ring-purple-200'],
                        'workshop'  => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'ring' => 'ring-orange-200'],
                        'kompetisi' => ['bg' => 'bg-red-100',    'text' => 'text-red-700',    'ring' => 'ring-red-200'],
                        'volunteer' => ['bg' => 'bg-green-100',  'text' => 'text-green-700',  'ring' => 'ring-green-200'],
                    ];
                    $cc = $catColors[$opp->category] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'ring' => 'ring-gray-200'];
                    $isExpired = $opp->isExpired();
                @endphp
                <a href="{{ route('mahasiswa.opportunities.show', $opp) }}"
                   class="card hover:shadow-md transition-shadow group flex flex-col {{ $isExpired ? 'opacity-60' : '' }}">

                    {{-- Header --}}
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ $cc['bg'] }} {{ $cc['text'] }}">
                            {{ $opp->category_label }}
                        </span>
                        @if($isExpired)
                            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">Berakhir</span>
                        @elseif($opp->deadline)
                            <span class="text-xs text-gray-500 flex-shrink-0">
                                Deadline: {{ $opp->deadline->format('d M Y') }}
                            </span>
                        @endif
                    </div>

                    {{-- Title --}}
                    <h3 class="font-semibold text-gray-900 group-hover:text-primary-700 transition-colors line-clamp-2 flex-1 mb-2">
                        {{ $opp->title }}
                    </h3>

                    {{-- Organizer --}}
                    <p class="text-sm text-gray-500 mb-3">
                        <span class="font-medium">{{ $opp->organizer }}</span>
                        @if($opp->location)
                            · {{ $opp->location }}
                        @endif
                    </p>

                    {{-- Description preview --}}
                    @if($opp->description)
                        <p class="text-xs text-gray-400 line-clamp-2 mb-3">{{ $opp->description }}</p>
                    @endif

                    {{-- Footer --}}
                    <div class="flex items-center justify-between mt-auto pt-3 border-t border-gray-100">
                        @if($opp->start_date)
                            <p class="text-xs text-gray-400">
                                {{ $opp->start_date->format('d M Y') }}
                                @if($opp->end_date)
                                    – {{ $opp->end_date->format('d M Y') }}
                                @endif
                            </p>
                        @else
                            <span></span>
                        @endif
                        <span class="text-xs text-primary-600 font-medium group-hover:underline">Lihat Detail →</span>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($opportunities->hasPages())
            <div class="mt-6">
                {{ $opportunities->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
