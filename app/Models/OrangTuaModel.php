<?php

namespace App\Models;

use CodeIgniter\Model;

class OrangTuaModel extends Model
{
    protected $table            = 'orang_tua';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'nama_ayah',
        'nama_ibu',
        'nama_wali',
        'alamat',
        'nomor_hp',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'pekerjaan_wali'
    ];

    protected $returnType = 'array';
}
