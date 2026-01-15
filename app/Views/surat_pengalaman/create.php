<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <div class="bg-white shadow-lg rounded-xl p-6 mt-4">

            <h2 class="text-xl font-semibold mb-4">Buat Surat Pengalaman</h2>

            <form action="<?= base_url('surat-pengalaman/store') ?>" method="post">

                <div style="margin-bottom:12px;">
                    <label>Jenis Surat Untuk:</label><br>
                    <select name="jenis" id="jenis" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                        <option value="">-- Pilih --</option>
                        <option value="guru">Guru</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>

                <div style="margin-bottom:12px;">
                    <label>Pilih Guru / Staff:</label><br>
                    <select name="id_target" id="id_target" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                        <option value="">-- Pilih --</option>
                    </select>
                </div>

                <div style="margin-bottom:12px;">
                    <label>Jabatan Saat Bertugas:</label><br>
                    <input type="text" name="jabatan" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label>Tahun Mulai:</label><br>
                    <input type="number" name="tahun_mulai" min="1990" max="<?= date('Y') ?>" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <div style="margin-bottom:18px;">
                    <label>Tahun Selesai:</label><br>
                    <input type="number" name="tahun_selesai" min="1990" max="<?= date('Y') ?>" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <!-- Tombol Simpan dan Kembali -->
                <button type="submit"
                    style="background:#0A7C30; color:white; padding:10px 18px; border-radius:6px; border:none; cursor:pointer;">
                    Simpan
                </button>

                <a href="<?= base_url('surat-pengalaman') ?>"
                    style="margin-left:10px; background:#6c757d; color:white; padding:10px 18px; border-radius:6px; text-decoration:none;">
                    Kembali
                </a>

            </form>

            <script>
                const guru = <?= json_encode($guru) ?>;
                const staff = <?= json_encode($staff) ?>;

                const jenis = document.getElementById('jenis');
                const id_target = document.getElementById('id_target');

                jenis.addEventListener('change', () => {
                    id_target.innerHTML = '<option value="">-- Pilih --</option>';
                    let list = jenis.value === 'guru' ? guru : staff;
                    list.forEach((item) => {
                        id_target.innerHTML += `<option value="${item.id}">${item.nama}</option>`;
                    });
                });
            </script>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
