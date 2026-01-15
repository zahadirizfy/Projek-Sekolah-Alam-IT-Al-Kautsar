<?php

namespace App\Models;

use CodeIgniter\Model;

class StaffModel extends Model
{
    protected $table            = 'staff';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'nama',
        'foto',
        'alamat',
        'email',
        'jabatan',
        'nomor_hp',
        'status',
        'status_kepegawaian'
    ];

    protected $returnType = 'array';
}
