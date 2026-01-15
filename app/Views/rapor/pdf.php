<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapor Siswa - <?= esc($siswa['nama'] ?? '-') ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; }
        h2, h3 { margin: 0; padding: 0; }
        .text-center { text-align: center; }
        .border { border: 1px solid #333; }
        .border-top { border-top: 1px solid #333; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 10px; }
        th, td { border: 1px solid #333; padding: 5px; vertical-align: top; }
        th { background-color: #eee; }
        .mb-10 { margin-bottom: 10px; }
        .mt-20 { margin-top: 20px; }
        .w-50 { width: 50%; }
        .pt-2 { padding-top: 2px; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="text-center mb-10">
        <h2>LAPORAN HASIL BELAJAR SISWA</h2>
        <p>Semester: <?= ucfirst($semester ?? '-') ?> | Tahun Pelajaran: <?= esc($tahunAjaran['nama'] ?? '-') ?></p>
    </div>

    <!-- IDENTITAS SISWA -->
    <table class="mb-10">
        <tr>
            <td><strong>Nama</strong></td>
            <td><?= esc($siswa['nama'] ?? '-') ?></td>
            <td><strong>Kelas</strong></td>
            <td><?= esc(($kelas['tingkat'] ?? '') . ' ' . ($kelas['nama_kelas'] ?? '') . ' ' . ($kelas['sub_kelas'] ?? '-')) ?></td>
        </tr>
        <tr>
            <td><strong>NIS</strong></td>
            <td><?= esc($siswa['nis'] ?? '-') ?></td>
            <td><strong>Wali Kelas</strong></td>
            <td><?= esc($kelas['nama_wali'] ?? '-') ?></td>
        </tr>
    </table>

    <!-- NILAI AKADEMIK -->
    <h3>Nilai Akademik</h3>
    <table class="mb-10">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Nilai</th>
                <th>Predikat</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
    if (!empty($nilai)): ?>
                <?php foreach ($nilai as $n): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= esc($n['mapel'] ?? '-') ?></td>
                        <td class="text-center"><?= isset($n['nilai_akhir']) ? number_format($n['nilai_akhir'], 1) : '-' ?></td>
                        <td class="text-center"><?= esc($n['predikat'] ?? '-') ?></td>
                        <td><?= esc($n['deskripsi'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data nilai.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- INFORMASI PENILAIAN (SD/SMP/SMA) -->
    <?php if (($jenjang ?? '-') !== 'TK'): ?>
        <h3>Informasi Penilaian</h3>
        <table class="mb-10">
            <tr>
                <th>Rata-Rata</th>
                <th>Peringkat</th>
                <th>KKM</th>
                <th>Sikap</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpha</th>
                <th>Ekskul</th>
            </tr>
            <tr>
                <td class="text-center"><?= esc($rapor['rata_rata'] ?? '-') ?></td>
                <td class="text-center"><?= esc($rapor['peringkat'] ?? '-') ?></td>
                <td class="text-center"><?= esc($rapor['kkm'] ?? '-') ?></td>
                <td class="text-center"><?= esc($rapor['sikap'] ?? '-') ?></td>
                <td class="text-center"><?= esc($rapor['izin'] ?? '-') ?></td>
                <td class="text-center"><?= esc($rapor['sakit'] ?? '-') ?></td>
                <td class="text-center"><?= esc($rapor['alpha'] ?? '-') ?></td>
                <td><?= esc(is_string($rapor['ekskul']) ? $rapor['ekskul'] : implode(', ', json_decode($rapor['ekskul'], true) ?? [])) ?></td>
            </tr>
        </table>
    <?php endif; ?>

    <!-- CATATAN WALI KELAS -->
    <h3>Catatan Wali Kelas</h3>
    <table class="mb-20">
        <tr>
            <td style="width: 25%;"><strong>Wali Kelas</strong></td>
            <td><?= nl2br(esc($rapor['catatan_wali'] ?? '-')) ?></td>
        </tr>
    </table>

    <!-- TANDA TANGAN -->
    <table style="width:100%; margin-top:30px;">
        <tr>
            <td class="text-center" style="width:50%;">
                Orang Tua / Wali<br><br><br>
                <span class="border-top pt-2">( ___________________ )</span>
            </td>
            <td class="text-center" style="width:50%;">
                Wali Kelas<br><br><br>
                <span class="border-top pt-2">( <?= esc($kelas['nama_wali'] ?? '___________________') ?> )</span>
            </td>
        </tr>
    </table>

</body>
</html>
