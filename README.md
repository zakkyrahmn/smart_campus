# Smart Campus – University Talent Hub

Platform manajemen talenta mahasiswa berbasis poin — skill, sertifikat, portfolio, leaderboard, reward, dan rekomendasi karir via AI (Google Gemini).

**Stack:** Laravel 12 · MySQL 8 · Tailwind CSS · Alpine.js · Docker

---

## Cara Menjalankan

**Prasyarat:** Docker Desktop

```bash
cd smart-campus

cp .env.example .env
```

Edit `.env`, pastikan bagian database seperti ini:

```env
DB_HOST=db
DB_USERNAME=smart_campus
DB_PASSWORD=secret
DB_DATABASE=smart_campus
```

```bash
docker-compose up -d --build

# Tunggu ~30 detik sampai MySQL siap, lalu:
docker-compose exec app php artisan migrate:fresh --seed
```

Buka **http://localhost:8000**

---

## Akun Default

| Role | Email | Password |
|---|---|---|
| Admin | `admin@smartcampus.id` | `password` |
| Mahasiswa | `budi.santoso@student.smartcampus.id` | `password` |
| Mahasiswa | `siti.rahayu@student.smartcampus.id` | `password` |
| *(8 mahasiswa lain)* | `nama.lengkap@student.smartcampus.id` | `password` |

---

## Environment Variables Penting

| Variable | Keterangan |
|---|---|
| `APP_KEY` | Di-generate otomatis saat build |
| `GEMINI_API_KEY` | Opsional. Tanpa ini, fitur AI berjalan di mode demo. Dapatkan di https://aistudio.google.com/app/apikey |

---

## Sistem Poin

| Aktivitas | Poin |
|---|---|
| Skill disetujui | +5 |
| Sertifikat Lokal / Regional / Nasional / Internasional | +1 / +3 / +5 / +10 |
| Portfolio Personal / Freelance / Industri | +2 / +5 / +8 |
| Klaim reward | −N (sesuai harga reward) |
