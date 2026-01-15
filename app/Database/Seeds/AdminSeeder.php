<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Buat model user via db table
        $data = [
            'name'        => 'admin',
            'email'       => 'zrizfy@gmail.com',
            'password'    => password_hash('admin123', PASSWORD_DEFAULT),
            'role'        => 'admin',
            'is_approved' => 1,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        // Insert ke tabel users
        $this->db->table('users')->insert($data);
    }
}
