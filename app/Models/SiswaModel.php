<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'siswa';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';

    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'kelas_id',
        'id_orang_tua',
        'nama',
        'nis',
        'jenis_kelamin',
        'tanggal_lahir',
        'foto',
        'status',
    ];

    // =========================
    // JOIN ORANG TUA
    // =========================
    public function withOrangTua()
    {
        return $this->select('
                siswa.*,
                orang_tua.nama_ayah,
                orang_tua.nama_ibu
            ')
            ->join('orang_tua', 'orang_tua.id = siswa.id_orang_tua', 'left');
    }

    // =========================
    // JOIN KELAS
    // =========================
    public function withKelas()
    {
        return $this->select('
                siswa.*,
                kelas.tingkat,
                kelas.nama_kelas,
                kelas.sub_kelas
            ')
            ->join('kelas', 'kelas.id = siswa.kelas_id', 'left');
    }

    // =========================
    // JOIN KELAS + WALAS
    // =========================
    public function withKelasWalas()
    {
        return $this->select('
                siswa.*,
                kelas.tingkat,
                kelas.nama_kelas,
                kelas.sub_kelas,
                guru.nama AS nama_walas
            ')
            ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
            ->join('guru', 'guru.id = kelas.walas_id', 'left');
    }
}
