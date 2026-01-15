<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.tooltip {
    position: relative;
    display: inline-block;
}
.tooltip .tiptext {
    visibility: hidden;
    background: #333;
    color: #fff;
    text-align: center;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    white-space: nowrap;
    position: absolute;
    z-index: 10;
    bottom: 125%;
    left: 50%;
    transform: translateX(-50%);
    opacity: 0;
    transition: opacity 0.2s;
}
.tooltip:hover .tiptext {
    visibility: visible;
    opacity: 1;
}
.action-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.2s;
    border: none;
    background: transparent;
}
.action-icon:hover {
    background: #e5e7eb;
    transform: scale(1.15);
}
.flash-message {
    position: relative;
    z-index: 20;
    padding: 10px 16px;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 16px;
    text-align: center;
}
.flash-success {
    background-color: #16a34a;
    color: white;
}
.flash-error {
    background-color: #dc2626;
    color: white;
}
</style>

<?php
    $role = session('role');
$canEdit = in_array($role, ['admin', 'guru']);
$readOnly = ($role === 'kepala_sekolah');
?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">

        <h2 class="text-2xl font-bold mb-4 text-gray-800">
            Daftar Siswa
            <span class="text-sm font-normal text-gray-500">
                (<?= esc($semester ?? '-') ?> | <?= esc($tahun_ajaran['nama'] ?? '-') ?>)
            </span>
        </h2>

        <?php if ($msg = session()->getFlashdata('success')): ?>
            <div class="flash-message flash-success"><?= esc($msg) ?></div>
        <?php endif; ?>
        <?php if ($msg = session()->getFlashdata('error')): ?>
            <div class="flash-message flash-error"><?= esc($msg) ?></div>
        <?php endif; ?>

        <div class="bg-gray-100 p-3 rounded-lg mb-5 text-sm text-gray-700">
            <strong>Kelas:</strong>
            <?= esc($kelas['tingkat'] ?? '-') ?>
            <?= esc($kelas['nama_kelas'] ?? '-') ?>
            <?= esc($kelas['sub_kelas'] ?? '-') ?>
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-200">
            <table class="w-full text-sm border-collapse">
                <thead class="bg-gray-200 text-gray-800 uppercase text-xs font-bold text-center">
                    <tr>
                        <th class="border-b p-3 w-12">No</th>
                        <th class="border-b p-3 text-left">Nama Siswa</th>
                        <th class="border-b p-3 w-32">NIS</th>
                        <th class="border-b p-3 w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (!empty($siswa)): ?>
                    <?php foreach ($siswa as $index => $row): ?>
                        <tr class="hover:bg-gray-100 transition">
                            <td class="border-b p-3 text-center"><?= $index + 1 ?></td>
                            <td class="border-b p-3 text-left font-medium"><?= esc($row['nama']) ?></td>
                            <td class="border-b p-3 text-center"><?= esc($row['nis']) ?></td>
                            <td class="border-b p-3 text-center">
                                <div class="flex justify-center gap-3">

                                    <?php if (!empty($row['rapor']['id'])): ?>

                                        <!-- VIEW (SEMUA ROLE BOLEH) -->
                                        <a href="<?= base_url('rapor/preview/'.$row['rapor']['id']) ?>" class="tooltip">
                                            <div class="action-icon">
                                                <i class="fa fa-eye text-gray-700"></i>
                                            </div>
                                            <span class="tiptext">Lihat Rapor</span>
                                        </a>

                                        <?php if ($canEdit): ?>
                                            <!-- EDIT -->
                                            <a href="<?= base_url('rapor/edit/'.$row['rapor']['id'].'?semester='.$semester) ?>" class="tooltip">
                                                <div class="action-icon">
                                                    <i class="fa fa-pen text-green-700"></i>
                                                </div>
                                                <span class="tiptext">Edit Rapor</span>
                                            </a>

                                            <!-- DELETE -->
                                            <form action="<?= base_url('rapor/delete/'.$row['rapor']['id']) ?>" method="post" class="tooltip m-0 p-0 inline-block">
                                                <?= csrf_field() ?>
                                                <button type="submit" onclick="return confirm('Yakin ingin menghapus rapor siswa ini?')" class="action-icon">
                                                    <i class="fa fa-trash text-red-600"></i>
                                                </button>
                                                <span class="tiptext">Hapus Rapor</span>
                                            </form>
                                        <?php endif; ?>

                                    <?php else: ?>

                                        <?php if ($canEdit): ?>
                                            <!-- INPUT RAPOR -->
                                            <a href="<?= base_url('rapor/create/'.$row['id'].'?semester='.$semester) ?>" class="tooltip">
                                                <div class="action-icon">
                                                    <i class="fa fa-plus text-blue-600"></i>
                                                </div>
                                                <span class="tiptext">Input Rapor</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-gray-400 italic text-xs">Belum ada rapor</span>
                                        <?php endif; ?>

                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            Belum ada data siswa pada kelas ini.
                        </td>
                    </tr>
                <?php endif ?>

                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a href="<?= base_url('rapor') ?>"
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
               Kembali
            </a>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
