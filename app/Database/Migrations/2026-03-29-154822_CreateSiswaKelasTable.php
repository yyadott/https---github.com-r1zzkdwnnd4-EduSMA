<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSiswaKelasTable extends Migration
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
                'comment'    => 'FK ke users (role=siswa)',
            ],
            'kelas_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'tahun_ajaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 9,
                'null'       => false,
                'comment'    => 'Format: YYYY/YYYY',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        // 1 siswa hanya boleh di 1 kelas per tahun ajaran
        $this->forge->addUniqueKey(['siswa_id', 'tahun_ajaran'], 'uk_siswa_per_tahun');
        $this->forge->addKey('kelas_id');

        $this->forge->createTable('siswa_kelas', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        $this->db->query('
            ALTER TABLE siswa_kelas
                ADD CONSTRAINT fk_siswakelas_siswa
                    FOREIGN KEY (siswa_id) REFERENCES users(id)
                    ON DELETE CASCADE ON UPDATE CASCADE,
                ADD CONSTRAINT fk_siswakelas_kelas
                    FOREIGN KEY (kelas_id) REFERENCES kelas(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE siswa_kelas DROP FOREIGN KEY fk_siswakelas_siswa');
        $this->db->query('ALTER TABLE siswa_kelas DROP FOREIGN KEY fk_siswakelas_kelas');
        $this->forge->dropTable('siswa_kelas', true);
    }
}