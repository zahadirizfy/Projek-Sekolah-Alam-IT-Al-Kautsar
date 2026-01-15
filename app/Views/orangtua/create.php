<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <div class="bg-white shadow-lg rounded-xl p-6 mt-4">

            <h2 class="text-xl font-semibold mb-4">Tambah Orang Tua</h2>

            <!-- Error dari Validator CI4 -->
            <?php if (session()->has('errors')): ?>
                <div style="background:#ffe6e6; padding:10px; border-radius:6px; margin-bottom:18px; color:#b30000;">
                    <ul style="margin-left:18px;">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Error Custom (Minimal 1 nama harus diisi) -->
            <?php if (session()->getFlashdata('error')): ?>
                <div style="background:#ffe6e6; padding:10px; border-radius:6px; margin-bottom:18px; color:#b30000;">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('orangtua/store') ?>" method="post">
                <?= csrf_field() ?>

                <div style="margin-bottom:12px;">
                    <label>Nama Ayah</label><br>
                    <input type="text" name="nama_ayah" 
                        value="<?= old('nama_ayah') ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Pekerjaan Ayah</label><br>
                    <input type="text" name="pekerjaan_ayah" 
                        value="<?= old('pekerjaan_ayah') ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Nama Ibu</label><br>
                    <input type="text" name="nama_ibu" 
                        value="<?= old('nama_ibu') ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Pekerjaan Ibu</label><br>
                    <input type="text" name="pekerjaan_ibu" 
                        value="<?= old('pekerjaan_ibu') ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Nama Wali (opsional)</label><br>
                    <input type="text" name="nama_wali" 
                        value="<?= old('nama_wali') ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Pekerjaan Wali (opsional)</label><br>
                    <input type="text" name="pekerjaan_wali" 
                        value="<?= old('pekerjaan_wali') ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Nomor HP</label><br>
                    <input type="text" name="nomor_hp" 
                        value="<?= old('nomor_hp') ?>"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:18px;">
                    <label>Alamat</label><br>
                    <textarea name="alamat" rows="3"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;"><?= old('alamat') ?></textarea>
                </div>

                <button type="submit"
                    style="background:#0A7C30; color:white; padding:10px 18px; border-radius:6px; border:none; cursor:pointer;">
                    Simpan
                </button>

                <a href="<?= base_url('orangtua') ?>"
                    style="margin-left:10px; background:#6c757d; color:white; padding:10px 18px; border-radius:6px; text-decoration:none;">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
