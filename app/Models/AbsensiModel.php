<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table            = 'absensi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'ref_type',
        'ref_id',
        'bulan',
        'tahun',
        'hari',      // JSON
        'input_by',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;

    /* ===============================
     * SIMPAN / UPDATE BULANAN
     * =============================== */
    public function saveBulanan($refType, $refId, $bulan, $tahun, $dataHari, $adminId = null)
    {
        // Filter dan validasi hari
        $filtered = [];
        foreach ($dataHari as $hari => $status) {
            if (in_array($status, ['hadir', 'alpha', 'izin', 'sakit']) && checkdate($bulan, $hari, $tahun)) {
                $filtered[$hari] = $status;
            }
        }

        // Cek apakah data bulan ini sudah ada
        $existing = $this->where([
            'ref_type' => $refType,
            'ref_id'   => $refId,
            'bulan'    => $bulan,
            'tahun'    => $tahun,
        ])->first();

        $payload = [
            'ref_type' => $refType,
            'ref_id'   => $refId,
            'bulan'    => $bulan,
            'tahun'    => $tahun,
            'hari'     => json_encode($filtered),
            'input_by' => $adminId,
        ];

        if ($existing) {
            $this->update($existing['id'], $payload);
        } else {
            $this->insert($payload);
        }

        return true;
    }

    /* ===============================
     * LIST ABSENSI BULANAN
     * =============================== */
    public function getListAbsensi($refType = null, $bulan = null, $tahun = null)
    {
        $builder = $this->db->table('absensi a')
            ->select('
                a.ref_type,
                a.ref_id,
                a.bulan,
                a.tahun,
                a.id,
                COALESCE(g.nama, s.nama) as nama
            ')
            ->join('guru g', 'a.ref_type="guru" AND g.id=a.ref_id', 'left')
            ->join('staff s', 'a.ref_type="staff" AND s.id=a.ref_id', 'left')
            ->orderBy('nama', 'ASC');

        if ($refType) {
            $builder->where('a.ref_type', $refType);
        }
        if ($bulan) {
            $builder->where('a.bulan', $bulan);
        }
        if ($tahun) {
            $builder->where('a.tahun', $tahun);
        }

        return $builder->get()->getResultArray();
    }

    /* ===============================
     * DETAIL / HARIAN
     * =============================== */
    public function getHarian($refType, $refId, $bulan, $tahun)
    {
        $row = $this->where([
            'ref_type' => $refType,
            'ref_id'   => $refId,
            'bulan'    => $bulan,
            'tahun'    => $tahun,
        ])->first();

        return $row ? json_decode($row['hari'], true) : [];
    }

    /* ===============================
     * REKAP PER ORANG
     * =============================== */
    public function rekapPerOrang($refType, $refId, $bulan, $tahun)
    {
        $hari = $this->getHarian($refType, $refId, $bulan, $tahun);

        $rekap = [
            'hadir' => 0,
            'alpha' => 0,
            'izin'  => 0,
            'sakit' => 0,
        ];

        foreach ($hari as $status) {
            if (isset($rekap[$status])) {
                $rekap[$status]++;
            }
        }

        return $rekap;
    }

    /* ===============================
     * DELETE BULANAN
     * =============================== */
    public function deleteBulanan($refType, $refId, $bulan, $tahun)
    {
        return $this->where([
            'ref_type' => $refType,
            'ref_id'   => $refId,
            'bulan'    => $bulan,
            'tahun'    => $tahun,
        ])->delete();
    }
}
