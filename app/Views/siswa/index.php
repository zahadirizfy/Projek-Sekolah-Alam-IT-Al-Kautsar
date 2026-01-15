<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $role = session()->get('role'); ?>

<style>
.card-page { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);}
.card-grid { display:grid; grid-template-columns: repeat(3, 1fr); gap:20px; margin-top:20px;}
@media(max-width:1024px){.card-grid{grid-template-columns:repeat(3,1fr);} }
@media(max-width:768px){.card-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:540px){.card-grid{grid-template-columns:repeat(1,1fr);} }

.student-card{background:#fff;border-radius:15px;box-shadow:0 4px 10px rgba(0,0,0,0.08);padding:16px;transition:.2s;}
.student-card:hover{transform:translateY(-3px);box-shadow:0 8px 16px rgba(0,0,0,0.12);}
.student-flex{display:flex;gap:15px;align-items:center;}
.student-img{width:95px;height:95px;object-fit:cover;border-radius:10px;border:2px solid #ddd;}

.btn-main{background:#0A7C30;color:white!important;padding:7px 14px;border-radius:6px;font-weight:500;text-decoration:none;}
.detail-btn{margin-top:8px;display:inline-block;font-size:14px;color:#0A7C30;font-weight:600;text-decoration:none;}
.action-btn{padding:6px 12px;border-radius:6px;font-size:13px;color:white;text-decoration:none;}

.flash-success{background:#D4EDDA;color:#155724;padding:12px;border-radius:6px;margin-bottom:15px;}
.flash-error{background:#F8D7DA;color:#721C24;padding:12px;border-radius:6px;margin-bottom:15px;}

.filters-row{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:15px;}
.filters-row > *{flex:1 1 160px;min-width:160px;}
.filters-row button{flex:0 0 auto;}
</style>

<div class="w-full px-4 mx-auto">
<div class="card-page">

<h2 class="text-2xl font-bold mb-4">Data Siswa</h2>

<!-- ACTION BUTTON -->
<div style="margin-bottom:15px;display:flex;gap:10px;flex-wrap:wrap;">

    <!-- TAMBAH: ADMIN & GURU -->
    <?php if (in_array($role, ['admin','guru'])): ?>
        <a href="<?= base_url('siswa/create') ?>" class="btn-main">+ Tambah Siswa</a>
    <?php endif; ?>

    <!-- EXPORT: ADMIN SAJA -->
    <?php if ($role === 'admin'): ?>
        <a href="<?= base_url('siswa/export-excel') ?>" class="btn-main" style="background:#1A73E8">Export Excel</a>
        <a href="<?= base_url('siswa/export-pdf') ?>" class="btn-main" style="background:#B80000">Export PDF</a>
    <?php endif; ?>

</div>

<!-- FILTER -->
<form method="get" action="<?= base_url('siswa') ?>">
<div class="filters-row">

<input type="text" name="search"
       value="<?= esc($search ?? '') ?>"
       placeholder="Cari nama / NIS..."
       style="padding:8px;border:1px solid #ccc;border-radius:6px;">

<select name="kelas_id" style="padding:8px;border:1px solid #ccc;border-radius:6px;">
    <option value="">Semua Kelas</option>
    <?php foreach ($kelasList as $k): ?>
        <option value="<?= $k['id'] ?>"
            <?= ($kelas_id ?? '') == $k['id'] ? 'selected' : '' ?>>
            <?= esc($k['tingkat']) ?> <?= esc($k['nama_kelas']) ?> <?= esc($k['sub_kelas']) ?>
        </option>
    <?php endforeach ?>
</select>

<select name="jenis_kelamin" style="padding:8px;border:1px solid #ccc;border-radius:6px;">
    <option value="">Semua JK</option>
    <option value="1" <?= ($jenis_kelamin ?? '') == '1' ? 'selected' : '' ?>>Laki-laki</option>
    <option value="2" <?= ($jenis_kelamin ?? '') == '2' ? 'selected' : '' ?>>Perempuan</option>
</select>

<select name="status" style="padding:8px;border:1px solid #ccc;border-radius:6px;">
    <option value="">Semua Status</option>
    <?php foreach (['aktif','nonaktif','lulus','do','pindah'] as $st): ?>
        <option value="<?= $st ?>" <?= ($status ?? '') == $st ? 'selected' : '' ?>>
            <?= ucfirst($st) ?>
        </option>
    <?php endforeach ?>
</select>

<button type="submit"
        style="background:#0A7C30;color:white;padding:8px 14px;border:none;border-radius:6px;">
    Filter
</button>

</div>
</form>

<!-- FLASH -->
<?php if (session()->getFlashdata('success')): ?>
<div class="flash-success"><?= session()->getFlashdata('success') ?></div>
<?php endif ?>
<?php if (session()->getFlashdata('error')): ?>
<div class="flash-error"><?= session()->getFlashdata('error') ?></div>
<?php endif ?>

<!-- LIST -->
<?php if (!empty($siswa)): ?>
<div class="card-grid">
<?php foreach ($siswa as $s): ?>
<div class="student-card">
<div class="student-flex">

<img class="student-img"
     src="<?= $s['foto']
        ? base_url('uploads/siswa/'.$s['foto'])
        : base_url('uploads/default.png') ?>">

<div style="flex:1;">
    <h3 style="font-size:18px;font-weight:bold;">
        <?= esc($s['nama']) ?>
    </h3>

    <p style="font-size:14px;color:#555;">
        <?= esc($s['tingkat'] ?? '-') ?>
        <?= esc($s['nama_kelas'] ?? '-') ?>
        <?= esc($s['sub_kelas'] ?? '') ?>
    </p>

    <a href="<?= base_url('siswa/detail/'.$s['id']) ?>" class="detail-btn">
        Lihat Detail →
    </a>

    <!-- EDIT & HAPUS: ADMIN SAJA -->
    <?php if ($role === 'admin'): ?>
    <div style="margin-top:10px;display:flex;gap:8px;">
        <a href="<?= base_url('siswa/edit/'.$s['id']) ?>"
           class="action-btn" style="background:#FFC107;">Edit</a>

        <a href="<?= base_url('siswa/delete/'.$s['id']) ?>"
           onclick="return confirm('Yakin ingin menghapus siswa ini?')"
           class="action-btn" style="background:#DC3545;">Hapus</a>
    </div>
    <?php endif; ?>

</div>
</div>
</div>
<?php endforeach ?>
</div>

<div style="margin-top:20px;">
    <?= $pager->links() ?>
</div>

<?php else: ?>
<p style="text-align:center;padding:20px;">Tidak ada data siswa.</p>
<?php endif ?>

</div>
</div>

<?= $this->endSection() ?>
