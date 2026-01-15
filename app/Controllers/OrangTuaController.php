<?php

namespace App\Controllers;

use App\Models\OrangTuaModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;

class OrangTuaController extends BaseController
{
    // =========================
    // INDEX + SEARCH + PAGINATION
    // =========================
    public function index()
    {
        $model = new OrangTuaModel();
        $search = $this->request->getGet('search');

        $builder = $model;

        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_ayah', $search)
                ->orLike('nama_ibu', $search)
                ->orLike('nama_wali', $search)
                ->groupEnd();
        }

        $data = [
            'orangtua' => $builder->paginate(12, 'default'),
            'pager'    => $model->pager,
            'search'   => $search,
        ];

        return view('orangtua/index', $data);
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        return view('orangtua/create');
    }

    // =========================
    // STORE
    // =========================
    public function store()
    {
        try {
            $model = new OrangTuaModel();

            $namaAyah = trim($this->request->getPost('nama_ayah'));
            $namaIbu  = trim($this->request->getPost('nama_ibu'));
            $namaWali = trim($this->request->getPost('nama_wali'));

            // Validasi minimal 1 nama harus diisi
            if (empty($namaAyah) && empty($namaIbu) && empty($namaWali)) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Minimal salah satu nama (Ayah / Ibu / Wali) harus diisi.'
                );
            }

            $model->insert([
                'nama_ayah'       => $namaAyah,
                'nama_ibu'        => $namaIbu,
                'nama_wali'       => $namaWali,
                'alamat'          => $this->request->getPost('alamat'),
                'nomor_hp'        => $this->request->getPost('nomor_hp'),
                'pekerjaan_ayah'  => $this->request->getPost('pekerjaan_ayah'),
                'pekerjaan_ibu'   => $this->request->getPost('pekerjaan_ibu'),
                'pekerjaan_wali'  => $this->request->getPost('pekerjaan_wali'),
            ]);

        


            return redirect()->to('/orangtua')->with('success', 'Data orang tua berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $model = new OrangTuaModel();
        $orangtua = $model->find($id);

        if (!$orangtua) {
            return redirect()->to('/orangtua')->with('error', 'Data tidak ditemukan');
        }

        return view('orangtua/edit', [
            'orangtua' => $orangtua
        ]);
    }

    // =========================
    // UPDATE
    // =========================
    public function update($id)
    {
        try {
            $model = new OrangTuaModel();
            $orangtua = $model->find($id);

            if (!$orangtua) {
                return redirect()->to('/orangtua')->with('error', 'Data tidak ditemukan');
            }

            $namaAyah = trim($this->request->getPost('nama_ayah'));
            $namaIbu  = trim($this->request->getPost('nama_ibu'));
            $namaWali = trim($this->request->getPost('nama_wali'));

            // Validasi minimal 1 nama harus diisi
            if (empty($namaAyah) && empty($namaIbu) && empty($namaWali)) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Minimal salah satu nama (Ayah / Ibu / Wali) harus diisi.'
                );
            }

            $model->update($id, [
                'nama_ayah'       => $namaAyah,
                'nama_ibu'        => $namaIbu,
                'nama_wali'       => $namaWali,
                'alamat'          => $this->request->getPost('alamat'),
                'nomor_hp'        => $this->request->getPost('nomor_hp'),
                'pekerjaan_ayah'  => $this->request->getPost('pekerjaan_ayah'),
                'pekerjaan_ibu'   => $this->request->getPost('pekerjaan_ibu'),
                'pekerjaan_wali'  => $this->request->getPost('pekerjaan_wali'),
            ]);
           


            return redirect()->to('/orangtua')->with('success', 'Data berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    // =========================
    // DELETE
    // =========================
    public function delete($id)
    {
        try {
            $model = new OrangTuaModel();
            $orangtua = $model->find($id);

            if (!$orangtua) {
                return redirect()->to('/orangtua')->with('error', 'Data tidak ditemukan');
            }

            $model->delete($id);
           


            return redirect()->to('/orangtua')->with('success', 'Data berhasil dihapus');

        } catch (\Exception $e) {
            return redirect()->to('/orangtua')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    // =========================
    // DETAIL
    // =========================
    public function detail($id)
    {
        $model = new OrangTuaModel();
        $orangtua = $model->find($id);

        if (!$orangtua) {
            return redirect()->to('/orangtua')->with('error', 'Data tidak ditemukan');
        }

        return view('orangtua/detail', [
            'orangtua' => $orangtua
        ]);
    }

    // =========================
    // EXPORT EXCEL
    // =========================
    public function exportExcel()
    {
        try {
            $model = new OrangTuaModel();
            $data = $model->findAll();

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Header
            $sheet->setCellValue('A1', 'Nama Ayah');
            $sheet->setCellValue('B1', 'Pekerjaan Ayah');
            $sheet->setCellValue('C1', 'Nama Ibu');
            $sheet->setCellValue('D1', 'Pekerjaan Ibu');
            $sheet->setCellValue('E1', 'Nama Wali');
            $sheet->setCellValue('F1', 'Pekerjaan Wali');
            $sheet->setCellValue('G1', 'Nomor HP');
            $sheet->setCellValue('H1', 'Alamat');

            $row = 2;
            foreach ($data as $d) {
                $sheet->setCellValue('A'.$row, $d['nama_ayah']);
                $sheet->setCellValue('B'.$row, $d['pekerjaan_ayah']);
                $sheet->setCellValue('C'.$row, $d['nama_ibu']);
                $sheet->setCellValue('D'.$row, $d['pekerjaan_ibu']);
                $sheet->setCellValue('E'.$row, $d['nama_wali']);
                $sheet->setCellValue('F'.$row, $d['pekerjaan_wali']);
                $sheet->setCellValue('G'.$row, $d['nomor_hp']);
                $sheet->setCellValue('H'.$row, $d['alamat']);
                $row++;
            }

            $filename = 'data-orang-tua.xlsx';
            $writer = new Xlsx($spreadsheet);

            // prevent corrupted excel
            ob_end_clean();

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="'.$filename.'"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;

        } catch (\Exception $e) {
            return redirect()->to('/orangtua')
                ->with('error', 'Gagal export Excel: ' . $e->getMessage());
        }
    }


    // =========================
    // EXPORT PDF
    // =========================
    public function exportPdf()
    {
        try {
            $model = new OrangTuaModel();
            $data['orangtua'] = $model->findAll();

            $dompdf = new Dompdf();
            $html = view('orangtua/pdf', $data);

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream('data-orang-tua.pdf', ['Attachment' => true]);

        } catch (\Exception $e) {
            return redirect()->to('/orangtua')
                ->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
}
