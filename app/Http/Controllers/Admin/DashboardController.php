<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Opportunity;
use App\Models\Point;
use App\Models\Portfolio;
use App\Models\Reward;
use App\Models\RewardClaim;
use App\Models\Skill;
use App\Models\User;
use App\Services\PointService;

class DashboardController extends Controller
{
    public function __construct(private PointService $pointService) {}

    public function index()
    {
        $stats = [
            'total_mahasiswa'    => User::where('role', 'mahasiswa')->count(),
            'total_skills'       => Skill::where('status', 'approved')->count(),
            'total_certificates' => Certificate::where('status', 'approved')->count(),
            'total_portfolios'   => Portfolio::where('status', 'approved')->count(),
            'total_points'       => Point::where('type', 'credit')->sum('amount'),
            'total_pending'      => Skill::where('status', 'pending')->count()
                                  + Certificate::where('status', 'pending')->count()
                                  + Portfolio::where('status', 'pending')->count(),
            'claimed_rewards'    => RewardClaim::count(),
        ];

        $leaderboard = $this->pointService->getLeaderboard(5);

        $pendingSkills      = Skill::with('user.profile')->where('status', 'pending')->latest()->take(5)->get();
        $pendingCerts       = Certificate::with('user.profile')->where('status', 'pending')->latest()->take(5)->get();
        $pendingPortfolios  = Portfolio::with('user.profile')->where('status', 'pending')->latest()->take(5)->get();

        $skillDistribution = Skill::where('status', 'approved')
            ->selectRaw('name, COUNT(*) as total')
            ->groupBy('name')
            ->orderByDesc('total')
            ->take(8)
            ->pluck('total', 'name');

        return view('admin.dashboard', compact(
            'stats', 'leaderboard',
            'pendingSkills', 'pendingCerts', 'pendingPortfolios',
            'skillDistribution'
        ));
    }
}
