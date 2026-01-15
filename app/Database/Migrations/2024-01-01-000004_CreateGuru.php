<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGuru extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'foto'             => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'email'            => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'alamat'           => ['type' => 'TEXT', 'null' => true],
            'nip'              => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'nomor_hp'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'status'           => ['type' => 'ENUM("aktif","nonaktif")', 'default' => 'aktif'],
            'status_kepegawaian'=> ['type' => 'ENUM("pegawai","honorer","magang")', 'default' => 'pegawai'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('guru');
    }

    public function down()
    {
        $this->forge->dropTable('guru');
    }
}
