<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNilaiHarianTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'siswa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'kelas_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'mapel_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'guru_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'comment'    => 'SET NULL jika guru dihapus',
            ],
            'jenis' => [
                'type'       => 'ENUM',
                'constraint' => ['tugas', 'kuis', 'pr'],
                'null'       => false,
            ],
            'nilai' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => false,
                'comment'    => 'Range 0.00 - 100.00',
            ],
            'keterangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
                'comment'    => 'Label tugas, contoh: Tugas Bab 3',
            ],
            'tanggal' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('siswa_id');
        $this->forge->addKey(['kelas_id', 'mapel_id']);

        $this->forge->createTable('nilai_harian', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        // CHECK constraint untuk range nilai 0-100
        $this->db->query('
            ALTER TABLE nilai_harian
                ADD CONSTRAINT chk_nilai_harian CHECK (nilai >= 0 AND nilai <= 100),
                ADD CONSTRAINT fk_nh_siswa
                    FOREIGN KEY (siswa_id) REFERENCES users(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_nh_kelas
                    FOREIGN KEY (kelas_id) REFERENCES kelas(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_nh_mapel
                    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_nh_guru
                    FOREIGN KEY (guru_id) REFERENCES users(id)
                    ON DELETE SET NULL ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE nilai_harian DROP FOREIGN KEY fk_nh_siswa');
        $this->db->query('ALTER TABLE nilai_harian DROP FOREIGN KEY fk_nh_kelas');
        $this->db->query('ALTER TABLE nilai_harian DROP FOREIGN KEY fk_nh_mapel');
        $this->db->query('ALTER TABLE nilai_harian DROP FOREIGN KEY fk_nh_guru');
        $this->forge->dropTable('nilai_harian', true);
    }
}