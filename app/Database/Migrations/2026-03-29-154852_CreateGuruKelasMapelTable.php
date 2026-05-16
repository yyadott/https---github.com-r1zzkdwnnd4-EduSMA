<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGuruKelasMapelTable extends Migration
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
            'guru_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
                'comment'    => 'FK ke users (role=guru)',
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
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        // Guru tidak bisa di-assign dua kali ke kombinasi kelas+mapel yang sama
        $this->forge->addUniqueKey(['guru_id', 'kelas_id', 'mapel_id'], 'uk_guru_kelas_mapel');
        $this->forge->addKey(['kelas_id']);
        $this->forge->addKey(['mapel_id']);

        $this->forge->createTable('guru_kelas_mapel', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        $this->db->query('
            ALTER TABLE guru_kelas_mapel
                ADD CONSTRAINT fk_gkm_guru
                    FOREIGN KEY (guru_id) REFERENCES users(id)
                    ON DELETE CASCADE ON UPDATE CASCADE,
                ADD CONSTRAINT fk_gkm_kelas
                    FOREIGN KEY (kelas_id) REFERENCES kelas(id)
                    ON DELETE CASCADE ON UPDATE CASCADE,
                ADD CONSTRAINT fk_gkm_mapel
                    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id)
                    ON DELETE CASCADE ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE guru_kelas_mapel DROP FOREIGN KEY fk_gkm_guru');
        $this->db->query('ALTER TABLE guru_kelas_mapel DROP FOREIGN KEY fk_gkm_kelas');
        $this->db->query('ALTER TABLE guru_kelas_mapel DROP FOREIGN KEY fk_gkm_mapel');
        $this->forge->dropTable('guru_kelas_mapel', true);
    }
}