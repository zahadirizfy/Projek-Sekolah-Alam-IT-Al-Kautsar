<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto max-w-6xl flex justify-center">
    <div class="w-full max-w-[95%] lg:max-w-[90%]">
        <div class="bg-white shadow-2xl rounded-2xl p-8 border border-gray-200">

            <!-- HEADER -->
            <div class="text-center mb-6 border-b pb-4">
                <h2 class="text-3xl font-extrabold tracking-wide text-gray-800">
                    LAPORAN HASIL BELAJAR SISWA
                </h2>
                <div class="mt-2 text-gray-600 text-sm">
                    Semester <span class="font-semibold"><?= ucfirst($semester ?? '-') ?></span> |
                    Tahun Pelajaran <span class="font-semibold"><?= esc($tahun_ajaran['nama'] ?? '-') ?></span>
                </div>
            </div>

            <!-- IDENTITAS SISWA -->
            <div class="overflow-x-auto mb-8">
                <table class="w-full text-sm text-gray-700 border border-gray-300 rounded-lg">
                    <tr class="bg-gray-100">
                        <td class="p-3 font-semibold">Nama</td>
                        <td class="p-3">: <?= esc($siswa['nama'] ?? '-') ?></td>
                        <td class="p-3 font-semibold">Kelas</td>
                        <td class="p-3">: <?= esc(($kelas['tingkat'] ?? '') . ' ' . ($kelas['nama_kelas'] ?? '') . ' ' . ($kelas['sub_kelas'] ?? '-')) ?></td>
                    </tr>
                    <tr>
                        <td class="p-3 font-semibold">NIS</td>
                        <td class="p-3">: <?= esc($siswa['nis'] ?? '-') ?></td>
                        <td class="p-3 font-semibold">Wali Kelas</td>
                        <td class="p-3">: <?= esc($kelas['nama_wali'] ?? '-') ?></td>
                    </tr>
                </table>
            </div>

            <!-- NILAI AKADEMIK -->
            <div class="overflow-x-auto rounded-xl border border-gray-300 mb-10">
                <h3 class="text-lg font-bold text-gray-800 p-3 bg-gray-50 border-b">Nilai Akademik</h3>
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-gray-100 text-gray-800 text-xs font-bold uppercase">
                        <tr>
                            <th class="border p-3 text-center">No</th>
                            <th class="border p-3 text-left">Mata Pelajaran</th>
                            <th class="border p-3 text-center">Nilai</th>
                            <th class="border p-3 text-center">Predikat</th>
                            <th class="border p-3 text-left">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($nilai)): ?>
                            <?php $no = 1;
                            foreach ($nilai as $n): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-3 text-center"><?= $no++ ?></td>
                                    <td class="border p-3"><?= esc($n['mapel'] ?? '-') ?></td>
                                    <td class="border p-3 text-center">
                                        <?= isset($n['nilai_akhir']) ? number_format($n['nilai_akhir'], 1) : '-' ?>
                                    </td>
                                    <td class="border p-3 text-center"><?= esc($n['predikat'] ?? '-') ?></td>
                                    <td class="border p-3"><?= esc($n['deskripsi'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500 border">Belum ada data nilai.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- INFORMASI PENILAIAN (SD/SMP/SMA) -->
            <?php if (($jenjang ?? '-') !== 'TK'): ?>
                <div class="overflow-x-auto rounded-xl border border-gray-300 mb-10">
                    <h3 class="text-lg font-bold text-gray-800 p-3 bg-gray-50 border-b">Informasi Penilaian</h3>
                    <table class="w-full text-sm border-collapse text-gray-700">
                        <thead class="bg-gray-100 text-xs font-bold uppercase text-gray-800">
                            <tr>
                                <th class="border p-3 text-center">Rata-Rata</th>
                                <th class="border p-3 text-center">Peringkat</th>
                                <th class="border p-3 text-center">KKM</th>
                                <th class="border p-3 text-center">Sikap</th>
                                <th class="border p-3 text-center">Izin</th>
                                <th class="border p-3 text-center">Sakit</th>
                                <th class="border p-3 text-center">Alpha</th>
                                <th class="border p-3 text-left">Ekskul</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border p-3 text-center"><?= esc($rapor['rata_rata'] ?? '-') ?></td>
                                <td class="border p-3 text-center"><?= esc($rapor['peringkat'] ?? '-') ?></td>
                                <td class="border p-3 text-center"><?= esc($rapor['kkm'] ?? '-') ?></td>
                                <td class="border p-3 text-center"><?= esc($rapor['sikap'] ?? '-') ?></td>
                                <td class="border p-3 text-center"><?= esc($rapor['izin'] ?? '-') ?></td>
                                <td class="border p-3 text-center"><?= esc($rapor['sakit'] ?? '-') ?></td>
                                <td class="border p-3 text-center"><?= esc($rapor['alpha'] ?? '-') ?></td>
                                <td class="border p-3 text-left"><?= esc(is_string($rapor['ekskul']) ? $rapor['ekskul'] : implode(', ', json_decode($rapor['ekskul'], true) ?? [])) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <!-- CATATAN WALI KELAS -->
            <div class="overflow-x-auto rounded-xl border border-gray-300 mb-14">
                <h3 class="text-lg font-bold text-gray-800 p-3 bg-gray-50 border-b">Catatan</h3>
                <table class="w-full text-sm border-collapse text-gray-700">
                    <tr>
                        <td class="border p-3 w-1/4 font-semibold">Wali Kelas</td>
                        <td class="border p-3"><?= nl2br(esc($rapor['catatan_wali'] ?? '-')) ?></td>
                    </tr>
                </table>
            </div>

            <!-- TANDA TANGAN -->
            <div class="flex justify-between items-start mt-10 mb-20 px-10 text-gray-800 text-sm">
                <div>
                    <p class="font-semibold mb-14">Orang Tua / Wali</p>
                    <div class="border-t w-48 pt-2 text-center">( ___________________ )</div>
                </div>
                <div class="text-right">
                    <p class="font-semibold mb-14">Wali Kelas</p>
                    <div class="border-t w-48 pt-2 text-center">( <?= esc($kelas['nama_wali'] ?? '-') ?> )</div>
                </div>
            </div>

           <!-- TOMBOL AKSI -->
<div class="flex justify-end gap-4 mt-6 mb-10 w-full">

    <a href="<?= base_url('rapor/cetak/'.$rapor['id']) ?>"
       style="margin-left:10px;"
       class="bg-gray-600 text-white px-5 py-2 rounded-lg font-medium">
       Cetak PDF
    </a>

        <a href="<?= base_url('rapor/siswa?kelas_id='.$kelas['id'].'&semester='.$semester) ?>"
       style="margin-left:10px;"
       class="bg-gray-600 text-white px-5 py-2 rounded-lg font-medium">
       Kembali
    </a>
</div>


        </div>
    </div>
</div>

<?= $this->endSection() ?>
