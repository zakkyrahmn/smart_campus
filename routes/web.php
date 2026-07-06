<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Mahasiswa;
use Illuminate\Support\Facades\Route;

// Root redirect
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('mahasiswa.dashboard');
    }
    return redirect()->route('login');
});

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// =====================
// ADMIN ROUTES
// =====================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Leaderboard
        Route::get('/leaderboard', [Admin\LeaderboardController::class, 'index'])->name('leaderboard');

        // Mahasiswa
        Route::get('/students',                [Admin\StudentController::class, 'index'])->name('students.index');
        Route::get('/students/{student}',       [Admin\StudentController::class, 'show'])->name('students.show');
        Route::patch('/students/{student}/toggle-active', [Admin\StudentController::class, 'toggleActive'])->name('students.toggle-active');

        // Verification
        Route::get('/verification', [Admin\VerificationController::class, 'index'])->name('verification.index');
        Route::post('/verification/skills/{skill}',             [Admin\VerificationController::class, 'verifySkill'])->name('verification.skill');
        Route::post('/verification/certificates/{certificate}', [Admin\VerificationController::class, 'verifyCertificate'])->name('verification.certificate');
        Route::post('/verification/portfolios/{portfolio}',     [Admin\VerificationController::class, 'verifyPortfolio'])->name('verification.portfolio');

        // Rewards
        Route::resource('rewards', Admin\RewardController::class);
        Route::post('/rewards/claims/{claim}/approve', [Admin\RewardController::class, 'approveClaim'])->name('rewards.claims.approve');
        Route::post('/rewards/claims/{claim}/reject',  [Admin\RewardController::class, 'rejectClaim'])->name('rewards.claims.reject');

        // Opportunities
        Route::resource('opportunities', Admin\OpportunityController::class);
    });

// =====================
// MAHASISWA ROUTES
// =====================
Route::prefix('mahasiswa')
    ->name('mahasiswa.')
    ->middleware(['auth', 'active', 'role:mahasiswa'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [Mahasiswa\DashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('/profile/edit',  [Mahasiswa\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile',       [Mahasiswa\ProfileController::class, 'update'])->name('profile.update');

        // Skills
        Route::resource('skills', Mahasiswa\SkillController::class)->except(['show']);

        // Certificates
        Route::resource('certificates', Mahasiswa\CertificateController::class)->except(['show']);

        // Portfolios
        Route::resource('portfolios', Mahasiswa\PortfolioController::class)->except(['show']);

        // Leaderboard
        Route::get('/leaderboard', [Mahasiswa\LeaderboardController::class, 'index'])->name('leaderboard');

        // Rewards
        Route::get('/rewards',               [Mahasiswa\RewardController::class, 'index'])->name('rewards.index');
        Route::post('/rewards/{reward}/claim', [Mahasiswa\RewardController::class, 'claim'])->name('rewards.claim');

        // Opportunities
        Route::get('/opportunities',                    [Mahasiswa\OpportunityController::class, 'index'])->name('opportunities.index');
        Route::get('/opportunities/{opportunity}',       [Mahasiswa\OpportunityController::class, 'show'])->name('opportunities.show');
    });
