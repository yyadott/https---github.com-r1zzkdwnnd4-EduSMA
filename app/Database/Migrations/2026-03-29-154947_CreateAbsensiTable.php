<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAbsensiTable extends Migration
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
            'siswa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'tanggal' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Hadir', 'Izin', 'Sakit', 'Alpha'],
                'null'       => false,
                'default'    => 'Alpha',
            ],
            'diinput_oleh' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
                'comment'    => 'user_id guru; NULL jika absensi mandiri siswa',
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
        // 1 record absensi per siswa per sesi per hari
        $this->forge->addUniqueKey(['jadwal_id', 'siswa_id', 'tanggal'], 'uk_absensi');
        $this->forge->addKey('siswa_id');
        $this->forge->addKey('tanggal');

        $this->forge->createTable('absensi', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);

        $this->db->query('
            ALTER TABLE absensi
                ADD CONSTRAINT fk_abs_jadwal
                    FOREIGN KEY (jadwal_id) REFERENCES jadwal(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_abs_siswa
                    FOREIGN KEY (siswa_id) REFERENCES users(id)
                    ON DELETE RESTRICT ON UPDATE CASCADE,
                ADD CONSTRAINT fk_abs_diinput
                    FOREIGN KEY (diinput_oleh) REFERENCES users(id)
                    ON DELETE SET NULL ON UPDATE CASCADE
        ');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE absensi DROP FOREIGN KEY fk_abs_jadwal');
        $this->db->query('ALTER TABLE absensi DROP FOREIGN KEY fk_abs_siswa');
        $this->db->query('ALTER TABLE absensi DROP FOREIGN KEY fk_abs_diinput');
        $this->forge->dropTable('absensi', true);
    }
}