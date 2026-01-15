<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAbsensi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'ref_type' => [
                'type'       => 'ENUM',
                'constraint' => ['guru', 'staff'],
            ],
            'ref_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'bulan' => [
                'type'       => 'TINYINT',
                'constraint' => 2,
            ],
            'tahun' => [
                'type'       => 'SMALLINT',
                'constraint' => 4,
            ],

            'hari' => [
                'type' => 'TEXT', // simpan JSON {"1":"hadir", "2":"alpha", ...}
                'null' => true,
            ],

            'input_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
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
        $this->forge->addUniqueKey(['ref_type', 'ref_id', 'bulan', 'tahun']); // unik per orang per bulan
        $this->forge->createTable('absensi', true);
    }

    public function down()
    {
        $this->forge->dropTable('absensi', true);
    }
}
