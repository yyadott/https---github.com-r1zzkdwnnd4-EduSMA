<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * MainSeeder — Orchestrator semua seeder EduSMA.
 *
 * Jalankan dengan: php spark db:seed MainSeeder
 *
 * Urutan WAJIB diikuti karena ada FK:
 * 1. Users          (tidak ada FK)
 * 2. Kelas          (tidak ada FK)
 * 3. MataPelajaran  (tidak ada FK)
 * 4. Jadwal         (FK ke users, kelas, mata_pelajaran)
 * 5. SiswaKelas     (FK ke users, kelas)
 * 6. GuruKelasMapel (FK ke users, kelas, mata_pelajaran)
 * 7. Assignments    (FK ke kelas, users)
 * 8. NilaiHarian    (FK ke users, kelas, mata_pelajaran)
 * 9. NilaiUjian     (FK ke users, kelas, mata_pelajaran)
 * 10. Absensi       (FK ke jadwal, users)
 * 11. Pengumuman    (FK ke users)
 */
class MainSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UsersSeeder::class);
        $this->call(KelasSeeder::class);
        $this->call(MataPelajaranSeeder::class);
        $this->call(JadwalSeeder::class);
        $this->call(SiswaKelasSeeder::class);
        $this->call(GuruKelasMapelSeeder::class);
        $this->call(AssignmentsSeeder::class);
        $this->call(NilaiHarianSeeder::class);
        $this->call(NilaiUjianSeeder::class);
        $this->call(AbsensiSeeder::class);
        $this->call(PengumumanSeeder::class);

        echo "\n✓ Semua seeder EduSMA berhasil dijalankan.\n";
        echo "  Login dengan password: Password123!\n\n";
    }
}