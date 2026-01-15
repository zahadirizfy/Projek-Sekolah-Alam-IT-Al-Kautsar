<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRaporTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'siswa_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'kelas_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'tahun_ajaran_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'jenjang' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'semester' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'rata_rata' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 0,
            ],
            'peringkat' => [
                'type' => 'INT',
                'null' => true,
            ],
            'kkm' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 0,
            ],
            'sikap' => [
                'type'       => 'VARCHAR',
                'constraint' => 2,
                'null'       => true,
            ],
            'izin' => [
                'type'    => 'INT',
                'default' => 0,
            ],
            'sakit' => [
                'type'    => 'INT',
                'default' => 0,
            ],
            'alpha' => [
                'type'    => 'INT',
                'default' => 0,
            ],
            'ekskul' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'catatan_wali' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => 'draft',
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

        // Tambahkan FK dengan nama custom agar mudah di-drop
        $this->forge->addForeignKey('siswa_id', 'siswa', 'id', 'CASCADE', 'CASCADE', 'fk_rapor_siswa');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'CASCADE', 'CASCADE', 'fk_rapor_kelas');
        $this->forge->addForeignKey('tahun_ajaran_id', 'tahun_ajaran', 'id', 'CASCADE', 'CASCADE', 'fk_rapor_tahun');

        $this->forge->createTable('rapor');
    }

    public function down()
    {
        // Drop FK pakai nama yang sama dengan saat dibuat di up()
        $this->forge->dropForeignKey('rapor', 'fk_rapor_siswa');
        $this->forge->dropForeignKey('rapor', 'fk_rapor_kelas');
        $this->forge->dropForeignKey('rapor', 'fk_rapor_tahun');

        $this->forge->dropTable('rapor');
    }
}
