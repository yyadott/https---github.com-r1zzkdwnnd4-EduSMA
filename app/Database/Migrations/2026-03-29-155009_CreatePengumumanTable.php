<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengumumanTable extends Migration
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
            'admin_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
                'comment'    => 'SET NULL jika admin dihapus — pengumuman tetap ada',
            ],
            'judul' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
            ],
            'konten' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'tanggal_mulai' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'tanggal_selesai' => [
                'type'    => 'DATE',
                'null'    => false,
                'comment' => 'Harus >= tanggal_mulai',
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
        $this->forge->addKey(['tanggal_mulai', 'tanggal_selesai']);

        $this->forge->createTable('pengumuman', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        $this->db->query('
            ALTER TABLE pengumuman
                ADD CONSTRAINT chk_tanggal_pengumuman
                    CHECK (tanggal_selesai >= tanggal_mulai),
                ADD CONSTRAINT fk_pengumuman_admin
                    FOREIGN KEY (admin_id) REFERENCES users(id)
                    ON DELETE SET NULL ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE pengumuman DROP FOREIGN KEY fk_pengumuman_admin');
        $this->forge->dropTable('pengumuman', true);
    }
}