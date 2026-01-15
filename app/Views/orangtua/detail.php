<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .card-page {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .parent-detail {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .parent-detail-table td {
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

        <h2 class="text-2xl font-bold mb-4">Detail Orang Tua / Wali</h2>

        <div class="parent-detail">

            <!-- Informasi Orang Tua -->
            <div style="flex:1;">
                <table class="parent-detail-table">
                    <tr>
                        <td style="font-weight:bold;">Nama Ayah</td>
                        <td><?= esc($orangtua['nama_ayah'] ?: '-') ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Nama Ibu</td>
                        <td><?= esc($orangtua['nama_ibu'] ?: '-') ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Nama Wali</td>
                        <td><?= esc($orangtua['nama_wali'] ?: '-') ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Nomor HP</td>
                        <td><?= esc($orangtua['nomor_hp'] ?: '-') ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Alamat</td>
                        <td><?= esc($orangtua['alamat'] ?: '-') ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Pekerjaan Ayah</td>
                        <td><?= esc($orangtua['pekerjaan_ayah'] ?: '-') ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Pekerjaan Ibu</td>
                        <td><?= esc($orangtua['pekerjaan_ibu'] ?: '-') ?></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Pekerjaan Wali</td>
                        <td><?= esc($orangtua['pekerjaan_wali'] ?: '-') ?></td>
                    </tr>
                </table>

                <div style="margin-top:20px;">
                    <a href="<?= base_url('orangtua/edit/'.$orangtua['id']) ?>" class="btn-edit">Edit</a>
                    <a href="<?= base_url('orangtua') ?>" class="btn-back">Kembali</a>
                </div>

            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>
