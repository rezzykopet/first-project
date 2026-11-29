<?php
require_once __DIR__ . '/functions.php';

function send_class_email(string $to, string $recipientName, string $subject, string $html, string $plain = ''): bool {
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    $mailConfigFile = __DIR__ . '/mail.php';
    if (!is_file($autoload) || !is_file($mailConfigFile)) {
        error_log('Email belum aktif: pasang PHPMailer dan buat config/mail.php.');
        return false;
    }
    $cfg = require $mailConfigFile;
    if (empty($cfg['enabled']) || empty($cfg['username']) || empty($cfg['password'])) return false;
    require_once $autoload;
    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $cfg['host'] ?? 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $cfg['username'];
        $mail->Password = $cfg['password'];
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int)($cfg['port'] ?? 587);
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($cfg['username'], $cfg['from_name'] ?? 'Kas Kelas');
        $mail->addAddress($to, $recipientName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = $plain ?: trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $html)));
        $mail->send();
        return true;
    } catch (\Throwable $e) {
        error_log('Gagal mengirim email: ' . $e->getMessage());
        return false;
    }
}

function email_layout(string $title, string $body): string {
    return '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:24px;color:#172033">'
        . '<div style="background:#243b75;color:white;padding:20px;border-radius:14px 14px 0 0"><b>Kas Kelas</b></div>'
        . '<div style="border:1px solid #e5e7eb;padding:24px;border-radius:0 0 14px 14px">'
        . '<h2 style="margin-top:0">' . e($title) . '</h2>' . $body
        . '<p style="color:#64748b;font-size:12px;margin-top:28px">Email otomatis dari sistem Kas Kelas.</p>'
        . '</div></div>';
}
