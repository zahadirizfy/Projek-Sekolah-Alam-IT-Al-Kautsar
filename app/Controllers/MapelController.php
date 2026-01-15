<?php

namespace App\Controllers;

use App\Models\MapelModel;
use App\Models\KelasModel;
use App\Models\TahunAjaranModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Exception;

class MapelController extends BaseController
{
    protected MapelModel $mapelModel;
    protected KelasModel $kelasModel;
    protected TahunAjaranModel $tahunModel;

    public function __construct()
    {
        $this->mapelModel = new MapelModel();
        $this->kelasModel = new KelasModel();
        $this->tahunModel = new TahunAjaranModel();
    }

    // ========================================================
    // INDEX
    // ========================================================
    public function index()
    {
        // Ambil data mapel lengkap dengan join kelas & tahun ajaran
        $mapel = $this->mapelModel
            ->select('mapel.*, kelas.tingkat, kelas.nama_kelas, kelas.sub_kelas, tahun_ajaran.nama as tahun_ajaran')
            ->join('kelas', 'kelas.id = mapel.kelas_id')
            ->join('tahun_ajaran', 'tahun_ajaran.id = mapel.tahun_ajaran_id')
            ->findAll();

        // decode JSON nama mapel
        foreach ($mapel as &$m) {
            $m['nama'] = json_decode($m['nama'], true);
        }

        return view('mapel/index', [
            'mapel' => $mapel
        ]);
    }

    // ========================================================
    // CREATE
    // ========================================================
    public function create()
    {
        $kelasList = $this->kelasModel->where('status', 'aktif')->orderBy('tingkat', 'ASC')->findAll();
        $tahunList = $this->tahunModel->orderBy('nama', 'DESC')->findAll();

        return view('mapel/create', [
            'kelasList' => $kelasList,
            'tahunList' => $tahunList
        ]);
    }

    // ========================================================
    // STORE
    // ========================================================
    public function store()
    {
        $data = $this->request->getPost();

        if (empty($data['nama']) || empty($data['kelas_id']) || empty($data['tahun_ajaran_id'])) {
            return redirect()->back()->withInput()->with('error', 'Nama mapel, kelas, dan tahun ajaran wajib diisi.');
        }

        try {
            $mapelData = [
                'kelas_id' => $data['kelas_id'],
                'tahun_ajaran_id' => $data['tahun_ajaran_id'],
                'nama' => array_values(array_filter($data['nama'], fn ($v) => $v !== ''))
            ];

            $this->mapelModel->saveMapel($mapelData);

            return redirect()->to('/mapel')->with('success', 'Mapel berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    // ========================================================
    // EDIT
    // ========================================================
    public function edit($id)
    {
        $mapel = $this->mapelModel->findDecoded($id);
        if (!$mapel) {
            throw new PageNotFoundException("Data mapel tidak ditemukan");
        }

        $kelasList = $this->kelasModel->where('status', 'aktif')->orderBy('tingkat', 'ASC')->findAll();
        $tahunList = $this->tahunModel->orderBy('nama', 'DESC')->findAll();

        return view('mapel/edit', [
            'mapel' => $mapel,
            'kelasList' => $kelasList,
            'tahunList' => $tahunList
        ]);
    }

    // ========================================================
    // UPDATE
    // ========================================================
    public function update($id)
    {
        $mapel = $this->mapelModel->find($id);
        if (!$mapel) {
            throw new PageNotFoundException("Data mapel tidak ditemukan");
        }

        $data = $this->request->getPost();
        if (empty($data['nama']) || empty($data['kelas_id']) || empty($data['tahun_ajaran_id'])) {
            return redirect()->back()->withInput()->with('error', 'Nama mapel, kelas, dan tahun ajaran wajib diisi.');
        }

        try {
            $mapelData = [
                'id' => $id,
                'kelas_id' => $data['kelas_id'],
                'tahun_ajaran_id' => $data['tahun_ajaran_id'],
                'nama' => array_values(array_filter($data['nama'], fn ($v) => $v !== ''))
            ];

            $this->mapelModel->saveMapel($mapelData);

            return redirect()->to('/mapel')->with('success', 'Mapel berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    // ========================================================
    // DELETE
    // ========================================================
    public function delete($id)
    {
        $mapel = $this->mapelModel->find($id);
        if (!$mapel) {
            return redirect()->to('/mapel')->with('error', 'Data mapel tidak ditemukan.');
        }

        try {
            $this->mapelModel->delete($id);
            return redirect()->to('/mapel')->with('success', 'Mapel berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->to('/mapel')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
