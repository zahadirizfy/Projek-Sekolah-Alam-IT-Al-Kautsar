<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserOtpTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true
            ],
            'otp_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 10
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['unused','used'],
                'default'    => 'unused'
            ],
            'expire_at' => [
                'type' => 'DATETIME',
                'null' => false
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE'); // relasi ke tabel users
        $this->forge->createTable('user_otp');
    }

    public function down()
    {
        $this->forge->dropTable('user_otp');
    }
}
