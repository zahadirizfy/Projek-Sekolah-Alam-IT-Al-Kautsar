<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratPeringatanModel extends Model
{
    protected $table            = 'surat_peringatan';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'id_target',
        'tipe',
        'tanggal_terbit',
        'tingkat',
        'alasan'
    ];

    protected $returnType = 'array';
}
