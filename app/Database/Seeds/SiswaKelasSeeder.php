<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiswaKelasSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
 
        // siswa id 6-9   → XII IPA 1 (kelas_id=1)
        // siswa id 10-13 → XII IPA 2 (kelas_id=2)
        // siswa id 14-17 → XI IPS 1  (kelas_id=3)
 
        $data = [
            ['siswa_id' =>  6, 'kelas_id' => 1, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' =>  7, 'kelas_id' => 1, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' =>  8, 'kelas_id' => 1, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' =>  9, 'kelas_id' => 1, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' => 10, 'kelas_id' => 2, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' => 11, 'kelas_id' => 2, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' => 12, 'kelas_id' => 2, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' => 13, 'kelas_id' => 2, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' => 14, 'kelas_id' => 3, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' => 15, 'kelas_id' => 3, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' => 16, 'kelas_id' => 3, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
            ['siswa_id' => 17, 'kelas_id' => 3, 'tahun_ajaran' => '2025/2026', 'created_at' => $now],
        ];
 
        $this->db->table('siswa_kelas')->insertBatch($data);
        echo "  ✓ SiswaKelasSeeder: 12 assign siswa ke kelas\n";
    }
}