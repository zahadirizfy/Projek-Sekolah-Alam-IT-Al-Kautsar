<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12px;
            line-height: 1.5;
            color: #000;
        }
        h1, h2 {
            text-align: center;
            margin: 0;
        }
        h2 {
            margin-bottom: 5px;
            font-weight: normal;
        }
        .info-table, .rekap-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .info-table td {
            padding: 4px 6px;
            border: none;
        }
        .rekap-table th, .rekap-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
        }
        .rekap-table th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
        }
        .signature {
            margin-top: 80px;
            text-align: right;
        }
        .line {
            border-bottom: 1px solid #000;
            margin: 2px 0;
        }
    </style>
</head>
<body>

<h1>SEKOLAH ALAM IT AL-KAUTSAR</h1>
<p style="text-align: center;">Limau Manih, Padang</p>
<h2>Laporan Kehadiran <?= ucfirst($type ?? 'Guru/Staff') ?></h2>


<table class="info-table">
    <tr>
        <td><strong>Nama</strong></td>
        <td>:</td>
        <td><?= $person['nama'] ?? '-' ?></td>
    </tr>
    <tr>
        <td><strong>Email</strong></td>
        <td>:</td>
        <td><?= $person['email'] ?? '-' ?></td>
    </tr>
    <tr>
        <td><strong>Status</strong></td>
        <td>:</td>
        <td><?= $person['status'] ?? '-' ?></td>
    </tr>
    <tr>
        <td><strong>Status Kepegawaian</strong></td>
        <td>:</td>
        <td><?= $person['status_kepegawaian'] ?? '-' ?></td>
    </tr>
    
</table>

<?php
$bulanNama = [
    1 => 'Januari',2 => 'Februari',3 => 'Maret',4 => 'April',5 => 'Mei',6 => 'Juni',
    7 => 'Juli',8 => 'Agustus',9 => 'September',10 => 'Oktober',11 => 'November',12 => 'Desember'
];
$namaBulan = $bulanNama[(int)$bulan] ?? '';
?>

<p>Berikut rekap kehadiran <?= ucfirst($type ?? 'guru/staff') ?> pada bulan <strong><?= $namaBulan ?></strong> tahun <strong><?= $tahun ?></strong>:</p>

<table class="rekap-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Keterangan</th>
            <th>Jumlah Hari</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Hadir</td>
            <td><?= $rekap['Hadir'] ?? 0 ?></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Sakit</td>
            <td><?= $rekap['Sakit'] ?? 0 ?></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Izin</td>
            <td><?= $rekap['Izin'] ?? 0 ?></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Alfa</td>
            <td><?= $rekap['Alfa'] ?? 0 ?></td>
        </tr>
    </tbody>
</table>

<p>Demikian laporan kehadiran ini dibuat dengan sebenar-benarnya untuk dapat digunakan sebagaimana mestinya.</p>

<div class="signature">
    <p>Mengetahui,</p>
    <p>Padang, <?= date('d-m-Y') ?></p>
    <br><br><br>
    <p>Kepala Sekolah</p>
</div>

</body>
</html>
