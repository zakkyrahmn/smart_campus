<?php

namespace Database\Seeders;

use App\Models\Opportunity;
use Illuminate\Database\Seeder;

class OpportunitySeeder extends Seeder
{
    public function run(): void
    {
        $opportunities = [
            [
                'title'       => 'Magang Software Engineer - PT Telkom Indonesia',
                'description' => 'Kesempatan magang sebagai Software Engineer di PT Telkom Indonesia. Peserta akan berkesempatan untuk terlibat dalam pengembangan aplikasi skala enterprise.',
                'category'    => 'magang',
                'organizer'   => 'PT Telkom Indonesia',
                'location'    => 'Bandung, Jawa Barat',
                'start_date'  => now()->addMonth(1),
                'end_date'    => now()->addMonths(4),
                'deadline'    => now()->addDays(20),
                'link'        => 'https://telkom.co.id/career',
                'is_active'   => true,
            ],
            [
                'title'       => 'Workshop Laravel & Vue.js Advanced',
                'description' => 'Workshop intensif 2 hari membahas Laravel 12 dan Vue.js 3 untuk pengembangan aplikasi modern.',
                'category'    => 'workshop',
                'organizer'   => 'Dicoding Indonesia',
                'location'    => 'Online',
                'start_date'  => now()->addDays(14),
                'end_date'    => now()->addDays(15),
                'deadline'    => now()->addDays(10),
                'link'        => 'https://dicoding.com/events',
                'is_active'   => true,
            ],
            [
                'title'       => 'Kompetisi Hackathon Nasional 2026',
                'description' => 'Kompetisi hackathon tingkat nasional dengan tema Smart City & Digital Innovation. Total hadiah Rp 150 juta.',
                'category'    => 'kompetisi',
                'organizer'   => 'Kementerian Komunikasi dan Digital',
                'location'    => 'Jakarta',
                'start_date'  => now()->addMonth(2),
                'end_date'    => now()->addMonth(2)->addDays(2),
                'deadline'    => now()->addDays(45),
                'link'        => 'https://hackathon.kominfo.go.id',
                'is_active'   => true,
            ],
            [
                'title'       => 'Seminar AI & Machine Learning in Industry',
                'description' => 'Seminar nasional membahas implementasi AI dan Machine Learning di industri Indonesia bersama praktisi terkemuka.',
                'category'    => 'seminar',
                'organizer'   => 'APTIKOM',
                'location'    => 'Universitas Indonesia, Depok',
                'start_date'  => now()->addDays(21),
                'end_date'    => now()->addDays(21),
                'deadline'    => now()->addDays(18),
                'link'        => 'https://aptikom.or.id',
                'is_active'   => true,
            ],
            [
                'title'       => 'Program Volunteer Literasi Digital Desa',
                'description' => 'Program volunteer mengajarkan literasi digital kepada masyarakat desa di Jawa Barat selama 2 minggu.',
                'category'    => 'volunteer',
                'organizer'   => 'Relawan TIK Indonesia',
                'location'    => 'Cianjur, Jawa Barat',
                'start_date'  => now()->addDays(30),
                'end_date'    => now()->addDays(44),
                'deadline'    => now()->addDays(25),
                'link'        => 'https://relawantik.org',
                'is_active'   => true,
            ],
            [
                'title'       => 'Internship Program - Gojek Technology',
                'description' => 'Program magang 6 bulan di Gojek untuk mahasiswa S1 Teknik Informatika dan Sistem Informasi.',
                'category'    => 'magang',
                'organizer'   => 'Gojek',
                'location'    => 'Jakarta Selatan',
                'start_date'  => now()->addMonths(2),
                'end_date'    => now()->addMonths(8),
                'deadline'    => now()->addDays(30),
                'link'        => 'https://careers.gojek.com',
                'is_active'   => true,
            ],
        ];

        foreach ($opportunities as $opp) {
            Opportunity::create($opp);
        }
    }
}
