@extends('layouts.mahasiswa')
@section('title', 'Reward')
@section('page-title', 'Reward')

@section('content')
<div class="py-4 space-y-6">

    {{-- Points Summary --}}
    <div class="card bg-gradient-to-r from-primary-600 to-primary-700 text-white border-0">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <div>
                <p class="text-primary-200 text-sm">Poin Kamu Saat Ini</p>
                <p class="text-4xl font-bold">{{ number_format($totalPoints) }}</p>
                <p class="text-primary-200 text-xs mt-0.5">Gunakan poinmu untuk klaim reward menarik</p>
            </div>
        </div>
    </div>

    {{-- Available Rewards --}}
    <div>
        <h2 class="text-base font-semibold text-gray-900 mb-3">Reward Tersedia</h2>

        @if($rewards->isEmpty())
            <div class="card flex flex-col items-center justify-center py-12 text-center">
                <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                    </svg>
                </div>
                <p class="text-gray-500 font-medium">Belum ada reward tersedia</p>
                <p class="text-sm text-gray-400 mt-1">Pantau terus, reward baru akan segera hadir!</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($rewards as $reward)
                    @php $canClaim = $totalPoints >= $reward->points_required; @endphp
                    <div class="card hover:shadow-md transition-shadow overflow-hidden p-0
                        {{ !$canClaim ? 'opacity-80' : '' }}">

                        {{-- Image --}}
                        @if($reward->image)
                            <div class="w-full h-36 overflow-hidden bg-gray-50">
                                <img src="{{ asset('storage/'.$reward->image) }}" alt="{{ $reward->name }}"
                                     class="w-full h-full object-cover {{ !$canClaim ? 'grayscale' : '' }}">
                            </div>
                        @else
                            <div class="w-full h-36 bg-gradient-to-br from-primary-50 to-primary-100 flex items-center justify-center">
                                <svg class="w-12 h-12 text-primary-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                </svg>
                            </div>
                        @endif

                        <div class="p-4">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $reward->name }}</h3>
                                <span class="text-xs text-gray-400 flex-shrink-0">Stok: {{ $reward->stock }}</span>
                            </div>

                            @if($reward->description)
                                <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ $reward->description }}</p>
                            @endif

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                    <span class="font-bold text-primary-600">{{ number_format($reward->points_required) }}</span>
                                    <span class="text-xs text-gray-400">poin</span>
                                </div>

                                @if($canClaim)
                                    <form method="POST" action="{{ route('mahasiswa.rewards.claim', $reward) }}">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('Klaim reward \'{{ addslashes($reward->name) }}\' dengan {{ number_format($reward->points_required) }} poin?')"
                                                class="px-3 py-1.5 bg-primary-600 text-white rounded-lg text-xs font-semibold hover:bg-primary-700 transition-colors">
                                            Klaim
                                        </button>
                                    </form>
                                @else
                                    <div class="text-right">
                                        <span class="text-xs text-gray-400">Butuh</span>
                                        <span class="text-xs font-semibold text-red-500 block">
                                            +{{ number_format($reward->points_required - $totalPoints) }} poin lagi
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Progress bar --}}
                            @if(!$canClaim)
                                <div class="mt-3">
                                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                                        <div class="bg-primary-400 h-1.5 rounded-full"
                                             style="width: {{ min(100, ($totalPoints / $reward->points_required) * 100) }}%"></div>
                                    </div>
                                    <p class="text-xs text-gray-400 mt-1 text-right">{{ number_format($totalPoints) }} / {{ number_format($reward->points_required) }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Claim History --}}
    @if($history->isNotEmpty())
        <div>
            <h2 class="text-base font-semibold text-gray-900 mb-3">Riwayat Klaim</h2>
            <div class="card p-0 overflow-hidden">
                <div class="divide-y divide-gray-50">
                    @foreach($history as $claim)
                        <div class="flex items-center gap-4 px-6 py-3.5">
                            <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $claim->reward->name ?? '–' }}</p>
                                <p class="text-xs text-gray-400">{{ $claim->claimed_at?->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-semibold text-red-500">-{{ number_format($claim->points_spent) }} poin</p>
                                @if($claim->status === 'approved')
                                    <span class="badge-approved text-xs">Disetujui</span>
                                @elseif($claim->status === 'rejected')
                                    <span class="badge-rejected text-xs">Ditolak</span>
                                @else
                                    <span class="badge-pending text-xs">Menunggu</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
