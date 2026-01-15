<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <div class="bg-white shadow-lg rounded-xl p-6 mt-4">

            <h2 class="text-xl font-semibold mb-4">Edit Guru</h2>

            <!-- ALERT ERROR (Pesan tunggal) -->
            <?php if (session()->getFlashdata('error')): ?>
                <div style="
                    background:#ffdddd;
                    color:#b30000;
                    padding:12px;
                    border-radius:6px;
                    margin-bottom:16px;
                    border-left:4px solid #cc0000;
                ">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- ALERT ERROR (Daftar error validasi) -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div style="
                    background:#ffdddd;
                    color:#b30000;
                    padding:12px;
                    border-radius:6px;
                    margin-bottom:16px;
                    border-left:4px solid #cc0000;
                ">
                    <ul style="margin-left:20px; list-style:disc;">
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('guru/update/'.$guru['id']) ?>" 
                  method="post" enctype="multipart/form-data">

                <div style="margin-bottom:12px;">
                    <label>Nama</label><br>
                    <input type="text" name="nama"
                        value="<?= old('nama', $guru['nama']) ?>"
                        required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Email</label><br>
                    <input type="email" name="email"
                        value="<?= old('email', $guru['email']) ?>"
                        required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>NIP</label><br>
                    <input type="text" name="nip"
                        value="<?= old('nip', $guru['nip']) ?>"
                        required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Nomor HP</label><br>
                    <input type="text" name="nomor_hp"
                        value="<?= old('nomor_hp', $guru['nomor_hp']) ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Status</label><br>
                    <select name="status" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                        <option value="aktif" 
                            <?= old('status', $guru['status']) === 'aktif' ? 'selected' : '' ?>>
                            Aktif
                        </option>
                        <option value="nonaktif"
                            <?= old('status', $guru['status']) === 'nonaktif' ? 'selected' : '' ?>>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div style="margin-bottom:12px;">
                    <label>Status Kepegawaian</label><br>
                    <select name="status_kepegawaian" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                        <option value="pegawai"
                            <?= old('status_kepegawaian', $guru['status_kepegawaian']) === 'pegawai' ? 'selected' : '' ?>>
                            Pegawai
                        </option>
                        <option value="honorer"
                            <?= old('status_kepegawaian', $guru['status_kepegawaian']) === 'honorer' ? 'selected' : '' ?>>
                            Honorer
                        </option>
                        <option value="magang"
                            <?= old('status_kepegawaian', $guru['status_kepegawaian']) === 'magang' ? 'selected' : '' ?>>
                            Magang
                        </option>
                    </select>
                </div>

                <div style="margin-bottom:12px;">
                    <label>Alamat</label><br>
                    <textarea name="alamat" rows="3"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;"><?= old('alamat', $guru['alamat']) ?></textarea>
                </div>

                <div style="margin-bottom:18px;">
                    <label>Foto saat ini:</label><br>
                    <?php if ($guru['foto']): ?>
                        <img src="<?= base_url('uploads/guru/'.$guru['foto']) ?>"
                             width="100"
                             style="border-radius:6px; margin-top:6px;">
                    <?php else: ?>
                        <p>Tidak ada foto</p>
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

                <a href="<?= base_url('guru') ?>"
                    style="margin-left:10px; background:#6c757d; color:white; padding:10px 18px; border-radius:6px; text-decoration:none;">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
