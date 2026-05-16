<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJadwalTable extends Migration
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
                'type'     => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null'     => false,
            ],
            'mapel_id' => [
                'type'     => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null'     => false,
            ],
            'guru_id' => [
                'type'     => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null'     => false,
                'comment'  => 'FK ke users (role=guru)',
            ],
            'hari' => [
                'type'       => 'ENUM',
                'constraint' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
                'null'       => false,
            ],
            'jam_mulai' => [
                'type' => 'TIME',
                'null' => false,
            ],
            'jam_selesai' => [
                'type' => 'TIME',
                'null' => false,
            ],
            'ruangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'default'    => null,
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
        // Cegah konflik jadwal: satu kelas tidak bisa ada 2 pelajaran di hari + jam yang sama
        $this->forge->addUniqueKey(['kelas_id', 'hari', 'jam_mulai'], 'uk_jadwal_konflik');
        $this->forge->addKey('guru_id');
        $this->forge->addKey('mapel_id');

        $this->forge->createTable('jadwal', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        // Tambah FK setelah tabel dibuat
        $this->db->query('
            ALTER TABLE jadwal
                ADD CONSTRAINT fk_jadwal_kelas
                    FOREIGN KEY (kelas_id) REFERENCES kelas(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_jadwal_mapel
                    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_jadwal_guru
                    FOREIGN KEY (guru_id) REFERENCES users(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE jadwal DROP FOREIGN KEY fk_jadwal_kelas');
        $this->db->query('ALTER TABLE jadwal DROP FOREIGN KEY fk_jadwal_mapel');
        $this->db->query('ALTER TABLE jadwal DROP FOREIGN KEY fk_jadwal_guru');
        $this->forge->dropTable('jadwal', true);
    }
}