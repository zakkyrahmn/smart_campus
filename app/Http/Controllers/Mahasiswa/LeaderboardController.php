<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Services\PointService;

class LeaderboardController extends Controller
{
    public function __construct(private PointService $pointService) {}

    public function index()
    {
        $leaderboard = $this->pointService->getLeaderboard(50);
        $userRank    = $this->pointService->getUserRank(auth()->user());
        $userPoints  = $this->pointService->getUserTotalPoints(auth()->user());

        return view('mahasiswa.leaderboard', compact('leaderboard', 'userRank', 'userPoints'));
    }
}
