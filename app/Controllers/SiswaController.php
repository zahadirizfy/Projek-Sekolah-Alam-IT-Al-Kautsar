<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\OrangTuaModel;
use App\Models\KelasModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Exception;

class SiswaController extends BaseController
{
    // ========================================================
    // INDEX + FILTER + PAGINATION (FIXED)
    // ========================================================
    public function index()
    {
        try {
            $model      = new SiswaModel();
            $kelasModel = new KelasModel();

            $search       = $this->request->getGet('search');
            $kelas_id     = $this->request->getGet('kelas_id');
            $jenis_kelamin = $this->request->getGet('jenis_kelamin');
            $status       = $this->request->getGet('status');

            $query = $model->withOrangTua()->withKelas();

            if ($kelas_id) {
                $query->where('siswa.kelas_id', $kelas_id);
            }

            if ($jenis_kelamin !== null && $jenis_kelamin !== '') {
                $query->where('siswa.jenis_kelamin', $jenis_kelamin);
            }

            if ($status) {
                $query->where('siswa.status', $status);
            }

            if ($search) {
                $query->groupStart()
                      ->like('siswa.nama', $search)
                      ->orLike('siswa.nis', $search)
                      ->orLike('orang_tua.nama_ayah', $search)
                      ->orLike('orang_tua.nama_ibu', $search)
                      ->groupEnd();
            }

            $siswa = $query->paginate(12);

            return view('siswa/index', [
                'siswa'         => $siswa,
                'pager'         => $model->pager,
                'kelasList'     => $kelasModel->where('status', 'aktif')->findAll(),
                'search'        => $search,
                'kelas_id'      => $kelas_id,
                'jenis_kelamin' => $jenis_kelamin,
                'status'        => $status
            ]);

        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // ========================================================
    // DETAIL
    // ========================================================
    public function detail($id)
    {
        $model = new SiswaModel();
        $siswa = $model->withOrangTua()->withKelas()->find($id);

        if (!$siswa) {
            return redirect()->to('/siswa')->with('error', 'Data siswa tidak ditemukan');
        }

        return view('siswa/detail', [
            'siswa' => $siswa
        ]);
    }

    // ========================================================
    // CREATE
    // ========================================================
    public function create()
    {
        return view('siswa/create', [
            'orangtua'  => (new OrangTuaModel())->findAll(),
            'kelasList' => (new KelasModel())->where('status', 'aktif')->findAll()
        ]);
    }

    // ========================================================
    // STORE
    // ========================================================
    public function store()
    {
        try {
            $model = new SiswaModel();
            $data  = $this->request->getPost();

            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid()) {
                $namaFoto = $foto->getRandomName();
                $foto->move('uploads/siswa', $namaFoto);
                $data['foto'] = $namaFoto;
            }

            $model->insert($data);

            return redirect()->to('/siswa')->with('success', 'Siswa berhasil ditambahkan');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    // ========================================================
    // EDIT
    // ========================================================
    public function edit($id)
    {
        $model = new SiswaModel();
        $siswa = $model->find($id);

        if (!$siswa) {
            return redirect()->to('/siswa')->with('error', 'Data tidak ditemukan');
        }

        return view('siswa/edit', [
            'siswa'     => $siswa,
            'orangtua'  => (new OrangTuaModel())->findAll(),
            'kelasList' => (new KelasModel())->where('status', 'aktif')->findAll()
        ]);
    }

    // ========================================================
    // UPDATE
    // ========================================================
    public function update($id)
    {
        try {
            $model = new SiswaModel();
            $siswa = $model->find($id);
            $data  = $this->request->getPost();

            if (!$siswa) {
                return redirect()->to('/siswa')->with('error', 'Data tidak ditemukan');
            }

            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid()) {
                if (!empty($siswa['foto']) && file_exists('uploads/siswa/'.$siswa['foto'])) {
                    unlink('uploads/siswa/'.$siswa['foto']);
                }
                $namaFoto = $foto->getRandomName();
                $foto->move('uploads/siswa', $namaFoto);
                $data['foto'] = $namaFoto;
            }

            $model->update($id, $data);

            return redirect()->to('/siswa')->with('success', 'Data berhasil diperbarui');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    // ========================================================
    // DELETE
    // ========================================================
    public function delete($id)
    {
        $model = new SiswaModel();
        $siswa = $model->find($id);

        if ($siswa && !empty($siswa['foto'])) {
            @unlink('uploads/siswa/'.$siswa['foto']);
        }

        $model->delete($id);

        return redirect()->to('/siswa')->with('success', 'Data berhasil dihapus');
    }

    // ========================================================
    // EXPORT EXCEL
    // ========================================================
    public function exportExcel()
    {
        $model = new SiswaModel();
        $data  = $model->withOrangTua()->withKelas()->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->fromArray([
            'Nama','NIS','Tingkat','Kelas','Subkelas','JK','Status','Ayah','Ibu'
        ], null, 'A1');

        $row = 2;
        foreach ($data as $s) {
            $sheet->fromArray([
                $s['nama'],
                $s['nis'],
                $s['tingkat'] ?? '-',
                $s['nama_kelas'] ?? '-',
                $s['sub_kelas'] ?? '-',
                $s['jenis_kelamin'] == 1 ? 'Laki-laki' : 'Perempuan',
                $s['status'] ?? '-',
                $s['nama_ayah'] ?? '-',
                $s['nama_ibu'] ?? '-'
            ], null, "A$row");
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="data-siswa.xlsx"');
        $writer->save('php://output');
        exit;
    }

    // ========================================================
    // EXPORT PDF
    // ========================================================
    public function exportPdf()
    {
        $model = new SiswaModel();
        $data['siswa'] = $model->withOrangTua()->withKelas()->findAll();

        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('siswa/pdf', $data));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('data-siswa.pdf', ['Attachment' => true]);
    }
}
