@extends('layouts.admin')
@section('title', 'Leaderboard Mahasiswa')
@section('page-title', 'Leaderboard Mahasiswa')
@section('breadcrumb', 'Peringkat mahasiswa berdasarkan total poin')

@section('content')
<div class="py-4 space-y-4">

    {{-- Podium top 3 --}}
    @php $top3 = $students->getCollection()->take(3); @endphp
    @if($students->currentPage() === 1 && $top3->count() > 0)
    <div class="card">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-6">🏆 Top Mahasiswa</h3>
        <div class="flex flex-col sm:flex-row items-end justify-center gap-4">

            {{-- Rank 2 --}}
            @if($top3->count() >= 2)
            @php $s2 = $top3->get(1) @endphp
            <div class="flex flex-col items-center order-1 sm:order-none">
                <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mb-2 ring-4 ring-gray-300">
                    @if($s2->profile?->photo)
                        <img src="{{ asset('storage/'.$s2->profile->photo) }}" class="w-16 h-16 rounded-full object-cover" alt="">
                    @else
                        <span class="text-2xl font-bold text-gray-500">{{ substr($s2->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="bg-gray-100 rounded-t-xl px-6 pt-4 pb-2 text-center w-36" style="height:80px">
                    <div class="w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center mx-auto mb-1">
                        <span class="text-white font-bold text-sm">2</span>
                    </div>
                    <p class="text-xs font-semibold text-gray-700 truncate">{{ $s2->name }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($s2->total_points) }} poin</p>
                </div>
            </div>
            @endif

            {{-- Rank 1 --}}
            @php $s1 = $top3->get(0) @endphp
            <div class="flex flex-col items-center order-first sm:order-none">
                <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mb-2 ring-4 ring-yellow-400">
                    @if($s1->profile?->photo)
                        <img src="{{ asset('storage/'.$s1->profile->photo) }}" class="w-20 h-20 rounded-full object-cover" alt="">
                    @else
                        <span class="text-3xl font-bold text-yellow-600">{{ substr($s1->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="bg-yellow-50 rounded-t-xl px-6 pt-4 pb-2 text-center w-40" style="height:100px">
                    <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center mx-auto mb-1">
                        <span class="text-white font-bold text-sm">1</span>
                    </div>
                    <p class="text-xs font-semibold text-gray-800 truncate">{{ $s1->name }}</p>
                    <p class="text-xs text-yellow-600 font-semibold">{{ number_format($s1->total_points) }} poin</p>
                    <p class="text-xs text-gray-400">{{ $s1->profile?->program_studi ?? '-' }}</p>
                </div>
            </div>

            {{-- Rank 3 --}}
            @if($top3->count() >= 3)
            @php $s3 = $top3->get(2) @endphp
            <div class="flex flex-col items-center order-2 sm:order-none">
                <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center mb-2 ring-4 ring-orange-300">
                    @if($s3->profile?->photo)
                        <img src="{{ asset('storage/'.$s3->profile->photo) }}" class="w-14 h-14 rounded-full object-cover" alt="">
                    @else
                        <span class="text-xl font-bold text-orange-500">{{ substr($s3->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="bg-orange-50 rounded-t-xl px-6 pt-4 pb-2 text-center w-32" style="height:64px">
                    <div class="w-8 h-8 bg-orange-400 rounded-full flex items-center justify-center mx-auto mb-1">
                        <span class="text-white font-bold text-sm">3</span>
                    </div>
                    <p class="text-xs font-semibold text-gray-700 truncate">{{ $s3->name }}</p>
                    <p class="text-xs text-orange-500">{{ number_format($s3->total_points) }} poin</p>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Filter --}}
    <div class="card">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-input" placeholder="Cari nama mahasiswa...">
            </div>
            <div class="sm:w-52">
                <select name="prodi" class="form-input">
                    <option value="">Semua Program Studi</option>
                    @foreach($prodiList as $p)
                        <option value="{{ $p }}" {{ request('prodi') === $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:w-32">
                <select name="limit" class="form-input">
                    <option value="20"  {{ $limit == 20  ? 'selected' : '' }}>20 / hal</option>
                    <option value="50"  {{ $limit == 50  ? 'selected' : '' }}>50 / hal</option>
                    <option value="100" {{ $limit == 100 ? 'selected' : '' }}>100 / hal</option>
                </select>
            </div>
            <button type="submit" class="btn-primary whitespace-nowrap">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Filter
            </button>
            @if(request('search') || request('prodi'))
                <a href="{{ route('admin.leaderboard') }}" class="btn-secondary whitespace-nowrap">Reset</a>
            @endif
        </form>
    </div>

    {{-- Tabel leaderboard --}}
    <div class="card p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">Peringkat Keseluruhan</h3>
            <span class="text-sm text-gray-500">
                {{ number_format($totalActive) }} mahasiswa aktif
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="table-header w-16 text-center">Rank</th>
                        <th class="table-header">Mahasiswa</th>
                        <th class="table-header">NIM</th>
                        <th class="table-header">Program Studi</th>
                        <th class="table-header">Angkatan</th>
                        <th class="table-header text-right">Total Poin</th>
                        <th class="table-header text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50 transition-colors {{ $student->rank <= 3 && $students->currentPage() === 1 ? 'bg-yellow-50/30' : '' }}">
                            <td class="table-cell text-center">
                                @if($student->rank === 1 && $students->currentPage() === 1)
                                    <span class="text-xl">🥇</span>
                                @elseif($student->rank === 2 && $students->currentPage() === 1)
                                    <span class="text-xl">🥈</span>
                                @elseif($student->rank === 3 && $students->currentPage() === 1)
                                    <span class="text-xl">🥉</span>
                                @else
                                    <span class="text-sm font-bold text-gray-400">#{{ $student->rank }}</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        @if($student->profile?->photo)
                                            <img src="{{ asset('storage/'.$student->profile->photo) }}"
                                                 class="w-9 h-9 rounded-full object-cover" alt="">
                                        @else
                                            <span class="text-primary-700 text-sm font-semibold">
                                                {{ substr($student->name, 0, 1) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $student->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $student->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-cell font-mono text-xs">{{ $student->profile?->nim ?? '-' }}</td>
                            <td class="table-cell text-sm">{{ $student->profile?->program_studi ?? '-' }}</td>
                            <td class="table-cell text-sm">{{ $student->profile?->angkatan ?? '-' }}</td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Progress bar visual --}}
                                    @php
                                        $maxPts = $students->first()?->total_points ?: 1;
                                        $pct = min(100, round($student->total_points / $maxPts * 100));
                                    @endphp
                                    <div class="w-20 bg-gray-100 rounded-full h-1.5 hidden sm:block">
                                        <div class="bg-primary-500 h-1.5 rounded-full"
                                             style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="font-bold text-primary-600 tabular-nums">
                                        {{ number_format($student->total_points) }}
                                    </span>
                                    <span class="text-xs text-gray-400">poin</span>
                                </div>
                            </td>
                            <td class="table-cell text-center">
                                <a href="{{ route('admin.students.show', $student->id) }}"
                                   class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                <svg class="w-10 h-10 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                Belum ada data leaderboard.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
