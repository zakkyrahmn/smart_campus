<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIRecommendationService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', '');
        $this->model  = config('services.gemini.model', 'gemini-1.5-flash');
    }

    /**
     * Get AI recommendations for a student.
     * Cached for 6 hours per user.
     */
    public function getRecommendations(User $user): array
    {
        $cacheKey = "ai_recommendation_{$user->id}";

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($user) {
            return $this->generateRecommendations($user);
        });
    }

    /**
     * Force refresh recommendations (clears cache).
     */
    public function refreshRecommendations(User $user): array
    {
        $cacheKey = "ai_recommendation_{$user->id}";
        Cache::forget($cacheKey);
        return $this->getRecommendations($user);
    }

    private function generateRecommendations(User $user): array
    {
        if (empty($this->apiKey)) {
            return $this->getDemoRecommendations($user);
        }

        try {
            $prompt = $this->buildPrompt($user);
            $response = $this->callGeminiAPI($prompt);

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                return $this->parseRecommendations($text, $user);
            }

            Log::warning('Gemini API error: ' . $response->status());
            return $this->getDemoRecommendations($user);

        } catch (\Exception $e) {
            Log::error('AIRecommendationService error: ' . $e->getMessage());
            return $this->getDemoRecommendations($user);
        }
    }

    private function buildPrompt(User $user): string
    {
        $user->load(['profile', 'skills', 'certificates', 'portfolios', 'points']);

        $profile = $user->profile;
        $prodi   = $profile?->program_studi ?? 'Tidak diketahui';
        $bio     = $profile?->bio ?? '-';

        $skills = $user->skills->where('status', 'approved')
            ->map(fn($s) => "{$s->name} ({$s->level})")
            ->implode(', ');

        $certs = $user->certificates->where('status', 'approved')
            ->map(fn($c) => "{$c->name} dari {$c->issuer} ({$c->level_label})")
            ->implode(', ');

        $portfolios = $user->portfolios->where('status', 'approved')
            ->map(fn($p) => "{$p->title} ({$p->category_label})")
            ->implode(', ');

        $totalPoints = app(PointService::class)->getUserTotalPoints($user);

        return <<<PROMPT
Kamu adalah AI Advisor untuk mahasiswa di platform Smart Campus University Talent Hub.

Berikut adalah data profil mahasiswa yang perlu kamu analisis dan berikan rekomendasi:

**Nama:** {$user->name}
**Program Studi:** {$prodi}
**Bio:** {$bio}
**Total Poin:** {$totalPoints}
**Skill (approved):** {$skills}
**Sertifikat (approved):** {$certs}
**Portfolio (approved):** {$portfolios}

Berikan rekomendasi yang spesifik, actionable, dan relevan dalam format JSON berikut:

{
  "career_path": "Jalur karir yang paling cocok berdasarkan data",
  "skill_gaps": ["skill 1 yang perlu dipelajari", "skill 2", "skill 3"],
  "recommended_certs": ["sertifikasi yang disarankan 1", "sertifikasi 2"],
  "project_ideas": ["ide project 1", "ide project 2", "ide project 3"],
  "profile_improvements": ["saran perbaikan profil 1", "saran 2"],
  "internship_tips": "Tips singkat untuk meningkatkan peluang diterima magang/kerja",
  "summary": "Ringkasan analisis profil dalam 2-3 kalimat motivatif dan informatif"
}

Berikan respons HANYA dalam format JSON di atas, tanpa markdown code block atau teks tambahan.
PROMPT;
    }

    private function callGeminiAPI(string $prompt): \Illuminate\Http\Client\Response
    {
        $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";

        return Http::timeout(30)->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature'     => 0.7,
                'topK'            => 40,
                'topP'            => 0.95,
                'maxOutputTokens' => 1024,
            ],
        ]);
    }

    private function parseRecommendations(string $text, User $user): array
    {
        // Clean potential markdown wrapping
        $text = preg_replace('/```json\s*|\s*```/', '', trim($text));

        $data = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('Failed to parse Gemini JSON response: ' . $text);
            return $this->getDemoRecommendations($user);
        }

        return [
            'career_path'          => $data['career_path'] ?? 'Software Developer',
            'skill_gaps'           => (array) ($data['skill_gaps'] ?? []),
            'recommended_certs'    => (array) ($data['recommended_certs'] ?? []),
            'project_ideas'        => (array) ($data['project_ideas'] ?? []),
            'profile_improvements' => (array) ($data['profile_improvements'] ?? []),
            'internship_tips'      => $data['internship_tips'] ?? '',
            'summary'              => $data['summary'] ?? '',
            'generated_at'         => now()->toDateTimeString(),
            'is_ai'                => true,
        ];
    }

    private function getDemoRecommendations(User $user): array
    {
        $user->load(['profile', 'skills', 'certificates', 'portfolios']);

        $prodi   = $user->profile?->program_studi ?? 'Teknik Informatika';
        $skills  = $user->skills->where('status', 'approved')->pluck('name')->toArray();
        $hasLaravel = in_array('Laravel', $skills);
        $hasReact   = in_array('React', $skills) || in_array('Vue.js', $skills);

        $careerPath = 'Full Stack Web Developer';
        if (! $hasLaravel && ! $hasReact) {
            $careerPath = 'Junior Software Developer';
        } elseif ($hasLaravel && ! $hasReact) {
            $careerPath = 'Backend Developer';
        } elseif ($hasReact && ! $hasLaravel) {
            $careerPath = 'Frontend Developer';
        }

        $skillGaps = [];
        if (! in_array('Docker', $skills))           $skillGaps[] = 'Docker & Containerization';
        if (! in_array('Git', $skills))              $skillGaps[] = 'Git & Version Control';
        if (! in_array('REST API', $skills))         $skillGaps[] = 'REST API Design';
        if (! in_array('MySQL', $skills))            $skillGaps[] = 'Database Design (MySQL)';
        if (! in_array('CI/CD', $skills))            $skillGaps[] = 'CI/CD Pipeline';
        $skillGaps = array_slice($skillGaps, 0, 4);

        return [
            'career_path'          => $careerPath,
            'skill_gaps'           => $skillGaps ?: ['Docker', 'Redis', 'CI/CD', 'Cloud Computing'],
            'recommended_certs'    => [
                'AWS Cloud Practitioner',
                'Google Associate Cloud Engineer',
                'Meta Front-End Developer Certificate',
            ],
            'project_ideas'        => [
                'Bangun REST API untuk aplikasi mobile dengan Laravel Sanctum',
                'Buat dashboard analytics dengan Vue.js dan Chart.js',
                'Kembangkan sistem manajemen inventori berbasis web',
            ],
            'profile_improvements' => [
                'Lengkapi bio profil dengan keahlian dan tujuan karir',
                'Tambahkan minimal 2 project industri ke portfolio',
                'Hubungkan akun LinkedIn dan GitHub di profil',
            ],
            'internship_tips'      => "Fokuskan portfolio pada project yang relevan dengan posisi yang dilamar. Pastikan GitHub aktif dengan commit rutin dan README yang informatif.",
            'summary'              => "Profilmu sebagai mahasiswa {$prodi} sudah cukup baik. Dengan melengkapi skill teknis seperti Docker dan cloud computing, serta menambah project industri di portfolio, peluang diterima magang di perusahaan teknologi terkemuka akan meningkat signifikan.",
            'generated_at'         => now()->toDateTimeString(),
            'is_ai'                => false,
        ];
    }
}
