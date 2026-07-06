@extends('layouts.admin')
@section('title', 'Opportunity')
@section('page-title', 'Opportunity Management')

@section('content')
<div class="py-4 space-y-4">
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500">Kelola magang, seminar, workshop, kompetisi, dan volunteer</p>
        <a href="{{ route('admin.opportunities.create') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Opportunity
        </a>
    </div>

    <div class="card p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="table-header">Judul</th>
                        <th class="table-header">Kategori</th>
                        <th class="table-header">Penyelenggara</th>
                        <th class="table-header">Deadline</th>
                        <th class="table-header">Status</th>
                        <th class="table-header">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($opportunities as $opp)
                        @php
                            $colors = ['magang'=>'blue','seminar'=>'purple','workshop'=>'orange','kompetisi'=>'red','volunteer'=>'green'];
                            $color = $colors[$opp->category] ?? 'gray';
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="table-cell">
                                <p class="font-medium text-gray-900">{{ $opp->title }}</p>
                                <p class="text-xs text-gray-500">{{ $opp->location }}</p>
                            </td>
                            <td class="table-cell">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-700">
                                    {{ $opp->category_label }}
                                </span>
                            </td>
                            <td class="table-cell">{{ $opp->organizer }}</td>
                            <td class="table-cell">
                                @if($opp->deadline)
                                    <span class="{{ $opp->isExpired() ? 'text-red-500' : 'text-gray-700' }} text-sm">
                                        {{ $opp->deadline->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                @if($opp->is_active && !$opp->isExpired())
                                    <span class="badge-approved">Aktif</span>
                                @else
                                    <span class="badge-rejected">{{ $opp->isExpired() ? 'Expired' : 'Nonaktif' }}</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.opportunities.edit', $opp) }}" class="text-primary-600 hover:underline text-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.opportunities.destroy', $opp) }}"
                                          onsubmit="return confirm('Hapus opportunity ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada opportunity.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($opportunities->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">{{ $opportunities->links() }}</div>
        @endif
    </div>
</div>
@endsection
