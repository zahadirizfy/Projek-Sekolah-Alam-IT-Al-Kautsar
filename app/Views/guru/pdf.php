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

<h3>DATA GURU</h3>

<table>
    <thead>
        <tr>
            <th class="center">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>NIP</th>
            <th>No HP</th>
            <th>Status</th>
            <th>Status Kepegawaian</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($guru as $g): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($g['nama'] ?? '-') ?></td>
            <td><?= htmlspecialchars($g['email'] ?? '-') ?></td>
            <td><?= htmlspecialchars($g['nip'] ?? '-') ?></td>
            <td><?= htmlspecialchars($g['nomor_hp'] ?? '-') ?></td>
            <td><?= htmlspecialchars($g['status'] ?? '-') ?></td>
            <td><?= htmlspecialchars($g['status_kepegawaian'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
