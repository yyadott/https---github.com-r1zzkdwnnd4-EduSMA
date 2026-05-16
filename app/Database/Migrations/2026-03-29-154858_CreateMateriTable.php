<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMateriTable extends Migration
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
            'jadwal_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'guru_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'judul' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'file_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
                'comment'    => 'Path relatif, nama file UUID',
            ],
            'file_name_original' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
                'comment'    => 'Nama file asli dari pengguna',
            ],
            'file_size' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => false,
                'comment'  => 'Ukuran dalam bytes',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('jadwal_id');
        $this->forge->addKey('guru_id');

        $this->forge->createTable('materi', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        $this->db->query('
            ALTER TABLE materi
                ADD CONSTRAINT fk_materi_jadwal
                    FOREIGN KEY (jadwal_id) REFERENCES jadwal(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_materi_guru
                    FOREIGN KEY (guru_id) REFERENCES users(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE materi DROP FOREIGN KEY fk_materi_jadwal');
        $this->db->query('ALTER TABLE materi DROP FOREIGN KEY fk_materi_guru');
        $this->forge->dropTable('materi', true);
    }
}