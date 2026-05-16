<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $now  = date('Y-m-d H:i:s');
        $data = [];
 
        // Jadwal 1: XII IPA 1 — MTK Senin (guru=Ahmad id=2)
        // Siswa XII IPA 1: id 6,7,8,9
        // Simulasi 3 pertemuan terakhir (Senin -7, -14, -21 hari)
        $hariLalu = [7, 14, 21];
        $statusMap = [
            6 => ['Hadir', 'Hadir', 'Hadir'],
            7 => ['Hadir', 'Sakit', 'Hadir'],
            8 => ['Izin',  'Hadir', 'Alpha'],
            9 => ['Hadir', 'Hadir', 'Hadir'],
        ];
 
        foreach ($hariLalu as $idx => $hari) {
            $tanggal = date('Y-m-d', strtotime("-{$hari} days"));
            foreach ([6, 7, 8, 9] as $siswaId) {
                $data[] = [
                    'jadwal_id'    => 1,
                    'siswa_id'     => $siswaId,
                    'tanggal'      => $tanggal,
                    'status'       => $statusMap[$siswaId][$idx],
                    'diinput_oleh' => 2, // Ahmad
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }
 
        // Jadwal 5: XII IPA 2 — MTK Senin (guru=Ahmad id=2)
        // Siswa XII IPA 2: id 10,11,12,13
        $statusMapIpa2 = [
            10 => ['Hadir', 'Hadir', 'Izin'],
            11 => ['Hadir', 'Hadir', 'Hadir'],
            12 => ['Sakit', 'Hadir', 'Hadir'],
            13 => ['Hadir', 'Alpha', 'Hadir'],
        ];
 
        foreach ($hariLalu as $idx => $hari) {
            $tanggal = date('Y-m-d', strtotime("-{$hari} days"));
            foreach ([10, 11, 12, 13] as $siswaId) {
                $data[] = [
                    'jadwal_id'    => 5,
                    'siswa_id'     => $siswaId,
                    'tanggal'      => $tanggal,
                    'status'       => $statusMapIpa2[$siswaId][$idx],
                    'diinput_oleh' => 2, // Ahmad
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }
 
        // Jadwal 9: XI IPS 1 — B. Indonesia Selasa (guru=Dewi id=3)
        // Siswa XI IPS 1: id 14,15,16,17
        $statusMapIps = [
            14 => ['Hadir', 'Hadir'],
            15 => ['Hadir', 'Hadir'],
            16 => ['Hadir', 'Izin' ],
            17 => ['Alpha', 'Hadir'],
        ];
 
        foreach ([7, 14] as $idx => $hari) {
            $tanggal = date('Y-m-d', strtotime("-{$hari} days"));
            foreach ([14, 15, 16, 17] as $siswaId) {
                $data[] = [
                    'jadwal_id'    => 9,
                    'siswa_id'     => $siswaId,
                    'tanggal'      => $tanggal,
                    'status'       => $statusMapIps[$siswaId][$idx],
                    'diinput_oleh' => 3, // Dewi
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }
 
        $this->db->table('absensi')->insertBatch($data);
        echo "  ✓ AbsensiSeeder: " . count($data) . " record absensi\n";
    }
}