<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.card-page {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.attendance-detail {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.attendance-detail-table td {
    padding: 8px;
    vertical-align: top;
}

.btn-back {
    background: #6c757d;
    color: white;
    padding: 10px 18px;
    border-radius: 6px;
    text-decoration: none;
    margin-top: 20px;
    display: inline-block;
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

        <h2 class="text-2xl font-bold mb-4">Detail Absensi <?= ucfirst($absensi['ref_type'] ?? '') ?></h2>

        <div class="attendance-detail">

            <!-- Informasi Guru/Staff -->
            <div style="flex:1;">
                <table class="attendance-detail-table">
                    <tr>
                        <td style="font-weight:bold;">Nama</td>
                        <td><?= esc($nama ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Tipe</td>
                        <td><?= ucfirst($absensi['ref_type'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Bulan</td>
                        <td>
                            <?php
                                $bulan = $absensi['bulan'] ?? null;
echo $bulan ? date('F', mktime(0, 0, 0, $bulan, 1)) : '-';
?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">Tahun</td>
                        <td><?= $absensi['tahun'] ?? '-' ?></td>
                    </tr>
                </table>

                <!-- Tabel Detail Kehadiran 1-31 -->
                <table class="table-attendance">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $jumlahHari = isset($absensi['bulan'], $absensi['tahun'])
? cal_days_in_month(CAL_GREGORIAN, $absensi['bulan'], $absensi['tahun'])
: 31;

// $hari sudah berupa associative array: day => status
for ($i = 1; $i <= $jumlahHari; $i++):
    $status = $hari[$i] ?? '-';
    ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= esc(ucfirst($status)) ?></td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>

                <a href="<?= base_url('absensi') ?>" class="btn-back">Kembali</a>
            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>
