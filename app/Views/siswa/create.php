<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-4">Tambah Siswa</h2>

        <?php
        $errors = session()->getFlashdata('errors') ?? [];
if (session()->getFlashdata('error')): ?>
            <div style="color:red; margin-bottom:12px;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('siswa/store') ?>" method="post" enctype="multipart/form-data">

            <!-- Nama -->
            <div style="margin-bottom:12px;">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= old('nama') ?>" required
                       style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
            </div>

            <!-- NIS -->
            <div style="margin-bottom:12px;">
                <label>NIS</label>
                <input type="text" name="nis" value="<?= old('nis') ?>"
                       style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
            </div>

            <!-- KELAS (INTI) -->
            <div style="margin-bottom:12px;">
                <label>Kelas</label>
                <select name="kelas_id" required
                        style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach ($kelasList as $k): ?>
                        <option value="<?= $k['id'] ?>"
                            <?= old('kelas_id') == $k['id'] ? 'selected' : '' ?>>
                            <?= $k['tingkat'] ?> <?= $k['nama_kelas'] ?> <?= $k['sub_kelas'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Jenis Kelamin -->
            <div style="margin-bottom:12px;">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required
                        style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    <option value="">-- Pilih --</option>
                    <option value="1" <?= old('jenis_kelamin') === '1' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="2" <?= old('jenis_kelamin') === '2' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>

            <!-- Tanggal Lahir -->
            <div style="margin-bottom:12px;">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="<?= old('tanggal_lahir') ?>"
                       style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
            </div>

            <!-- Status -->
            <div style="margin-bottom:12px;">
                <label>Status</label>
                <select name="status" required
                        style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    <?php foreach (['aktif','nonaktif','lulus','DO','pindah'] as $s): ?>
                        <option value="<?= $s ?>" <?= old('status') == $s ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Orang Tua -->
            <div style="margin-bottom:12px;">
                <label>Orang Tua</label>
                <select name="id_orang_tua" required
                        style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    <option value="">-- Pilih Orang Tua --</option>
                    <?php foreach ($orangtua as $o): ?>
                        <option value="<?= $o['id'] ?>"
                            <?= old('id_orang_tua') == $o['id'] ? 'selected' : '' ?>>
                            <?= $o['nama_ayah'] ?> / <?= $o['nama_ibu'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Foto -->
            <div style="margin-bottom:18px;">
                <label>Foto</label>
                <input type="file" name="foto">
            </div>

            <!-- Tombol -->
            <button type="submit"
                style="background:#0A7C30;color:white;padding:10px 18px;border-radius:6px;border:none;">
                Simpan
            </button>

            <a href="<?= base_url('siswa') ?>"
                style="margin-left:10px;background:#6c757d;color:white;padding:10px 18px;border-radius:6px;text-decoration:none;">
                Kembali
            </a>

        </form>

    </div>
</div>

<?= $this->endSection() ?>
