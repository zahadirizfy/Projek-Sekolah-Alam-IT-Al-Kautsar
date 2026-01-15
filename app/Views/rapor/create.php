<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h2 class="text-2xl font-bold mb-6">Input Rapor Siswa</h2>

        <!-- INFO SISWA -->
        <div class="bg-gray-100 p-4 rounded-lg mb-6 text-sm">
            <div><strong>Nama Siswa:</strong> <?= esc($siswa['nama']) ?></div>
            <div><strong>NIS:</strong> <?= esc($siswa['nis']) ?></div>
            <div><strong>Kelas:</strong>
                <?= esc($kelas['tingkat']) ?> <?= esc($kelas['nama_kelas']) ?> <?= esc($kelas['sub_kelas']) ?>
            </div>
            <div><strong>Semester:</strong> <?= ucfirst($semester) ?></div>
            <div><strong>Tahun Ajaran:</strong> <?= esc($tahun_ajaran['nama']) ?></div>
        </div>

        <!-- FLASH MESSAGE -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-600 text-white p-3 rounded mb-4 text-sm">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-600 text-white p-3 rounded mb-4 text-sm">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- FORM INPUT -->
        <form action="<?= base_url('rapor/store') ?>" method="post">
            <?= csrf_field() ?>

            <input type="hidden" name="siswa_id" value="<?= $siswa['id'] ?>">
            <input type="hidden" name="kelas_id" value="<?= $kelas['id'] ?>">
            <input type="hidden" name="semester" value="<?= $semester ?>">
            <input type="hidden" name="tahun_ajaran_id" value="<?= $tahun_ajaran['id'] ?>">
            <input type="hidden" name="jenjang" value="<?= esc($jenjang) ?>">

            <!-- TABEL NILAI MAPEL -->
            <table class="w-full border-collapse border mb-6 text-sm">
                <thead class="bg-gray-200 font-semibold">
                    <tr>
                        <th class="border p-2 w-10 text-center">No</th>
                        <th class="border p-2">Mata Pelajaran</th>
                        <th class="border p-2 w-20 text-center">Tugas</th>
                        <th class="border p-2 w-20 text-center">UTS</th>
                        <th class="border p-2 w-20 text-center">UAS</th>
                        <th class="border p-2 w-24 text-center">Nilai Akhir</th>
                        <th class="border p-2">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (!empty($mapel)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($mapel as $m): ?>
                            <tr class="nilai-row">
                                <td class="border p-2 text-center"><?= $no++ ?></td>
                                <td class="border p-2"><?= esc($m) ?></td>

                                <td class="border p-2" style="display:none;">
                                    <input type="hidden" name="mapel[]" value="<?= esc($m) ?>">
                                </td>

                                <td class="border p-2">
                                    <input type="number" name="tugas[<?= esc($m) ?>]" min="0" max="100"
                                           required class="w-full p-2 border rounded nilai-input tugas">
                                </td>

                                <td class="border p-2">
                                    <input type="number" name="uts[<?= esc($m) ?>]" min="0" max="100"
                                           required class="w-full p-2 border rounded nilai-input uts">
                                </td>

                                <td class="border p-2">
                                    <input type="number" name="uas[<?= esc($m) ?>]" min="0" max="100"
                                           required class="w-full p-2 border rounded nilai-input uas">
                                </td>

                                <td class="border p-2 bg-gray-50">
                                    <input type="text" name="nilai_akhir[<?= esc($m) ?>]" readonly placeholder="Auto"
                                           class="w-full p-2 border rounded bg-white nilai-akhir">
                                </td>

                                <td class="border p-2">
                                    <textarea name="deskripsi[<?= esc($m) ?>]" rows="2"
                                              class="w-full p-2 border rounded"
                                              placeholder="Capaian siswa..."></textarea>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="border p-4 text-center">Mata pelajaran belum tersedia.</td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>

            <!-- INPUT TAMBAHAN -->
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div>
                    <label class="font-semibold block mb-1">Ranking di Kelas</label>
                    <input type="number" name="peringkat" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="font-semibold block mb-1">KKM (Nilai Minimum)</label>
                    <input type="number" step="0.01" name="kkm" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="font-semibold block mb-1">Nilai Sikap</label>
                    <select name="sikap" class="w-full p-2 border rounded">
                        <option value="">Pilih</option>
                        <option value="A">A (Sangat Baik)</option>
                        <option value="B">B (Baik)</option>
                        <option value="C">C (Cukup)</option>
                    </select>
                </div>

                <div>
                    <label class="font-semibold block mb-1">Kehadiran</label>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="number" name="izin"  placeholder="Izin"  class="w-full p-2 border rounded">
                        <input type="number" name="sakit" placeholder="Sakit" class="w-full p-2 border rounded">
                        <input type="number" name="alpha" placeholder="Alpha" class="w-full p-2 border rounded">
                    </div>
                </div>

                <div class="col-span-2">
                    <label class="font-semibold block mb-1">Ekstrakurikuler</label>
                    <textarea name="ekskul" rows="3"
                              class="w-full p-2 border rounded"
                              placeholder="Contoh: Pramuka - A, Futsal - B"></textarea>
                </div>
            </div>

            <!-- CATATAN -->
            <div class="mb-6 text-sm">
                <label class="font-semibold block mb-1">Catatan Wali Kelas</label>
                <textarea name="catatan_wali" rows="4"
                          class="w-full p-2 border rounded"
                          placeholder="Perkembangan akademik dan non akademik..."></textarea>
            </div>

            

            <!-- BUTTON -->
            <div class="flex items-center mt-6">
                <button type="submit"
                    style="background:#0A7C30; color:white; padding:10px 20px; border-radius:6px; border:none; margin-right:14px;">
                    Simpan
                </button>

                <a href="<?= base_url('rapor/siswa?kelas_id=' . $kelas['id'] . '&semester=' . $semester) ?>"
                    style="padding:10px 20px; border-radius:6px;"
                    class="bg-gray-600 text-white font-medium">
                    Kembali
                </a>
            </div>

        </form>

        <!-- SCRIPT AUTO HITUNG -->
        <script>
        document.querySelectorAll('.nilai-row').forEach(row => {
            row.querySelectorAll('.nilai-input').forEach(input => {
                input.addEventListener('input', () => {
                    let tugas = parseFloat(row.querySelector('.tugas').value) || 0;
                    let uts   = parseFloat(row.querySelector('.uts').value) || 0;
                    let uas   = parseFloat(row.querySelector('.uas').value) || 0;
                    let akhir = (tugas * 0.3) + (uts * 0.3) + (uas * 0.4);
                    row.querySelector('.nilai-akhir').value = akhir.toFixed(2);
                });
            });
        });
        </script>

    </div>
</div>

<?= $this->endSection() ?>  
