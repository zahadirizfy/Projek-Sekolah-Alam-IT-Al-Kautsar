<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table            = 'guru';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'nama',
        'foto',
        'email',
        'alamat',
        'nip',
        'nomor_hp',
        'status',
        'status_kepegawaian'
    ];

    protected $returnType = 'array';
}
