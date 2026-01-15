<!DOCTYPE html>
<html>
<head>
    <style>
        body { 
            font-family: 'Times New Roman', serif; 
            font-size: 14px; 
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
        }
        .content { 
            text-align: justify; 
            line-height: 1.6;
        }
        hr {
            border: 0;
            border-top: 1px solid #000;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <h3>SURAT PERINGATAN</h3>
    <p>Sekolah Alam IT Al-Kautsar<br>Limau Manih, Padang</p>
    <hr>
</div>

<p>Kepada Yth: <b><?= $target['nama'] ?? '-' ?></b></p>
<p>Di Tempat</p>
<br>

<div class="content">
    Berdasarkan hasil evaluasi dan pertimbangan sekolah, maka dengan ini kami memberikan
    <b>Surat Peringatan 
        <?= str_replace("SP", "SP-", $surat['tingkat']) ?>
    </b>
    kepada yang bersangkutan dikarenakan:
    <br><br>

    <b><?= $surat['alasan'] ?></b>

    <br><br>

    Surat ini diterbitkan pada tanggal 
    <b><?= date('d F Y', strtotime($surat['tanggal_terbit'])) ?></b>.
</div>

<br><br><br>

<p>Hormat kami,</p>
<p><b>Kepala Sekolah<br>Sekolah Alam IT Al-Kautsar</b></p>

</body>
</html>
