<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        $rewards = [
            [
                'name'            => 'Voucher Makan Siang',
                'description'     => 'Voucher makan siang di kantin kampus senilai Rp 25.000.',
                'points_required' => 30,
                'stock'           => 100,
                'is_active'       => true,
            ],
            [
                'name'            => 'Merchandise Smart Campus',
                'description'     => 'Kaos eksklusif Smart Campus untuk mahasiswa berprestasi.',
                'points_required' => 75,
                'stock'           => 50,
                'is_active'       => true,
            ],
            [
                'name'            => 'Voucher Kursus Online Dicoding',
                'description'     => 'Akses 1 kursus premium di platform Dicoding Indonesia.',
                'points_required' => 100,
                'stock'           => 30,
                'is_active'       => true,
            ],
            [
                'name'            => 'Sertifikat Prestasi Kampus',
                'description'     => 'Sertifikat penghargaan resmi dari kampus untuk mahasiswa berprestasi.',
                'points_required' => 50,
                'stock'           => 200,
                'is_active'       => true,
            ],
            [
                'name'            => 'Akses Perpustakaan Digital Premium',
                'description'     => 'Akses 3 bulan ke koleksi buku digital premium kampus.',
                'points_required' => 150,
                'stock'           => 20,
                'is_active'       => true,
            ],
            [
                'name'            => 'Beasiswa Semester',
                'description'     => 'Rekomendasi beasiswa satu semester untuk mahasiswa top performer.',
                'points_required' => 500,
                'stock'           => 5,
                'is_active'       => true,
            ],
        ];

        foreach ($rewards as $reward) {
            Reward::create($reward);
        }
    }
}
