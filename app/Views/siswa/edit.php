<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$errors = session()->getFlashdata('errors') ?? [];
?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <h2 class="text-xl font-semibold mb-4">Edit Siswa</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div style="color:red; margin-bottom:12px;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('siswa/update/'.$siswa['id']) ?>" method="post" enctype="multipart/form-data">

            <!-- Nama -->
            <div style="margin-bottom:12px;">
                <label>Nama</label><br>
                <input type="text" name="nama"
                       value="<?= old('nama', $siswa['nama']) ?>" required
                       style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                <?php if (isset($errors['nama'])): ?>
                    <small style="color:red;"><?= $errors['nama'] ?></small>
                <?php endif; ?>
            </div>

            <!-- NIS -->
            <div style="margin-bottom:12px;">
                <label>NIS</label><br>
                <input type="text" name="nis"
                       value="<?= old('nis', $siswa['nis']) ?>" required
                       style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                <?php if (isset($errors['nis'])): ?>
                    <small style="color:red;"><?= $errors['nis'] ?></small>
                <?php endif; ?>
            </div>

            <!-- Kelas -->
            <div style="margin-bottom:12px;">
                <label>Kelas</label><br>
                <select name="kelas_id" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach ($kelasList as $k): ?>
                        <option value="<?= $k['id'] ?>"
                            <?= old('kelas_id', $siswa['kelas_id']) == $k['id'] ? 'selected' : '' ?>>
                            <?= $k['tingkat'] ?> <?= $k['nama_kelas'] ?>
                            <?= !empty($k['sub_kelas']) ? ' - '.$k['sub_kelas'] : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['kelas_id'])): ?>
                    <small style="color:red;"><?= $errors['kelas_id'] ?></small>
                <?php endif; ?>
            </div>

            <!-- Jenis Kelamin -->
            <div style="margin-bottom:12px;">
                <label>Jenis Kelamin</label><br>
                <select name="jenis_kelamin" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                    <option value="L" <?= old('jenis_kelamin', $siswa['jenis_kelamin']) == 'L' ? 'selected' : '' ?>>
                        Laki-laki
                    </option>
                    <option value="P" <?= old('jenis_kelamin', $siswa['jenis_kelamin']) == 'P' ? 'selected' : '' ?>>
                        Perempuan
                    </option>
                </select>
                <?php if (isset($errors['jenis_kelamin'])): ?>
                    <small style="color:red;"><?= $errors['jenis_kelamin'] ?></small>
                <?php endif; ?>
            </div>

            <!-- Tanggal Lahir -->
            <div style="margin-bottom:12px;">
                <label>Tanggal Lahir</label><br>
                <input type="date" name="tanggal_lahir"
                       value="<?= old('tanggal_lahir', $siswa['tanggal_lahir']) ?>"
                       style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
            </div>

            <!-- Status -->
            <div style="margin-bottom:12px;">
                <label>Status</label><br>
                <select name="status" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                    <?php $statusList = ['aktif','nonaktif','lulus','pindah','DO']; ?>
                    <?php foreach ($statusList as $st): ?>
                        <option value="<?= $st ?>" <?= old('status', $siswa['status']) == $st ? 'selected' : '' ?>>
                            <?= ucfirst($st) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Orang Tua -->
            <div style="margin-bottom:12px;">
                <label>Orang Tua</label><br>
                <select name="id_orang_tua" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                    <option value="">-- Pilih Orang Tua --</option>
                    <?php foreach ($orangtua as $o): ?>
                        <option value="<?= $o['id'] ?>"
                            <?= old('id_orang_tua', $siswa['id_orang_tua']) == $o['id'] ? 'selected' : '' ?>>
                            <?= $o['nama_ayah'] ?> / <?= $o['nama_ibu'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Foto -->
            <div style="margin-bottom:12px;">
                <label>Foto Saat Ini</label><br>
                <?php if (!empty($siswa['foto'])): ?>
                    <img src="<?= base_url('uploads/siswa/'.$siswa['foto']) ?>" width="120" style="border-radius:8px;">
                <?php else: ?>
                    <p style="color:gray;">Tidak ada foto</p>
                <?php endif; ?>
            </div>

            <div style="margin-bottom:18px;">
                <label>Ganti Foto</label><br>
                <input type="file" name="foto">
            </div>

            <!-- Tombol -->
            <button type="submit"
                style="background:#0A7C30; color:white; padding:10px 18px; border-radius:6px; border:none;">
                Update
            </button>

            <a href="<?= base_url('siswa') ?>"
               style="margin-left:10px; background:#6c757d; color:white;
               padding:10px 18px; border-radius:6px; text-decoration:none;">
                Kembali
            </a>

        </form>
    </div>
</div>

<?= $this->endSection() ?>
