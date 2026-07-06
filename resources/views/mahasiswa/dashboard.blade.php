@extends('layouts.mahasiswa')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="py-4 space-y-6">

    {{-- Welcome + Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card col-span-2 lg:col-span-1 bg-gradient-to-br from-primary-600 to-primary-700 text-white border-0">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <div>
                <p class="text-3xl font-bold">{{ number_format($totalPoints) }}</p>
                <p class="text-primary-200 text-sm">Total Poin</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">#{{ $rank }}</p>
                <p class="text-sm text-gray-500">Ranking</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $pendingCount }}</p>
                <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $approvedCount }}</p>
                <p class="text-sm text-gray-500">Disetujui</p>
            </div>
        </div>
    </div>

    {{-- Profile completion --}}
    <div class="card">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-semibold text-gray-900">Kelengkapan Profil</h3>
                <p class="text-sm text-gray-500">Lengkapi profil untuk meningkatkan visibilitas</p>
            </div>
            <span class="text-2xl font-bold text-primary-600">{{ $profileCompletion }}%</span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-3">
            <div class="bg-primary-500 h-3 rounded-full transition-all duration-700"
                 style="width: {{ $profileCompletion }}%"></div>
        </div>
        @if($profileCompletion < 100)
            <a href="{{ route('mahasiswa.profile.edit') }}" class="text-sm text-primary-600 hover:underline mt-2 inline-block">
                Lengkapi profil →
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- AI Recommendation --}}
        <div class="card border-l-4 border-primary-500">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2h-2"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900">AI Recommendation</h3>
                @if(!$recommendations['is_ai'])
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Demo</span>
                @else
                    <span class="text-xs bg-green-100 text-green-600 px-2 py-0.5 rounded-full">Gemini AI</span>
                @endif
            </div>

            <div class="space-y-3">
                <div class="bg-primary-50 rounded-lg p-3">
                    <p class="text-xs font-semibold text-primary-600 mb-1">🎯 Jalur Karir</p>
                    <p class="text-sm text-gray-800">{{ $recommendations['career_path'] }}</p>
                </div>

                <p class="text-sm text-gray-600 italic">"{{ $recommendations['summary'] }}"</p>

                @if(!empty($recommendations['skill_gaps']))
                    <div>
                        <p class="text-xs font-semibold text-gray-500 mb-2">📚 Skill yang Perlu Dipelajari</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_slice($recommendations['skill_gaps'], 0, 4) as $skill)
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-md text-xs">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($recommendations['internship_tips']))
                    <div class="bg-yellow-50 rounded-lg p-3">
                        <p class="text-xs font-semibold text-yellow-700 mb-1">💡 Tips Magang</p>
                        <p class="text-xs text-gray-700">{{ $recommendations['internship_tips'] }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Recent Opportunities --}}
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900">Opportunity Terbaru</h3>
                <a href="{{ route('mahasiswa.opportunities.index') }}" class="text-sm text-primary-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @forelse($recentOpportunities as $opp)
                    @php $colors = ['magang'=>'blue','seminar'=>'purple','workshop'=>'orange','kompetisi'=>'red','volunteer'=>'green']; $c = $colors[$opp->category] ?? 'gray'; @endphp
                    <a href="{{ route('mahasiswa.opportunities.show', $opp) }}"
                       class="flex items-start gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-700 flex-shrink-0 mt-0.5">
                            {{ $opp->category_label }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 group-hover:text-primary-700 truncate">{{ $opp->title }}</p>
                            <p class="text-xs text-gray-500">{{ $opp->organizer }}</p>
                        </div>
                        @if($opp->deadline)
                            <p class="text-xs text-gray-400 flex-shrink-0">{{ $opp->deadline->format('d M') }}</p>
                        @endif
                    </a>
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada opportunity.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Available Rewards --}}
    @if($availableRewards->isNotEmpty())
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900">Reward yang Bisa Diklaim</h3>
                <a href="{{ route('mahasiswa.rewards.index') }}" class="text-sm text-primary-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($availableRewards as $reward)
                    <div class="border border-gray-100 rounded-xl p-4 hover:shadow-sm transition-shadow">
                        <p class="font-medium text-gray-900 text-sm">{{ $reward->name }}</p>
                        <p class="text-primary-600 font-semibold mt-1">{{ number_format($reward->points_required) }} poin</p>
                        <form method="POST" action="{{ route('mahasiswa.rewards.claim', $reward) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="w-full py-1.5 bg-primary-100 text-primary-700 rounded-lg text-xs font-medium hover:bg-primary-200 transition-colors">
                                Klaim Sekarang
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
