<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-4 mx-auto">
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h2 class="text-2xl font-bold mb-6">Data Tahun Ajaran</h2>

        <!-- TOMBOL TAMBAH (ADMIN ONLY) -->
        <?php if (session()->get('role') === 'admin'): ?>
            <div class="mb-5">
                <a href="<?= base_url('tahun-ajaran/create') ?>"
                   style="background:#0A7C30; color:white; padding:10px 18px; border-radius:6px;
                          text-decoration:none; font-weight:500; display:inline-flex;
                          align-items:center; gap:6px;">
                    <i class="fa fa-plus"></i> Tambah Tahun Ajaran
                </a>
            </div>
        <?php endif; ?>

        <!-- FLASH MESSAGE -->
        <?php if (session()->getFlashdata('success')): ?>
            <div style="background:#d4edda; color:#155724; padding:12px 16px;
                        border-radius:6px; margin:15px 0;
                        display:flex; align-items:center; gap:8px;">
                <i class="fa fa-check-circle"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div style="background:#f8d7da; color:#721c24; padding:12px 16px;
                        border-radius:6px; margin:15px 0;
                        display:flex; align-items:center; gap:8px;">
                <i class="fa fa-exclamation-circle"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- TABEL -->
        <div class="mt-2">
            <table border="1" cellpadding="8" cellspacing="0" width="100%"
                   style="border-collapse:collapse; text-align:center;">

                <thead style="background:#e9e9e9; font-weight:bold;">
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nama Tahun Ajaran</th>
                        <th>Status</th>

                        <?php if (session()->get('role') === 'admin'): ?>
                            <th style="width:220px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($tahunList)): ?>
                        <?php foreach ($tahunList as $i => $t): ?>
                            <tr style="transition:background 0.2s;"
                                onmouseover="this.style.background='#f5f5f5';"
                                onmouseout="this.style.background='';">

                                <td><?= $i + 1 ?></td>
                                <td><?= esc($t['nama']) ?></td>
                                <td>
                                    <?php if ($t['status'] == 'aktif'): ?>
                                        <span style="background:#d4edda; color:#155724; padding:4px 10px; border-radius:12px; font-size:13px;">
                                            Aktif
                                        </span>
                                    <?php else: ?>
                                        <span style="background:#f8d7da; color:#721c24; padding:4px 10px; border-radius:12px; font-size:13px;">
                                            Nonaktif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <?php if (session()->get('role') === 'admin'): ?>
                                    <td>
                                        <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">

                                            <!-- EDIT -->
                                            <a href="<?= base_url('tahun-ajaran/edit/'.$t['id']) ?>"
                                               style="background:#1A73E8; color:white; padding:8px 14px;
                                                      border-radius:6px; text-decoration:none; font-weight:500;
                                                      display:inline-flex; align-items:center; gap:6px;">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>

                                            <!-- HAPUS -->
                                            <a href="<?= base_url('tahun-ajaran/delete/'.$t['id']) ?>"
                                               onclick="return confirm('Yakin hapus tahun ajaran ini?')"
                                               style="background:#DC3545; color:white; padding:8px 14px;
                                                      border-radius:6px; text-decoration:none; font-weight:500;
                                                      display:inline-flex; align-items:center; gap:6px;">
                                                <i class="fa fa-trash"></i> Hapus
                                            </a>

                                        </div>
                                    </td>
                                <?php endif; ?>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= session()->get('role') === 'admin' ? 4 : 3 ?>" style="padding:14px;">
                                Belum ada data tahun ajaran.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
