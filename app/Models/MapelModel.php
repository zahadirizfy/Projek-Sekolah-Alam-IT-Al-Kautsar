<?php

namespace App\Models;

use CodeIgniter\Model;

class MapelModel extends Model
{
    protected $table      = 'mapel';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $useTimestamps = true;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'nama',           // JSON array mapel
        'kelas_id',
        'tahun_ajaran_id',
    ];

    // =========================
    // Ambil semua data mapel (decode JSON)
    // =========================
    public function findAllDecoded()
    {
        $data = $this->findAll();
        foreach ($data as &$row) {
            $row['nama'] = json_decode($row['nama'], true); // decode JSON menjadi array
        }
        return $data;
    }

    public function findDecoded($id)
    {
        $row = $this->find($id);
        if ($row) {
            $row['nama'] = json_decode($row['nama'], true);
        }
        return $row;
    }

    // =========================
    // JOIN KELAS + TAHUN AJARAN
    // =========================
    public function withKelasTahun()
    {
        return $this->select('mapel.*, kelas.tingkat, tahun_ajaran.nama AS tahun_pelajaran')
                    ->join('kelas', 'kelas.id = mapel.kelas_id', 'left')
                    ->join('tahun_ajaran', 'tahun_ajaran.id = mapel.tahun_ajaran_id', 'left');
    }

    // =========================
    // Insert atau update banyak mapel sekaligus
    // $data = [
    //   'kelas_id' => 1,
    //   'tahun_ajaran_id' => 2,
    //   'nama' => ['Matematika','IPA','IPS']
    // ]
    // =========================
    public function saveMapel(array $data)
    {
        if (!isset($data['nama']) || !is_array($data['nama'])) {
            throw new \Exception('Nama mapel harus berupa array');
        }

        $data['nama'] = json_encode(array_values(array_filter($data['nama'], fn ($v) => $v !== '')));

        if (isset($data['id'])) {
            return $this->update($data['id'], $data);
        } else {
            return $this->insert($data);
        }
    }

    // =========================
    // Ambil semua mapel berdasarkan kelas & tahun ajaran (decode JSON)
    // =========================
    public function getMapelByKelasTahun($kelas_id, $tahun_ajaran_id)
    {
        $rows = $this->where('kelas_id', $kelas_id)
                     ->where('tahun_ajaran_id', $tahun_ajaran_id)
                     ->findAll();

        $mapel = [];
        foreach ($rows as $row) {
            $decoded = json_decode($row['nama'], true);
            if ($decoded) {
                $mapel = array_merge($mapel, $decoded);
            }
        }

        sort($mapel); // optional: urutkan alphabet
        return $mapel;
    }

    // =========================
    // Ambil semua tingkat kelas unik (optional)
    // =========================
    public function getAllTingkat()
    {
        return $this->select('tingkat')
                    ->distinct()
                    ->orderBy('tingkat', 'ASC')
                    ->findAll();
    }
}
