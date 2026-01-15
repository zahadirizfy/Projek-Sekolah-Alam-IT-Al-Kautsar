<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.card-page {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}
.student-detail {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
.student-detail-img {
    width: 180px;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #ddd;
}
.student-detail-table td {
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
</style>

<div class="w-full px-4 mx-auto">
    <div class="card-page">

        <h2 class="text-2xl font-bold mb-4">Detail Siswa</h2>

        <div class="student-detail">

            <!-- Foto -->
            <div>
                <img
                    src="<?= !empty($siswa['foto'])
                        ? base_url('uploads/siswa/'.$siswa['foto'])
                        : base_url('uploads/default.png') ?>"
                    alt="<?= esc($siswa['nama'] ?? 'Siswa') ?>"
                    class="student-detail-img">
            </div>

            <!-- Informasi -->
            <div style="flex:1;">
                <table class="student-detail-table">
                    <tr>
                        <td><b>Nama</b></td>
                        <td><?= esc($siswa['nama'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td><b>NIS</b></td>
                        <td><?= esc($siswa['nis'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td><b>Jenis Kelamin</b></td>
                        <td>
                            <?= isset($siswa['jenis_kelamin'])
                                ? ($siswa['jenis_kelamin'] == 1 ? 'Laki-laki' : 'Perempuan')
                                : '-' ?>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Tanggal Lahir</b></td>
                        <td><?= !empty($siswa['tanggal_lahir']) ? esc($siswa['tanggal_lahir']) : '-' ?></td>
                    </tr>
                    <tr>
                        <td><b>Kelas</b></td>
                        <td>
                            <?= esc($siswa['tingkat'] ?? '-') ?>
                            <?= esc($siswa['nama_kelas'] ?? '-') ?>
                            <?= !empty($siswa['sub_kelas']) ? ' - '.esc($siswa['sub_kelas']) : '' ?>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Status</b></td>
                        <td><?= esc(ucfirst($siswa['status'] ?? '-')) ?></td>
                    </tr>
                    <tr>
                        <td><b>Orang Tua</b></td>
                        <td>
                            Ayah: <?= esc($siswa['nama_ayah'] ?? '-') ?><br>
                            Ibu: <?= esc($siswa['nama_ibu'] ?? '-') ?>
                        </td>
                    </tr>
                </table>

                <div style="margin-top:20px;">
                    <a href="<?= base_url('siswa/edit/'.$siswa['id']) ?>" class="btn-edit">
                        Edit
                    </a>
                    <a href="<?= base_url('siswa') ?>" class="btn-back">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
