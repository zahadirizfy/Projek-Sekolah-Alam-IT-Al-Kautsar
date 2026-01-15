<?php

namespace App\Models;

use CodeIgniter\Model;

class RaporNilaiModel extends Model
{
    protected $table         = 'rapor_nilai';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';

    protected $allowedFields = [
        'rapor_id',
        'mapel',
        'tugas',
        'uts',
        'uas',
        'nilai_akhir',
        'predikat',
        'deskripsi'
    ];

    /* =====================================================
     | AMBIL NILAI BERDASARKAN RAPOR
     ===================================================== */
    public function byRapor(int $rapor_id): array
    {
        return $this->where([
                'rapor_id'   => $rapor_id,
                'deleted_at' => null
            ])
            ->orderBy('mapel', 'ASC')
            ->findAll();
    }

    /* =====================================================
     | HAPUS SEMUA NILAI YANG TERKAIT RAPOR (Soft Delete)
     ===================================================== */
    public function deleteByRapor(int $rapor_id): bool
    {
        $this->where('rapor_id', $rapor_id)->delete();
        return true;
    }

    /* =====================================================
     | HITUNG RATA-RATA NILAI PER RAPOR
     ===================================================== */
    public function hitungRataRata(int $rapor_id): float
    {
        $row = $this->selectAvg('nilai_akhir', 'rata')
            ->where([
                'rapor_id' => $rapor_id,
                'deleted_at' => null
            ])
            ->first();

        return (float)($row['rata'] ?? 0);
    }

    /* =====================================================
     | HITUNG NILAI AKHIR (Bobot: 30% Tugas, 30% UTS, 40% UAS)
     ===================================================== */
    public function hitungNilaiAkhir(float $tugas = 0, float $uts = 0, float $uas = 0): float
    {
        return round(($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4), 2);
    }

    /* =====================================================
     | HITUNG PREDIKAT NILAI AKADEMIK
     ===================================================== */
    public function hitungPredikat(float $nilai): string
    {
        return match(true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            default      => 'D',
        };
    }

    /* =====================================================
     | INSERT BANYAK NILAI SEKALIGUS (opsional kamu butuhkan)
     ===================================================== */
    public function insertMany(array $data): bool
    {
        return $this->insertBatch($data) !== false;
    }
}
