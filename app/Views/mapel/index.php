<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.card-page { 
    background: white; 
    padding: 25px; 
    border-radius: 15px; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}
.table-wrapper { overflow-x:auto; }
.table { 
    width: 100%; 
    border-collapse: collapse; 
    margin-top: 20px;
}
.table th, .table td { 
    border: 1px solid #ddd; 
    padding: 10px; 
    text-align: left;
    vertical-align: top;
}
.table th { background: #f5f5f5; }
.btn-main { 
    background: #0A7C30; 
    color:white; 
    padding: 8px 14px; 
    border-radius: 6px; 
    text-decoration:none;
    display:inline-block;
    margin-bottom:10px;
}
.action-btn { 
    padding: 6px 12px; 
    border-radius: 6px; 
    font-size: 13px; 
    color: white; 
    text-decoration: none; 
    margin-right:5px;
}
.btn-edit { background:#FFC107; color:#000; }
.btn-delete { background:#DC3545; }
.flash-success { background:#D4EDDA; color:#155724; padding:12px; border-radius:6px; margin-bottom:15px; }
.flash-error   { background:#F8D7DA; color:#721C24; padding:12px; border-radius:6px; margin-bottom:15px; }
ul.mapel-list { padding-left: 18px; margin:0; }
ul.mapel-list li { list-style-type: disc; }
</style>

<div class="w-full px-4 mx-auto">
    <div class="card-page">

        <h2 class="text-2xl font-bold mb-4">Data Mata Pelajaran</h2>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="flash-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="flash-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <!-- TOMBOL TAMBAH (ADMIN ONLY) -->
        <?php if (session()->get('role') === 'admin'): ?>
            <a href="<?= base_url('mapel/create') ?>" class="btn-main">+ Tambah Mapel</a>
        <?php endif; ?>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tahun Ajaran</th>
                        <th>Tingkat</th>
                        <th>Daftar Mapel</th>

                        <?php if (session()->get('role') === 'admin'): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($mapel)): ?>
                        <?php foreach ($mapel as $i => $m): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($m['tahun_ajaran'] ?? '-') ?></td>
                                <td><?= esc($m['tingkat'] ?? '-') ?></td>
                                <td>
                                    <?php if (!empty($m['nama']) && is_array($m['nama'])): ?>
                                        <ul class="mapel-list">
                                            <?php foreach ($m['nama'] as $mapelItem): ?>
                                                <li><?= esc($mapelItem) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <!-- AKSI (ADMIN ONLY) -->
                                <?php if (session()->get('role') === 'admin'): ?>
                                    <td>
                                        <a href="<?= base_url('mapel/edit/'.$m['id']) ?>" class="action-btn btn-edit">Edit</a>
                                        <a href="<?= base_url('mapel/delete/'.$m['id']) ?>" 
                                           onclick="return confirm('Yakin ingin menghapus mapel ini?')" 
                                           class="action-btn btn-delete">Hapus</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= session()->get('role') === 'admin' ? 5 : 4 ?>" style="text-align:center;">
                                Tidak ada data mapel
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
