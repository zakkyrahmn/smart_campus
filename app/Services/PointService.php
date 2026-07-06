<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Point;
use App\Models\Portfolio;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PointService
{
    // Certificate point rules
    const CERT_POINTS = [
        'lokal'         => 1,
        'regional'      => 3,
        'nasional'      => 5,
        'internasional' => 10,
    ];

    // Portfolio point rules
    const PORT_POINTS = [
        'personal'  => 2,
        'freelance' => 5,
        'industri'  => 8,
    ];

    const SKILL_POINTS = 5;

    /**
     * Award points when a certificate is approved.
     */
    public function awardCertificatePoints(Certificate $certificate, User $approvedBy): Point
    {
        $amount = self::CERT_POINTS[$certificate->level] ?? 1;

        return $this->createPoint(
            user: $certificate->user,
            amount: $amount,
            sourceType: Certificate::class,
            sourceId: $certificate->id,
            description: "Sertifikat disetujui: {$certificate->name} ({$certificate->level_label})",
            awardedBy: $approvedBy,
        );
    }

    /**
     * Award points when a portfolio is approved.
     */
    public function awardPortfolioPoints(Portfolio $portfolio, User $approvedBy): Point
    {
        $amount = self::PORT_POINTS[$portfolio->category] ?? 2;

        return $this->createPoint(
            user: $portfolio->user,
            amount: $amount,
            sourceType: Portfolio::class,
            sourceId: $portfolio->id,
            description: "Portfolio disetujui: {$portfolio->title} ({$portfolio->category_label})",
            awardedBy: $approvedBy,
        );
    }

    /**
     * Award points when a skill is approved.
     */
    public function awardSkillPoints(Skill $skill, User $approvedBy): Point
    {
        return $this->createPoint(
            user: $skill->user,
            amount: self::SKILL_POINTS,
            sourceType: Skill::class,
            sourceId: $skill->id,
            description: "Skill disetujui: {$skill->name} ({$skill->level})",
            awardedBy: $approvedBy,
        );
    }

    /**
     * Deduct points when a reward is claimed.
     */
    public function deductPointsForReward(User $user, int $amount, int $rewardId, string $rewardName): Point
    {
        if ($this->getUserTotalPoints($user) < $amount) {
            throw new \Exception('Poin tidak mencukupi untuk klaim reward ini.');
        }

        return $this->createPoint(
            user: $user,
            amount: $amount,
            sourceType: 'App\\Models\\Reward',
            sourceId: $rewardId,
            description: "Klaim reward: {$rewardName}",
            awardedBy: null,
            type: 'debit',
        );
    }

    /**
     * Reverse points when approval is revoked.
     */
    public function reversePoints(string $sourceType, int $sourceId, User $user): void
    {
        Point::where('user_id', $user->id)
            ->where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->where('type', 'credit')
            ->delete();
    }

    /**
     * Get user total points (credit - debit).
     */
    public function getUserTotalPoints(User $user): int
    {
        $credit = Point::where('user_id', $user->id)->where('type', 'credit')->sum('amount');
        $debit  = Point::where('user_id', $user->id)->where('type', 'debit')->sum('amount');
        return max(0, $credit - $debit);
    }

    /**
     * Get leaderboard data.
     *
     * Uses a single DB query with a correlated subquery to compute net points
     * (credit - debit) per user — avoids N+1 loading all points into PHP.
     */
    public function getLeaderboard(int $limit = 10): \Illuminate\Support\Collection
    {
        $pointsSubquery = DB::table('points')
            ->selectRaw('user_id, SUM(CASE WHEN type = ? THEN amount ELSE -amount END) AS net', ['credit'])
            ->groupBy('user_id');

        return User::where('role', 'mahasiswa')
            ->where('is_active', true)
            ->with('profile')
            ->leftJoinSub($pointsSubquery, 'pts', 'users.id', '=', 'pts.user_id')
            ->selectRaw('users.*, GREATEST(COALESCE(pts.net, 0), 0) AS total_points')
            ->orderByDesc('total_points')
            ->limit($limit)
            ->get();
    }

    /**
     * Get user rank on the full leaderboard (1-based).
     */
    public function getUserRank(User $user): int
    {
        $pointsSubquery = DB::table('points')
            ->selectRaw('user_id, SUM(CASE WHEN type = ? THEN amount ELSE -amount END) AS net', ['credit'])
            ->groupBy('user_id');

        $rank = User::where('role', 'mahasiswa')
            ->where('is_active', true)
            ->leftJoinSub($pointsSubquery, 'pts', 'users.id', '=', 'pts.user_id')
            ->selectRaw('users.id, GREATEST(COALESCE(pts.net, 0), 0) AS total_points')
            ->orderByDesc('total_points')
            ->get()
            ->search(fn($u) => $u->id === $user->id);

        return $rank === false ? 0 : $rank + 1;
    }

    private function createPoint(
        User $user,
        int $amount,
        string $sourceType,
        int $sourceId,
        string $description,
        ?User $awardedBy,
        string $type = 'credit',
    ): Point {
        return Point::create([
            'user_id'     => $user->id,
            'amount'      => $amount,
            'type'        => $type,
            'source_type' => $sourceType,
            'source_id'   => $sourceId,
            'description' => $description,
            'awarded_by'  => $awardedBy?->id,
        ]);
    }
}
