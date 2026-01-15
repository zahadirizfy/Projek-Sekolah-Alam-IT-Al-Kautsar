<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table            = 'kelas';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'tingkat',
        'nama_kelas',
        'sub_kelas',
        'walas_id',
        'status',
    ];

    protected $returnType = 'array';

    // Ambil kelas + nama walas
    public function withWalas()
    {
        return $this->select('kelas.*, guru.nama AS nama_walas')
                    ->join('guru', 'guru.id = kelas.walas_id', 'left');
    }

    // Ambil kelas aktif saja
    public function aktif()
    {
        return $this->where('status', 'aktif');
    }
}
