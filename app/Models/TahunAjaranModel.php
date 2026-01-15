<?php

namespace App\Models;

use CodeIgniter\Model;

class TahunAjaranModel extends Model
{
    protected $table         = 'tahun_ajaran';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'nama',
        'status'
    ];

    /**
     * Ambil tahun ajaran yang aktif
     *
     * @return array|null
     */
    public function getAktif()
    {
        return $this->where('status', 'aktif')->first();
    }

    /**
     * Relasi ke tabel mapel
     *
     * @return object
     */
    public function mapel()
    {
        return $this->hasMany('App\Models\MapelModel', 'tahun_ajaran_id', 'id');
    }
}
