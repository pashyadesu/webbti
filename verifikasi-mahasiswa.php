<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$pesan = 'Tautan verifikasi tidak valid atau sudah kedaluwarsa. Silakan daftar kembali.';
$databaseError = false;

try {
    require __DIR__ . '/koneksi.php';
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    $databaseError = true;
}

$token = isset($_GET['token']) ? (string) $_GET['token'] : '';
if ($databaseError || !isset($koneksi) || !$koneksi) {
    $pesan = 'Verifikasi belum dapat diproses karena database tidak dapat diakses.';
} elseif (preg_match('/^[a-f0-9]{64}$/D', $token)) {
    $tokenHash = hash('sha256', $token);

    try {
        mysqli_begin_transaction($koneksi);
        $stmt_token = mysqli_prepare(
            $koneksi,
            'SELECT nim, email, password_hash
             FROM verifikasi_akun_mahasiswa
             WHERE token_hash = ? AND expires_at > CURRENT_TIMESTAMP
             LIMIT 1 FOR UPDATE'
        );
        mysqli_stmt_bind_param($stmt_token, 's', $tokenHash);
        mysqli_stmt_execute($stmt_token);
        mysqli_stmt_bind_result($stmt_token, $nim, $email, $passwordHash);
        $token_valid = mysqli_stmt_fetch($stmt_token);
        mysqli_stmt_close($stmt_token);

        if ($token_valid) {
            $stmt_akun = mysqli_prepare(
                $koneksi,
                'INSERT INTO akun_mahasiswa (nim, email, password_hash) VALUES (?, ?, ?)'
            );
            mysqli_stmt_bind_param($stmt_akun, 'sss', $nim, $email, $passwordHash);
            mysqli_stmt_execute($stmt_akun);
            mysqli_stmt_close($stmt_akun);

            $stmt_hapus = mysqli_prepare(
                $koneksi,
                'DELETE FROM verifikasi_akun_mahasiswa WHERE token_hash = ?'
            );
            mysqli_stmt_bind_param($stmt_hapus, 's', $tokenHash);
            mysqli_stmt_execute($stmt_hapus);
            mysqli_stmt_close($stmt_hapus);
            mysqli_commit($koneksi);

            $_SESSION['mahasiswa_flash'] = 'Email berhasil diverifikasi dan akun sudah aktif. Silakan masuk.';
            header('Location: login-mahasiswa.php');
            exit;
        }

        mysqli_rollback($koneksi);
    } catch (mysqli_sql_exception $exception) {
        mysqli_rollback($koneksi);
        if ((int) $exception->getCode() === 1062) {
            $pesan = 'Username atau email sudah terdaftar. Silakan masuk.';
        } else {
            error_log($exception->getMessage());
            $pesan = 'Verifikasi belum dapat diproses karena terjadi gangguan database.';
        }
    }
}

$judul = 'Verifikasi Email';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?> - Teknik Industri</title>
    <link rel="icon" href="assets/img/logo-upn.png">
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: grid;
            place-items: center;
            background: #080862;
            color: #08083f;
            font-family: Arial, Helvetica, sans-serif;
        }
        main {
            width: min(100%, 400px);
            padding: 38px 32px 32px;
            border-top: 5px solid #ffdf00;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 16px 38px rgba(0, 0, 0, .2);
            text-align: center;
        }
        img { width: 90px; height: 90px; object-fit: contain; }
        h1 { margin: 16px 0 8px; font-size: 25px; }
        p { color: #687080; line-height: 1.5; }
        a { color: #313176; }
    </style>
</head>
<body>
    <main>
        <img src="assets/img/logo-upn.png" alt="Logo UPN Veteran Yogyakarta">
        <h1><?php echo htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p><?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?></p>
        <a href="login-mahasiswa.php?aksi=daftar">Kembali ke pendaftaran</a>
    </main>
</body>
</html>
