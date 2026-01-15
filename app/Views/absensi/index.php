<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $role = session()->get('role');
$isAdmin = ($role === 'admin');
?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h2 class="text-2xl font-bold mb-6">Data Absensi Guru & Staff</h2>

        <!-- TOMBOL TAMBAH (ADMIN ONLY) -->
        <?php if ($isAdmin): ?>
        <div class="mb-5">
            <a href="<?= base_url('absensi/create') ?>"
               style="background:#0A7C30; color:white; padding:10px 18px; border-radius:6px; text-decoration:none; font-weight:500; display:inline-flex; align-items:center; gap:6px;">
                <i class="fa fa-plus"></i> Tambah Absensi
            </a>
        </div>
        <?php endif; ?>

        <!-- FLASH MESSAGE -->
        <?php if (session()->getFlashdata('success')): ?>
            <div style="background:#d4edda; color:#155724; padding:12px 16px; border-radius:6px; margin:15px 0; display:flex; align-items:center; gap:8px;">
                <i class="fa fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- FILTER (SEMUA ROLE) -->
        <form action="<?= base_url('absensi') ?>" method="get" style="margin-bottom:20px;">
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px; align-items:end;">
                
                <div>
                    <label style="font-weight:500;">Tipe</label>
                    <select name="ref_type" style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
                        <option value="">-- Semua --</option>
                        <option value="guru" <?= ($tipe == 'guru') ? 'selected' : '' ?>>Guru</option>
                        <option value="staff" <?= ($tipe == 'staff') ? 'selected' : '' ?>>Staff</option>
                    </select>
                </div>

                <div>
                    <label style="font-weight:500;">Bulan</label>
                    <select name="bulan" style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
                        <?php for ($b = 1;$b <= 12;$b++): ?>
                            <option value="<?= $b ?>" <?= ($bulan == $b) ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $b, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <label style="font-weight:500;">Tahun</label>
                    <select name="tahun" style="width:100%; padding:6px; border:1px solid #ccc; border-radius:5px;">
                        <?php for ($t = 2024;$t <= date('Y') + 1;$t++): ?>
                            <option value="<?= $t ?>" <?= ($tahun == $t) ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <button type="submit"
                            style="width:100%; background:#1A73E8; color:white; padding:10px 14px; border-radius:6px; border:none; font-weight:500; display:flex; align-items:center; gap:6px;">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </form>

        <!-- TABEL -->
        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse; text-align:center;">
            <thead style="background:#e9e9e9; font-weight:bold;">
                <tr>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th style="width:150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data)): ?>
                <?php foreach ($data as $row): ?>
                    <tr onmouseover="this.style.background='#f5f5f5';" onmouseout="this.style.background='';">
                        <td><?= esc($row['nama']) ?></td>
                        <td><?= ucfirst($row['ref_type']) ?></td>
                        <td>
                            <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">

                                <!-- DETAIL (SEMUA ROLE) -->
                                <a href="<?= base_url('absensi/detail/'.$row['id']) ?>" class="tooltip">
                                    <i class="fa fa-eye" style="font-size:18px; color:#6C757D;"></i>
                                    <span class="tooltiptext">Detail</span>
                                </a>

                                <?php if ($isAdmin): ?>
                                    <!-- EDIT -->
                                    <a href="<?= base_url('absensi/edit/'.$row['id']) ?>" class="tooltip">
                                        <i class="fa fa-edit" style="font-size:18px; color:#1A73E8;"></i>
                                        <span class="tooltiptext">Edit</span>
                                    </a>

                                    <!-- EXPORT -->
                                    <a href="<?= base_url('absensi/export/'.$row['ref_id'].'/'.$row['ref_type']) ?>" class="tooltip">
                                        <i class="fa fa-file-export" style="font-size:18px; color:#17A2B8;"></i>
                                        <span class="tooltiptext">Export</span>
                                    </a>

                                    <!-- HAPUS -->
                                    <form action="<?= base_url('absensi/delete-bulanan') ?>" method="post"
                                          onsubmit="return confirm('Yakin hapus absensi bulan ini?');"
                                          style="display:inline-block;" class="tooltip">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="ref_type" value="<?= $row['ref_type'] ?>">
                                        <input type="hidden" name="ref_id" value="<?= $row['ref_id'] ?>">
                                        <input type="hidden" name="bulan" value="<?= $row['bulan'] ?>">
                                        <input type="hidden" name="tahun" value="<?= $row['tahun'] ?>">
                                        <button type="submit" style="background:none;border:none;cursor:pointer;color:#DC3545;font-size:18px;">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <span class="tooltiptext">Hapus</span>
                                    </form>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="padding:12px;">Belum ada data absensi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- TOOLTIP -->
<style>
.tooltip { position: relative; }
.tooltip .tooltiptext {
    visibility: hidden;
    background-color: #333;
    color: #fff;
    padding: 5px 8px;
    border-radius: 4px;
    position: absolute;
    bottom: 125%;
    left: 50%;
    transform: translateX(-50%);
    font-size: 13px;
    white-space: nowrap;
    opacity: 0;
    transition: opacity .2s;
}
.tooltip:hover .tooltiptext {
    visibility: visible;
    opacity: 1;
}
</style>

<?= $this->endSection() ?>
