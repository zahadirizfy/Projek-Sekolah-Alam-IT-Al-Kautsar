<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $role = session()->get('role');
$isAdmin = ($role === 'admin');
?>

<style>
.card-page {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.card-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px; 
    margin-top: 20px;
}
@media(max-width:1024px){ .card-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:640px){  .card-grid{grid-template-columns:1fr;} }

.parent-card {
    background:#fff;
    border-radius:15px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
    padding:18px;
    transition:.2s;
}
.parent-card:hover {
    transform:translateY(-3px);
    box-shadow:0 8px 16px rgba(0,0,0,0.12);
}

.parent-name {
    font-size:18px;
    font-weight:bold;
}

.detail-btn {
    margin-top:8px;
    display:inline-block;
    text-decoration:none;
    font-size:14px;
    color:#0A7C30;
    font-weight:600;
}

.action-btn {
    padding:6px 12px;
    border-radius:6px;
    font-size:13px;
    color:white;
    text-decoration:none;
}

.btn-main {
    background:#0A7C30;
    color:white!important;
    padding:7px 14px;
    border-radius:6px;
    font-weight:500;
    text-decoration:none;
}

.export-btn {
    padding:7px 12px;
    border-radius:6px;
    font-weight:500;
    color:white;
    text-decoration:none;
}
</style>

<div class="w-full px-4 mx-auto">
    <div class="card-page">

        <h2 class="text-2xl font-bold mb-4">Data Orang Tua</h2>

        <!-- PANEL ATAS -->
        <div style="margin-bottom: 15px; display:flex; flex-wrap:wrap; gap:10px; align-items:center;">

            <?php if ($isAdmin): ?>
                <!-- Tambah -->
                <a href="<?= base_url('orangtua/create') ?>" class="btn-main">
                    + Tambah Data Orang Tua
                </a>

                <!-- Export -->
                <div style="display:flex; gap:10px;">
                    <a href="<?= base_url('orangtua/export-excel') ?>" class="export-btn" style="background:#1A73E8;">
                        📄 Export Excel
                    </a>
                    <a href="<?= base_url('orangtua/export-pdf') ?>" class="export-btn" style="background:#B80000;">
                        📄 Export PDF
                    </a>
                </div>
            <?php endif; ?>

            <!-- Search (SEMUA ROLE BOLEH) -->
            <form method="GET" action="<?= base_url('orangtua') ?>" style="margin-left:auto;">
                <input type="text" name="search" value="<?= $search ?? '' ?>" 
                    placeholder="Cari nama"
                    style="padding:8px 12px; border:1px solid #ccc; border-radius:6px; width:220px;">
                <button class="btn-main" style="padding:7px 12px;">Cari</button>
            </form>

        </div>

        <!-- FLASH -->
        <?php if (session()->getFlashdata('success')): ?>
            <div style="background:#d4edda; color:#155724; padding:10px 15px;
                        border-radius:6px; margin-bottom:15px; border:1px solid #c3e6cb;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- LIST -->
        <?php if (!empty($orangtua)): ?>
        <div class="card-grid">

            <?php foreach ($orangtua as $o): ?>

                <?php
                    if ($o['nama_ayah'] && $o['nama_ibu']) {
                        $displayName = $o['nama_ayah'] . " & " . $o['nama_ibu'];
                    } elseif ($o['nama_ayah']) {
                        $displayName = $o['nama_ayah'];
                    } elseif ($o['nama_ibu']) {
                        $displayName = $o['nama_ibu'];
                    } elseif ($o['nama_wali']) {
                        $displayName = $o['nama_wali'];
                    } else {
                        $displayName = "-";
                    }
                ?>

                <div class="parent-card">

                    <div class="parent-name"><?= esc($displayName) ?></div>

                    <div style="margin-top:6px; font-size:14px; color:#333;">
                        📞 <?= esc($o['nomor_hp']) ?>
                    </div>

                    <a href="<?= base_url('orangtua/detail/'.$o['id']) ?>" class="detail-btn">
                        Lihat Detail →
                    </a>

                    <?php if ($isAdmin): ?>
                        <div style="margin-top:12px; display:flex; gap:8px;">
                            <a href="<?= base_url('orangtua/edit/'.$o['id']) ?>" 
                               class="action-btn" style="background:#FFC107;">
                               Edit
                            </a>

                            <a href="<?= base_url('orangtua/delete/'.$o['id']) ?>"
                               onclick="return confirm('Yakin ingin menghapus data ini?')"
                               class="action-btn" style="background:#DC3545;">
                               Hapus
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>

        </div>

        <?php else: ?>
            <p style="text-align:center; padding:20px;">Belum ada data orang tua.</p>
        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>
