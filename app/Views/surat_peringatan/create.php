<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <div class="bg-white shadow-lg rounded-xl p-6 mt-4">

            <h2 class="text-xl font-semibold mb-4">Buat Surat Peringatan</h2>

            <form action="<?= base_url('surat-peringatan/store') ?>" method="post">

                <!-- Tipe Target -->
                <div style="margin-bottom:14px;">
                    <label>Tipe Target</label><br>
                    <select name="tipe" id="tipe" required onchange="toggleTarget()"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                        <option value="">-- Pilih --</option>
                        <option value="guru">Guru</option>
                        <option value="staff">Staff</option>
                        <option value="siswa">Siswa</option>
                    </select>
                </div>

                <!-- Target Dinamis -->
                <div id="pilihan_target"></div>

                <!-- Tanggal Terbit -->
                <div style="margin-bottom:14px;">
                    <label>Tanggal Terbit</label><br>
                    <input type="date" name="tanggal_terbit" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                </div>

                <!-- Tingkat SP -->
                <div style="margin-bottom:14px;">
                    <label>Tingkat SP</label><br>
                    <select name="tingkat" required
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                        <option value="SP1">SP-1</option>
                        <option value="SP2">SP-2</option>
                        <option value="SP3">SP-3</option>

                    </select>
                </div>

                <!-- Alasan (opsional sesuai migration) -->
                <div style="margin-bottom:22px;">
                    <label>Alasan</label><br>
                    <textarea name="alasan"
                        style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px; height:100px;"></textarea>
                </div>

                <!-- Tombol -->
                <button type="submit"
                    style="background:#0A7C30; color:white; padding:10px 18px; border-radius:6px; border:none; cursor:pointer;">
                    Simpan
                </button>

                <a href="<?= base_url('surat-peringatan') ?>"
                    style="margin-left:10px; background:#6c757d; color:white; padding:10px 18px; border-radius:6px; text-decoration:none;">
                    Kembali
                </a>

            </form>

            <script>
                const guru = <?= json_encode($guru) ?>;
                const staff = <?= json_encode($staff) ?>;
                const siswa = <?= json_encode($siswa) ?>;

                function toggleTarget() {
                    let tipe = document.getElementById('tipe').value;
                    let box = document.getElementById('pilihan_target');

                    box.innerHTML = "";
                    let list = [];

                    if (tipe === 'guru') list = guru;
                    if (tipe === 'staff') list = staff;
                    if (tipe === 'siswa') list = siswa;

                    if (list.length > 0) {
                        let html = `
                            <div style="margin-bottom:14px;">
                                <label>Pilih ${tipe.charAt(0).toUpperCase() + tipe.slice(1)}</label><br>
                                <select name="id_target" required
                                    style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">-- Pilih --</option>
                        `;

                        list.forEach((item) => {
                            html += `<option value="${item.id}">${item.nama}</option>`;
                        });

                        html += `</select></div>`;
                        box.innerHTML = html;
                    }
                }
            </script>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
