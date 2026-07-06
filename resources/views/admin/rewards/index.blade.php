@extends('layouts.admin')
@section('title', 'Reward Management')
@section('page-title', 'Reward Management')

@section('content')
<div class="py-4 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500">Kelola reward dan klaim mahasiswa</p>
        <a href="{{ route('admin.rewards.create') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Reward
        </a>
    </div>

    {{-- Reward Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($rewards as $reward)
            <div class="card hover:shadow-md transition-shadow">
                @if($reward->image)
                    <img src="{{ asset('storage/'.$reward->image) }}" alt="{{ $reward->name }}"
                         class="w-full h-40 object-cover rounded-lg mb-4">
                @else
                    <div class="w-full h-40 bg-gradient-to-br from-primary-100 to-primary-200 rounded-lg mb-4 flex items-center justify-center">
                        <svg class="w-12 h-12 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12z"/>
                        </svg>
                    </div>
                @endif

                <div class="flex items-start justify-between gap-2 mb-2">
                    <h3 class="font-semibold text-gray-900">{{ $reward->name }}</h3>
                    @if($reward->is_active)
                        <span class="badge-approved flex-shrink-0">Aktif</span>
                    @else
                        <span class="badge-rejected flex-shrink-0">Nonaktif</span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $reward->description }}</p>
                <div class="flex items-center justify-between text-sm mb-4">
                    <span class="font-semibold text-primary-600">{{ number_format($reward->points_required) }} poin</span>
                    <span class="text-gray-500">Stok: {{ $reward->stock }}</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.rewards.edit', $reward) }}" class="btn-secondary flex-1 justify-center text-xs py-1.5">Edit</a>
                    <form method="POST" action="{{ route('admin.rewards.destroy', $reward) }}"
                          onsubmit="return confirm('Hapus reward ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger text-xs py-1.5 px-3">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16 text-gray-400">
                <p>Belum ada reward. <a href="{{ route('admin.rewards.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a></p>
            </div>
        @endforelse
    </div>

    {{-- Pending Claims --}}
    @if($claims->isNotEmpty())
        <div class="card">
            <h3 class="font-semibold text-gray-800 mb-4">Klaim Reward Pending ({{ $claims->count() }})</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="table-header">Mahasiswa</th>
                            <th class="table-header">Reward</th>
                            <th class="table-header">Poin Dipakai</th>
                            <th class="table-header">Waktu Klaim</th>
                            <th class="table-header">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($claims as $claim)
                            <tr>
                                <td class="table-cell font-medium">{{ $claim->user->name }}</td>
                                <td class="table-cell">{{ $claim->reward->name }}</td>
                                <td class="table-cell font-semibold text-primary-600">{{ number_format($claim->points_spent) }}</td>
                                <td class="table-cell text-xs text-gray-400">{{ $claim->claimed_at?->format('d M Y H:i') }}</td>
                                <td class="table-cell">
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('admin.rewards.claims.approve', $claim) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-green-100 text-green-700 rounded text-xs hover:bg-green-200">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.rewards.claims.reject', $claim) }}"
                                              onsubmit="return confirm('Tolak klaim dan kembalikan poin?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded text-xs hover:bg-red-200">Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
