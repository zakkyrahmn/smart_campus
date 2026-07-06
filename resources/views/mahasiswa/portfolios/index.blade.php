@extends('layouts.mahasiswa')
@section('title', 'Portfolio Saya')
@section('page-title', 'Portfolio Saya')

@section('content')
<div class="py-4">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-500">Tampilkan project terbaikmu dan raih poin</p>
        <a href="{{ route('mahasiswa.portfolios.create') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Portfolio
        </a>
    </div>

    @if($portfolios->isEmpty())
        <div class="card flex flex-col items-center justify-center py-16 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium mb-1">Belum ada portfolio</p>
            <p class="text-sm text-gray-400 mb-4">Tambahkan project pertamamu untuk mendapatkan poin!</p>
            <a href="{{ route('mahasiswa.portfolios.create') }}" class="btn-primary">Tambah Portfolio</a>
        </div>
    @else
        {{-- Stats --}}
        @php
            $approved = $portfolios->where('status', 'approved')->count();
            $pending  = $portfolios->where('status', 'pending')->count();
            $rejected = $portfolios->where('status', 'rejected')->count();
        @endphp
        <div class="grid grid-cols-3 gap-3 mb-5">
            <div class="card p-4 text-center"><p class="text-xl font-bold text-green-600">{{ $approved }}</p><p class="text-xs text-gray-500 mt-0.5">Disetujui</p></div>
            <div class="card p-4 text-center"><p class="text-xl font-bold text-yellow-600">{{ $pending }}</p><p class="text-xs text-gray-500 mt-0.5">Menunggu</p></div>
            <div class="card p-4 text-center"><p class="text-xl font-bold text-red-600">{{ $rejected }}</p><p class="text-xs text-gray-500 mt-0.5">Ditolak</p></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($portfolios as $portfolio)
                @php
                    $catColors = [
                        'personal'  => ['bg' => 'bg-gray-100',  'text' => 'text-gray-700'],
                        'freelance' => ['bg' => 'bg-blue-100',  'text' => 'text-blue-700'],
                        'industri'  => ['bg' => 'bg-green-100', 'text' => 'text-green-700'],
                    ];
                    $cc = $catColors[$portfolio->category] ?? $catColors['personal'];
                @endphp
                <div class="card hover:shadow-md transition-shadow overflow-hidden p-0">
                    {{-- Screenshot --}}
                    @if($portfolio->screenshot)
                        <div class="w-full h-40 overflow-hidden bg-gray-100">
                            <img src="{{ asset('storage/'.$portfolio->screenshot) }}"
                                 alt="{{ $portfolio->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-full h-40 bg-gradient-to-br from-primary-50 to-primary-100 flex items-center justify-center">
                            <svg class="w-12 h-12 text-primary-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif

                    <div class="p-4">
                        {{-- Title + Category --}}
                        <div class="flex items-start gap-2 mb-2">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-900 truncate">{{ $portfolio->title }}</h3>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $cc['bg'] }} {{ $cc['text'] }} flex-shrink-0">
                                {{ $portfolio->category_label }}
                            </span>
                        </div>

                        {{-- Description --}}
                        <p class="text-xs text-gray-500 line-clamp-2 mb-3">{{ $portfolio->description }}</p>

                        {{-- Status --}}
                        <div class="flex items-center justify-between">
                            @if($portfolio->isApproved())
                                <span class="badge-approved">✓ Disetujui • +{{ $portfolio->points }} poin</span>
                            @elseif($portfolio->isRejected())
                                <span class="badge-rejected">✗ Ditolak</span>
                            @else
                                <span class="badge-pending">⏳ Menunggu</span>
                            @endif

                            {{-- Link icons --}}
                            <div class="flex items-center gap-1">
                                @if($portfolio->github_link)
                                    <a href="{{ $portfolio->github_link }}" target="_blank"
                                       class="p-1.5 text-gray-400 hover:text-gray-900 transition-colors" title="GitHub">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                    </a>
                                @endif
                                @if($portfolio->demo_link)
                                    <a href="{{ $portfolio->demo_link }}" target="_blank"
                                       class="p-1.5 text-gray-400 hover:text-primary-600 transition-colors" title="Demo">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(!$portfolio->isApproved())
                                    <a href="{{ route('mahasiswa.portfolios.edit', $portfolio) }}"
                                       class="p-1.5 text-gray-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('mahasiswa.portfolios.destroy', $portfolio) }}"
                                          onsubmit="return confirm('Hapus portfolio ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        {{-- Rejection reason --}}
                        @if($portfolio->isRejected() && $portfolio->rejection_reason)
                            <p class="text-xs text-red-600 mt-2 bg-red-50 rounded px-2 py-1">⚠ {{ $portfolio->rejection_reason }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
