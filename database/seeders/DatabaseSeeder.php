<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\HasilRanking;
use App\Models\Kriteria;
use App\Models\MatriksPerbandingan;
use App\Models\Penilaian;
use App\Models\Perhitungan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user admin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@spk-ahp.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Contoh Studi Kasus: Pemilihan Laptop Terbaik

        // Kriteria
        $c1 = Kriteria::create(['kode_kriteria' => 'C1', 'nama_kriteria' => 'Harga', 'deskripsi' => 'Harga laptop (semakin murah semakin baik)', 'bobot' => 0]);
        $c2 = Kriteria::create(['kode_kriteria' => 'C2', 'nama_kriteria' => 'RAM', 'deskripsi' => 'Kapasitas RAM laptop', 'bobot' => 0]);
        $c3 = Kriteria::create(['kode_kriteria' => 'C3', 'nama_kriteria' => 'CPU', 'deskripsi' => 'Kekuatan prosesor laptop', 'bobot' => 0]);
        $c4 = Kriteria::create(['kode_kriteria' => 'C4', 'nama_kriteria' => 'Penyimpanan', 'deskripsi' => 'Kapasitas penyimpanan SSD', 'bobot' => 0]);
        $c5 = Kriteria::create(['kode_kriteria' => 'C5', 'nama_kriteria' => 'Layar', 'deskripsi' => 'Ukuran dan kualitas layar', 'bobot' => 0]);

        // Alternatif
        $a1 = Alternatif::create(['kode_alternatif' => 'A1', 'nama_alternatif' => 'Laptop ASUS VivoBook', 'deskripsi' => 'ASUS VivoBook 14, RAM 8GB, Ryzen 5, SSD 512GB']);
        $a2 = Alternatif::create(['kode_alternatif' => 'A2', 'nama_alternatif' => 'Laptop Lenovo IdeaPad', 'deskripsi' => 'Lenovo IdeaPad 3, RAM 8GB, Intel i5, SSD 512GB']);
        $a3 = Alternatif::create(['kode_alternatif' => 'A3', 'nama_alternatif' => 'Laptop HP Pavilion', 'deskripsi' => 'HP Pavilion 14, RAM 16GB, Intel i5, SSD 512GB']);
        $a4 = Alternatif::create(['kode_alternatif' => 'A4', 'nama_alternatif' => 'Laptop Acer Aspire', 'deskripsi' => 'Acer Aspire 5, RAM 8GB, Ryzen 5, SSD 256GB']);

        // Buat perhitungan sample
        $perhitungan = Perhitungan::create([
            'nama_perhitungan' => 'Pemilihan Laptop Terbaik 2024',
            'user_id' => $admin->id,
        ]);

        // Matriks Perbandingan Kriteria (Saaty Scale)
        // C1(Harga) vs C2(RAM): 3 (Sedikit lebih penting), C1 vs C3: 5, C1 vs C4: 7, C1 vs C5: 3
        // C2(RAM) vs C3(CPU): 3, C2 vs C4: 5, C2 vs C5: 2
        // C3(CPU) vs C4(Penyimpanan): 3, C3 vs C5: 2
        // C4(Penyimpanan) vs C5(Layar): 1/3

        $kriterias = [$c1, $c2, $c3, $c4, $c5];

        // Matriks perbandingan
        $comparisonMatrix = [
            [1,   3,   5,   7,   3],    // C1
            [1/3, 1,   3,   5,   2],    // C2
            [1/5, 1/3, 1,   3,   1/2],  // C3
            [1/7, 1/5, 1/3, 1,   1/3],  // C4
            [1/3, 1/2, 2,   3,   1],    // C5
        ];

        // Simpan matriks perbandingan ke database
        foreach ($kriterias as $i => $ki) {
            foreach ($kriterias as $j => $kj) {
                MatriksPerbandingan::create([
                    'perhitungan_id' => $perhitungan->id,
                    'kriteria_a_id' => $ki->id,
                    'kriteria_b_id' => $kj->id,
                    'nilai' => $comparisonMatrix[$i][$j],
                ]);
            }
        }

        // Penilaian Alternatif terhadap Kriteria (nilai 1-100)
        // [Alternatif][Kriteria]
        $penilaianMatrix = [
            // C1(Harga) C2(RAM) C3(CPU) C4(Penyimpanan) C5(Layar)
            [80, 70, 75, 85, 70],  // A1 - ASUS
            [75, 70, 80, 85, 75],  // A2 - Lenovo
            [60, 90, 80, 85, 80],  // A3 - HP
            [90, 70, 75, 60, 65],  // A4 - Acer
        ];

        $alternatifs = [$a1, $a2, $a3, $a4];

        foreach ($alternatifs as $i => $alt) {
            foreach ($kriterias as $j => $kriteria) {
                Penilaian::create([
                    'perhitungan_id' => $perhitungan->id,
                    'alternatif_id' => $alt->id,
                    'kriteria_id' => $kriteria->id,
                    'nilai' => $penilaianMatrix[$i][$j],
                ]);
            }
        }

        // Hitung ranking menggunakan AhpService
        $ahpService = new \App\Services\AhpService();
        $ahpService->hitungRanking($perhitungan->id);

        echo "Seed berhasil!\n";
        echo "Login: admin@spk-ahp.test / password\n";
    }
}
