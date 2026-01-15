<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <h2 class="text-2xl font-bold mb-4">Edit Absensi</h2>

        <!-- Flash Error -->
        <?php if (session()->getFlashdata('error')): ?>
            <div style="background:#f8d7da; color:#721c24; padding:10px 15px; border-radius:6px; margin-bottom:15px;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('absensi/update/'.$absensi['id']) ?>" method="post">
            <?= csrf_field() ?>

            <!-- INFO (READ ONLY) -->
            <div style="background:#f8f9fa; padding:12px; border-radius:6px; margin-bottom:15px;">
                <strong>Nama :</strong> <?= esc($nama) ?><br>
                <strong>Tipe :</strong> <?= ucfirst($absensi['ref_type']) ?>
            </div>

            <!-- BULAN & TAHUN -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:15px;">
                <div>
                    <label>Bulan</label>
                    <?php $oldBulan = old('bulan', $absensi['bulan']); ?>
                    <select name="bulan" required style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
                        <?php for ($b = 1; $b <= 12; $b++): ?>
                            <option value="<?= $b ?>" <?= ($oldBulan == $b) ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $b, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <label>Tahun</label>
                    <?php $oldTahun = old('tahun', $absensi['tahun']); ?>
                    <select name="tahun" required style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
                        <?php $startYear = 2024;
$endYear = date('Y') + 1; ?>
                        <?php for ($t = $startYear; $t <= $endYear; $t++): ?>
                            <option value="<?= $t ?>" <?= ($oldTahun == $t) ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <!-- TABEL ABSENSI HARIAN -->
            <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse; text-align:center; margin-bottom:15px;">
                <thead style="background:#e9e9e9; font-weight:bold;">
                    <tr>
                        <th>Hari</th>
                        <th>H <input type="checkbox" id="checkAllH" title="Ceklis Semua H"></th>
                        <th>A <input type="checkbox" id="checkAllA" title="Ceklis Semua A"></th>
                        <th>I <input type="checkbox" id="checkAllI" title="Ceklis Semua I"></th>
                        <th>S <input type="checkbox" id="checkAllS" title="Ceklis Semua S"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $oldHari = old('hari', $detail ?? []);
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $oldBulan, $oldTahun);
for ($i = 1; $i <= $daysInMonth; $i++):
    $status = $oldHari[$i] ?? '';
    ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><input type="radio" name="hari[<?= $i ?>]" value="hadir" class="radio-h" <?= ($status == 'hadir') ? 'checked' : '' ?>></td>
                            <td><input type="radio" name="hari[<?= $i ?>]" value="alpha" class="radio-a" <?= ($status == 'alpha') ? 'checked' : '' ?>></td>
                            <td><input type="radio" name="hari[<?= $i ?>]" value="izin" class="radio-i" <?= ($status == 'izin') ? 'checked' : '' ?>></td>
                            <td><input type="radio" name="hari[<?= $i ?>]" value="sakit" class="radio-s" <?= ($status == 'sakit') ? 'checked' : '' ?>></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <!-- BUTTON -->
            <div style="display:flex; gap:8px;">
                <button type="submit"
                        style="background:#0A7C30; color:white; padding:8px 16px; border-radius:5px; border:none;">
                    Update
                </button>

                <a href="<?= base_url('absensi') ?>" style="background:#6c757d; color:white; padding:8px 16px; border-radius:5px; text-decoration:none;">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const mappings = {
        checkAllH: 'radio-h',
        checkAllA: 'radio-a',
        checkAllI: 'radio-i',
        checkAllS: 'radio-s'
    };

    Object.keys(mappings).forEach(checkId => {
        document.getElementById(checkId).addEventListener('change', function() {
            const checked = this.checked;
            document.querySelectorAll('.' + mappings[checkId]).forEach(radio => {
                radio.checked = checked;
            });
        });
    });
</script>

<?= $this->endSection() ?>
