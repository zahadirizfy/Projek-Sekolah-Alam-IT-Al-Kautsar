<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto max-w-5xl">
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h2 class="text-2xl font-bold mb-6">Edit Rapor Siswa</h2>

        <!-- INFO SISWA -->
        <div class="bg-gray-100 p-4 rounded-lg mb-6 text-sm space-y-1">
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

        <!-- FORM EDIT -->
        <form action="<?= base_url('rapor/update/'.$rapor['id']) ?>" method="post">
            <?= csrf_field() ?>

            <!-- HIDDEN -->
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
                        <th class="border p-2 text-left">Mata Pelajaran</th>
                        <th class="border p-2 w-20 text-center">Tugas</th>
                        <th class="border p-2 w-20 text-center">UTS</th>
                        <th class="border p-2 w-20 text-center">UAS</th>
                        <th class="border p-2 w-24 text-center">Nilai Akhir</th>
                        <th class="border p-2 text-left">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>

                    <?php $no = 1;
foreach ($nilai as $n): ?>
                        <?php $mp = esc($n['mapel']); ?>
                        <tr class="nilai-row">
                            <!-- Hidden fields -->
                            <input type="hidden" name="mapel[]" value="<?= $mp ?>">
                            <input type="hidden" name="nilai_id[<?= $mp ?>]" value="<?= esc($n['id']) ?>">

                            <td class="border p-2 text-center"><?= $no++ ?></td>
                            <td class="border p-2 text-left font-medium"><?= $mp ?></td>

                            <td class="border p-2">
                                <input type="number" name="tugas[<?= $mp ?>]" min="0" max="100"
                                       value="<?= esc($n['tugas']) ?>" required
                                       class="w-full p-2 border rounded nilai-input tugas" data-mapel="<?= $mp ?>">
                            </td>

                            <td class="border p-2">
                                <input type="number" name="uts[<?= $mp ?>]" min="0" max="100"
                                       value="<?= esc($n['uts']) ?>" required
                                       class="w-full p-2 border rounded nilai-input uts" data-mapel="<?= $mp ?>">
                            </td>

                            <td class="border p-2">
                                <input type="number" name="uas[<?= $mp ?>]" min="0" max="100"
                                       value="<?= esc($n['uas']) ?>" required
                                       class="w-full p-2 border rounded nilai-input uas" data-mapel="<?= $mp ?>">
                            </td>

                            <td class="border p-2 bg-gray-50">
                                <input type="text" name="nilai_akhir[<?= $mp ?>]" readonly
                                       value="<?= esc($n['nilai_akhir']) ?>"
                                       class="w-full p-2 border rounded bg-white nilai-akhir" data-mapel="<?= $mp ?>">
                            </td>

                            <td class="border p-2">
                                <textarea name="deskripsi[<?= $mp ?>]" rows="2"
                                          class="w-full p-2 border rounded"><?= esc($n['deskripsi']) ?></textarea>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

            <!-- INPUT TAMBAHAN RAPOR -->
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div>
                    <label class="font-semibold block mb-1">Ranking di Kelas</label>
                    <input type="number" name="peringkat" value="<?= esc($rapor['peringkat']) ?>"
                           class="w-full p-2 border rounded">
                </div>
                <div>
                    <label class="font-semibold block mb-1">KKM (Nilai Minimum)</label>
                    <input type="number" step="0.01" name="kkm" value="<?= esc($rapor['kkm']) ?>"
                           class="w-full p-2 border rounded">
                </div>
                <div>
                    <label class="font-semibold block mb-1">Nilai Sikap</label>
                    <select name="sikap" class="w-full p-2 border rounded">
                        <option value="">Pilih</option>
                        <option value="A" <?= $rapor['sikap'] == 'A' ? 'selected' : '' ?>>A (Sangat Baik)</option>
                        <option value="B" <?= $rapor['sikap'] == 'B' ? 'selected' : '' ?>>B (Baik)</option>
                        <option value="C" <?= $rapor['sikap'] == 'C' ? 'selected' : '' ?>>C (Cukup)</option>
                    </select>
                </div>
                <div>
                    <label class="font-semibold block mb-1">Kehadiran</label>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="number" name="izin" value="<?= esc($rapor['izin']) ?>" class="w-full p-2 border rounded">
                        <input type="number" name="sakit" value="<?= esc($rapor['sakit']) ?>" class="w-full p-2 border rounded">
                        <input type="number" name="alpha" value="<?= esc($rapor['alpha']) ?>" class="w-full p-2 border rounded">
                    </div>
                </div>
                <div class="col-span-2">
                    <label class="font-semibold block mb-1">Ekstrakurikuler</label>
                    <textarea name="ekskul" rows="3" class="w-full p-2 border rounded"><?= esc($rapor['ekskul']) ?></textarea>
                </div>
            </div>

            <!-- CATATAN WALI KELAS -->
            <div class="mb-6 text-sm">
                <label class="font-semibold block mb-1">Catatan Wali Kelas</label>
                <textarea name="catatan_wali" rows="4" class="w-full p-2 border rounded"><?= esc($rapor['catatan_wali']) ?></textarea>
            </div>

            <!-- BUTTON -->
            <div class="flex gap-3 mt-4">
                <button type="submit"
                        style="background:#0A7C30; color:white; padding:8px 16px; border-radius:5px; border:none;">
                    Simpan
                </button>
                <a href="<?= base_url('rapor/siswa?kelas_id=' . $kelas['id'] . '&semester=' . $semester) ?>"
                   class="bg-gray-600 text-white px-5 py-2 rounded-lg font-medium">
                   Kembali
                </a>
            </div>

        </form>

        <!-- SCRIPT AUTO HITUNG -->
        <script>
        document.querySelectorAll('.nilai-row').forEach(row => {
            row.querySelectorAll('.nilai-input').forEach(input => {
                input.addEventListener('input', () => {
                    const r = input.closest('.nilai-row');
                    const mapel = input.dataset.mapel;
                    let tugas = parseFloat(r.querySelector('.tugas').value) || 0;
                    let uts   = parseFloat(r.querySelector('.uts').value) || 0;
                    let uas   = parseFloat(r.querySelector('.uas').value) || 0;
                    let hasil = (tugas * 0.3) + (uts * 0.3) + (uas * 0.4);
                    r.querySelector(`.nilai-akhir[data-mapel="${mapel}"]`).value = hasil.toFixed(2);
                });
            });
        });
        </script>

    </div>
</div>

<?= $this->endSection() ?>
