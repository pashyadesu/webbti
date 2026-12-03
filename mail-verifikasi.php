<?php
use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

function kirimEmailVerifikasiAkun($emailTujuan, $token)
{
    $configPath = __DIR__ . '/mail-config.local.php';
    $autoloadPath = __DIR__ . '/vendor/autoload.php';

    if (!is_file($configPath)) {
        throw new RuntimeException('File konfigurasi email lokal belum dibuat.');
    }

    if (!is_file($autoloadPath)) {
        throw new RuntimeException('Dependensi PHPMailer belum dipasang.');
    }

    $config = require $configPath;
    $requiredKeys = ['smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'from_email', 'from_name', 'base_url'];
    foreach ($requiredKeys as $key) {
        if (!isset($config[$key]) || $config[$key] === '') {
            throw new RuntimeException('Konfigurasi SMTP lokal belum lengkap.');
        }
    }

    if (!filter_var($config['from_email'], FILTER_VALIDATE_EMAIL)
        || !filter_var($emailTujuan, FILTER_VALIDATE_EMAIL)
        || !filter_var($config['base_url'], FILTER_VALIDATE_URL)) {
        throw new RuntimeException('Alamat email atau URL verifikasi tidak valid.');
    }

    require_once $autoloadPath;

    $safeToken = htmlspecialchars((string) $token, ENT_QUOTES, 'UTF-8');
    $safeFromName = htmlspecialchars((string) $config['from_name'], ENT_QUOTES, 'UTF-8');

    $htmlBody = '
    <div style="font-family: Arial, Helvetica, sans-serif; max-width: 480px; margin: 0 auto; padding: 24px; color: #08083f; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px;">
        <p style="margin: 0 0 12px; font-size: 15px;">Halo,</p>
        <p style="margin: 0 0 18px; font-size: 15px; line-height: 1.5; color: #374151;">
            Gunakan kode verifikasi berikut untuk akun Panduan Akademik Anda. Kode berlaku selama <strong>5 menit</strong>:
        </p>
        <div style="text-align: center; margin: 22px 0; padding: 20px 16px; background: #f4f5ff; border: 1px dashed #313176; border-radius: 10px;">
            <span style="display: inline-block; font-size: 36px; font-weight: 800; letter-spacing: 10px; color: #080862; line-height: 1.2;">' . $safeToken . '</span>
        </div>
        <p style="margin: 0 0 16px; font-size: 13px; color: #6b7280; text-align: center;">
            Kode ini hanya berlaku selama <strong>5 menit</strong>.
        </p>
        <p style="margin: 0; font-size: 13px; line-height: 1.5; color: #6b7280;">
            Jika Anda tidak meminta kode ini, abaikan email ini.
        </p>
        <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 20px 0 12px;">
        <p style="margin: 0; font-size: 12px; color: #9ca3af;">' . $safeFromName . '</p>
    </div>';

    $textBody = "Halo,\n\n"
        . "Kode verifikasi Panduan Akademik Anda adalah: " . $token . "\n"
        . "Kode ini berlaku selama 5 menit.\n\n"
        . "Jika Anda tidak meminta kode ini, abaikan email ini.";

    $mailer = new PHPMailer(true);
    try {
        $mailer->isSMTP();
        $mailer->Host = $config['smtp_host'];
        $mailer->SMTPAuth = true;
        $mailer->Username = $config['smtp_username'];
        $mailer->Password = preg_replace('/\s+/', '', $config['smtp_password']);
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->Port = (int) $config['smtp_port'];
        $mailer->Timeout = 15;
        $mailer->CharSet = PHPMailer::CHARSET_UTF8;
        $mailer->setFrom($config['from_email'], $config['from_name']);
        $mailer->addAddress($emailTujuan);
        $mailer->isHTML(true);
        $mailer->Subject = 'Kode Verifikasi Akun Panduan Akademik';
        $mailer->Body = $htmlBody;
        $mailer->AltBody = $textBody;
        $mailer->send();
    } catch (MailException $exception) {
        throw new RuntimeException('Pengiriman email verifikasi gagal: ' . $exception->getMessage(), 0, $exception);
    }
}