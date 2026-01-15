<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = 'zrizfy@gmail.com'; // email pengirim
    public string $fromName   = 'Admin Sekolah';
    public string $recipients = '';

    public string $userAgent = 'CodeIgniter';
    public string $protocol  = 'smtp';
    public string $mailPath  = '/usr/sbin/sendmail';

    public string $SMTPHost  = 'smtp.gmail.com';
    public string $SMTPUser  = 'zrizfy@gmail.com';
    public string $SMTPPass  = 'APP_PASSWORD_GMAIL'; // pakai App Password
    public int    $SMTPPort  = 587;
    public string $SMTPCrypto = 'tls';

    public bool   $wordWrap  = true;
    public int    $wrapChars = 76;
    public string $mailType  = 'html'; // agar OTP bisa pakai HTML
    public string $charset   = 'UTF-8';
    public bool   $validate  = true;
    public int    $priority  = 3;
    public string $CRLF      = "\r\n";
    public string $newline   = "\r\n";
    public bool   $BCCBatchMode = false;
    public int    $BCCBatchSize = 200;
    public bool   $DSN      = false;
}
