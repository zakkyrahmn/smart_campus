@extends('layouts.mahasiswa')
@section('title', 'Leaderboard')
@section('page-title', 'Leaderboard')

@section('content')
<div class="py-4">

    {{-- My Rank Card --}}
    <div class="card mb-6 bg-gradient-to-r from-primary-600 to-primary-700 text-white border-0">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                    <span class="text-2xl font-bold">#{{ $userRank }}</span>
                </div>
                <div>
                    <p class="text-primary-200 text-sm">Posisimu di leaderboard</p>
                    <p class="font-bold text-xl">{{ auth()->user()->name }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold">{{ number_format($userPoints) }}</p>
                <p class="text-primary-200 text-sm">Total Poin</p>
            </div>
        </div>
    </div>

    {{-- Leaderboard Table --}}
    <div class="card p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">Top Mahasiswa</h3>
            <p class="text-sm text-gray-500 mt-0.5">Ranking berdasarkan total poin yang terkumpul</p>
        </div>

        @if($leaderboard->isEmpty())
            <div class="py-16 text-center">
                <p class="text-gray-400">Belum ada data leaderboard.</p>
            </div>
        @else
            {{-- Top 3 podium --}}
            @php $top3 = $leaderboard->take(3); @endphp
            @if($top3->count() >= 3)
                <div class="px-6 pt-6 pb-4 bg-gray-50 border-b border-gray-100">
                    <div class="flex items-end justify-center gap-4">

                        {{-- 2nd --}}
                        @php $second = $top3->get(1); @endphp
                        @if($second)
                        <div class="flex flex-col items-center gap-2 flex-1">
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden">
                                @if($second->profile?->photo)
                                    <img src="{{ asset('storage/'.$second->profile->photo) }}" class="w-full h-full object-cover" alt="">
                                @else
                                    <span class="text-gray-600 font-bold">{{ substr($second->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="w-20 h-16 bg-gray-400 rounded-t-lg flex items-center justify-center">
                                <span class="text-white font-bold text-xl">2</span>
                            </div>
                            <div class="text-center">
                                <p class="text-sm font-semibold text-gray-900 truncate max-w-[80px]">{{ explode(' ', $second->name)[0] }}</p>
                                <p class="text-xs text-gray-500">{{ number_format($second->total_points) }} poin</p>
                            </div>
                        </div>
                        @endif

                        {{-- 1st --}}
                        @php $first = $top3->get(0); @endphp
                        @if($first)
                        <div class="flex flex-col items-center gap-2 flex-1">
                            <div class="text-2xl">👑</div>
                            <div class="w-14 h-14 bg-yellow-400 rounded-full flex items-center justify-center overflow-hidden ring-4 ring-yellow-300">
                                @if($first->profile?->photo)
                                    <img src="{{ asset('storage/'.$first->profile->photo) }}" class="w-full h-full object-cover" alt="">
                                @else
                                    <span class="text-yellow-900 font-bold text-lg">{{ substr($first->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="w-20 h-24 bg-yellow-400 rounded-t-lg flex items-center justify-center">
                                <span class="text-yellow-900 font-bold text-2xl">1</span>
                            </div>
                            <div class="text-center">
                                <p class="text-sm font-bold text-gray-900 truncate max-w-[80px]">{{ explode(' ', $first->name)[0] }}</p>
                                <p class="text-xs text-yellow-600 font-semibold">{{ number_format($first->total_points) }} poin</p>
                            </div>
                        </div>
                        @endif

                        {{-- 3rd --}}
                        @php $third = $top3->get(2); @endphp
                        @if($third)
                        <div class="flex flex-col items-center gap-2 flex-1">
                            <div class="w-12 h-12 bg-orange-200 rounded-full flex items-center justify-center overflow-hidden">
                                @if($third->profile?->photo)
                                    <img src="{{ asset('storage/'.$third->profile->photo) }}" class="w-full h-full object-cover" alt="">
                                @else
                                    <span class="text-orange-700 font-bold">{{ substr($third->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="w-20 h-10 bg-orange-400 rounded-t-lg flex items-center justify-center">
                                <span class="text-white font-bold text-xl">3</span>
                            </div>
                            <div class="text-center">
                                <p class="text-sm font-semibold text-gray-900 truncate max-w-[80px]">{{ explode(' ', $third->name)[0] }}</p>
                                <p class="text-xs text-gray-500">{{ number_format($third->total_points) }} poin</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Full list --}}
            <div class="divide-y divide-gray-50">
                @foreach($leaderboard as $index => $student)
                    @php $rank = $index + 1; $isMe = $student->id === auth()->id(); @endphp
                    <div class="flex items-center gap-4 px-6 py-3.5 {{ $isMe ? 'bg-primary-50' : 'hover:bg-gray-50' }} transition-colors">

                        {{-- Rank --}}
                        <div class="w-8 text-center flex-shrink-0">
                            @if($rank === 1)
                                <span class="text-lg">🥇</span>
                            @elseif($rank === 2)
                                <span class="text-lg">🥈</span>
                            @elseif($rank === 3)
                                <span class="text-lg">🥉</span>
                            @else
                                <span class="text-sm font-semibold {{ $isMe ? 'text-primary-700' : 'text-gray-400' }}">#{{ $rank }}</span>
                            @endif
                        </div>

                        {{-- Avatar --}}
                        <div class="w-9 h-9 rounded-full flex items-center justify-center overflow-hidden flex-shrink-0
                            {{ $isMe ? 'bg-primary-200 ring-2 ring-primary-400' : 'bg-gray-100' }}">
                            @if($student->profile?->photo)
                                <img src="{{ asset('storage/'.$student->profile->photo) }}" class="w-full h-full object-cover" alt="">
                            @else
                                <span class="{{ $isMe ? 'text-primary-800' : 'text-gray-600' }} font-semibold text-sm">{{ substr($student->name, 0, 1) }}</span>
                            @endif
                        </div>

                        {{-- Name + info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold {{ $isMe ? 'text-primary-700' : 'text-gray-900' }} truncate">
                                {{ $student->name }}
                                @if($isMe) <span class="text-xs font-normal text-primary-500">(Kamu)</span> @endif
                            </p>
                            @if($student->profile?->program_studi)
                                <p class="text-xs text-gray-400 truncate">{{ $student->profile->program_studi }}
                                    @if($student->profile->angkatan)
                                        · {{ $student->profile->angkatan }}
                                    @endif
                                </p>
                            @endif
                        </div>

                        {{-- Points --}}
                        <div class="text-right flex-shrink-0">
                            <p class="font-bold {{ $isMe ? 'text-primary-600' : 'text-gray-900' }}">
                                {{ number_format($student->total_points) }}
                            </p>
                            <p class="text-xs text-gray-400">poin</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
