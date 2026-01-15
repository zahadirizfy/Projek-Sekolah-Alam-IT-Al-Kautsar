<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrangTua extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_ayah'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'nama_ibu'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'nama_wali'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'alamat'        => ['type' => 'TEXT'],
            'nomor_hp'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'pekerjaan_ayah'=> ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'pekerjaan_ibu' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'pekerjaan_wali'=> ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('orang_tua');
    }

    public function down()
    {
        $this->forge->dropTable('orang_tua');
    }
}
