<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSuratPengalaman extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_target'  => ['type' => 'INT', 'unsigned' => true],
            'jenis'      => ['type' => 'ENUM("guru","staff")'],
            'jabatan'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'tahun_mulai'=> ['type' => 'YEAR'],
            'tahun_selesai'=> ['type' => 'YEAR'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('surat_pengalaman');
    }

    public function down()
    {
        $this->forge->dropTable('surat_pengalaman');
    }
}
