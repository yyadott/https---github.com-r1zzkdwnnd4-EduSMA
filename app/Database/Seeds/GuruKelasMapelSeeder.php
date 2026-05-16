<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GuruKelasMapelSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
 
        // Ahmad (id=2): MTK & FIS di XII IPA 1 dan XII IPA 2
        // Dewi  (id=3): KIM di XII IPA 1 & 2, BIND di XI IPS 1
        // Budi  (id=4): EKO di XI IPS 1
        // Ratna (id=5): BING di semua kelas
 
        $data = [
            // Ahmad — Matematika
            ['guru_id' => 2, 'kelas_id' => 1, 'mapel_id' => 1, 'created_at' => $now],
            ['guru_id' => 2, 'kelas_id' => 2, 'mapel_id' => 1, 'created_at' => $now],
            // Ahmad — Fisika
            ['guru_id' => 2, 'kelas_id' => 1, 'mapel_id' => 2, 'created_at' => $now],
            ['guru_id' => 2, 'kelas_id' => 2, 'mapel_id' => 2, 'created_at' => $now],
            // Dewi — Kimia
            ['guru_id' => 3, 'kelas_id' => 1, 'mapel_id' => 3, 'created_at' => $now],
            ['guru_id' => 3, 'kelas_id' => 2, 'mapel_id' => 3, 'created_at' => $now],
            // Dewi — Bahasa Indonesia
            ['guru_id' => 3, 'kelas_id' => 3, 'mapel_id' => 4, 'created_at' => $now],
            // Budi — Ekonomi
            ['guru_id' => 4, 'kelas_id' => 3, 'mapel_id' => 5, 'created_at' => $now],
            // Ratna — Bahasa Inggris (semua kelas)
            ['guru_id' => 5, 'kelas_id' => 1, 'mapel_id' => 6, 'created_at' => $now],
            ['guru_id' => 5, 'kelas_id' => 2, 'mapel_id' => 6, 'created_at' => $now],
            ['guru_id' => 5, 'kelas_id' => 3, 'mapel_id' => 6, 'created_at' => $now],
        ];
 
        $this->db->table('guru_kelas_mapel')->insertBatch($data);
        echo "  ✓ GuruKelasMapelSeeder: 11 assign guru ke kelas+mapel\n";
    }
}