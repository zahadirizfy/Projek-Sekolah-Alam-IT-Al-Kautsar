<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\GuruModel;
use App\Models\StaffModel;
use Dompdf\Dompdf;

class AbsensiController extends BaseController
{
    protected $absensiModel;
    protected $guruModel;
    protected $staffModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->guruModel    = new GuruModel();
        $this->staffModel   = new StaffModel();
    }

    /* =====================================================
     * INDEX (LIST ABSENSI BULANAN)
     * ===================================================== */
    public function index()
    {
        $tipe  = $this->request->getGet('ref_type');
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        return view('absensi/index', [
            'title' => 'Data Absensi',
            'tipe'  => $tipe,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'data'  => $this->absensiModel->getListAbsensi($tipe, $bulan, $tahun),
        ]);
    }

    /* =====================================================
     * CREATE FORM
     * ===================================================== */
    public function create()
    {
        $refType = $this->request->getGet('ref_type');
        $list = [];

        if ($refType === 'guru') {
            $list = $this->guruModel->where('status', 'aktif')->orderBy('nama', 'ASC')->findAll();
        } elseif ($refType === 'staff') {
            $list = $this->staffModel->where('status', 'aktif')->orderBy('nama', 'ASC')->findAll();
        }

        return view('absensi/create', [
            'title'    => 'Tambah Absensi',
            'ref_type' => $refType,
            'list'     => $list,
        ]);
    }

    /* =====================================================
     * STORE (CREATE / UPDATE BULANAN)
     * ===================================================== */
    public function store()
    {
        $refType = $this->request->getPost('ref_type');
        $refId   = $this->request->getPost('ref_id');
        $bulan   = $this->request->getPost('bulan');
        $tahun   = $this->request->getPost('tahun');
        $hari    = $this->request->getPost('hari') ?? [];

        if (!$refType || !$refId || !$bulan || !$tahun) {
            return redirect()->back()->with('error', 'Data belum lengkap');
        }

        $this->absensiModel->saveBulanan($refType, $refId, $bulan, $tahun, $hari, session()->get('admin_id'));

        return redirect()->to('absensi')->with('success', 'Absensi berhasil disimpan');
    }

    /* =====================================================
     * DETAIL (READ)
     * ===================================================== */
    public function detail($id)
    {
        $absensi = $this->absensiModel->find($id);
        if (!$absensi) {
            return redirect()->to('absensi')->with('error', 'Data tidak ditemukan');
        }

        $nama = '';
        if ($absensi['ref_type'] === 'guru') {
            $guru = $this->guruModel->find($absensi['ref_id']);
            $nama = $guru ? $this->filterGuruData($guru)['nama'] : '';
        } elseif ($absensi['ref_type'] === 'staff') {
            $staff = $this->staffModel->find($absensi['ref_id']);
            $nama = $staff ? $this->filterStaffData($staff)['nama'] : '';
        }

        $hariData = $this->absensiModel->getHarian(
            $absensi['ref_type'],
            $absensi['ref_id'],
            $absensi['bulan'],
            $absensi['tahun']
        );

        $hari = [];
        if (is_array($hariData)) {
            foreach ($hariData as $day => $status) {
                $hari[(int)$day] = is_string($status) ? $status : 'Alfa';
            }
        }

        return view('absensi/detail', [
            'title'   => 'Detail Absensi',
            'absensi' => $absensi,
            'nama'    => $nama,
            'hari'    => $hari,
        ]);
    }

    /* =====================================================
     * EDIT FORM
     * ===================================================== */
    public function edit($id)
    {
        $absensi = $this->absensiModel->find($id);
        if (!$absensi) {
            return redirect()->to('absensi')->with('error', 'Data tidak ditemukan');
        }

        $nama = '';
        if ($absensi['ref_type'] === 'guru') {
            $guru = $this->guruModel->find($absensi['ref_id']);
            $nama = $guru ? $this->filterGuruData($guru)['nama'] : '';
        } elseif ($absensi['ref_type'] === 'staff') {
            $staff = $this->staffModel->find($absensi['ref_id']);
            $nama = $staff ? $this->filterStaffData($staff)['nama'] : '';
        }

        $hariData = $this->absensiModel->getHarian(
            $absensi['ref_type'],
            $absensi['ref_id'],
            $absensi['bulan'],
            $absensi['tahun']
        );

        $detail = [];
        if (is_array($hariData)) {
            foreach ($hariData as $day => $status) {
                $detail[(int)$day] = is_string($status) ? $status : 'Alfa';
            }
        }

        return view('absensi/edit', [
            'title'   => 'Edit Absensi',
            'absensi' => $absensi,
            'nama'    => $nama,
            'detail'  => $detail,
        ]);
    }

    /* =====================================================
     * UPDATE (PAKAI saveBulanan)
     * ===================================================== */
    public function update($id)
    {
        $absen = $this->absensiModel->find($id);
        if (!$absen) {
            return redirect()->to('absensi')->with('error', 'Data tidak ditemukan');
        }

        $hari = $this->request->getPost('hari') ?? [];

        $this->absensiModel->saveBulanan(
            $absen['ref_type'],
            $absen['ref_id'],
            $absen['bulan'],
            $absen['tahun'],
            $hari,
            session()->get('admin_id')
        );

        return redirect()->to('absensi')->with('success', 'Absensi berhasil diperbarui');
    }

    /* =====================================================
     * DELETE BULANAN (1 ORANG)
     * ===================================================== */
    public function deleteBulanan()
    {
        $refType = $this->request->getPost('ref_type');
        $refId   = $this->request->getPost('ref_id');
        $bulan   = $this->request->getPost('bulan');
        $tahun   = $this->request->getPost('tahun');

        $this->absensiModel->deleteBulanan($refType, $refId, $bulan, $tahun);

        return redirect()->to('absensi')->with('success', 'Absensi berhasil dihapus');
    }

    /* =====================================================
     * EXPORT PDF REKAP KEHADIRAN (FINAL FIX)
     * ===================================================== */
    public function export($id, $type, $bulan = null, $tahun = null)
    {
        $bulan = $bulan ?? date('m');
        $tahun = $tahun ?? date('Y');

        // Ambil data orang
        if ($type === 'guru') {
            $person = $this->guruModel->find($id);
            $person = $person ? $this->filterGuruData($person) : null;
        } else {
            $person = $this->staffModel->find($id);
            $person = $person ? $this->filterStaffData($person) : null;
        }

        if (!$person) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // Ambil data harian
        $hariData = $this->absensiModel->getHarian($type, $id, $bulan, $tahun);

        // Mapping status agar konsisten
        $mapping = [
            'Hadir' => 'Hadir',
            'Sakit' => 'Sakit',
            'Izin'  => 'Izin',
            'Alfa'  => 'Alfa',
            'hadir' => 'Hadir',
            'sakit' => 'Sakit',
            'izin'  => 'Izin',
            'alfa'  => 'Alfa',
            'H'     => 'Hadir',
            'S'     => 'Sakit',
            'I'     => 'Izin',
            'A'     => 'Alfa',
        ];

        // Rekap kehadiran
        $rekap = [
            'Hadir' => 0,
            'Sakit' => 0,
            'Izin'  => 0,
            'Alfa'  => 0
        ];

        if (is_array($hariData)) {
            foreach ($hariData as $status) {
                $statusKey = isset($mapping[$status]) ? $mapping[$status] : 'Alfa';
                $rekap[$statusKey]++;
            }
        }

        $data = [
            'person' => $person,
            'bulan'  => $bulan,
            'tahun'  => $tahun,
            'rekap'  => $rekap,
            'type'   => ucfirst($type)
        ];

        $html = view('absensi/pdf', $data);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Laporan_Absensi_' . $person['nama'] . '_'. $bulan . '_' . $tahun . '.pdf';
        $dompdf->stream($filename, ['Attachment' => true]);
    }

    /* =====================================================
     * HELPER FILTER GURU
     * ===================================================== */
    private function filterGuruData($guru)
    {
        return [
            'id'                 => $guru['id'] ?? null,
            'nama'               => $guru['nama'] ?? '',
            'email'              => $guru['email'] ?? '',
            'alamat'             => $guru['alamat'] ?? '',
            'nip'                => $guru['nip'] ?? '',
            'nomor_hp'           => $guru['nomor_hp'] ?? '',
            'status'             => $guru['status'] ?? '',
            'status_kepegawaian' => $guru['status_kepegawaian'] ?? ''
        ];
    }

    /* =====================================================
     * HELPER FILTER STAFF
     * ===================================================== */
    private function filterStaffData($staff)
    {
        return [
            'id'                 => $staff['id'] ?? null,
            'nama'               => $staff['nama'] ?? '',
            'alamat'             => $staff['alamat'] ?? '',
            'email'              => $staff['email'] ?? '',
            'jabatan'            => $staff['jabatan'] ?? '',
            'nomor_hp'           => $staff['nomor_hp'] ?? '',
            'status'             => $staff['status'] ?? '',
            'status_kepegawaian' => $staff['status_kepegawaian'] ?? ''
        ];
    }
}
