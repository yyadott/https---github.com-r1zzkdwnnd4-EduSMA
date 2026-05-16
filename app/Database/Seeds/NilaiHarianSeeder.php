<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NilaiHarianSeeder extends Seeder
{
    public function run(): void
    {
        $now  = date('Y-m-d H:i:s');
        $data = [];
 
        // Siswa XII IPA 1 (id 6,7,8,9) — Matematika (kelas=1, mapel=1, guru=2)
        $siswaipaA = [6, 7, 8, 9];
        $nilaiBase = [
            6 => ['tugas' => [85, 88, 82], 'kuis' => [78, 80], 'pr' => [90, 87]],
            7 => ['tugas' => [92, 95, 90], 'kuis' => [88, 91], 'pr' => [95, 93]],
            8 => ['tugas' => [70, 72, 68], 'kuis' => [65, 68], 'pr' => [75, 72]],
            9 => ['tugas' => [80, 78, 83], 'kuis' => [75, 79], 'pr' => [82, 80]],
        ];
 
        foreach ($nilaiBase as $siswaId => $nilaiArr) {
            foreach ($nilaiArr['tugas'] as $i => $nilai) {
                $data[] = [
                    'siswa_id'   => $siswaId,
                    'kelas_id'   => 1,
                    'mapel_id'   => 1,
                    'guru_id'    => 2,
                    'jenis'      => 'tugas',
                    'nilai'      => $nilai,
                    'keterangan' => 'Tugas Bab ' . ($i + 1),
                    'tanggal'    => date('Y-m-d', strtotime('-' . (($i + 1) * 7) . ' days')),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach ($nilaiArr['kuis'] as $i => $nilai) {
                $data[] = [
                    'siswa_id'   => $siswaId,
                    'kelas_id'   => 1,
                    'mapel_id'   => 1,
                    'guru_id'    => 2,
                    'jenis'      => 'kuis',
                    'nilai'      => $nilai,
                    'keterangan' => 'Kuis Minggu ' . ($i + 1),
                    'tanggal'    => date('Y-m-d', strtotime('-' . (($i + 1) * 5) . ' days')),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach ($nilaiArr['pr'] as $i => $nilai) {
                $data[] = [
                    'siswa_id'   => $siswaId,
                    'kelas_id'   => 1,
                    'mapel_id'   => 1,
                    'guru_id'    => 2,
                    'jenis'      => 'pr',
                    'nilai'      => $nilai,
                    'keterangan' => 'PR Minggu ' . ($i + 1),
                    'tanggal'    => date('Y-m-d', strtotime('-' . (($i + 1) * 6) . ' days')),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
 
        // Siswa XII IPA 1 — Kimia (kelas=1, mapel=3, guru=3)
        $nilaiKimia = [
            6 => [80, 77], 7 => [88, 85], 8 => [68, 65], 9 => [75, 72],
        ];
        foreach ($nilaiKimia as $siswaId => $nilaiArr) {
            $data[] = ['siswa_id' => $siswaId, 'kelas_id' => 1, 'mapel_id' => 3, 'guru_id' => 3, 'jenis' => 'tugas', 'nilai' => $nilaiArr[0], 'keterangan' => 'Laporan Praktikum 1', 'tanggal' => date('Y-m-d', strtotime('-10 days')), 'created_at' => $now, 'updated_at' => $now];
            $data[] = ['siswa_id' => $siswaId, 'kelas_id' => 1, 'mapel_id' => 3, 'guru_id' => 3, 'jenis' => 'kuis',  'nilai' => $nilaiArr[1], 'keterangan' => 'Kuis Ikatan Kimia',    'tanggal' => date('Y-m-d', strtotime('-5 days')),  'created_at' => $now, 'updated_at' => $now];
        }
 
        // Siswa XII IPA 2 (id 10,11,12,13) — Fisika (kelas=2, mapel=2, guru=2)
        $nilaiFisika = [
            10 => [78, 75, 80], 11 => [85, 88, 83],
            12 => [65, 68, 70], 13 => [72, 74, 76],
        ];
        foreach ($nilaiFisika as $siswaId => $nilaiArr) {
            foreach ($nilaiArr as $i => $nilai) {
                $jenis = ['tugas', 'kuis', 'pr'][$i];
                $data[] = ['siswa_id' => $siswaId, 'kelas_id' => 2, 'mapel_id' => 2, 'guru_id' => 2, 'jenis' => $jenis, 'nilai' => $nilai, 'keterangan' => ucfirst($jenis) . ' Fisika ' . ($i + 1), 'tanggal' => date('Y-m-d', strtotime('-' . (($i + 1) * 7) . ' days')), 'created_at' => $now, 'updated_at' => $now];
            }
        }
 
        // Siswa XI IPS 1 (id 14,15,16,17) — Ekonomi (kelas=3, mapel=5, guru=4)
        $nilaiEko = [
            14 => [82, 79, 85], 15 => [90, 88, 92],
            16 => [73, 70, 75], 17 => [78, 76, 80],
        ];
        foreach ($nilaiEko as $siswaId => $nilaiArr) {
            foreach ($nilaiArr as $i => $nilai) {
                $jenis = ['tugas', 'kuis', 'pr'][$i];
                $data[] = ['siswa_id' => $siswaId, 'kelas_id' => 3, 'mapel_id' => 5, 'guru_id' => 4, 'jenis' => $jenis, 'nilai' => $nilai, 'keterangan' => ucfirst($jenis) . ' Ekonomi ' . ($i + 1), 'tanggal' => date('Y-m-d', strtotime('-' . (($i + 1) * 6) . ' days')), 'created_at' => $now, 'updated_at' => $now];
            }
        }
 
        $this->db->table('nilai_harian')->insertBatch($data);
        echo "  ✓ NilaiHarianSeeder: " . count($data) . " record nilai harian\n";
    }
}