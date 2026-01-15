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
        img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h3>DATA STAFF</h3>

<table>
    <thead>
        <tr>
            <th class="center">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jabatan</th>
            <th>No HP</th>
            <th>Status</th>
            <th>Status Kepegawaian</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($staff as $s): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($s['nama'] ?? '-') ?></td>
            <td><?= htmlspecialchars($s['email'] ?? '-') ?></td>
            <td><?= htmlspecialchars($s['jabatan'] ?? '-') ?></td>
            <td><?= htmlspecialchars($s['nomor_hp'] ?? '-') ?></td>
            <td><?= htmlspecialchars($s['status'] ?? '-') ?></td>
            <td><?= htmlspecialchars($s['status_kepegawaian'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
