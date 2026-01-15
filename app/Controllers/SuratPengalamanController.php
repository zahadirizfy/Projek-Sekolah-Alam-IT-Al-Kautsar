<?php

namespace App\Controllers;

use App\Models\SuratPengalamanModel;
use App\Models\GuruModel;
use App\Models\StaffModel;
use Dompdf\Dompdf;

class SuratPengalamanController extends BaseController
{
    public function index()
    {
        try {
            $model = new SuratPengalamanModel();
            $surat = $model->findAll();

            $guruModel  = new GuruModel();
            $staffModel = new StaffModel();

            // Tambahkan nama target ke setiap surat
            foreach ($surat as &$s) {
                if ($s['jenis'] === 'guru') {
                    $target = $guruModel->select('nama')->find($s['id_target']);
                } else {
                    $target = $staffModel->select('nama')->find($s['id_target']);
                }
                $s['nama_target'] = $target['nama'] ?? '-';
            }

            return view('surat_pengalaman/index', ['surat' => $surat]);
        } catch (\Exception $e) {
            // Tangani error tak terduga
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data surat: ' . $e->getMessage());
        }
    }

    public function create()
    {
        try {
            $guru  = (new GuruModel())->findAll();
            $staff = (new StaffModel())->findAll();

            return view('surat_pengalaman/create', [
                'guru'  => $guru,
                'staff' => $staff
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat form: ' . $e->getMessage());
        }
    }

    public function store()
    {
        try {
            $tahun_mulai   = $this->request->getPost('tahun_mulai');
            $tahun_selesai = $this->request->getPost('tahun_selesai');

            // Validasi tahun
            if ($tahun_mulai > $tahun_selesai) {
                return redirect()->back()->with('error', 'Tahun selesai tidak boleh lebih kecil dari tahun mulai');
            }

            $model = new SuratPengalamanModel();

            $model->insert([
                'id_target'     => $this->request->getPost('id_target'),
                'jenis'         => $this->request->getPost('jenis'),
                'jabatan'       => $this->request->getPost('jabatan'),
                'tahun_mulai'   => $tahun_mulai,
                'tahun_selesai' => $tahun_selesai,
            ]);

          


            return redirect()->to('/surat-pengalaman')->with('success', 'Surat pengalaman berhasil dibuat');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function cetak($id)
    {
        try {
            $model = new SuratPengalamanModel();
            $surat = $model->find($id);

            if (!$surat) {
                return redirect()->to('/surat-pengalaman')->with('error', 'Data surat tidak ditemukan');
            }

            $guru  = new GuruModel();
            $staff = new StaffModel();

            // Ambil nama target
            $target = ($surat['jenis'] === 'guru') ? $guru->find($surat['id_target']) : $staff->find($surat['id_target']);

            $data = [
                'surat'  => $surat,
                'target' => $target
            ];

            $html = view('surat_pengalaman/pdf', $data);

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

         

            $filename = 'Surat Pengalaman - ' . ($target['nama'] ?? 'Unknown') . '.pdf';
            $dompdf->stream($filename, ["Attachment" => false]);




        } catch (\Exception $e) {
            return redirect()->to('/surat-pengalaman')->with('error', 'Terjadi kesalahan saat mencetak surat: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $model = new SuratPengalamanModel();

            $surat = $model->find($id);
            if (!$surat) {
                return redirect()->to('/surat-pengalaman')->with('error', 'Surat pengalaman tidak ditemukan');
            }

        


            return redirect()->to('/surat-pengalaman')->with('success', 'Surat pengalaman berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->to('/surat-pengalaman')->with('error', 'Terjadi kesalahan saat menghapus surat: ' . $e->getMessage());
        }
    }
}
