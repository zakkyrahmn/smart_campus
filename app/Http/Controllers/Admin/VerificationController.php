<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerificationRequest;
use App\Models\Certificate;
use App\Models\Portfolio;
use App\Models\Skill;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    public function __construct(private PointService $pointService) {}

    public function index(Request $request)
    {
        $type = $request->input('type', 'all');

        $skills = collect();
        $certificates = collect();
        $portfolios = collect();

        if (in_array($type, ['all', 'skill'])) {
            $skills = Skill::with('user.profile')->where('status', 'pending')->latest()->get();
        }
        if (in_array($type, ['all', 'certificate'])) {
            $certificates = Certificate::with('user.profile')->where('status', 'pending')->latest()->get();
        }
        if (in_array($type, ['all', 'portfolio'])) {
            $portfolios = Portfolio::with('user.profile')->where('status', 'pending')->latest()->get();
        }

        $counts = [
            'skills'       => Skill::where('status', 'pending')->count(),
            'certificates' => Certificate::where('status', 'pending')->count(),
            'portfolios'   => Portfolio::where('status', 'pending')->count(),
        ];

        return view('admin.verification.index', compact('skills', 'certificates', 'portfolios', 'counts', 'type'));
    }

    public function verifySkill(VerificationRequest $request, Skill $skill)
    {
        abort_if($skill->status !== 'pending', 422, 'Skill sudah diverifikasi.');

        DB::transaction(function () use ($request, $skill) {
            $approve = $request->action === 'approve';
            $skill->update([
                'status'           => $approve ? 'approved' : 'rejected',
                'rejection_reason' => $approve ? null : $request->rejection_reason,
                'approved_at'      => $approve ? now() : null,
                'approved_by'      => $approve ? auth()->id() : null,
            ]);
            if ($approve) {
                $this->pointService->awardSkillPoints($skill, auth()->user());
            }
        });

        return back()->with('success', 'Skill berhasil ' . ($request->action === 'approve' ? 'disetujui' : 'ditolak') . '.');
    }

    public function verifyCertificate(VerificationRequest $request, Certificate $certificate)
    {
        abort_if($certificate->status !== 'pending', 422, 'Sertifikat sudah diverifikasi.');

        DB::transaction(function () use ($request, $certificate) {
            $approve = $request->action === 'approve';
            $certificate->update([
                'status'           => $approve ? 'approved' : 'rejected',
                'rejection_reason' => $approve ? null : $request->rejection_reason,
                'approved_at'      => $approve ? now() : null,
                'approved_by'      => $approve ? auth()->id() : null,
            ]);
            if ($approve) {
                $this->pointService->awardCertificatePoints($certificate, auth()->user());
            }
        });

        return back()->with('success', 'Sertifikat berhasil ' . ($request->action === 'approve' ? 'disetujui' : 'ditolak') . '.');
    }

    public function verifyPortfolio(VerificationRequest $request, Portfolio $portfolio)
    {
        abort_if($portfolio->status !== 'pending', 422, 'Portfolio sudah diverifikasi.');

        DB::transaction(function () use ($request, $portfolio) {
            $approve = $request->action === 'approve';
            $portfolio->update([
                'status'           => $approve ? 'approved' : 'rejected',
                'rejection_reason' => $approve ? null : $request->rejection_reason,
                'approved_at'      => $approve ? now() : null,
                'approved_by'      => $approve ? auth()->id() : null,
            ]);
            if ($approve) {
                $this->pointService->awardPortfolioPoints($portfolio, auth()->user());
            }
        });

        return back()->with('success', 'Portfolio berhasil ' . ($request->action === 'approve' ? 'disetujui' : 'ditolak') . '.');
    }
}
