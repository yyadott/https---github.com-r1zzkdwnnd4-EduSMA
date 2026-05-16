<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NilaiUjianSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $ta  = '2025/2026';
        $sem = 'ganjil';
 
        // Format: [siswa_id, kelas_id, mapel_id, uts, uas]
        // UAS sengaja null untuk beberapa siswa (simulasi belum diinput)
        $raw = [
            // XII IPA 1 — Matematika
            [6,  1, 1, 82.50, 85.00],
            [7,  1, 1, 91.00, 93.50],
            [8,  1, 1, 68.00, null ],  // UAS belum diinput
            [9,  1, 1, 76.50, 79.00],
            // XII IPA 1 — Kimia
            [6,  1, 3, 79.00, 81.50],
            [7,  1, 3, 85.50, 88.00],
            [8,  1, 3, 64.00, null ],
            [9,  1, 3, 73.50, 76.00],
            // XII IPA 2 — Fisika
            [10, 2, 2, 75.00, 78.50],
            [11, 2, 2, 88.00, 90.00],
            [12, 2, 2, 62.50, null ],
            [13, 2, 2, 70.00, 73.00],
            // XI IPS 1 — Ekonomi
            [14, 3, 5, 80.00, 83.00],
            [15, 3, 5, 92.00, 94.50],
            [16, 3, 5, 68.50, null ],
            [17, 3, 5, 76.00, 79.50],
        ];
 
        $data = [];
        foreach ($raw as $r) {
            [$siswaId, $kelasId, $mapelId, $uts, $uas] = $r;
            // UTS — semua siswa sudah dapat
            $data[] = ['siswa_id' => $siswaId, 'kelas_id' => $kelasId, 'mapel_id' => $mapelId, 'jenis' => 'uts', 'nilai' => $uts, 'tahun_ajaran' => $ta, 'semester' => $sem, 'created_at' => $now, 'updated_at' => $now];
            // UAS — hanya yang sudah diinput
            if ($uas !== null) {
                $data[] = ['siswa_id' => $siswaId, 'kelas_id' => $kelasId, 'mapel_id' => $mapelId, 'jenis' => 'uas', 'nilai' => $uas, 'tahun_ajaran' => $ta, 'semester' => $sem, 'created_at' => $now, 'updated_at' => $now];
            }
        }
 
        $this->db->table('nilai_ujian')->insertBatch($data);
        echo "  ✓ NilaiUjianSeeder: " . count($data) . " record nilai ujian (UTS+UAS)\n";
    }
}