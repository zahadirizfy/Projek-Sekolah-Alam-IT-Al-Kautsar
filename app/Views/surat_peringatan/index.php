<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <div class="bg-white shadow-lg rounded-xl p-6 mt-4">

            <h2 class="text-2xl font-bold mb-4">Data Surat Peringatan</h2>

            <!-- Tombol Tambah (ADMIN ONLY) -->
            <?php if (session()->get('role') === 'admin'): ?>
                <div style="margin-bottom:15px;">
                    <a href="<?= base_url('surat-peringatan/create') ?>" 
                       style="background:#0A7C30; color:white; padding:8px 14px; border-radius:5px; text-decoration:none; margin-right:5px;">
                       + Buat Surat Peringatan
                    </a>
                </div>
            <?php endif; ?>

            <!-- Flash message -->
            <?php if (session()->getFlashdata('success')): ?>
                <div style="background:#d4edda; color:#155724; padding:10px 15px; border-radius:6px; margin-bottom:15px; border:1px solid #c3e6cb;">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <!-- Tabel Surat Peringatan -->
            <table border="1" cellpadding="8" cellspacing="0" width="100%" 
                   style="border-collapse: collapse; margin-top:10px; text-align:center;">

                <tr style="background:#e9e9e9; font-weight:bold;">
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Tanggal Terbit</th>
                    <th>Tingkat</th>

                    <?php if (session()->get('role') === 'admin'): ?>
                        <th style="width:160px;">Aksi</th>
                    <?php endif; ?>
                </tr>

                <?php if (!empty($surat)): ?>
                    <?php foreach ($surat as $s): ?>
                        <tr>
                            <td><?= esc($s['nama_target']) ?></td>
                            <td><?= ucfirst($s['tipe']) ?></td>
                            <td><?= date('d-m-Y', strtotime($s['tanggal_terbit'])) ?></td>
                            <td>Peringatan <?= $s['tingkat'] ?></td>

                            <?php if (session()->get('role') === 'admin'): ?>
                                <td>
                                    <div style="display:flex; justify-content:center; gap:5px; align-items:center;">
                                        
                                        <!-- Tombol Cetak -->
                                        <a href="<?= base_url('surat-peringatan/cetak/' . $s['id']) ?>" 
                                           target="_blank"
                                           style="background:#1A73E8; color:white; padding:4px 10px; border-radius:4px; text-decoration:none;">
                                           Cetak
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <form action="<?= base_url('surat-peringatan/delete/' . $s['id']) ?>" 
                                              method="post"
                                              onsubmit="return confirm('Yakin ingin menghapus surat ini?');"
                                              style="margin:0;">
                                            <?= csrf_field() ?>
                                            <button type="submit" 
                                                    style="background:#DC3545; color:white; padding:4px 10px; border-radius:4px; border:none; cursor:pointer;">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            <?php endif; ?>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= session()->get('role') === 'admin' ? 5 : 4 ?>" 
                            style="text-align:center; padding:12px;">
                            Belum ada data surat peringatan.
                        </td>
                    </tr>
                <?php endif; ?>

            </table>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
