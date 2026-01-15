<?php

namespace App\Controllers;

use App\Models\SuratPeringatanModel;
use App\Models\GuruModel;
use App\Models\StaffModel;
use App\Models\SiswaModel;
use Dompdf\Dompdf;

class SuratPeringatanController extends BaseController
{
    public function index()
    {
        try {
            $model = new SuratPeringatanModel();
            $surat = $model->findAll();

            $guruModel  = new GuruModel();
            $staffModel = new StaffModel();
            $siswaModel = new SiswaModel();

            // Tambahkan nama target ke setiap surat
            foreach ($surat as &$s) {
                if ($s['tipe'] === 'guru') {
                    $target = $guruModel->find($s['id_target']);
                } elseif ($s['tipe'] === 'staff') {
                    $target = $staffModel->find($s['id_target']);
                } else {
                    $target = $siswaModel->find($s['id_target']);
                }

                $s['nama_target'] = $target['nama'] ?? '-';
            }

            return view('surat_peringatan/index', ['surat' => $surat]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
        }
    }

    public function create()
    {
        try {
            return view('surat_peringatan/create', [
                'guru'  => (new GuruModel())->findAll(),
                'staff' => (new StaffModel())->findAll(),
                'siswa' => (new SiswaModel())->findAll(),
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat form: ' . $e->getMessage());
        }
    }

    public function store()
    {
        try {
            $model = new SuratPeringatanModel();

            $model->insert([
                'tipe'           => $this->request->getPost('tipe'),
                'id_target'      => $this->request->getPost('id_target'),
                'tanggal_terbit' => $this->request->getPost('tanggal_terbit'),
                'tingkat'        => $this->request->getPost('tingkat'),
                'alasan'         => $this->request->getPost('alasan'),
            ]);



            return redirect()->to('/surat-peringatan')->with('success', 'Surat Peringatan berhasil dibuat');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan surat: ' . $e->getMessage());
        }
    }

    public function cetak($id)
    {
        try {
            $model = new SuratPeringatanModel();
            $surat = $model->find($id);

            if (!$surat) {
                return redirect()->to('/surat-peringatan')->with('error', 'Surat tidak ditemukan');
            }

            $guruModel  = new GuruModel();
            $staffModel = new StaffModel();
            $siswaModel = new SiswaModel();

            if ($surat['tipe'] === 'guru') {
                $target = $guruModel->find($surat['id_target']);
            } elseif ($surat['tipe'] === 'staff') {
                $target = $staffModel->find($surat['id_target']);
            } else {
                $target = $siswaModel->find($surat['id_target']);
            }

            $data = [
                'surat'  => $surat,
                'target' => $target
            ];

            $html = view('surat_peringatan/pdf', $data);

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            exit;

        } catch (\Exception $e) {
            return redirect()->to('/surat-peringatan')->with('error', 'Terjadi kesalahan saat mencetak surat: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $model = new SuratPeringatanModel();

            $surat = $model->find($id);
            if (!$surat) {
                return redirect()->to('/surat-peringatan')->with('error', 'Surat tidak ditemukan');
            }

            $model->delete($id);



            return redirect()->to('/surat-peringatan')->with('success', 'Surat Peringatan berhasil dihapus');

        } catch (\Exception $e) {
            return redirect()->to('/surat-peringatan')->with('error', 'Terjadi kesalahan saat menghapus surat: ' . $e->getMessage());
        }
    }
}
