<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\RewardClaim;
use App\Services\PointService;
use Illuminate\Support\Facades\DB;

class RewardController extends Controller
{
    public function __construct(private PointService $pointService) {}

    public function index()
    {
        $user        = auth()->user()->load('points');
        $totalPoints = $this->pointService->getUserTotalPoints($user);

        $rewards = Reward::where('is_active', true)->orderBy('points_required')->get();
        $history = RewardClaim::with('reward')
            ->where('user_id', $user->id)
            ->latest()->get();

        return view('mahasiswa.rewards.index', compact('rewards', 'history', 'totalPoints'));
    }

    public function claim(Reward $reward)
    {
        $user        = auth()->user();
        $totalPoints = $this->pointService->getUserTotalPoints($user);

        if (! $reward->isAvailable()) {
            return back()->with('error', 'Reward tidak tersedia.');
        }

        if ($totalPoints < $reward->points_required) {
            return back()->with('error', 'Poin kamu tidak mencukupi untuk klaim reward ini.');
        }

        // Cek sudah klaim reward yang sama dan masih pending
        $existing = RewardClaim::where('user_id', $user->id)
            ->where('reward_id', $reward->id)
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return back()->with('error', 'Kamu sudah mengajukan klaim reward ini dan sedang menunggu persetujuan.');
        }

        DB::transaction(function () use ($user, $reward) {
            $this->pointService->deductPointsForReward(
                $user,
                $reward->points_required,
                $reward->id,
                $reward->name,
            );

            RewardClaim::create([
                'user_id'      => $user->id,
                'reward_id'    => $reward->id,
                'points_spent' => $reward->points_required,
                'status'       => 'pending',
                'claimed_at'   => now(),
            ]);

            $reward->decrement('stock');
        });

        return back()->with('success', "Reward \"{$reward->name}\" berhasil diklaim! Menunggu persetujuan admin.");
    }
}
