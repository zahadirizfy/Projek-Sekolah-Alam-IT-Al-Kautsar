<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\GuruModel;
use Exception;

class KelasController extends BaseController
{
    protected array $tingkatList = ['TK', 'SD', 'SMP', 'SMA'];

    // =========================
    // INDEX
    // =========================
    public function index()
    {
        try {
            $model = new KelasModel();

            $tingkat = $this->request->getGet('tingkat');
            $status  = $this->request->getGet('status');

            $query = $model->withWalas();

            if ($tingkat) {
                $query->where('tingkat', $tingkat);
            }

            if ($status) {
                $query->where('status', $status);
            }

            return view('kelas/index', [
                'kelas'        => $query->paginate(10),
                'pager'        => $model->pager,
                'tingkat_list' => $this->tingkatList,
                'tingkat'      => $tingkat,
                'status'       => $status,
            ]);

        } catch (Exception $e) {
            return redirect()->to('/kelas')->with('error', $e->getMessage());
        }
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        try {
            $guruModel = new GuruModel();

            return view('kelas/create', [
                'tingkat_list' => $this->tingkatList,
                'guru'         => $guruModel->findAll(),
            ]);

        } catch (Exception $e) {
            return redirect()->to('/kelas')->with('error', $e->getMessage());
        }
    }

    // =========================
    // STORE
    // =========================
    public function store()
    {
        try {
            $model = new KelasModel();
            $post  = $this->request->getPost();

            // VALIDASI
            if (empty($post['tingkat']) || empty($post['nama_kelas'])) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Tingkat dan Nama Kelas wajib diisi.');
            }

            $model->insert([
                'tingkat'    => $post['tingkat'],
                'nama_kelas' => $post['nama_kelas'],
                'sub_kelas'  => $post['sub_kelas'] ?? null,
                'walas_id'   => $post['walas_id'] ?: null,
                'status'     => $post['status'] ?? 'aktif',
            ]);

            return redirect()->to('/kelas')->with('success', 'Kelas berhasil ditambahkan.');

        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        try {
            $model     = new KelasModel();
            $guruModel = new GuruModel();

            $kelas = $model->find($id);
            if (!$kelas) {
                return redirect()->to('/kelas')->with('error', 'Data kelas tidak ditemukan.');
            }

            return view('kelas/edit', [
                'kelas'        => $kelas,
                'tingkat_list' => $this->tingkatList,
                'guru'         => $guruModel->findAll(),
            ]);

        } catch (Exception $e) {
            return redirect()->to('/kelas')->with('error', $e->getMessage());
        }
    }

    // =========================
    // UPDATE
    // =========================
    public function update($id)
    {
        try {
            $model = new KelasModel();
            $post  = $this->request->getPost();

            $kelas = $model->find($id);
            if (!$kelas) {
                return redirect()->to('/kelas')->with('error', 'Data kelas tidak ditemukan.');
            }

            if (empty($post['tingkat']) || empty($post['nama_kelas'])) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Tingkat dan Nama Kelas wajib diisi.');
            }

            $model->update($id, [
                'tingkat'    => $post['tingkat'],
                'nama_kelas' => $post['nama_kelas'],
                'sub_kelas'  => $post['sub_kelas'] ?? null,
                'walas_id'   => $post['walas_id'] ?: null,
                'status'     => $post['status'] ?? 'aktif',
            ]);

            return redirect()->to('/kelas')->with('success', 'Kelas berhasil diperbarui.');

        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // =========================
    // DELETE (SOFT DELETE)
    // =========================
    public function delete($id)
    {
        try {
            $model = new KelasModel();

            if (!$model->find($id)) {
                return redirect()->to('/kelas')->with('error', 'Data kelas tidak ditemukan.');
            }

            $model->delete($id);

            return redirect()->to('/kelas')->with('success', 'Kelas berhasil dihapus.');

        } catch (Exception $e) {
            return redirect()->to('/kelas')->with('error', $e->getMessage());
        }
    }
}
