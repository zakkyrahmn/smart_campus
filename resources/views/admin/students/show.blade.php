@extends('layouts.admin')
@section('title', $student->name)
@section('page-title', 'Detail Mahasiswa')
@section('breadcrumb', $student->name)

@section('content')
<div class="py-4 space-y-6">
    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('admin.students.index') }}" class="text-sm text-gray-500 hover:text-primary-600">← Kembali</a>
    </div>

    {{-- Profile Header --}}
    <div class="card flex flex-col sm:flex-row items-start sm:items-center gap-6">
        <div class="w-20 h-20 rounded-2xl bg-primary-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
            @if($student->profile?->photo)
                <img src="{{ asset('storage/'.$student->profile->photo) }}" class="w-full h-full object-cover" alt="">
            @else
                <span class="text-primary-700 text-2xl font-bold">{{ substr($student->name, 0, 1) }}</span>
            @endif
        </div>
        <div class="flex-1">
            <h2 class="text-xl font-bold text-gray-900">{{ $student->name }}</h2>
            <p class="text-gray-500">{{ $student->profile?->nim ?? '-' }} · {{ $student->profile?->program_studi ?? '-' }} · {{ $student->profile?->angkatan ?? '-' }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $student->email }}</p>
            @if($student->profile?->bio)
                <p class="text-sm text-gray-600 mt-2 max-w-xl">{{ $student->profile->bio }}</p>
            @endif
        </div>
        <div class="flex flex-col items-center bg-primary-50 rounded-xl p-4 min-w-[120px]">
            <p class="text-3xl font-bold text-primary-700">{{ number_format($totalPoints) }}</p>
            <p class="text-sm text-primary-500">Total Poin</p>
            <p class="text-xs text-gray-500 mt-1">Rank #{{ $rank }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Skills --}}
        <div class="card">
            <h3 class="font-semibold text-gray-800 mb-3">Skill ({{ $student->skills->count() }})</h3>
            <div class="space-y-2">
                @forelse($student->skills as $skill)
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $skill->name }}</p>
                            <p class="text-xs text-gray-500">{{ $skill->level }}</p>
                        </div>
                        <span class="badge-{{ $skill->status }}">{{ ucfirst($skill->status) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada skill.</p>
                @endforelse
            </div>
        </div>

        {{-- Certificates --}}
        <div class="card">
            <h3 class="font-semibold text-gray-800 mb-3">Sertifikat ({{ $student->certificates->count() }})</h3>
            <div class="space-y-2">
                @forelse($student->certificates as $cert)
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $cert->name }}</p>
                            <p class="text-xs text-gray-500">{{ $cert->issuer }} · {{ $cert->level_label }}</p>
                        </div>
                        <span class="badge-{{ $cert->status }} flex-shrink-0">{{ ucfirst($cert->status) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada sertifikat.</p>
                @endforelse
            </div>
        </div>

        {{-- Portfolios --}}
        <div class="card">
            <h3 class="font-semibold text-gray-800 mb-3">Portfolio ({{ $student->portfolios->count() }})</h3>
            <div class="space-y-2">
                @forelse($student->portfolios as $port)
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $port->title }}</p>
                            <p class="text-xs text-gray-500">{{ $port->category_label }}</p>
                        </div>
                        <span class="badge-{{ $port->status }} flex-shrink-0">{{ ucfirst($port->status) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada portfolio.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Point History --}}
    <div class="card">
        <h3 class="font-semibold text-gray-800 mb-4">Riwayat Poin</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead>
                    <tr>
                        <th class="table-header">Keterangan</th>
                        <th class="table-header">Tipe</th>
                        <th class="table-header">Poin</th>
                        <th class="table-header">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($student->points->sortByDesc('created_at') as $point)
                        <tr>
                            <td class="table-cell">{{ $point->description }}</td>
                            <td class="table-cell">
                                @if($point->type === 'credit')
                                    <span class="badge-approved">+{{ $point->amount }}</span>
                                @else
                                    <span class="badge-rejected">-{{ $point->amount }}</span>
                                @endif
                            </td>
                            <td class="table-cell font-semibold {{ $point->type === 'credit' ? 'text-green-600' : 'text-red-500' }}">
                                {{ $point->type === 'credit' ? '+' : '-' }}{{ $point->amount }}
                            </td>
                            <td class="table-cell text-gray-400 text-xs">{{ $point->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="table-cell text-center text-gray-400">Belum ada riwayat poin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
