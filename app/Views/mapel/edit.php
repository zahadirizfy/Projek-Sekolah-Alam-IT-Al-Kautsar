<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.card-page { 
    background: white; 
    padding: 25px; 
    border-radius: 15px; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}
.form-group { margin-bottom: 15px; }
input[type="text"], select { 
    width:100%; padding:8px; border:1px solid #ccc; border-radius:6px; 
}
.btn-main { 
    background: #0A7C30; color:white; padding: 8px 14px; border-radius:6px; border:none; cursor:pointer; text-decoration:none;
}
.btn-add { 
    background:#007BFF; color:white; padding:6px 10px; border-radius:6px; font-size:13px; margin-top:5px; display:inline-block; cursor:pointer; text-decoration:none;
}
.btn-remove { 
    background:#DC3545; color:white; padding:4px 8px; border-radius:6px; font-size:12px; margin-left:5px; cursor:pointer; text-decoration:none;
}
.flash-success { background:#D4EDDA; color:#155724; padding:12px; border-radius:6px; margin-bottom:15px; }
.flash-error   { background:#F8D7DA; color:#721C24; padding:12px; border-radius:6px; margin-bottom:15px; }
.mapel-row { display:flex; align-items:center; gap:10px; margin-bottom:10px; }
.mapel-row input { flex:1; }
</style>

<div class="w-full px-4 mx-auto">
    <div class="card-page">

        <h2 class="text-2xl font-bold mb-4">Edit Mata Pelajaran</h2>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="flash-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="flash-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('mapel/update/'.$mapel['id']) ?>" method="post" id="mapelForm">

            <!-- Pilih Tingkat -->
            <div class="form-group">
                <label>Tingkat</label>
                <select name="kelas_id" required>
                    <option value="">-- Pilih Tingkat --</option>
                    <?php foreach ($kelasList as $k): ?>
                        <option value="<?= esc($k['id']) ?>" <?= ($mapel['kelas_id'] == $k['id']) ? 'selected' : '' ?>>
                            <?= esc($k['tingkat']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Pilih Tahun Ajaran -->
            <div class="form-group">
                <label>Tahun Ajaran</label>
                <select name="tahun_ajaran_id" required>
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    <?php foreach ($tahunList as $t): ?>
                        <option value="<?= esc($t['id']) ?>" <?= ($mapel['tahun_ajaran_id'] == $t['id']) ? 'selected' : '' ?>>
                            <?= esc($t['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Daftar Mapel -->
            <div id="mapelContainer">
                <?php if (!empty($mapel['nama']) && is_array($mapel['nama'])): ?>
                    <?php foreach ($mapel['nama'] as $namaItem): ?>
                        <div class="mapel-row">
                            <input type="text" name="nama[]" value="<?= esc($namaItem) ?>" required>
                            <a href="javascript:void(0)" class="btn-remove" onclick="removeRow(this)">Hapus</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="mapel-row">
                        <input type="text" name="nama[]" placeholder="Masukkan nama mapel" required>
                        <a href="javascript:void(0)" class="btn-remove" onclick="removeRow(this)">Hapus</a>
                    </div>
                <?php endif; ?>
            </div>

            <a href="javascript:void(0)" class="btn-add" onclick="addRow()">+ Tambah Mapel</a>

            <div style="margin-top:15px; display:flex; gap:10px;">
                <button type="submit" class="btn-main">Simpan</button>
                <a href="<?= base_url('mapel') ?>" class="btn-main" style="background:#6c757d;">Kembali</a>
            </div>

        </form>
    </div>
</div>

<script>
function addRow() {
    const container = document.getElementById('mapelContainer');
    const row = document.createElement('div');
    row.classList.add('mapel-row');
    row.innerHTML = `
        <input type="text" name="nama[]" placeholder="Masukkan nama mapel" required>
        <a href="javascript:void(0)" class="btn-remove" onclick="removeRow(this)">Hapus</a>
    `;
    container.appendChild(row);
}

function removeRow(el) {
    const row = el.parentNode;
    if(document.querySelectorAll('.mapel-row').length > 1) { // minimal 1 row
        row.parentNode.removeChild(row);
    }
}
</script>

<?= $this->endSection() ?>
