<?php

namespace App\Models;

use CodeIgniter\Model;

class RaporModel extends Model
{
    protected $table         = 'rapor';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';

    // Sesuaikan dengan migration kamu
    protected $allowedFields = [
        'siswa_id',
        'kelas_id',
        'tahun_ajaran_id',
        'jenjang',
        'semester',
        'rata_rata',        // di migration = rata_rata, bukan rata_rata kelas
        'peringkat',
        'kkm',
        'sikap',
        'izin',
        'sakit',
        'alpha',
        'ekskul',
        'catatan_wali',
        'status'
    ];

    /* =====================================================
     | JOIN DATA (chainable)
     ===================================================== */
    public function withJoin()
    {
        return $this->db->table($this->table)
            ->select('
                rapor.id,
                rapor.siswa_id,
                rapor.kelas_id,
                rapor.tahun_ajaran_id,
                rapor.jenjang,
                rapor.semester,
                rapor.rata_rata,
                rapor.peringkat,
                rapor.kkm,
                rapor.sikap,
                rapor.izin,
                rapor.sakit,
                rapor.alpha,
                rapor.eksul,
                rapor.catatan_wali,
                rapor.status,
                rapor.created_at,
                rapor.updated_at,
                siswa.nama AS nama_siswa,
                siswa.nis AS nis,
                kelas.tingkat,
                kelas.nama_kelas,
                kelas.sub_kelas,
                tahun_ajaran.nama AS tahun_ajaran
            ')
            ->join('siswa', 'siswa.id = rapor.siswa_id', 'left')
            ->join('kelas', 'kelas.id = rapor.kelas_id', 'left')
            ->join('tahun_ajaran', 'tahun_ajaran.id = rapor.tahun_ajaran_id', 'left');
    }

    /* =====================================================
     | FILTER: Ambil rapor berdasarkan kelas, tahun, semester
     ===================================================== */
    public function getByKelasTahunSemester(int $kelas_id, int $tahun_ajaran_id, string $semester): array
    {
        return $this->withJoin()
            ->where([
                'rapor.kelas_id'   => $kelas_id,
                'rapor.tahun_ajaran_id' => $tahun_ajaran_id,
                'rapor.semester'  => $semester,
                'rapor.deleted_at' => null
            ])
            ->orderBy('nama_siswa', 'ASC')
            ->get()
            ->getResultArray();
    }

    /* =====================================================
     | CEK DUPLIKASI RAPOR
     ===================================================== */
    public function existsRapor(int $siswa_id, int $kelas_id, int $tahun_ajaran_id, string $semester): ?array
    {
        return $this->db->table($this->table)
            ->where([
                'siswa_id'        => $siswa_id,
                'kelas_id'        => $kelas_id,
                'tahun_ajaran_id' => $tahun_ajaran_id,
                'semester'        => $semester,
                'deleted_at'      => null
            ])
            ->get()
            ->getRowArray();
    }
}
