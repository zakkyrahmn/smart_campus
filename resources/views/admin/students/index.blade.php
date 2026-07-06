@extends('layouts.admin')
@section('title', 'Data Mahasiswa')
@section('page-title', 'Data Mahasiswa')
@section('breadcrumb', 'Kelola data dan profil mahasiswa')

@section('content')
<div class="py-4 space-y-4">

    {{-- Statistik jumlah mahasiswa --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="card flex items-center gap-4">
            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($totalMahasiswa) }}</p>
                <p class="text-sm text-gray-500">Total Mahasiswa</p>
            </div>
        </div>

        <div class="card flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($filteredCount) }}</p>
                <p class="text-sm text-gray-500">
                    {{ request()->hasAny(['search', 'prodi', 'skill']) ? 'Hasil Filter' : 'Mahasiswa Aktif' }}
                </p>
            </div>
        </div>

        <div class="card flex items-center gap-4">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($skillList->count()) }}</p>
                <p class="text-sm text-gray-500">Kompetensi Tersedia</p>
            </div>
        </div>
    </div>

    {{-- Filter bar --}}
    <div class="card">
        <form method="GET" class="flex flex-col gap-3">
            <div class="flex flex-col sm:flex-row gap-3">
                {{-- Search nama --}}
                <div class="flex-1">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-input" placeholder="Cari nama mahasiswa...">
                </div>
                {{-- Filter prodi --}}
                <div class="sm:w-56">
                    <label class="form-label">Program Studi</label>
                    <select name="prodi" class="form-input">
                        <option value="">Semua Program Studi</option>
                        @foreach($prodiList as $prodi)
                            <option value="{{ $prodi }}" {{ request('prodi') === $prodi ? 'selected' : '' }}>
                                {{ $prodi }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                {{-- Search kompetensi/skill --}}
                <div class="flex-1" x-data="{ open: false, query: '{{ request('skill') }}' }">
                    <label class="form-label">Kompetensi / Skill</label>
                    <div class="relative">
                        <input type="text" name="skill"
                               x-model="query"
                               @focus="open = true"
                               @click.outside="open = false"
                               class="form-input pr-10"
                               placeholder="Cari berdasarkan kompetensi..."
                               autocomplete="off">
                        {{--  --}}
                        {{-- Dropdown suggestion --}}
                        <div x-show="open && query.length > 0"
                             class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                            @foreach($skillList as $sk)
                                <button type="button"
                                        x-show="'{{ strtolower($sk) }}'.includes(query.toLowerCase())"
                                        @click="query = '{{ $sk }}'; open = false"
                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">
                                    {{ $sk }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
                {{-- Tombol aksi --}}
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary whitespace-nowrap">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Cari
                    </button>
                    @if(request()->hasAny(['search', 'prodi', 'skill']))
                        <a href="{{ route('admin.students.index') }}" class="btn-secondary whitespace-nowrap">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Active filters badge --}}
        @if(request()->hasAny(['search', 'prodi', 'skill']))
            <div class="mt-3 flex flex-wrap gap-2">
                @if(request('search'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary-50 text-primary-700 text-xs font-medium rounded-full">
                        Nama: {{ request('search') }}
                    </span>
                @endif
                @if(request('prodi'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary-50 text-primary-700 text-xs font-medium rounded-full">
                        Prodi: {{ request('prodi') }}
                    </span>
                @endif
                @if(request('skill'))
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded-full">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                        Kompetensi: {{ request('skill') }}
                    </span>
                @endif
                <span class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full">
                    {{ number_format($filteredCount) }} mahasiswa ditemukan
                </span>
            </div>
        @endif
    </div>

    {{-- Table --}}
    <div class="card p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">Daftar Mahasiswa</h3>
            <span class="text-sm text-gray-500">
                Menampilkan {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }}
                dari {{ number_format($filteredCount) }} mahasiswa
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="table-header">Mahasiswa</th>
                        <th class="table-header">NIM</th>
                        <th class="table-header">Program Studi</th>
                        <th class="table-header">Angkatan</th>
                        <th class="table-header">Total Poin</th>
                        <th class="table-header">Status</th>
                        <th class="table-header">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50 transition-colors">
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
                            <td class="table-cell">{{ $student->profile?->program_studi ?? '-' }}</td>
                            <td class="table-cell">{{ $student->profile?->angkatan ?? '-' }}</td>
                            <td class="table-cell">
                                <span class="font-semibold text-primary-600">{{ number_format($student->total_pts) }}</span>
                                <span class="text-xs text-gray-400 ml-1">poin</span>
                            </td>
                            <td class="table-cell">
                                @if($student->is_active)
                                    <span class="badge-approved">Aktif</span>
                                @else
                                    <span class="badge-rejected">Nonaktif</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.students.show', $student) }}"
                                       class="text-primary-600 hover:text-primary-800 text-sm font-medium">Detail</a>
                                    <form method="POST" action="{{ route('admin.students.toggle-active', $student) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="text-sm {{ $student->is_active ? 'text-red-500 hover:text-red-700' : 'text-green-600 hover:text-green-800' }}">
                                            {{ $student->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                <svg class="w-10 h-10 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Tidak ada mahasiswa ditemukan.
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
