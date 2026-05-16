<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
 
        $data = [
            [
                'admin_id'        => 1,
                'judul'           => 'Jadwal UTS Semester Ganjil 2025/2026',
                'konten'          => 'UTS Semester Ganjil akan dilaksanakan pada tanggal 20–25 Oktober 2025. Seluruh siswa diharapkan mempersiapkan diri dengan baik. Tidak ada susulan kecuali dengan surat keterangan resmi.',
                'tanggal_mulai'   => date('Y-m-d'),
                'tanggal_selesai' => date('Y-m-d', strtotime('+30 days')),
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'admin_id'        => 1,
                'judul'           => 'Libur Nasional Hari Pahlawan 10 November 2025',
                'konten'          => 'Diberitahukan kepada seluruh warga sekolah bahwa pada tanggal 10 November 2025, sekolah diliburkan dalam rangka memperingati Hari Pahlawan Nasional. Kegiatan belajar mengajar dilanjutkan pada tanggal 11 November 2025.',
                'tanggal_mulai'   => date('Y-m-d'),
                'tanggal_selesai' => date('Y-m-d', strtotime('+14 days')),
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'admin_id'        => 1,
                'judul'           => 'Pengumpulan Formulir Data Siswa Baru',
                'konten'          => 'Bagi siswa kelas X yang belum menyerahkan formulir data diri, harap segera mengumpulkan ke ruang TU paling lambat tanggal 15 Agustus 2025. Formulir dapat diunduh di website sekolah.',
                'tanggal_mulai'   => date('Y-m-d'),
                'tanggal_selesai' => date('Y-m-d', strtotime('+7 days')),
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];
 
        $this->db->table('pengumuman')->insertBatch($data);
        echo "  ✓ PengumumanSeeder: " . count($data) . " pengumuman aktif\n";
    }
}