<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRaporNilaiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'rapor_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'mapel' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'tugas' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'uts' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'uas' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'nilai_akhir' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'predikat' => [
                'type'       => 'CHAR',
                'constraint' => 1,
                'null'       => true,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addKey('rapor_id');

        // FK dengan nama custom
        $this->forge->addForeignKey(
            'rapor_id',
            'rapor',
            'id',
            'CASCADE',
            'CASCADE',
            'fk_rapor_nilai'
        );

        $this->forge->createTable('rapor_nilai');
    }

    public function down()
    {
        // Drop FK dulu
        $this->forge->dropForeignKey('rapor_nilai', 'fk_rapor_nilai');
        $this->forge->dropTable('rapor_nilai');
    }
}
