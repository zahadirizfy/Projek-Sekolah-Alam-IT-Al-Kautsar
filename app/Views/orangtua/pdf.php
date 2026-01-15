<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 12px;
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
        .center {
            text-align: center;
        }
    </style>
</head>
<body>

<h3>DATA ORANG TUA / WALI</h3>

<table>
    <thead>
        <tr>
            <th class="center">No</th>
            <th>Nama Ayah</th>
            <th>Nama Ibu</th>
            <th>Nama Wali</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Pekerjaan Ayah</th>
            <th>Pekerjaan Ibu</th>
            <th>Pekerjaan Wali</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($orangtua as $o): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($o['nama_ayah'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['nama_ibu'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['nama_wali'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['nomor_hp'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['alamat'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['pekerjaan_ayah'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['pekerjaan_ibu'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['pekerjaan_wali'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
