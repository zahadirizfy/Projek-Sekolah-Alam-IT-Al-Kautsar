<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        'is_approved'
    ];

    protected $returnType = 'array';

    /**
     * Cari user dengan role admin berdasarkan email
     */
    public function findAdminByEmail(string $email)
    {
        return $this->where('email', $email)
                    ->where('role', 'admin')
                    ->first();
    }

    /**
     * Update password user/admin
     */
    public function updatePassword(int $userId, string $newPassword)
    {
        return $this->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }
}
