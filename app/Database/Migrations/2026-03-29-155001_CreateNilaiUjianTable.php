<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNilaiUjianTable extends Migration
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
            'jenis' => [
                'type'       => 'ENUM',
                'constraint' => ['uts', 'uas'],
                'null'       => false,
            ],
            'nilai' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => false,
            ],
            'tahun_ajaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 9,
                'null'       => false,
            ],
            'semester' => [
                'type'       => 'ENUM',
                'constraint' => ['ganjil', 'genap'],
                'null'       => false,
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
        // Satu siswa hanya boleh punya 1 nilai UTS dan 1 UAS per mapel per semester
        $this->forge->addUniqueKey(
            ['siswa_id', 'kelas_id', 'mapel_id', 'jenis', 'tahun_ajaran', 'semester'],
            'uk_nilai_ujian'
        );
        $this->forge->addKey(['kelas_id', 'mapel_id']);

        $this->forge->createTable('nilai_ujian', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        $this->db->query('
            ALTER TABLE nilai_ujian
                ADD CONSTRAINT chk_nilai_ujian CHECK (nilai >= 0 AND nilai <= 100),
                ADD CONSTRAINT fk_nu_siswa
                    FOREIGN KEY (siswa_id) REFERENCES users(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_nu_kelas
                    FOREIGN KEY (kelas_id) REFERENCES kelas(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_nu_mapel
                    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE nilai_ujian DROP FOREIGN KEY fk_nu_siswa');
        $this->db->query('ALTER TABLE nilai_ujian DROP FOREIGN KEY fk_nu_kelas');
        $this->db->query('ALTER TABLE nilai_ujian DROP FOREIGN KEY fk_nu_mapel');
        $this->forge->dropTable('nilai_ujian', true);
    }
}