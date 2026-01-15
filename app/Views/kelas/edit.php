<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h2 class="text-2xl font-bold mb-4">Edit Kelas</h2>

        <!-- FLASH ERROR -->
        <?php if (session()->getFlashdata('error')): ?>
            <div style="background:#f8d7da; color:#721c24; padding:10px 15px;
                        border-radius:6px; margin-bottom:15px;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('kelas/update/'.$kelas['id']) ?>" method="post">
            <?= csrf_field() ?>

            <!-- TINGKAT -->
            <div style="margin-bottom:12px;">
                <label>Tingkat</label>
                <select name="tingkat" required
                        style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
                    <?php foreach (['TK','SD','SMP','SMA'] as $t): ?>
                        <option value="<?= $t ?>"
                            <?= old('tingkat', $kelas['tingkat']) == $t ? 'selected' : '' ?>>
                            <?= $t ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- NAMA KELAS -->
            <div style="margin-bottom:12px;">
                <label>Nama Kelas</label>
                <input type="text" name="nama_kelas"
                       value="<?= old('nama_kelas', $kelas['nama_kelas']) ?>" required
                       style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
            </div>

            <!-- SUB KELAS -->
            <div style="margin-bottom:12px;">
                <label>Sub Kelas</label>
                <input type="text" name="sub_kelas"
                       value="<?= old('sub_kelas', $kelas['sub_kelas']) ?>"
                       style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
            </div>

            <!-- WALI KELAS -->
            <div style="margin-bottom:12px;">
                <label>Wali Kelas</label>
                <select name="walas_id"
                        style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
                    <option value="">-- Belum Ditentukan --</option>
                    <?php foreach ($guru as $g): ?>
                        <option value="<?= $g['id'] ?>"
                            <?= old('walas_id', $kelas['walas_id']) == $g['id'] ? 'selected' : '' ?>>
                            <?= esc($g['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- STATUS -->
            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status"
                        style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
                    <option value="aktif"
                        <?= old('status', $kelas['status']) == 'aktif' ? 'selected' : '' ?>>
                        Aktif
                    </option>
                    <option value="nonaktif"
                        <?= old('status', $kelas['status']) == 'nonaktif' ? 'selected' : '' ?>>
                        Nonaktif
                    </option>
                </select>
            </div>

            <!-- BUTTON -->
            <div style="display:flex; gap:8px;">
                <button type="submit"
                        style="background:#1A73E8; color:white; padding:8px 16px;
                               border-radius:5px; border:none;">
                    Update
                </button>

                <a href="<?= base_url('kelas') ?>"
                   style="background:#6c757d; color:white; padding:8px 16px;
                          border-radius:5px; text-decoration:none;">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>
