<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .card-page {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .staff-detail {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .staff-detail-img {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid #ddd;
    }

    .staff-detail-table td {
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

        <h2 class="text-2xl font-bold mb-4">Detail Staff</h2>

        <div class="staff-detail">

            <!-- Foto -->
            <div>
                <img src="<?= $staff['foto'] ? base_url('uploads/staff/'.$staff['foto']) : base_url('default.png') ?>"
                     alt="<?= $staff['nama'] ?>"
                     class="staff-detail-img">
            </div>

            <!-- Informasi Staff -->
            <div style="flex:1;">
                <table class="staff-detail-table">

                    <tr>
                        <td style="font-weight:bold;">Nama</td>
                        <td><?= esc($staff['nama']) ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Email</td>
                        <td><?= esc($staff['email']) ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Nomor HP</td>
                        <td><?= esc($staff['nomor_hp']) ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Jabatan</td>
                        <td><?= esc(ucfirst($staff['jabatan'])) ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Status</td>
                        <td><?= esc(ucfirst($staff['status'])) ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Status Kepegawaian</td>
                        <td><?= esc(ucfirst($staff['status_kepegawaian'])) ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Alamat</td>
                        <td><?= esc($staff['alamat']) ?></td>
                    </tr>

                </table>

                <div style="margin-top:20px;">
                    <a href="<?= base_url('staff/edit/'.$staff['id']) ?>" class="btn-edit">Edit</a>
                    <a href="<?= base_url('staff') ?>" class="btn-back">Kembali</a>
                </div>

            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>
