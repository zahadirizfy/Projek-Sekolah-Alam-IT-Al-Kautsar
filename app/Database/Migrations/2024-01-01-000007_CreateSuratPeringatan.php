<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSuratPeringatan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_target'  => ['type' => 'INT', 'unsigned' => true],
            'tipe'       => ['type' => 'ENUM("siswa","guru","staff")'],
            'tanggal_terbit'=> ['type' => 'DATE'],
            'tingkat'    => ['type' => 'ENUM("SP1","SP2","SP3")', 'default' => 'SP1'],
            'alasan'     => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('surat_peringatan');
    }

    public function down()
    {
        $this->forge->dropTable('surat_peringatan');
    }
}
