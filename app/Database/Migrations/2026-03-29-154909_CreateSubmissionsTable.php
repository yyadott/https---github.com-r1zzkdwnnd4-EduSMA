<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubmissionsTable extends Migration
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
            'assignment_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'siswa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'file_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
            ],
            'file_name_original' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'file_size' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => false,
                'comment'  => 'Maks 10485760 = 10MB',
            ],
            'submitted_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'is_late' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'null'       => false,
                'default'    => 0,
                'comment'    => '1 jika submitted_at > deadline',
            ],
        ]);

        $this->forge->addKey('id', true);
        // 1 siswa hanya boleh punya 1 submission per assignment — upsert jika kirim ulang
        $this->forge->addUniqueKey(['assignment_id', 'siswa_id'], 'uk_submission');
        $this->forge->addKey('siswa_id');

        $this->forge->createTable('submissions', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        $this->db->query('
            ALTER TABLE submissions
                ADD CONSTRAINT fk_sub_assignment
                    FOREIGN KEY (assignment_id) REFERENCES assignments(id)
                    ON DELETE CASCADE ON UPDATE CASCADE,
                ADD CONSTRAINT fk_sub_siswa
                    FOREIGN KEY (siswa_id) REFERENCES users(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE submissions DROP FOREIGN KEY fk_sub_assignment');
        $this->db->query('ALTER TABLE submissions DROP FOREIGN KEY fk_sub_siswa');
        $this->forge->dropTable('submissions', true);
    }
}