<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKelas extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true
            ],

            'tingkat' => [
                'type'    => 'ENUM("TK","SD","SMP","SMA")',
                'null'    => false
            ],

            'nama_kelas' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
                'comment'    => 'Contoh: 1, 2, A, X'
            ],

            'sub_kelas' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'comment'    => 'Contoh: A, IPA 1, IPS 2'
            ],

            'walas_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true
            ],

            'status' => [
                'type'    => 'ENUM("aktif","nonaktif")',
                'default' => 'aktif'
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('walas_id', 'guru', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('kelas');
    }

    public function down()
    {
        $this->forge->dropTable('kelas');
    }
}
