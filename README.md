# SPK AHP - Sistem Pendukung Keputusan Metode AHP

Aplikasi web Sistem Pendukung Keputusan (SPK) menggunakan Metode Analytical Hierarchy Process (AHP) yang dibangun dengan Laravel 10.

## Fitur Utama

- **Autentikasi** - Login, Register, Forgot/Reset Password, Profile Management
- **Dashboard** - Statistik, grafik ranking, aktivitas terbaru
- **Master Data Kriteria** - CRUD dengan search, pagination, soft delete, restore
- **Master Data Alternatif** - CRUD dengan search, pagination, soft delete, restore
- **Matriks Perbandingan** - Input skala Saaty 1-9, auto-fill nilai kebalikan
- **Perhitungan AHP** - Matriks, Normalisasi, Priority Vector, Eigen Value, CI, CR
- **Validitas Konsistensi** - Cek CR <= 0.1
- **Penilaian Alternatif** - Input nilai alternatif terhadap kriteria
- **Ranking** - Skor akhir dengan visualisasi grafik
- **Laporan** - Kriteria, Alternatif, Perhitungan lengkap
- **Export** - PDF (DomPDF) & Excel (Maatwebsite)

## Studi Kasus

Contoh studi kasus: **Pemilihan Laptop Terbaik**
- 5 Kriteria: Harga, RAM, CPU, Penyimpanan, Layar
- 4 Alternatif: ASUS VivoBook, Lenovo IdeaPad, HP Pavilion, Acer Aspire

## Teknologi

| Komponen | Teknologi |
|----------|-----------|
| Backend | Laravel 10 |
| PHP | 8.1+ |
| Database | MySQL |
| Frontend | Tailwind CSS (CDN) |
| JavaScript | Vanilla JS |
| Charts | Chart.js |
| PDF | barryvdh/laravel-dompdf |
| Excel | maatwebsite/excel |

## Instalasi

### Prasyarat

- PHP 8.1 atau lebih tinggi
- Composer
- MySQL
- Node.js (untuk development)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repository-url>
cd spk-ahp

# 2. Install dependencies
composer install

# 3. Copy file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Konfigurasi database di file .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_ahp
DB_USERNAME=root
DB_PASSWORD=

# 6. Jalankan migrasi dan seeder
php artisan migrate --seed

# 7. Jalankan server
php artisan serve
```

### Akses Aplikasi

Buka browser dan akses: `http://localhost:8000`

### Akun Default

| Email | Password | Role |
|-------|----------|------|
| admin@spk-ahp.test | password | Admin |

## Struktur Database

### ERD (Entity Relationship Diagram)

```
users ──1:N── perhitungans ──1:N── matriks_perbandingans
    │                              ├── kriteria_a_id ── FK ── kriterias
    │                              └── kriteria_b_id ── FK ── kriterias
    │
    ├──1:N── penilaians ── FK ── alternatifs
    │              └── FK ── kriterias
    │
    └──1:N── hasil_rankings ── FK ── alternatifs
```

### Tabel

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Data pengguna |
| `kriterias` | Data kriteria (Soft Delete) |
| `alternatifs` | Data alternatif (Soft Delete) |
| `perhitungans` | Data perhitungan AHP (Soft Delete) |
| `matriks_perbandingans` | Matriks perbandingan kriteria |
| `penilaians` | Penilaian alternatif terhadap kriteria |
| `hasil_rankings` | Hasil ranking akhir |

## Alur Perhitungan AHP

```
1. Definisi Masalah
   ├── Identifikasi Kriteria
   └── Identifikasi Alternatif

2. Matriks Perbandingan
   ├── Input perbandingan pasangan kriteria (skala Saaty 1-9)
   └── Nilai kebalikan otomatis (1/n)

3. Normalisasi Matriks
   └── Setiap elemen / jumlah kolom

4. Priority Vector
   └── Rata-rata baris matriks normalisasi

5. Eigen Value (λ max)
   └── Σ(kolom total × priority vector)

6. Consistency Index (CI)
   └── CI = (λ max - n) / (n - 1)

7. Consistency Ratio (CR)
   └── CR = CI / RI
   ├── CR ≤ 0.1 → Konsisten ✓
   └── CR > 0.1 → Tidak Konsisten ✗

8. Penilaian Alternatif
   └── Input nilai setiap alternatif terhadap setiap kriteria

9. Ranking Akhir
   └── Skor = Σ(Bobot Kriteria × Nilai Alternatif)
```

### Tabel Random Index (RI)

| n | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9 | 10 |
|---|---|---|---|---|---|---|---|---|---|---|
| RI | 0 | 0 | 0.58 | 0.90 | 1.12 | 1.24 | 1.32 | 1.41 | 1.45 | 1.49 |

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/           # Auth controllers
│   │   ├── AlternatifController.php
│   │   ├── DashboardController.php
│   │   ├── KriteriaController.php
│   │   ├── LaporanController.php
│   │   ├── PenilaianController.php
│   │   ├── PerhitunganController.php
│   │   ├── ProfileController.php
│   │   ├── RankingController.php
│   │   └── TrashController.php
│   └── Requests/
│       ├── AlternatifRequest.php
│       ├── KriteriaRequest.php
│       └── PerhitunganRequest.php
├── Exports/
│   ├── AlternatifExport.php
│   ├── KriteriaExport.php
│   └── PerhitunganExport.php
├── Models/
│   ├── Alternatif.php
│   ├── HasilRanking.php
│   ├── Kriteria.php
│   ├── MatriksPerbandingan.php
│   ├── Penilaian.php
│   ├── Perhitungan.php
│   └── User.php
└── Services/
    └── AhpService.php      # Service perhitungan AHP

resources/views/
├── layouts/
│   └── app.blade.php       # Master layout
├── auth/                    # Auth views
├── kriteria/                 # CRUD Kriteria
├── alternatif/               # CRUD Alternatif
├── perhitungan/              # Perhitungan AHP
├── penilaian/                # Penilaian Alternatif
├── ranking/                  # Ranking
├── laporan/                  # Laporan
├── pdf/                      # PDF templates
├── profile/                  # Profile
└── trash/                    # Sampah (Soft Delete)
```

## Kode AHP Service

Service utama perhitungan AHP terdapat di `app/Services/AhpService.php` dengan metode:

| Metode | Deskripsi |
|--------|-----------|
| `hitungMatriks()` | Ambil matriks perbandingan dari DB |
| `hitungNormalisasi()` | Normalisasi matriks |
| `hitungPriorityVector()` | Hitung bobot prioritas |
| `hitungEigenValue()` | Hitung lambda max |
| `hitungConsistencyIndex()` | Hitung CI |
| `hitungConsistencyRatio()` | Hitung CR |
| `isConsistent()` | Cek konsistensi |
| `hitungRanking()` | Hitung ranking akhir |
| `getFullPerhitungan()` | Data perhitungan lengkap |

## License

MIT License
