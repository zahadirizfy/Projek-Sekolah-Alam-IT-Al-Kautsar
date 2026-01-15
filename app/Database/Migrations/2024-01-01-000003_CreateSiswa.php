<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSiswa extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true
            ],

            // RELASI
            'kelas_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'comment'  => 'Relasi ke tabel kelas'
            ],

            'id_orang_tua' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true
            ],

            // IDENTITAS
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100
            ],

            'nis' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'unique'     => true
            ],

            'jenis_kelamin' => [
                'type'       => 'ENUM("L","P")',
                'comment'    => 'L = Laki-laki, P = Perempuan'
            ],

            'tanggal_lahir' => [
                'type' => 'DATE',
                'null' => true
            ],

            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true
            ],

            // STATUS SISWA
            'status' => [
                'type'    => 'ENUM("aktif","nonaktif","lulus","pindah","DO")',
                'default' => 'aktif'
            ],

            // TIMESTAMP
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

        // FK
        $this->forge->addForeignKey(
            'kelas_id',
            'kelas',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_orang_tua',
            'orang_tua',
            'id',
            'SET NULL',
            'SET NULL'
        );

        $this->forge->createTable('siswa');
    }

    public function down()
    {
        $this->forge->dropTable('siswa');
    }
}
