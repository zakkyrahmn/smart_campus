<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Point;
use App\Models\Portfolio;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name'              => 'Administrator',
            'email'             => 'admin@smartcampus.id',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        // Create sample mahasiswa
        $mahasiswaData = [
            ['name' => 'Budi Santoso',    'nim' => '2021001001', 'prodi' => 'Teknik Informatika',   'angkatan' => 2021],
            ['name' => 'Siti Rahayu',     'nim' => '2021001002', 'prodi' => 'Sistem Informasi',      'angkatan' => 2021],
            ['name' => 'Ahmad Fauzi',     'nim' => '2022001003', 'prodi' => 'Ilmu Komputer',          'angkatan' => 2022],
            ['name' => 'Dewi Lestari',    'nim' => '2022001004', 'prodi' => 'Teknik Informatika',   'angkatan' => 2022],
            ['name' => 'Rizki Pratama',   'nim' => '2022001005', 'prodi' => 'Sistem Informasi',      'angkatan' => 2022],
            ['name' => 'Maya Putri',      'nim' => '2023001006', 'prodi' => 'Teknik Informatika',   'angkatan' => 2023],
            ['name' => 'Dani Setiawan',   'nim' => '2023001007', 'prodi' => 'Manajemen Informatika', 'angkatan' => 2023],
            ['name' => 'Rina Wulandari',  'nim' => '2023001008', 'prodi' => 'Sistem Informasi',      'angkatan' => 2023],
            ['name' => 'Hendra Wijaya',   'nim' => '2024001009', 'prodi' => 'Ilmu Komputer',          'angkatan' => 2024],
            ['name' => 'Nur Hidayah',     'nim' => '2024001010', 'prodi' => 'Teknik Informatika',   'angkatan' => 2024],
        ];

        foreach ($mahasiswaData as $data) {
            $user = User::create([
                'name'              => $data['name'],
                'email'             => strtolower(str_replace(' ', '.', $data['name'])) . '@student.smartcampus.id',
                'password'          => Hash::make('password'),
                'role'              => 'mahasiswa',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]);

            Profile::create([
                'user_id'       => $user->id,
                'nim'           => $data['nim'],
                'program_studi' => $data['prodi'],
                'angkatan'      => $data['angkatan'],
                'bio'           => 'Mahasiswa aktif ' . $data['prodi'] . ' angkatan ' . $data['angkatan'] . '. Tertarik di bidang pengembangan perangkat lunak dan teknologi informasi.',
                'phone'         => '0812' . rand(10000000, 99999999),
                'linkedin'      => 'https://linkedin.com/in/' . strtolower(str_replace(' ', '-', $data['name'])),
                'github'        => 'https://github.com/' . strtolower(str_replace(' ', '', $data['name'])),
            ]);

            // Add skills
            $skillNames = ['Laravel', 'Vue.js', 'React', 'Python', 'Docker', 'MySQL', 'Flutter', 'Node.js'];
            shuffle($skillNames);
            $selectedSkills = array_slice($skillNames, 0, rand(2, 4));
            foreach ($selectedSkills as $skillName) {
                Skill::create([
                    'user_id'    => $user->id,
                    'name'       => $skillName,
                    'level'      => ['Beginner','Intermediate','Advanced','Expert'][rand(0,3)],
                    'status'     => 'approved',
                    'approved_at' => now(),
                    'approved_by' => $admin->id,
                ]);
            }

            // Add certificates
            $certData = [
                ['name' => 'Laravel Developer Certificate', 'issuer' => 'Dicoding', 'level' => 'nasional'],
                ['name' => 'AWS Cloud Practitioner',        'issuer' => 'Amazon',   'level' => 'internasional'],
                ['name' => 'Web Development Bootcamp',      'issuer' => 'Udemy',    'level' => 'regional'],
            ];
            shuffle($certData);
            $selectedCerts = array_slice($certData, 0, rand(1, 2));
            foreach ($selectedCerts as $cert) {
                Certificate::create([
                    'user_id'    => $user->id,
                    'name'       => $cert['name'],
                    'issuer'     => $cert['issuer'],
                    'level'      => $cert['level'],
                    'status'     => 'approved',
                    'approved_at' => now(),
                    'approved_by' => $admin->id,
                ]);
            }

            // Add portfolios
            $portData = [
                ['title' => 'E-Commerce App',     'category' => 'industri'],
                ['title' => 'Task Manager',        'category' => 'personal'],
                ['title' => 'Freelance Dashboard', 'category' => 'freelance'],
            ];
            shuffle($portData);
            $selectedPorts = array_slice($portData, 0, rand(1, 2));
            foreach ($selectedPorts as $port) {
                Portfolio::create([
                    'user_id'     => $user->id,
                    'title'       => $port['title'],
                    'description' => 'Project ' . $port['title'] . ' yang dibangun menggunakan teknologi modern.',
                    'category'    => $port['category'],
                    'github_link' => 'https://github.com/user/project',
                    'status'      => 'approved',
                    'approved_at' => now(),
                    'approved_by' => $admin->id,
                ]);
            }

            // Calculate and assign points
            $this->assignPoints($user, $admin);
        }

        // Add some pending items for demo
        $firstMahasiswa = User::where('role', 'mahasiswa')->first();
        Skill::create([
            'user_id' => $firstMahasiswa->id,
            'name'    => 'Kubernetes',
            'level'   => 'Intermediate',
            'status'  => 'pending',
        ]);
        Certificate::create([
            'user_id' => $firstMahasiswa->id,
            'name'    => 'Google Cloud Associate',
            'issuer'  => 'Google',
            'level'   => 'internasional',
            'status'  => 'pending',
        ]);
        Portfolio::create([
            'user_id'     => $firstMahasiswa->id,
            'title'       => 'AI Chatbot Project',
            'description' => 'Chatbot berbasis AI menggunakan Python dan OpenAI API.',
            'category'    => 'personal',
            'status'      => 'pending',
        ]);
    }

    private function assignPoints(User $user, User $admin): void
    {
        $certPoints = [
            'lokal' => 1, 'regional' => 3, 'nasional' => 5, 'internasional' => 10,
        ];
        $portPoints = [
            'personal' => 2, 'freelance' => 5, 'industri' => 8,
        ];

        foreach ($user->certificates()->where('status', 'approved')->get() as $cert) {
            $pts = $certPoints[$cert->level] ?? 1;
            Point::create([
                'user_id'     => $user->id,
                'amount'      => $pts,
                'type'        => 'credit',
                'source_type' => Certificate::class,
                'source_id'   => $cert->id,
                'description' => 'Sertifikat disetujui: ' . $cert->name,
                'awarded_by'  => $admin->id,
            ]);
        }

        foreach ($user->portfolios()->where('status', 'approved')->get() as $port) {
            $pts = $portPoints[$port->category] ?? 2;
            Point::create([
                'user_id'     => $user->id,
                'amount'      => $pts,
                'type'        => 'credit',
                'source_type' => Portfolio::class,
                'source_id'   => $port->id,
                'description' => 'Portfolio disetujui: ' . $port->title,
                'awarded_by'  => $admin->id,
            ]);
        }
    }
}
