<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $request          = service('request');
$kelasSelected    = $request->getGet('kelas_id');
$semesterSelected = $request->getGet('semester');
?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h2 class="text-2xl font-bold mb-6">Pilih Data Rapor</h2>

        <!-- FLASH MESSAGE -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center gap-2">
                <i class="fa fa-check-circle"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- FORM FILTER -->
        <form action="<?= base_url('rapor/siswa') ?>" method="get" id="formRapor">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

                <!-- TAHUN AJARAN -->
                <div>
                    <label class="block mb-1 font-medium">Tahun Ajaran</label>
                    <input type="text"
                           value="<?= esc($tahun_aktif['nama'] ?? '-') ?>"
                           disabled
                           class="w-full p-2 border rounded bg-gray-100">
                </div>

                <!-- KELAS -->
                <div>
                    <label class="block mb-1 font-medium">Kelas</label>
                    <select name="kelas_id" required class="w-full p-2 border rounded">
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>"
                                <?= ($kelasSelected == $k['id']) ? 'selected' : '' ?>>
                                <?= $k['tingkat'] ?> <?= $k['nama_kelas'] ?> <?= $k['sub_kelas'] ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <!-- SEMESTER -->
                <div class="mb-2">
                    <label class="block mb-1 font-medium">Semester</label>
                    <select name="semester" required class="w-full p-2 border rounded">
                        <option value="">-- Pilih Semester --</option>
                        <option value="ganjil" <?= ($semesterSelected === 'ganjil') ? 'selected' : '' ?>>
                            Ganjil
                        </option>
                        <option value="genap" <?= ($semesterSelected === 'genap') ? 'selected' : '' ?>>
                            Genap
                        </option>
                    </select>
                </div>

                <!-- TOMBOL -->
                <div class="mt-3">
                    <button type="submit"
    style="background:#2563eb;color:white;padding:10px;border-radius:8px;width:100%;font-weight:600">
    <i class="fa fa-users"></i> Lihat Daftar Siswa
</button>

                </div>

            </div>
        </form>

    </div>
</div>

<?= $this->endSection() ?>
