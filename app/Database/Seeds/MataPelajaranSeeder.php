<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
 
        $data = [
            // id=1  — diajar Ahmad (guru id=2)
            ['id' => 1, 'nama_mapel' => 'Matematika',       'kode_mapel' => 'MTK-XII',  'deskripsi' => 'Matematika tingkat XII',        'created_at' => $now, 'updated_at' => $now],
            // id=2  — diajar Ahmad (guru id=2)
            ['id' => 2, 'nama_mapel' => 'Fisika',            'kode_mapel' => 'FIS-XII',  'deskripsi' => 'Fisika tingkat XII',            'created_at' => $now, 'updated_at' => $now],
            // id=3  — diajar Dewi (guru id=3)
            ['id' => 3, 'nama_mapel' => 'Kimia',             'kode_mapel' => 'KIM-XII',  'deskripsi' => 'Kimia tingkat XII',             'created_at' => $now, 'updated_at' => $now],
            // id=4  — diajar Dewi (guru id=3) di XI IPS
            ['id' => 4, 'nama_mapel' => 'Bahasa Indonesia',  'kode_mapel' => 'BIND-XI',  'deskripsi' => 'Bahasa Indonesia tingkat XI',   'created_at' => $now, 'updated_at' => $now],
            // id=5  — diajar Budi (guru id=4) di XI IPS
            ['id' => 5, 'nama_mapel' => 'Ekonomi',           'kode_mapel' => 'EKO-XI',   'deskripsi' => 'Ekonomi tingkat XI',            'created_at' => $now, 'updated_at' => $now],
            // id=6  — diajar Ratna (guru id=5) di semua kelas
            ['id' => 6, 'nama_mapel' => 'Bahasa Inggris',    'kode_mapel' => 'BING-ALL', 'deskripsi' => 'Bahasa Inggris semua tingkat',  'created_at' => $now, 'updated_at' => $now],
        ];
 
        $this->db->table('mata_pelajaran')->insertBatch($data);
        echo "  ✓ MataPelajaranSeeder: 6 mata pelajaran\n";
    }
}