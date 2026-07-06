<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\Reward;
use App\Services\AIRecommendationService;
use App\Services\PointService;

class DashboardController extends Controller
{
    public function __construct(
        private PointService $pointService,
        private AIRecommendationService $aiService,
    ) {}

    public function index()
    {
        $user = auth()->user()->load(['profile', 'skills', 'certificates', 'portfolios', 'points']);

        $totalPoints    = $this->pointService->getUserTotalPoints($user);
        $rank           = $this->pointService->getUserRank($user);
        $recommendations = $this->aiService->getRecommendations($user);

        $recentOpportunities = Opportunity::where('is_active', true)
            ->latest()->take(4)->get();

        $availableRewards = Reward::where('is_active', true)
            ->where('stock', '>', 0)
            ->where('points_required', '<=', $totalPoints)
            ->take(3)->get();

        $pendingCount = $user->skills->where('status', 'pending')->count()
                      + $user->certificates->where('status', 'pending')->count()
                      + $user->portfolios->where('status', 'pending')->count();

        $approvedCount = $user->skills->where('status', 'approved')->count()
                       + $user->certificates->where('status', 'approved')->count()
                       + $user->portfolios->where('status', 'approved')->count();

        $profileCompletion = $user->profile?->completion_percentage ?? 0;

        return view('mahasiswa.dashboard', compact(
            'user', 'totalPoints', 'rank', 'recommendations',
            'recentOpportunities', 'availableRewards',
            'pendingCount', 'approvedCount', 'profileCompletion'
        ));
    }
}
