<?php

namespace App\Controllers;

use App\Models\TahunAjaranModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Exception;

class TahunAjaranController extends BaseController
{
    protected TahunAjaranModel $tahunModel;

    public function __construct()
    {
        $this->tahunModel = new TahunAjaranModel();
    }

    // ========================================================
    // INDEX
    // ========================================================
    public function index()
    {
        $tahunList = $this->tahunModel->orderBy('id', 'DESC')->findAll();

        return view('tahun_ajaran/index', [
            'tahunList' => $tahunList
        ]);
    }

    // ========================================================
    // CREATE
    // ========================================================
    public function create()
    {
        return view('tahun_ajaran/create');
    }

    // ========================================================
    // STORE
    // ========================================================
    public function store()
    {
        $data = $this->request->getPost();

        if (empty($data['nama'])) {
            return redirect()->back()->withInput()->with('error', 'Nama tahun ajaran wajib diisi.');
        }

        try {
            $this->tahunModel->insert([
                'nama' => $data['nama'],
                'status' => $data['status'] ?? 'nonaktif'
            ]);

            return redirect()->to('/tahun-ajaran')->with('success', 'Tahun ajaran berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    // ========================================================
    // EDIT
    // ========================================================
    public function edit($id)
    {
        $tahun = $this->tahunModel->find($id);
        if (!$tahun) {
            throw new PageNotFoundException("Tahun ajaran tidak ditemukan.");
        }

        return view('tahun_ajaran/edit', [
            'tahun' => $tahun
        ]);
    }

    // ========================================================
    // UPDATE
    // ========================================================
    public function update($id)
    {
        $tahun = $this->tahunModel->find($id);
        if (!$tahun) {
            throw new PageNotFoundException("Tahun ajaran tidak ditemukan.");
        }

        $data = $this->request->getPost();

        if (empty($data['nama'])) {
            return redirect()->back()->withInput()->with('error', 'Nama tahun ajaran wajib diisi.');
        }

        try {
            $this->tahunModel->update($id, [
                'nama' => $data['nama'],
                'status' => $data['status'] ?? 'nonaktif'
            ]);

            return redirect()->to('/tahun-ajaran')->with('success', 'Tahun ajaran berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    // ========================================================
    // DELETE
    // ========================================================
    public function delete($id)
    {
        $tahun = $this->tahunModel->find($id);
        if (!$tahun) {
            return redirect()->to('/tahun-ajaran')->with('error', 'Tahun ajaran tidak ditemukan.');
        }

        try {
            $this->tahunModel->delete($id);
            return redirect()->to('/tahun-ajaran')->with('success', 'Tahun ajaran berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->to('/tahun-ajaran')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
