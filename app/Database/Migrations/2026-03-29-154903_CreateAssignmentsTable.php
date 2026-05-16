<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAssignmentsTable extends Migration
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
            'kelas_id' => [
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
            'file_instruksi' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
                'default'    => null,
                'comment'    => 'Lampiran instruksi opsional',
            ],
            'deadline' => [
                'type'    => 'DATETIME',
                'null'    => false,
                'comment' => 'Harus > created_at saat insert',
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
        $this->forge->addKey('kelas_id');
        $this->forge->addKey('guru_id');
        $this->forge->addKey('deadline');

        $this->forge->createTable('assignments', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        $this->db->query('
            ALTER TABLE assignments
                ADD CONSTRAINT fk_assign_kelas
                    FOREIGN KEY (kelas_id) REFERENCES kelas(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_assign_guru
                    FOREIGN KEY (guru_id) REFERENCES users(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE assignments DROP FOREIGN KEY fk_assign_kelas');
        $this->db->query('ALTER TABLE assignments DROP FOREIGN KEY fk_assign_guru');
        $this->forge->dropTable('assignments', true);
    }
}