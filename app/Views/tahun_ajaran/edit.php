<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h2 class="text-2xl font-bold mb-6">Edit Tahun Ajaran</h2>

        <!-- FLASH MESSAGE -->
        <?php if (session()->getFlashdata('error')): ?>
            <div style="background:#f8d7da; color:#721c24; padding:12px 16px;
                        border-radius:6px; margin:15px 0; display:flex; align-items:center; gap:8px;">
                <i class="fa fa-exclamation-circle"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('tahun-ajaran/update/'.$tahun['id']) ?>" method="post">
            <div style="margin-bottom:15px;">
                <label for="nama" style="font-weight:500;">Nama Tahun Ajaran</label>
                <input type="text" name="nama" id="nama" placeholder="Contoh: 2024/2025"
                       value="<?= old('nama', $tahun['nama']) ?>"
                       style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
            </div>

            <div style="margin-bottom:15px;">
                <label for="status" style="font-weight:500;">Status</label>
                <select name="status" id="status" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                    <option value="aktif" <?= old('status', $tahun['status']) == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= old('status', $tahun['status']) == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" style="background:#0A7C30; color:white; padding:10px 18px; border-radius:6px; font-weight:500;">
                    Simpan Perubahan
                </button>
                <a href="<?= base_url('tahun-ajaran') ?>"
                   style="background:#6c757d; color:white; padding:10px 18px; border-radius:6px; font-weight:500; text-decoration:none;">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>

<?= $this->endSection() ?>
