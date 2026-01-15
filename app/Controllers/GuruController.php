<?php

namespace App\Controllers;

use App\Models\GuruModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Exception;

class GuruController extends BaseController
{
    // =========================
    // INDEX + SEARCH + FILTER + PAGINATION
    // =========================
    public function index()
    {
        try {
            $model = new GuruModel();
            $search = $this->request->getGet('search');
            $status = $this->request->getGet('status');
            $statusKepegawaian = $this->request->getGet('status_kepegawaian');

            $query = $model;

            if ($search) {
                $query->groupStart()
                      ->like('nama', $search)
                      ->orLike('email', $search)
                      ->orLike('nip', $search)
                      ->groupEnd();
            }

            if ($status) {
                $query->where('status', $status);
            }

            if ($statusKepegawaian) {
                $query->where('status_kepegawaian', $statusKepegawaian);
            }

            $data = [
                'guru' => $query->paginate(12),
                'pager' => $model->pager,
                'search' => $search,
                'status' => $status,
                'status_kepegawaian' => $statusKepegawaian,
                'statusList' => ['Aktif', 'Nonaktif'],
                'statusKepegawaianList' => ['pegawai','honorer','magang'],
            ];

            return view('guru/index', $data);

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Kesalahan: ' . $e->getMessage());
        }
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        try {
            return view('guru/create', [
                'statusList' => ['Aktif', 'Nonaktif'],
                'statusKepegawaianList' => ['pegawai','honorer','magang']
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Kesalahan: ' . $e->getMessage());
        }
    }

    // =========================
    // STORE
    // =========================
    public function store()
    {
        try {
            $model = new GuruModel();

            $rules = [
                'nama' => 'required',
                'email' => 'required|valid_email|is_unique[guru.email]',
                'nip' => 'required|is_unique[guru.nip]',
                'nomor_hp' => 'required',
                'status' => 'required',
                'status_kepegawaian' => 'required',
                'alamat' => 'required',
            ];

            $errors = [
                'nama' => ['required' => 'Nama harus diisi.'],
                'email' => [
                    'required' => 'Email harus diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique' => 'Email sudah digunakan.'
                ],
                'nip' => [
                    'required' => 'NIP harus diisi.',
                    'is_unique' => 'NIP sudah digunakan.'
                ],
                'nomor_hp' => ['required' => 'Nomor HP harus diisi.'],
                'status' => ['required' => 'Status harus dipilih.'],
                'status_kepegawaian' => ['required' => 'Status kepegawaian harus dipilih.'],
                'alamat' => ['required' => 'Alamat harus diisi.'],
            ];

            if (!$this->validate($rules, $errors)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = $this->request->getPost();
            unset($data['foto']);

            $model->insert($data);
            $idBaru = $model->getInsertID();

            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                if (!is_dir('uploads/guru')) {
                    mkdir('uploads/guru', 0777, true);
                }
                $namaFoto = $foto->getRandomName();
                $foto->move('uploads/guru', $namaFoto);
                $model->update($idBaru, ['foto' => $namaFoto]);
            }

            return redirect()->to('/guru')->with('success', 'Guru berhasil ditambahkan.');

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan guru: ' . $e->getMessage());
        }
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        try {
            $model = new GuruModel();
            $guru = $model->find($id);

            if (!$guru) {
                return redirect()->to('/guru')->with('error', 'Data guru tidak ditemukan.');
            }

            return view('guru/edit', [
                'guru' => $guru,
                'statusList' => ['Aktif', 'Nonaktif'],
                'statusKepegawaianList' => ['pegawai','honorer','magang']
            ]);

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Kesalahan: ' . $e->getMessage());
        }
    }

    // =========================
    // UPDATE
    // =========================
    public function update($id)
    {
        try {
            $model = new GuruModel();
            $guru = $model->find($id);

            if (!$guru) {
                return redirect()->to('/guru')->with('error', 'Guru tidak ditemukan.');
            }

            $rules = [
                'nama' => 'required',
                'email' => "required|valid_email|is_unique[guru.email,id,{$id}]",
                'nip' => "required|is_unique[guru.nip,id,{$id}]",
                'nomor_hp' => 'required',
                'status' => 'required',
                'status_kepegawaian' => 'required',
                'alamat' => 'required',
            ];

            $errors = [
                'nama' => ['required' => 'Nama harus diisi.'],
                'email' => [
                    'required' => 'Email harus diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique' => 'Email sudah digunakan.'
                ],
                'nip' => [
                    'required' => 'NIP harus diisi.',
                    'is_unique' => 'NIP sudah digunakan.'
                ],
                'nomor_hp' => ['required' => 'Nomor HP harus diisi.'],
                'status' => ['required' => 'Status harus dipilih.'],
                'status_kepegawaian' => ['required' => 'Status kepegawaian harus dipilih.'],
                'alamat' => ['required' => 'Alamat harus diisi.'],
            ];

            if (!$this->validate($rules, $errors)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = $this->request->getPost();
            unset($data['foto']);
            $model->update($id, $data);

            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                if (!empty($guru['foto']) && file_exists('uploads/guru/' . $guru['foto'])) {
                    unlink('uploads/guru/' . $guru['foto']);
                }
                if (!is_dir('uploads/guru')) {
                    mkdir('uploads/guru', 0777, true);
                }
                $namaFoto = $foto->getRandomName();
                $foto->move('uploads/guru', $namaFoto);
                $model->update($id, ['foto' => $namaFoto]);
            }

            return redirect()->to('/guru')->with('success', 'Data guru berhasil diperbarui.');

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal update guru: ' . $e->getMessage());
        }
    }

    // =========================
    // DELETE
    // =========================
    public function delete($id)
    {
        try {
            $model = new GuruModel();
            $guru = $model->find($id);

            if (!$guru) {
                return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
            }

            if (!empty($guru['foto']) && file_exists('uploads/guru/' . $guru['foto'])) {
                unlink('uploads/guru/' . $guru['foto']);
            }

            $model->delete($id);

            return redirect()->to('/guru')->with('success', 'Data guru berhasil dihapus.');

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus guru: ' . $e->getMessage());
        }
    }

    // =========================
    // DETAIL
    // =========================
    public function detail($id)
    {
        try {
            $model = new GuruModel();
            $guru = $model->find($id);

            if (!$guru) {
                return redirect()->to('/guru')->with('error', 'Guru tidak ditemukan!');
            }

            return view('guru/detail', ['guru' => $guru]);

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Kesalahan: ' . $e->getMessage());
        }
    }

    // =========================
    // EXPORT EXCEL
    // =========================
    public function exportExcel()
    {
        try {
            $search = $this->request->getGet('search');
            $status = $this->request->getGet('status');
            $statusKepegawaian = $this->request->getGet('status_kepegawaian');

            $model = new GuruModel();
            $query = $model;

            if ($search) {
                $query->groupStart()
                      ->like('nama', $search)
                      ->orLike('email', $search)
                      ->orLike('nip', $search)
                      ->groupEnd();
            }
            if ($status) {
                $query->where('status', $status);
            }
            if ($statusKepegawaian) {
                $query->where('status_kepegawaian', $statusKepegawaian);
            }

            $data = $query->findAll();

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setCellValue('A1', 'Nama');
            $sheet->setCellValue('B1', 'Email');
            $sheet->setCellValue('C1', 'NIP');
            $sheet->setCellValue('D1', 'Nomor HP');
            $sheet->setCellValue('E1', 'Status');
            $sheet->setCellValue('F1', 'Status Kepegawaian');
            $sheet->setCellValue('G1', 'Alamat');

            $row = 2;
            foreach ($data as $d) {
                $sheet->setCellValue("A{$row}", $d['nama']);
                $sheet->setCellValue("B{$row}", $d['email']);
                $sheet->setCellValue("C{$row}", $d['nip']);
                $sheet->setCellValue("D{$row}", $d['nomor_hp']);
                $sheet->setCellValue("E{$row}", $d['status']);
                $sheet->setCellValue("F{$row}", $d['status_kepegawaian']);
                $sheet->setCellValue("G{$row}", $d['alamat']);
                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            $filename = 'data-guru.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal export Excel: ' . $e->getMessage());
        }
    }

    // =========================
    // EXPORT PDF
    // =========================
    public function exportPdf()
    {
        try {
            $search = $this->request->getGet('search');
            $status = $this->request->getGet('status');
            $statusKepegawaian = $this->request->getGet('status_kepegawaian');

            $model = new GuruModel();
            $query = $model;

            if ($search) {
                $query->groupStart()
                      ->like('nama', $search)
                      ->orLike('email', $search)
                      ->orLike('nip', $search)
                      ->groupEnd();
            }
            if ($status) {
                $query->where('status', $status);
            }
            if ($statusKepegawaian) {
                $query->where('status_kepegawaian', $statusKepegawaian);
            }

            $data['guru'] = $query->findAll();

            $html = view('guru/pdf', $data);
            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream('data-guru.pdf', ['Attachment' => true]);

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
}
