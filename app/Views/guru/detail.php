<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .card-page {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .teacher-detail {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .teacher-detail-img {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid #ddd;
    }

    .teacher-detail-table td {
        padding: 8px;
        vertical-align: top;
    }

    .btn-edit {
        background: #FFC107;
        color: #000;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-back {
        background: #6c757d;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        margin-left: 10px;
    }

    .table-attendance {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .table-attendance th, .table-attendance td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }

    .table-attendance th {
        background-color: #f2f2f2;
        font-weight: bold;
    }
</style>

<div class="w-full px-4 mx-auto">
    <div class="card-page">

        <h2 class="text-2xl font-bold mb-4">Detail Guru & Absensi</h2>

        <div class="teacher-detail">

            <!-- Foto Guru -->
            <div>
                <img src="<?= !empty($guru['foto']) ? base_url('uploads/guru/' . $guru['foto']) : base_url('default.png') ?>"
                     alt="<?= esc($guru['nama'] ?? '-') ?>"
                     class="teacher-detail-img">
            </div>

            <!-- Informasi Guru -->
            <div style="flex:1;">
                <table class="teacher-detail-table">
                    <tr><td style="font-weight:bold;">Nama</td><td><?= esc($guru['nama'] ?? '-') ?></td></tr>
                    <tr><td style="font-weight:bold;">Email</td><td><?= esc($guru['email'] ?? '-') ?></td></tr>
                    <tr><td style="font-weight:bold;">NIP</td><td><?= esc($guru['nip'] ?? '-') ?></td></tr>
                    <tr><td style="font-weight:bold;">Nomor HP</td><td><?= esc($guru['nomor_hp'] ?? '-') ?></td></tr>
                    <tr><td style="font-weight:bold;">Status</td><td><?= esc(ucfirst($guru['status'] ?? '-')) ?></td></tr>
                    <tr><td style="font-weight:bold;">Status Kepegawaian</td><td><?= esc(ucfirst($guru['status_kepegawaian'] ?? '-')) ?></td></tr>
                    <tr><td style="font-weight:bold;">Alamat</td><td><?= esc($guru['alamat'] ?? '-') ?></td></tr>
                </table>

                <div style="margin-top:20px;">
                    <a href="<?= base_url('guru/edit/' . ($guru['id'] ?? 0)) ?>" class="btn-edit">Edit</a>
                    <a href="<?= base_url('guru') ?>" class="btn-back">Kembali</a>
                </div>

                <!-- Tabel Absensi -->
                <?php if (!empty($hari) && is_array($hari)): ?>
                    <table class="table-attendance">
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // pastikan $hari keyed by hari
                        $absensiHarian = [];
                    foreach ($hari as $day => $status) {
                        $absensiHarian[(int)$day] = $status; // langsung string status
                    }

                    $jumlahHari = isset($absensi['bulan'], $absensi['tahun'])
                        ? cal_days_in_month(CAL_GREGORIAN, $absensi['bulan'], $absensi['tahun'])
                        : 31;

                    for ($i = 1; $i <= $jumlahHari; $i++):
                        $status = $absensiHarian[$i] ?? '-';
                        ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= esc(ucfirst($status)) ?></td>
                            </tr>
                        <?php endfor; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="margin-top:20px;">Belum ada data absensi untuk bulan ini.</p>
                <?php endif; ?>

            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>
