<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Pengalaman</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 20px; font-weight: bold; }
        .header p { margin: 2px; }
        .line { border-bottom: 2px solid #000; margin-top: 5px; margin-bottom: 25px; }
        .content { text-align: justify; line-height: 1.7; }
        .signature { margin-top: 40px; width: 100%; }
        .signature .right { float: right; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h2>SEKOLAH ALAM IT AL-KAUTSAR</h2>
        <p>Limau Manih, Padang</p>
        <p>Telp: -</p>
    </div>
    <div class="line"></div>

    <h3 style="text-align:center; text-decoration: underline; margin-bottom: 25px;">
        SURAT PENGALAMAN KERJA
    </h3>

    <div class="content">
        Yang bertanda tangan di bawah ini menerangkan bahwa:

        <br><br>

        <table style="width: 100%; font-size: 14px;">
            <tr><td width="30%">Nama</td><td>: <?= $target['nama'] ?></td></tr>
            <tr><td>Jabatan</td><td>: <?= $surat['jabatan'] ?></td></tr>
            <tr><td>Masa Kerja</td><td>: <?= $surat['tahun_mulai'] ?> - <?= $surat['tahun_selesai'] ?></td></tr>
        </table>

        <br><br>

        Selama bertugas di Sekolah Alam IT Al-kautsar, yang bersangkutan telah menunjukkan kinerja yang baik dan mampu bekerja sama dengan seluruh elemen sekolah.  
        Surat pengalaman kerja ini dibuat sebagai bukti bahwa yang bersangkutan pernah bertugas pada lembaga ini dan dapat digunakan sebagaimana mestinya.

        <br><br>
    </div>

    <div class="signature">
        <div class="right">
            Padang, <?= date('d F Y') ?>
            <br>
            Mengetahui,
            <br><br><br><br><br>
            _______________________
        </div>
    </div>

</body>
</html>
