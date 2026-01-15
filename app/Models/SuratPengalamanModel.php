<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratPengalamanModel extends Model
{
    protected $table            = 'surat_pengalaman';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'id_target',
        'jenis',
        'jabatan',
        'tahun_mulai',
        'tahun_selesai'
    ];

    protected $returnType = 'array';
}
