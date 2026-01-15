<?php

namespace App\Controllers;

use App\Models\StaffModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Exception;

class StaffController extends BaseController
{
    // =========================
    // INDEX + SEARCH + FILTER + PAGINATION
    // =========================
    public function index()
    {
        try {
            $model = new StaffModel();
            $search = $this->request->getGet('search');
            $status = $this->request->getGet('status');
            $statusKepegawaian = $this->request->getGet('status_kepegawaian');

            $query = $model;

            if ($search) {
                $query->groupStart()
                      ->like('nama', $search)
                      ->orLike('email', $search)
                      ->orLike('jabatan', $search)
                      ->groupEnd();
            }

            if ($status) {
                $query->where('status', $status);
            }

            if ($statusKepegawaian) {
                $query->where('status_kepegawaian', $statusKepegawaian);
            }

            $data = [
                'staff' => $query->paginate(12),
                'pager' => $model->pager,
                'search' => $search,
                'status' => $status,
                'status_kepegawaian' => $statusKepegawaian,
                'statusList' => ['Aktif','Nonaktif'],
                'statusKepegawaianList' => ['pegawai','honorer','magang']
            ];

            return view('staff/index', $data);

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
            return view('staff/create', [
                'statusList' => ['Aktif','Nonaktif'],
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
            $model = new StaffModel();

            $rules = [
                'nama' => 'required',
                'email' => 'required|valid_email|is_unique[staff.email]',
                'jabatan' => 'required',
                'nomor_hp' => 'required',
                'alamat' => 'required',
                'status' => 'required',
                'status_kepegawaian' => 'required',
            ];

            $errors = [
                'nama' => ['required' => 'Nama harus diisi.'],
                'email' => [
                    'required' => 'Email harus diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique' => 'Email sudah digunakan.'
                ],
                'jabatan' => ['required' => 'Jabatan harus diisi.'],
                'nomor_hp' => ['required' => 'Nomor HP harus diisi.'],
                'alamat' => ['required' => 'Alamat harus diisi.'],
                'status' => ['required' => 'Status harus dipilih.'],
                'status_kepegawaian' => ['required' => 'Status kepegawaian harus dipilih.']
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
                if (!is_dir('uploads/staff')) {
                    mkdir('uploads/staff', 0777, true);
                }
                $namaFoto = $foto->getRandomName();
                $foto->move('uploads/staff', $namaFoto);
                $model->update($idBaru, ['foto' => $namaFoto]);
            }

            return redirect()->to('/staff')->with('success', 'Staff berhasil ditambahkan.');

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan staff: ' . $e->getMessage());
        }
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        try {
            $model = new StaffModel();
            $staff = $model->find($id);

            if (!$staff) {
                return redirect()->to('/staff')->with('error', 'Data staff tidak ditemukan.');
            }

            return view('staff/edit', [
                'staff' => $staff,
                'statusList' => ['Aktif','Nonaktif'],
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
            $model = new StaffModel();
            $staff = $model->find($id);

            if (!$staff) {
                return redirect()->to('/staff')->with('error', 'Staff tidak ditemukan.');
            }

            $rules = [
                'nama' => 'required',
                'email' => "required|valid_email|is_unique[staff.email,id,{$id}]",
                'jabatan' => 'required',
                'nomor_hp' => 'required',
                'alamat' => 'required',
                'status' => 'required',
                'status_kepegawaian' => 'required',
            ];

            $errors = [
                'nama' => ['required' => 'Nama harus diisi.'],
                'email' => [
                    'required' => 'Email harus diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique' => 'Email sudah digunakan.'
                ],
                'jabatan' => ['required' => 'Jabatan harus diisi.'],
                'nomor_hp' => ['required' => 'Nomor HP harus diisi.'],
                'alamat' => ['required' => 'Alamat harus diisi.'],
                'status' => ['required' => 'Status harus dipilih.'],
                'status_kepegawaian' => ['required' => 'Status kepegawaian harus dipilih.']
            ];

            if (!$this->validate($rules, $errors)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = $this->request->getPost();
            unset($data['foto']);
            $model->update($id, $data);

          


            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                if (!empty($staff['foto']) && file_exists('uploads/staff/' . $staff['foto'])) {
                    unlink('uploads/staff/' . $staff['foto']);
                }
                if (!is_dir('uploads/staff')) {
                    mkdir('uploads/staff', 0777, true);
                }
                $namaFoto = $foto->getRandomName();
                $foto->move('uploads/staff', $namaFoto);
                $model->update($id, ['foto' => $namaFoto]);
            }

            return redirect()->to('/staff')->with('success', 'Data staff berhasil diperbarui.');

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal update staff: ' . $e->getMessage());
        }
    }

    // =========================
    // DELETE
    // =========================
    public function delete($id)
    {
        try {
            $model = new StaffModel();
            $staff = $model->find($id);

            if (!$staff) {
                return redirect()->back()->with('error', 'Data staff tidak ditemukan.');
            }

            if (!empty($staff['foto']) && file_exists('uploads/staff/' . $staff['foto'])) {
                unlink('uploads/staff/' . $staff['foto']);
            }

            $model->delete($id);

           


            return redirect()->to('/staff')->with('success', 'Data staff berhasil dihapus.');

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus staff: ' . $e->getMessage());
        }
    }

    // =========================
    // DETAIL
    // =========================
    public function detail($id)
    {
        try {
            $model = new StaffModel();
            $staff = $model->find($id);

            if (!$staff) {
                return redirect()->to('/staff')->with('error', 'Staff tidak ditemukan.');
            }

            return view('staff/detail', ['staff' => $staff]);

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

            $model = new StaffModel();
            $query = $model;

            if ($search) {
                $query->groupStart()
                      ->like('nama', $search)
                      ->orLike('email', $search)
                      ->orLike('jabatan', $search)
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
            $sheet->setCellValue('C1', 'Jabatan');
            $sheet->setCellValue('D1', 'Nomor HP');
            $sheet->setCellValue('E1', 'Status');
            $sheet->setCellValue('F1', 'Status Kepegawaian');
            $sheet->setCellValue('G1', 'Alamat');

            $row = 2;
            foreach ($data as $d) {
                $sheet->setCellValue("A{$row}", $d['nama']);
                $sheet->setCellValue("B{$row}", $d['email']);
                $sheet->setCellValue("C{$row}", $d['jabatan']);
                $sheet->setCellValue("D{$row}", $d['nomor_hp']);
                $sheet->setCellValue("E{$row}", $d['status']);
                $sheet->setCellValue("F{$row}", $d['status_kepegawaian']);
                $sheet->setCellValue("G{$row}", $d['alamat']);
                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="data-staff.xlsx"');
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

            $model = new StaffModel();
            $query = $model;

            if ($search) {
                $query->groupStart()
                      ->like('nama', $search)
                      ->orLike('email', $search)
                      ->orLike('jabatan', $search)
                      ->groupEnd();
            }
            if ($status) {
                $query->where('status', $status);
            }
            if ($statusKepegawaian) {
                $query->where('status_kepegawaian', $statusKepegawaian);
            }

            $data['staff'] = $query->findAll();

            $dompdf = new Dompdf();
            $html = view('staff/pdf', $data);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream('data-staff.pdf', ['Attachment' => true]);

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
}
