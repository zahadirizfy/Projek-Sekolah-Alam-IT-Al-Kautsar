<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\{
    RaporModel,
    RaporNilaiModel,
    SiswaModel,
    KelasModel,
    TahunAjaranModel,
    MapelModel
};
use Dompdf\Dompdf;

class RaporController extends BaseController
{
    protected $raporModel;
    protected $nilaiModel;
    protected $siswaModel;
    protected $kelasModel;
    protected $tahunModel;
    protected $mapelModel;

    public function __construct()
    {
        $this->raporModel = new RaporModel();
        $this->nilaiModel = new RaporNilaiModel();
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
        $this->tahunModel = new TahunAjaranModel();
        $this->mapelModel = new MapelModel();
    }

    public function index()
    {
        return view('rapor/index', [
            'kelas'       => $this->kelasModel->findAll(),
            'tahun_aktif' => $this->tahunModel->getAktif()
        ]);
    }

    public function siswa()
    {
        $kelasId  = $this->request->getGet('kelas_id');
        $semester = $this->request->getGet('semester');
        $tahun    = $this->tahunModel->getAktif();

        if (!$kelasId || !$semester || !$tahun) {
            return redirect()->to('/rapor')
                ->with('error', 'Data kelas atau semester belum lengkap!');
        }

        $kelas = $this->kelasModel->find($kelasId);
        $siswa = $this->siswaModel
                      ->where('kelas_id', $kelasId)
                      ->orderBy('nama', 'ASC')
                      ->findAll();

        foreach ($siswa as &$row) {
            $row['rapor'] = $this->raporModel->existsRapor(
                $row['id'],
                $kelasId,
                $tahun['id'],
                $semester
            );
        }

        return view('rapor/siswa', [
            'kelas'        => $kelas,
            'siswa'        => $siswa,
            'semester'     => $semester,
            'tahun_ajaran' => $tahun
        ]);
    }

    public function create($siswaId)
    {
        $semester = $this->request->getGet('semester');
        $tahun    = $this->tahunModel->getAktif();
        $siswa    = $this->siswaModel->find($siswaId);

        if (!$siswa || !$semester || !$tahun) {
            return redirect()->back()->with('error', 'Data tidak lengkap!');
        }

        if ($this->raporModel->existsRapor($siswaId, $siswa['kelas_id'], $tahun['id'], $semester)) {
            return redirect()->to("rapor/siswa?kelas_id={$siswa['kelas_id']}&semester={$semester}")
                             ->with('error', 'Rapor siswa ini sudah ada!');
        }

        $kelasData = $this->kelasModel->find($siswa['kelas_id']);
        $mapel     = $this->mapelModel->getMapelByKelasTahun($siswa['kelas_id'], $tahun['id']);

        return view('rapor/create', [
            'siswa'        => $siswa,
            'kelas'        => $kelasData,
            'semester'     => $semester,
            'tahun_ajaran' => $tahun,
            'mapel'        => $mapel,
            'jenjang'      => $this->deteksiJenjang($kelasData['tingkat'] ?? 0)
        ]);
    }

    public function store()
    {
        $post = $this->request->getPost();

        try {
            $raporId = $this->raporModel->insert([
                'siswa_id'        => $post['siswa_id'],
                'kelas_id'        => $post['kelas_id'],
                'tahun_ajaran_id' => $post['tahun_ajaran_id'],
                'semester'        => $post['semester'],
                'jenjang'         => $post['jenjang'],
                'catatan_wali'    => $post['catatan_wali'] ?? null,
                'status'          => 'draft',
                'peringkat'       => $post['peringkat'],
                'kkm'             => $post['kkm'],
                'sikap'           => $post['sikap'],
                'izin'            => $post['izin'],
                'sakit'           => $post['sakit'],
                'alpha'           => $post['alpha'],
                'ekskul'          => json_encode($post['ekskul'] ?? [])
            ]);

            $batch = [];
            foreach ($post['mapel'] as $mapel) {
                $tugas = (float)($post['tugas'][$mapel] ?? 0);
                $uts   = (float)($post['uts'][$mapel] ?? 0);
                $uas   = (float)($post['uas'][$mapel] ?? 0);

                $nilaiAkhir = $this->nilaiModel->hitungNilaiAkhir($tugas, $uts, $uas);
                $predikat   = $this->nilaiModel->hitungPredikat($nilaiAkhir);

                $batch[] = [
                    'rapor_id'    => $raporId,
                    'mapel'       => $mapel,
                    'tugas'       => $tugas,
                    'uts'         => $uts,
                    'uas'         => $uas,
                    'nilai_akhir' => $nilaiAkhir,
                    'predikat'    => $predikat,
                    'deskripsi'   => $post['deskripsi'][$mapel] ?? null
                ];
            }

            $this->nilaiModel->insertBatch($batch);

            $avg = array_sum(array_column($batch, 'nilai_akhir')) / max(count($batch), 1);
            $this->raporModel->update($raporId, ['rata_rata' => round($avg, 2)]);

            return redirect()->to("rapor/siswa?kelas_id={$post['kelas_id']}&semester={$post['semester']}")
                             ->with('success', 'Rapor berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan rapor: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $rapor = $this->raporModel->find($id);
        if (!$rapor) {
            return redirect()->back()->with('error', 'Rapor tidak ditemukan!');
        }

        $siswa = $this->siswaModel->find($rapor['siswa_id']);
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan!');
        }

        $kelasData = $this->kelasModel->find($siswa['kelas_id']);
        $tahun     = $this->tahunModel->find($rapor['tahun_ajaran_id']);
        $nilai     = $this->nilaiModel->byRapor($rapor['id']); // ambil semua nilai rapor

        $mapel = $this->mapelModel->getMapelByKelasTahun($siswa['kelas_id'], $tahun['id']);

        return view('rapor/edit', [
            'rapor'        => $rapor,
            'siswa'        => $siswa,
            'kelas'        => $kelasData,
            'semester'     => $rapor['semester'],
            'tahun_ajaran' => $tahun,
            'nilai'        => $nilai,
            'mapel'        => $mapel,
            'jenjang'      => $this->deteksiJenjang($kelasData['tingkat'] ?? 0)
        ]);
    }

    public function update($id)
    {
        $rapor = $this->raporModel->find($id);
        if (!$rapor) {
            return redirect()->back()->with('error', 'Rapor tidak ditemukan!');
        }

        try {
            $this->raporModel->update($id, [
                'catatan_wali' => $this->request->getPost('catatan_wali'),
                'status'       => $this->request->getPost('status') ?? 'draft',
                'peringkat'    => $this->request->getPost('peringkat'),
                'kkm'          => $this->request->getPost('kkm'),
                'sikap'        => $this->request->getPost('sikap'),
                'izin'         => $this->request->getPost('izin'),
                'sakit'        => $this->request->getPost('sakit'),
                'alpha'        => $this->request->getPost('alpha'),
                'ekskul'       => json_encode($this->request->getPost('ekskul') ?? [])
            ]);

            $mapelList     = $this->request->getPost('mapel');
            $tugasPost     = $this->request->getPost('tugas');
            $utsPost       = $this->request->getPost('uts');
            $uasPost       = $this->request->getPost('uas');
            $deskripsiPost = $this->request->getPost('deskripsi');

            $batch = [];
            foreach ($mapelList as $mapel) {
                $tugas = (float)($tugasPost[$mapel] ?? 0);
                $uts   = (float)($utsPost[$mapel] ?? 0);
                $uas   = (float)($uasPost[$mapel] ?? 0);

                $nilaiAkhir = $this->nilaiModel->hitungNilaiAkhir($tugas, $uts, $uas);
                $predikat   = $this->nilaiModel->hitungPredikat($nilaiAkhir);

                $batch[] = [
                    'rapor_id'    => $id,
                    'mapel'       => $mapel,
                    'tugas'       => $tugas,
                    'uts'         => $uts,
                    'uas'         => $uas,
                    'nilai_akhir' => $nilaiAkhir,
                    'predikat'    => $predikat,
                    'deskripsi'   => $deskripsiPost[$mapel] ?? ''
                ];
            }

            $this->nilaiModel->deleteByRapor($id);
            $this->nilaiModel->insertBatch($batch);

            $avg = array_sum(array_column($batch, 'nilai_akhir')) / max(count($batch), 1);
            $this->raporModel->update($id, ['rata_rata' => round($avg, 2)]);

            return redirect()->to("rapor/siswa?kelas_id={$rapor['kelas_id']}&semester={$rapor['semester']}")
                             ->with('success', 'Rapor berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui rapor: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->nilaiModel->deleteByRapor($id);
            $this->raporModel->delete($id);
            return redirect()->back()->with('success', 'Rapor berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus rapor: ' . $e->getMessage());
        }
    }

    public function preview($id)
    {
        $rapor = $this->raporModel->find($id);
        if (!$rapor) {
            return redirect()->back()->with('error', 'Rapor tidak ditemukan');
        }

        $siswa = $this->siswaModel->find($rapor['siswa_id']);
        $kelas = $this->kelasModel->find($rapor['kelas_id']);
        $tahun = $this->tahunModel->find($rapor['tahun_ajaran_id']);

        return view('rapor/preview', [
            'rapor'        => $rapor,
            'siswa'        => $siswa,
            'kelas'        => $kelas,
            'tahunAjaran'  => $tahun,
            'nilai'        => $this->nilaiModel->byRapor($rapor['id']),
            'semester'     => $rapor['semester'],
            'tahun_ajaran' => $tahun,
            'jenjang'      => $rapor['jenjang']
        ]);
    }

    public function cetak($id)
    {
        $rapor = $this->raporModel->find($id);
        if (!$rapor) {
            return redirect()->back()->with('error', 'Rapor tidak ditemukan!');
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('rapor/pdf', [
            'rapor'       => $rapor,
            'siswa'       => $this->siswaModel->find($rapor['siswa_id']),
            'kelas'       => $this->kelasModel->find($rapor['kelas_id']),
            'tahunAjaran' => $this->tahunModel->find($rapor['tahun_ajaran_id']),
            'nilai'       => $this->nilaiModel->byRapor($rapor['id']),
            'semester'    => $rapor['semester'],
        ]));

        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("Rapor_{$rapor['siswa_id']}.pdf", ['Attachment' => false]);
    }

    private function deteksiJenjang($tingkat): string
    {
        if ($tingkat <= 2) {
            return 'TK';
        }
        if ($tingkat <= 6) {
            return 'SD';
        }
        if ($tingkat <= 9) {
            return 'SMP';
        }
        return 'SMA';
    }
}
