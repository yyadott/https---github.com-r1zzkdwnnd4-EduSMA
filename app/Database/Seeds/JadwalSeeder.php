<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
 
        // guru_id: 2=Ahmad(MTK,FIS), 3=Dewi(KIM,BIND), 4=Budi(EKO), 5=Ratna(BING)
        // kelas_id: 1=XII IPA 1, 2=XII IPA 2, 3=XI IPS 1
        // mapel_id: 1=MTK, 2=FIS, 3=KIM, 4=BIND, 5=EKO, 6=BING
 
        $data = [
            // ── XII IPA 1 (kelas_id=1) ──────────────────────────
            // Matematika — Ahmad
            ['id' =>  1, 'kelas_id' => 1, 'mapel_id' => 1, 'guru_id' => 2, 'hari' => 'Senin',  'jam_mulai' => '07:00:00', 'jam_selesai' => '08:30:00', 'ruangan' => 'R101', 'created_at' => $now, 'updated_at' => $now],
            // Fisika — Ahmad
            ['id' =>  2, 'kelas_id' => 1, 'mapel_id' => 2, 'guru_id' => 2, 'hari' => 'Selasa', 'jam_mulai' => '07:00:00', 'jam_selesai' => '08:30:00', 'ruangan' => 'R101', 'created_at' => $now, 'updated_at' => $now],
            // Kimia — Dewi
            ['id' =>  3, 'kelas_id' => 1, 'mapel_id' => 3, 'guru_id' => 3, 'hari' => 'Rabu',   'jam_mulai' => '07:00:00', 'jam_selesai' => '08:30:00', 'ruangan' => 'Lab Kimia', 'created_at' => $now, 'updated_at' => $now],
            // Bahasa Inggris — Ratna
            ['id' =>  4, 'kelas_id' => 1, 'mapel_id' => 6, 'guru_id' => 5, 'hari' => 'Kamis',  'jam_mulai' => '07:00:00', 'jam_selesai' => '08:30:00', 'ruangan' => 'R101', 'created_at' => $now, 'updated_at' => $now],
 
            // ── XII IPA 2 (kelas_id=2) ──────────────────────────
            // Matematika — Ahmad (jam berbeda, tidak konflik)
            ['id' =>  5, 'kelas_id' => 2, 'mapel_id' => 1, 'guru_id' => 2, 'hari' => 'Senin',  'jam_mulai' => '09:00:00', 'jam_selesai' => '10:30:00', 'ruangan' => 'R102', 'created_at' => $now, 'updated_at' => $now],
            // Fisika — Ahmad
            ['id' =>  6, 'kelas_id' => 2, 'mapel_id' => 2, 'guru_id' => 2, 'hari' => 'Kamis',  'jam_mulai' => '07:00:00', 'jam_selesai' => '08:30:00', 'ruangan' => 'R102', 'created_at' => $now, 'updated_at' => $now],
            // Kimia — Dewi
            ['id' =>  7, 'kelas_id' => 2, 'mapel_id' => 3, 'guru_id' => 3, 'hari' => 'Jumat',  'jam_mulai' => '07:00:00', 'jam_selesai' => '08:30:00', 'ruangan' => 'Lab Kimia', 'created_at' => $now, 'updated_at' => $now],
            // Bahasa Inggris — Ratna
            ['id' =>  8, 'kelas_id' => 2, 'mapel_id' => 6, 'guru_id' => 5, 'hari' => 'Rabu',   'jam_mulai' => '09:00:00', 'jam_selesai' => '10:30:00', 'ruangan' => 'R102', 'created_at' => $now, 'updated_at' => $now],
 
            // ── XI IPS 1 (kelas_id=3) ───────────────────────────
            // Bahasa Indonesia — Dewi
            ['id' =>  9, 'kelas_id' => 3, 'mapel_id' => 4, 'guru_id' => 3, 'hari' => 'Selasa', 'jam_mulai' => '09:00:00', 'jam_selesai' => '10:30:00', 'ruangan' => 'R201', 'created_at' => $now, 'updated_at' => $now],
            // Ekonomi — Budi
            ['id' => 10, 'kelas_id' => 3, 'mapel_id' => 5, 'guru_id' => 4, 'hari' => 'Rabu',   'jam_mulai' => '09:00:00', 'jam_selesai' => '10:30:00', 'ruangan' => 'R201', 'created_at' => $now, 'updated_at' => $now],
            // Bahasa Inggris — Ratna
            ['id' => 11, 'kelas_id' => 3, 'mapel_id' => 6, 'guru_id' => 5, 'hari' => 'Jumat',  'jam_mulai' => '09:00:00', 'jam_selesai' => '10:30:00', 'ruangan' => 'R201', 'created_at' => $now, 'updated_at' => $now],
        ];
 
        $this->db->table('jadwal')->insertBatch($data);
        echo "  ✓ JadwalSeeder: 11 jadwal (4 XII IPA 1, 4 XII IPA 2, 3 XI IPS 1)\n";
    }
}