<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $role = session()->get('role'); ?>

<style>
.card-page { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);}
.card-grid { display:grid; grid-template-columns: repeat(3, 1fr); gap:20px; margin-top:20px;}
@media(max-width:1024px){.card-grid{grid-template-columns:repeat(3,1fr);}}
@media(max-width:768px){.card-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:540px){.card-grid{grid-template-columns:repeat(1,1fr);}}

.teacher-card{background:#fff;border-radius:15px;box-shadow:0 4px 10px rgba(0,0,0,0.08);padding:16px;transition:.2s;}
.teacher-card:hover{transform:translateY(-3px);box-shadow:0 8px 16px rgba(0,0,0,0.12);}
.teacher-flex{display:flex;gap:15px;align-items:center;}
.teacher-img{width:95px;height:95px;object-fit:cover;border-radius:10px;border:2px solid #ddd;}
.btn-main{background:#0A7C30;color:white!important;padding:7px 14px;border-radius:6px;font-weight:500;text-decoration:none;}
.detail-btn{margin-top:10px;display:inline-block;text-decoration:none;font-size:14px;color:#0A7C30;font-weight:600;}
.action-btn{padding:6px 12px;border-radius:6px;font-size:13px;color:white;text-decoration:none;}
.export-buttons a{display:inline-block;margin-right:10px;}
.flash-success{background:#D4EDDA; color:#155724; padding:12px; border-radius:6px; margin-bottom:15px;}
.flash-error{background:#F8D7DA; color:#721C24; padding:12px; border-radius:6px; margin-bottom:15px;}
</style>

<div class="w-full px-4 mx-auto">
    <div class="card-page">
        <h2 class="text-2xl font-bold mb-4">Data Guru</h2>

        <!-- TOMBOL TAMBAH & EXPORT (ADMIN SAJA) -->
        <?php if ($role === 'admin'): ?>
        <div style="margin-bottom: 15px; display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
            <a href="<?= base_url('guru/create') ?>" class="btn-main">+ Tambah Guru</a>

            <?php
                $queryString = http_build_query([
                    'search' => $search ?? '',
                    'status' => $status ?? '',
                    'status_kepegawaian' => $status_kepegawaian ?? ''
                ]);
            ?>
            <div class="export-buttons">
                <a href="<?= base_url('guru/export-excel?'.$queryString) ?>" class="btn-main" style="background:#1A73E8">📄 Export Excel</a>
                <a href="<?= base_url('guru/export-pdf?'.$queryString) ?>" class="btn-main" style="background:#B80000">📄 Export PDF</a>
            </div>
        </div>
        <?php endif; ?>

        <!-- FILTER / SEARCH (SEMUA ROLE BOLEH) -->
        <form method="get" action="<?= base_url('guru') ?>">
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:15px;">
                <input type="text" name="search" value="<?= $search ?? '' ?>" placeholder="Cari nama / NIP / email" style="padding:8px; border:1px solid #ccc; border-radius:6px; flex:1;">

                <select name="status" style="padding:8px; border:1px solid #ccc; border-radius:6px;">
                    <option value="">Semua Status</option>
                    <option value="aktif" <?= ($status ?? '') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($status ?? '') == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>

                <select name="status_kepegawaian" style="padding:8px; border:1px solid #ccc; border-radius:6px;">
                    <option value="">Semua Status Kepegawaian</option>
                    <option value="pegawai" <?= ($status_kepegawaian ?? '') == 'pegawai' ? 'selected' : '' ?>>Pegawai</option>
                    <option value="honorer" <?= ($status_kepegawaian ?? '') == 'honorer' ? 'selected' : '' ?>>Honorer</option>
                    <option value="magang" <?= ($status_kepegawaian ?? '') == 'magang' ? 'selected' : '' ?>>Magang</option>
                </select>

                <button type="submit" style="background:#0A7C30; color:white; padding:8px 14px; border-radius:6px; border:none;">Filter / Cari</button>
            </div>
        </form>

        <!-- FLASH MESSAGE -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="flash-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="flash-error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <!-- LIST GURU -->
        <?php if (!empty($guru)): ?>
            <div class="card-grid">
                <?php foreach ($guru as $g): ?>
                    <div class="teacher-card">
                        <div class="teacher-flex">
                            <img class="teacher-img" src="<?= $g['foto'] ? base_url('uploads/guru/'.$g['foto']) : base_url('default.png') ?>">
                            <div style="flex:1;">
                                <h3 style="font-size:18px; font-weight:bold; margin-bottom:6px;"><?= esc($g['nama']) ?></h3>
                                <a href="<?= base_url('guru/detail/'.$g['id']) ?>" class="detail-btn">Lihat Detail →</a>

                                <!-- EDIT & HAPUS (ADMIN SAJA) -->
                                <?php if ($role === 'admin'): ?>
                                <div style="margin-top:12px; display:flex; gap:8px;">
                                    <a href="<?= base_url('guru/edit/'.$g['id']) ?>" class="action-btn" style="background:#FFC107;">Edit</a>
                                    <a href="<?= base_url('guru/delete/'.$g['id']) ?>" onclick="return confirm('Yakin ingin menghapus guru ini?')" class="action-btn" style="background:#DC3545;">Hapus</a>
                                </div>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-top:20px;">
                <?= $pager->links('default', 'default_full') ?>
            </div>
        <?php else: ?>
            <p style="text-align:center; padding:20px;">Belum ada data guru.</p>
        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>
