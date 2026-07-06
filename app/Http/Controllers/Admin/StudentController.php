<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PointService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(private PointService $pointService) {}

    public function index(Request $request)
    {
        $query = User::where('role', 'mahasiswa')->with(['profile', 'points']);

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($prodi = $request->input('prodi')) {
            $query->whereHas('profile', fn($q) => $q->where('program_studi', $prodi));
        }

        // Filter berdasarkan kompetensi/skill yang sudah disetujui
        if ($skill = $request->input('skill')) {
            $query->whereHas('skills', fn($q) => $q->where('status', 'approved')
                ->where('name', 'like', "%{$skill}%"));
        }

        // Total semua mahasiswa (tanpa filter) untuk ditampilkan di header
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        // Total mahasiswa sesuai filter aktif
        $filteredCount = $query->count();

        $students = $query->orderBy('name')->paginate(15)->withQueryString();

        $students->getCollection()->transform(function (User $user) {
            $credit = $user->points->where('type', 'credit')->sum('amount');
            $debit  = $user->points->where('type', 'debit')->sum('amount');
            $user->total_pts = max(0, $credit - $debit);
            return $user;
        });

        $prodiList  = \App\Models\Profile::distinct()->pluck('program_studi')->filter()->sort()->values();

        // Daftar skill unik yang sudah approved untuk autocomplete
        $skillList  = \App\Models\Skill::where('status', 'approved')
            ->distinct()->orderBy('name')->pluck('name');

        return view('admin.students.index', compact(
            'students', 'prodiList', 'skillList', 'totalMahasiswa', 'filteredCount'
        ));
    }

    public function show(User $student)
    {
        abort_if($student->role !== 'mahasiswa', 404);
        $student->load(['profile', 'skills', 'certificates', 'portfolios', 'points', 'rewardClaims.reward']);
        $totalPoints = $this->pointService->getUserTotalPoints($student);
        $rank        = $this->pointService->getUserRank($student);
        return view('admin.students.show', compact('student', 'totalPoints', 'rank'));
    }

    public function toggleActive(User $student)
    {
        abort_if($student->role !== 'mahasiswa', 404);
        $student->update(['is_active' => ! $student->is_active]);
        $status = $student->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun mahasiswa berhasil {$status}.");
    }
}
