@extends('layouts.admin')
@section('title', 'Verifikasi')
@section('page-title', 'Verifikasi Pengajuan')
@section('breadcrumb', 'Approve atau tolak skill, sertifikat, dan portfolio')

@section('content')
<div class="py-4 space-y-4">

    {{-- Filter tabs --}}
    <div class="flex items-center gap-2 flex-wrap">
        @php
            $tabs = [
                'all'         => 'Semua (' . ($counts['skills'] + $counts['certificates'] + $counts['portfolios']) . ')',
                'skill'       => 'Skill (' . $counts['skills'] . ')',
                'certificate' => 'Sertifikat (' . $counts['certificates'] . ')',
                'portfolio'   => 'Portfolio (' . $counts['portfolios'] . ')',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.verification.index', ['type' => $key]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $type === $key ? 'bg-primary-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Verification modal component --}}
    <div x-data="verifyModal()" id="verify-modal"
         x-show="open"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
         x-cloak>
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-xl" @click.stop>
            <h3 class="font-semibold text-gray-900 mb-1" x-text="title"></h3>
            <p class="text-sm text-gray-500 mb-4" x-text="subtitle"></p>

            <form :action="formAction" method="POST">
                @csrf
                <input type="hidden" name="action" :value="action">

                <div x-show="action === 'reject'" class="mb-4">
                    <label class="form-label">Alasan Penolakan <span class="text-red-500">*</span></label>
                    <textarea name="rejection_reason" rows="3" class="form-input"
                              placeholder="Jelaskan alasan penolakan..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="open = false" class="btn-secondary flex-1">Batal</button>
                    <button type="submit"
                            :class="action === 'approve' ? 'btn-success flex-1' : 'btn-danger flex-1'">
                        <span x-text="action === 'approve' ? 'Ya, Setujui' : 'Ya, Tolak'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Skills --}}
    @if($skills->isNotEmpty())
        <div class="card">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
                Skill Pending ({{ $skills->count() }})
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="table-header">Mahasiswa</th>
                            <th class="table-header">Nama Skill</th>
                            <th class="table-header">Level</th>
                            <th class="table-header">Bukti</th>
                            <th class="table-header">Diajukan</th>
                            <th class="table-header">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($skills as $skill)
                            <tr class="hover:bg-gray-50">
                                <td class="table-cell">
                                    <p class="font-medium">{{ $skill->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $skill->user->profile?->program_studi }}</p>
                                </td>
                                <td class="table-cell font-medium">{{ $skill->name }}</td>
                                <td class="table-cell">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-purple-100 text-purple-700">
                                        {{ $skill->level }}
                                    </span>
                                </td>
                                <td class="table-cell">
                                    @if($skill->proof)
                                        <a href="{{ asset('storage/'.$skill->proof) }}" target="_blank"
                                           class="text-primary-600 hover:underline text-sm">Lihat Bukti</a>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="table-cell text-xs text-gray-400">{{ $skill->created_at->diffForHumans() }}</td>
                                <td class="table-cell">
                                    <div class="flex gap-2">
                                        <button @click="openModal('approve', 'Setujui Skill', '{{ $skill->name }} oleh {{ $skill->user->name }}', '{{ route('admin.verification.skill', $skill) }}')"
                                                class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium hover:bg-green-200">
                                            ✓ Setujui
                                        </button>
                                        <button @click="openModal('reject', 'Tolak Skill', '{{ $skill->name }} oleh {{ $skill->user->name }}', '{{ route('admin.verification.skill', $skill) }}')"
                                                class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-medium hover:bg-red-200">
                                            ✗ Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Certificates --}}
    @if($certificates->isNotEmpty())
        <div class="card">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                Sertifikat Pending ({{ $certificates->count() }})
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="table-header">Mahasiswa</th>
                            <th class="table-header">Nama Sertifikat</th>
                            <th class="table-header">Penyelenggara</th>
                            <th class="table-header">Tingkatan</th>
                            <th class="table-header">Poin</th>
                            <th class="table-header">File</th>
                            <th class="table-header">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($certificates as $cert)
                            <tr class="hover:bg-gray-50">
                                <td class="table-cell">
                                    <p class="font-medium">{{ $cert->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $cert->user->profile?->program_studi }}</p>
                                </td>
                                <td class="table-cell font-medium">{{ $cert->name }}</td>
                                <td class="table-cell">{{ $cert->issuer }}</td>
                                <td class="table-cell">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs
                                        {{ $cert->level === 'internasional' ? 'bg-blue-100 text-blue-700' :
                                           ($cert->level === 'nasional' ? 'bg-green-100 text-green-700' :
                                           ($cert->level === 'regional' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600')) }}">
                                        {{ $cert->level_label }}
                                    </span>
                                </td>
                                <td class="table-cell font-semibold text-primary-600">+{{ $cert->points }}</td>
                                <td class="table-cell">
                                    @if($cert->file)
                                        <a href="{{ asset('storage/'.$cert->file) }}" target="_blank"
                                           class="text-primary-600 hover:underline text-sm">Lihat File</a>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="table-cell">
                                    <div class="flex gap-2">
                                        <button @click="openModal('approve', 'Setujui Sertifikat', '{{ addslashes($cert->name) }}', '{{ route('admin.verification.certificate', $cert) }}')"
                                                class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium hover:bg-green-200">
                                            ✓ Setujui
                                        </button>
                                        <button @click="openModal('reject', 'Tolak Sertifikat', '{{ addslashes($cert->name) }}', '{{ route('admin.verification.certificate', $cert) }}')"
                                                class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-medium hover:bg-red-200">
                                            ✗ Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Portfolios --}}
    @if($portfolios->isNotEmpty())
        <div class="card">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                Portfolio Pending ({{ $portfolios->count() }})
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="table-header">Mahasiswa</th>
                            <th class="table-header">Judul Project</th>
                            <th class="table-header">Kategori</th>
                            <th class="table-header">Poin</th>
                            <th class="table-header">Links</th>
                            <th class="table-header">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($portfolios as $port)
                            <tr class="hover:bg-gray-50">
                                <td class="table-cell">
                                    <p class="font-medium">{{ $port->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $port->user->profile?->program_studi }}</p>
                                </td>
                                <td class="table-cell">
                                    <p class="font-medium">{{ $port->title }}</p>
                                    <p class="text-xs text-gray-500 max-w-xs truncate">{{ $port->description }}</p>
                                </td>
                                <td class="table-cell">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-orange-100 text-orange-700">
                                        {{ $port->category_label }}
                                    </span>
                                </td>
                                <td class="table-cell font-semibold text-primary-600">+{{ $port->points }}</td>
                                <td class="table-cell">
                                    <div class="flex gap-2">
                                        @if($port->github_link)
                                            <a href="{{ $port->github_link }}" target="_blank" class="text-gray-600 hover:text-gray-900 text-xs">GitHub</a>
                                        @endif
                                        @if($port->demo_link)
                                            <a href="{{ $port->demo_link }}" target="_blank" class="text-primary-600 hover:underline text-xs">Demo</a>
                                        @endif
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex gap-2">
                                        <button @click="openModal('approve', 'Setujui Portfolio', '{{ addslashes($port->title) }}', '{{ route('admin.verification.portfolio', $port) }}')"
                                                class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium hover:bg-green-200">
                                            ✓ Setujui
                                        </button>
                                        <button @click="openModal('reject', 'Tolak Portfolio', '{{ addslashes($port->title) }}', '{{ route('admin.verification.portfolio', $port) }}')"
                                                class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-medium hover:bg-red-200">
                                            ✗ Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($skills->isEmpty() && $certificates->isEmpty() && $portfolios->isEmpty())
        <div class="card text-center py-16">
            <svg class="w-16 h-16 mx-auto mb-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-lg font-semibold text-gray-700">Semua Terverifikasi!</p>
            <p class="text-gray-400 mt-1">Tidak ada pengajuan yang menunggu verifikasi.</p>
        </div>
    @endif
</div>

<script>
function verifyModal() {
    return {
        open: false,
        action: 'approve',
        title: '',
        subtitle: '',
        formAction: '',
        openModal(action, title, subtitle, formAction) {
            this.action = action;
            this.title = title;
            this.subtitle = subtitle;
            this.formAction = formAction;
            this.open = true;
        }
    }
}
</script>
@endsection
