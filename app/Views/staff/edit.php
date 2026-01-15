<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <div class="bg-white shadow-lg rounded-xl p-6 mt-4">

            <h2 class="text-xl font-semibold mb-4">Edit Staff</h2>

            <!-- TAMPILKAN PESAN ERROR -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div style="background:#ffd4d4; padding:10px; border-radius:6px; margin-bottom:15px; color:#a30000;">
                    <ul style="margin:0; padding-left:18px;">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('staff/update/'.$staff['id']) ?>" method="post" enctype="multipart/form-data">

                <div style="margin-bottom:12px;">
                    <label>Nama</label><br>
                    <input type="text" name="nama"
                        value="<?= old('nama', $staff['nama']) ?>" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Email</label><br>
                    <input type="email" name="email"
                        value="<?= old('email', $staff['email']) ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Jabatan</label><br>
                    <input type="text" name="jabatan"
                        value="<?= old('jabatan', $staff['jabatan']) ?>" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Nomor HP</label><br>
                    <input type="text" name="nomor_hp"
                        value="<?= old('nomor_hp', $staff['nomor_hp']) ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Status</label><br>
                    <select name="status" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                        <option value="aktif" <?= old('status', $staff['status']) == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= old('status', $staff['status']) == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>

                <div style="margin-bottom:12px;">
                    <label>Status Kepegawaian</label><br>
                    <select name="status_kepegawaian" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                        <option value="pegawai"  <?= old('status_kepegawaian', $staff['status_kepegawaian']) == 'pegawai' ? 'selected' : '' ?>>Pegawai</option>
                        <option value="honorer"  <?= old('status_kepegawaian', $staff['status_kepegawaian']) == 'honorer' ? 'selected' : '' ?>>Honorer</option>
                        <option value="magang"   <?= old('status_kepegawaian', $staff['status_kepegawaian']) == 'magang' ? 'selected' : '' ?>>Magang</option>
                    </select>
                </div>

                <div style="margin-bottom:12px;">
                    <label>Alamat</label><br>
                    <textarea name="alamat" rows="3"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;"><?= old('alamat', $staff['alamat']) ?></textarea>
                </div>

                <div style="margin-bottom:18px;">
                    <label>Foto saat ini:</label><br>
                    <?php if ($staff['foto']): ?>
                        <img src="<?= base_url('uploads/staff/'.$staff['foto']) ?>" width="100"
                             style="border-radius:6px; margin-top:6px;"><br>
                    <?php else: ?>
                        Tidak ada<br>
                    <?php endif; ?>
                </div>

                <div style="margin-bottom:18px;">
                    <label>Foto baru</label><br>
                    <input type="file" name="foto" style="margin-top:6px;">
                </div>

                <button type="submit"
                    style="background:#0A7C30; color:white; padding:10px 18px; border-radius:6px; border:none; cursor:pointer;">
                    Update
                </button>

                <a href="<?= base_url('staff') ?>"
                    style="margin-left:10px; background:#6c757d; color:white; padding:10px 18px; border-radius:6px; text-decoration:none;">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
