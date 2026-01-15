<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }
        h3 {
            text-align: center;
            margin-bottom: 15px;
            font-size: 16px;
            letter-spacing: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 5px;
            text-align: left;
        }
        th {
            background: #0A7C30;
            color: white;
            font-weight: bold;
        }
        tbody tr:nth-child(even) {
            background: #f7f7f7;
        }
    </style>
</head>
<body>

<h3>DATA SISWA</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIS</th>
            <th>Kelas</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Status</th>
            <th>Ayah</th>
            <th>Ibu</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($siswa)): ?>
            <?php foreach ($siswa as $i => $s): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= esc($s['nama'] ?? '-') ?></td>
                <td><?= esc($s['nis'] ?? '-') ?></td>
                <td>
                    <?= esc($s['tingkat'] ?? '-') ?>
                    <?= esc($s['nama_kelas'] ?? '') ?>
                    <?= !empty($s['sub_kelas']) ? ' - '.esc($s['sub_kelas']) : '' ?>
                </td>
                <td>
                    <?= ($s['jenis_kelamin'] ?? '') === 'L'
                        ? 'Laki-laki'
                        : (($s['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : '-') ?>
                </td>
                <td>
                    <?= !empty($s['tanggal_lahir'])
                        ? date('d-m-Y', strtotime($s['tanggal_lahir']))
                        : '-' ?>
                </td>
                <td><?= ucfirst($s['status'] ?? '-') ?></td>
                <td><?= esc($s['nama_ayah'] ?? '-') ?></td>
                <td><?= esc($s['nama_ibu'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="text-align:center;">Data tidak tersedia</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
