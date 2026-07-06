<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    public function __construct(private PointService $pointService) {}

    public function index(Request $request)
    {
        $limit  = min((int) $request->input('limit', 20), 100);
        $search = $request->input('search');
        $prodi  = $request->input('prodi');

        $pointsSubquery = DB::table('points')
            ->selectRaw('user_id, SUM(CASE WHEN type = ? THEN amount ELSE -amount END) AS net', ['credit'])
            ->groupBy('user_id');

        $query = User::where('role', 'mahasiswa')
            ->where('is_active', true)
            ->with('profile')
            ->leftJoinSub($pointsSubquery, 'pts', 'users.id', '=', 'pts.user_id')
            ->selectRaw('users.*, GREATEST(COALESCE(pts.net, 0), 0) AS total_points')
            ->orderByDesc('total_points');

        if ($search) {
            $query->where('users.name', 'like', "%{$search}%");
        }

        if ($prodi) {
            $query->whereHas('profile', fn($q) => $q->where('program_studi', $prodi));
        }

        $students = $query->paginate($limit)->withQueryString();

        // Tambahkan rank berdasarkan urutan global
        $offset = ($students->currentPage() - 1) * $students->perPage();
        $students->getCollection()->transform(function ($user, $index) use ($offset) {
            $user->rank = $offset + $index + 1;
            return $user;
        });

        $prodiList   = \App\Models\Profile::distinct()->pluck('program_studi')->filter()->sort()->values();
        $totalActive = User::where('role', 'mahasiswa')->where('is_active', true)->count();

        return view('admin.leaderboard', compact('students', 'prodiList', 'totalActive', 'limit', 'search', 'prodi'));
    }
}
