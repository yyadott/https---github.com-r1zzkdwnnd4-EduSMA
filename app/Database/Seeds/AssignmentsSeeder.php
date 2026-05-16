<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AssignmentsSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
 
        $data = [
            // XII IPA 1 — Matematika (guru=Ahmad id=2, kelas_id=1)
            [
                'id'        => 1,
                'kelas_id'  => 1,
                'guru_id'   => 2,
                'judul'     => 'Latihan Soal Integral Bab 3',
                'deskripsi' => 'Kerjakan soal halaman 87–90 pada buku paket Matematika. Tulis langkah penyelesaian secara lengkap.',
                'deadline'  => date('Y-m-d H:i:s', strtotime('+7 days')),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'        => 2,
                'kelas_id'  => 1,
                'guru_id'   => 2,
                'judul'     => 'Tugas Limit Fungsi',
                'deskripsi' => 'Selesaikan 10 soal limit fungsi yang telah dibagikan di kelas.',
                'deadline'  => date('Y-m-d H:i:s', strtotime('+14 days')),
                'created_at' => $now,
                'updated_at' => $now,
            ],
 
            // XII IPA 1 — Kimia (guru=Dewi id=3, kelas_id=1)
            [
                'id'        => 3,
                'kelas_id'  => 1,
                'guru_id'   => 3,
                'judul'     => 'Laporan Praktikum Titrasi Asam-Basa',
                'deskripsi' => 'Buat laporan lengkap praktikum titrasi minggu lalu. Format: latar belakang, tujuan, alat & bahan, prosedur, data, analisis, kesimpulan.',
                'deadline'  => date('Y-m-d H:i:s', strtotime('+5 days')),
                'created_at' => $now,
                'updated_at' => $now,
            ],
 
            // XII IPA 2 — Fisika (guru=Ahmad id=2, kelas_id=2)
            [
                'id'        => 4,
                'kelas_id'  => 2,
                'guru_id'   => 2,
                'judul'     => 'Analisis Gerak Parabola',
                'deskripsi' => 'Kerjakan 5 soal gerak parabola dari modul yang telah dibagikan.',
                'deadline'  => date('Y-m-d H:i:s', strtotime('+10 days')),
                'created_at' => $now,
                'updated_at' => $now,
            ],
 
            // XI IPS 1 — Ekonomi (guru=Budi id=4, kelas_id=3)
            [
                'id'        => 5,
                'kelas_id'  => 3,
                'guru_id'   => 4,
                'judul'     => 'Makalah Sistem Ekonomi Indonesia',
                'deskripsi' => 'Buat makalah 5–10 halaman tentang sistem ekonomi campuran yang diterapkan di Indonesia beserta contoh kebijakan ekonomi terkini.',
                'deadline'  => date('Y-m-d H:i:s', strtotime('+21 days')),
                'created_at' => $now,
                'updated_at' => $now,
            ],
 
            // XI IPS 1 — Bahasa Inggris (guru=Ratna id=5, kelas_id=3)
            [
                'id'        => 6,
                'kelas_id'  => 3,
                'guru_id'   => 5,
                'judul'     => 'Writing Task: Descriptive Text',
                'deskripsi' => 'Write a descriptive text about your favorite place (150-200 words). Submit as PDF.',
                'deadline'  => date('Y-m-d H:i:s', strtotime('+3 days')),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
 
        $this->db->table('assignments')->insertBatch($data);
        echo "  ✓ AssignmentsSeeder: 6 assignment\n";
    }
}