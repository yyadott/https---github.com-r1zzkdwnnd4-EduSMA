<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
 
        $data = [
            // id=1: XII IPA 1
            ['id' => 1, 'nama_kelas' => 'XII IPA 1', 'tingkat' => 'XII', 'tahun_ajaran' => '2025/2026', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            // id=2: XII IPA 2
            ['id' => 2, 'nama_kelas' => 'XII IPA 2', 'tingkat' => 'XII', 'tahun_ajaran' => '2025/2026', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            // id=3: XI IPS 1
            ['id' => 3, 'nama_kelas' => 'XI IPS 1',  'tingkat' => 'XI',  'tahun_ajaran' => '2025/2026', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
 
        $this->db->table('kelas')->insertBatch($data);
        echo "  ✓ KelasSeeder: 3 kelas\n";
    }
}