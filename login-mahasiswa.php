<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function tujuanPanduanMahasiswa()
{
    $tujuan = isset($_SESSION['mahasiswa_redirect'])
        ? $_SESSION['mahasiswa_redirect']
        : 'panduan-akademik.php';
    unset($_SESSION['mahasiswa_redirect']);

    $tujuan_diizinkan = [
        'panduan-akademik.php',
        'panduan-akademik.php?kategori=Kerja+Praktik',

        'panduan-akademik.php?kategori=Hubungi+Dosen'
    ];

    return in_array($tujuan, $tujuan_diizinkan, true)
        ? $tujuan
        : 'panduan-akademik.php';
}

$is_logout_post = $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['aksi'])
    && $_POST['aksi'] === 'keluar';

if (!empty($_SESSION['mahasiswa_nim']) && !$is_logout_post) {
    header('Location: ' . tujuanPanduanMahasiswa());
    exit;
}

if (empty($_SESSION['mahasiswa_csrf'])) {
    $_SESSION['mahasiswa_csrf'] = bin2hex(random_bytes(32));
}

// Menentukan mode tampilan: masuk, daftar, verifikasi, lupa_password, atau reset_password
$aksi = 'masuk';
if (isset($_GET['aksi']) && in_array($_GET['aksi'], ['daftar', 'verifikasi', 'lupa_password', 'reset_password'], true)) {
    $aksi = $_GET['aksi'];
}

$pesan_sukses = isset($_SESSION['mahasiswa_flash']);
$pesan = isset($_SESSION['mahasiswa_flash']) ? $_SESSION['mahasiswa_flash'] : '';
unset($_SESSION['mahasiswa_flash']);

$nim_value = '';
$email_value = isset($_SESSION['pending_email']) ? $_SESSION['pending_email'] : '';
$database_error = false;

try {
    require __DIR__ . '/koneksi.php';
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    $database_error = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = isset($_POST['aksi']) ? $_POST['aksi'] : 'masuk';
    $nim = trim(isset($_POST['username']) ? (string) $_POST['username'] : '');
    $email = trim(isset($_POST['email']) ? (string) $_POST['email'] : '');
    $password = isset($_POST['password']) ? (string) $_POST['password'] : '';
    $nim_value = $nim;
    if ($email !== '') {
        $email_value = $email;
    }
    $token = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';

    if (!hash_equals($_SESSION['mahasiswa_csrf'], $token)) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman, lalu coba lagi.';
    } elseif ($aksi === 'keluar') {
        session_unset();
        session_destroy();
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
        header('Location: login-mahasiswa.php');
        exit;
    } elseif ($database_error || !isset($koneksi) || !$koneksi) {
        $pesan = 'Database sedang tidak dapat diakses. Silakan coba lagi nanti.';
    } elseif ($aksi === 'daftar') {
        $konfirmasi_password = isset($_POST['konfirmasi_password'])
            ? (string) $_POST['konfirmasi_password']
            : '';

        if (!preg_match('/^[0-9]{1,9}$/D', $nim)) {
            $pesan = 'Username (NIM) harus berisi 1 sampai 9 angka.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $pesan = 'Masukkan alamat email yang valid (maksimal 100 karakter).';
        } elseif (strlen($password) < 8 || strlen($password) > 72) {
            $pesan = 'Password harus terdiri dari 8 sampai 72 karakter.';
        } elseif ($password !== $konfirmasi_password) {
            $pesan = 'Konfirmasi password tidak sama.';
        } else {
            try {
                // Ganti akun_mahasiswa jika nama tabel di database kamu berbeda
                $stmt_cek = mysqli_prepare($koneksi, 'SELECT id, status FROM akun_mahasiswa WHERE nim = ? OR email = ? LIMIT 1');
                mysqli_stmt_bind_param($stmt_cek, 'ss', $nim, $email);
                mysqli_stmt_execute($stmt_cek);
                mysqli_stmt_bind_result($stmt_cek, $cek_id, $cek_status);
                $akun_ada = mysqli_stmt_fetch($stmt_cek);
                mysqli_stmt_close($stmt_cek);

                if ($akun_ada && (int) $cek_status === 1) {
                    $pesan = 'Username atau email ini sudah terdaftar dan aktif.';
                } else {
                    $password_tersimpan = password_hash($password, PASSWORD_DEFAULT);
                    $kode_otp = sprintf('%06d', random_int(0, 999999));
                    $status_pending = 0;

                    if ($akun_ada) {
                        $stmt_upd = mysqli_prepare(
                            $koneksi,
                            'UPDATE akun_mahasiswa SET nim = ?, email = ?, password = ?, token = ?, status = ? WHERE id = ?'
                        );
                        mysqli_stmt_bind_param($stmt_upd, 'ssssii', $nim, $email, $password_tersimpan, $kode_otp, $status_pending, $cek_id);
                        mysqli_stmt_execute($stmt_upd);
                        mysqli_stmt_close($stmt_upd);
                    } else {
                        $stmt_ins = mysqli_prepare(
                            $koneksi,
                            'INSERT INTO akun_mahasiswa (nim, email, password, token, status) VALUES (?, ?, ?, ?, ?)'
                        );
                        mysqli_stmt_bind_param($stmt_ins, 'ssssi', $nim, $email, $password_tersimpan, $kode_otp, $status_pending);
                        mysqli_stmt_execute($stmt_ins);
                        mysqli_stmt_close($stmt_ins);
                    }

                    try {
                        require_once __DIR__ . '/mail-verifikasi.php';
                        kirimEmailVerifikasiAkun($email, $kode_otp);

                        $_SESSION['pending_email'] = $email;
                        $_SESSION['mahasiswa_flash'] = 'Kode token 6 digit telah dikirim ke ' . $email . '. Masukkan kode di bawah ini.';
                        header('Location: login-mahasiswa.php?aksi=verifikasi');
                        exit;
                    } catch (RuntimeException $exception) {
                        error_log($exception->getMessage());
                        $pesan = 'Email verifikasi belum dapat dikirim. Periksa konfigurasi SMTP di mail-verifikasi.php.';
                    }
                }
            } catch (mysqli_sql_exception $exception) {
                error_log($exception->getMessage());
                $pesan = 'Permintaan pendaftaran belum dapat diproses karena terjadi gangguan database.';
            }
        }
    } elseif ($aksi === 'verifikasi') {
        $kode_input = trim(isset($_POST['kode_token']) ? (string) $_POST['kode_token'] : '');

        if ($email === '' || !preg_match('/^[0-9]{6}$/', $kode_input)) {
            $pesan = 'Masukkan email dan 6 digit kode token yang valid.';
        } else {
            try {
                $stmt_verif = mysqli_prepare(
                    $koneksi,
                    'SELECT id FROM akun_mahasiswa WHERE email = ? AND token = ? LIMIT 1'
                );
                mysqli_stmt_bind_param($stmt_verif, 'ss', $email, $kode_input);
                mysqli_stmt_execute($stmt_verif);
                mysqli_stmt_bind_result($stmt_verif, $user_id);
                $valid = mysqli_stmt_fetch($stmt_verif);
                mysqli_stmt_close($stmt_verif);

                if (!$valid) {
                    $pesan = 'Kode token salah atau sudah tidak berlaku.';
                } else {
                    $status_aktif = 1;
                    $stmt_aktif = mysqli_prepare(
                        $koneksi,
                        'UPDATE akun_mahasiswa SET status = ?, token = NULL WHERE id = ?'
                    );
                    mysqli_stmt_bind_param($stmt_aktif, 'ii', $status_aktif, $user_id);
                    mysqli_stmt_execute($stmt_aktif);
                    mysqli_stmt_close($stmt_aktif);

                    unset($_SESSION['pending_email']);
                    $_SESSION['mahasiswa_flash'] = 'Verifikasi berhasil! Akun Anda sudah aktif, silakan login.';
                    header('Location: login-mahasiswa.php');
                    exit;
                }
            } catch (mysqli_sql_exception $exception) {
                error_log($exception->getMessage());
                $pesan = 'Gagal memverifikasi akun karena gangguan database.';
            }
        }
    } elseif ($aksi === 'lupa_password') {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $pesan = 'Masukkan alamat email terdaftar yang valid.';
        } else {
            try {
                $stmt_cek_email = mysqli_prepare(
                    $koneksi,
                    'SELECT id, status FROM akun_mahasiswa WHERE email = ? LIMIT 1'
                );
                mysqli_stmt_bind_param($stmt_cek_email, 's', $email);
                mysqli_stmt_execute($stmt_cek_email);
                mysqli_stmt_bind_result($stmt_cek_email, $user_id, $status_akun);
                $akun_ada = mysqli_stmt_fetch($stmt_cek_email);
                mysqli_stmt_close($stmt_cek_email);

                if (!$akun_ada) {
                    $pesan = 'Email tersebut belum terdaftar.';
                } elseif ((int) $status_akun !== 1) {
                    $pesan = 'Akun belum terverifikasi. Silakan verifikasi akun terlebih dahulu.';
                } else {
                    $kode_reset = sprintf('%06d', random_int(0, 999999));
                    $stmt_set_token = mysqli_prepare(
                        $koneksi,
                        'UPDATE akun_mahasiswa SET token = ? WHERE id = ?'
                    );
                    mysqli_stmt_bind_param($stmt_set_token, 'si', $kode_reset, $user_id);
                    mysqli_stmt_execute($stmt_set_token);
                    mysqli_stmt_close($stmt_set_token);

                    try {
                        require_once __DIR__ . '/mail-verifikasi.php';
                        kirimEmailVerifikasiAkun($email, $kode_reset);

                        $_SESSION['pending_email'] = $email;
                        $_SESSION['mahasiswa_flash'] = 'Kode token reset password telah dikirim ke ' . $email . '.';
                        header('Location: login-mahasiswa.php?aksi=reset_password');
                        exit;
                    } catch (RuntimeException $exception) {
                        error_log($exception->getMessage());
                        $pesan = 'Email token belum dapat dikirim. Periksa konfigurasi SMTP di mail-verifikasi.php.';
                    }
                }
            } catch (mysqli_sql_exception $exception) {
                error_log($exception->getMessage());
                $pesan = 'Permintaan reset password gagal diproses karena gangguan database.';
            }
        }
    } elseif ($aksi === 'reset_password') {
        $kode_input = trim(isset($_POST['kode_token']) ? (string) $_POST['kode_token'] : '');
        $konfirmasi_password = isset($_POST['konfirmasi_password']) ? (string) $_POST['konfirmasi_password'] : '';

        if ($email === '' || !preg_match('/^[0-9]{6}$/', $kode_input)) {
            $pesan = 'Masukkan email dan 6 digit kode token yang valid.';
        } elseif (strlen($password) < 8 || strlen($password) > 72) {
            $pesan = 'Password baru harus terdiri dari 8 sampai 72 karakter.';
        } elseif ($password !== $konfirmasi_password) {
            $pesan = 'Konfirmasi password baru tidak sama.';
        } else {
            try {
                $stmt_reset = mysqli_prepare(
                    $koneksi,
                    'SELECT id FROM akun_mahasiswa WHERE email = ? AND token = ? LIMIT 1'
                );
                mysqli_stmt_bind_param($stmt_reset, 'ss', $email, $kode_input);
                mysqli_stmt_execute($stmt_reset);
                mysqli_stmt_bind_result($stmt_reset, $user_id);
                $valid = mysqli_stmt_fetch($stmt_reset);
                mysqli_stmt_close($stmt_reset);

                if (!$valid) {
                    $pesan = 'Kode token salah atau sudah tidak berlaku.';
                } else {
                    $password_baru = password_hash($password, PASSWORD_DEFAULT);
                    $stmt_update_pass = mysqli_prepare(
                        $koneksi,
                        'UPDATE akun_mahasiswa SET password = ?, token = NULL WHERE id = ?'
                    );
                    mysqli_stmt_bind_param($stmt_update_pass, 'si', $password_baru, $user_id);
                    mysqli_stmt_execute($stmt_update_pass);
                    mysqli_stmt_close($stmt_update_pass);

                    unset($_SESSION['pending_email']);
                    $_SESSION['mahasiswa_flash'] = 'Password berhasil diperbarui! Silakan login dengan password baru.';
                    header('Location: login-mahasiswa.php');
                    exit;
                }
            } catch (mysqli_sql_exception $exception) {
                error_log($exception->getMessage());
                $pesan = 'Gagal memperbarui password karena gangguan database.';
            }
        }
    } elseif ($aksi === 'masuk') {
        if (!preg_match('/^[0-9]{1,9}$/D', $nim) || $password === '') {
            $pesan = 'Masukkan NIM dan password yang valid.';
        } else {
            try {
                $stmt_masuk = mysqli_prepare(
                    $koneksi,
                    'SELECT password, status FROM akun_mahasiswa WHERE nim = ? LIMIT 1'
                );
                mysqli_stmt_bind_param($stmt_masuk, 's', $nim);
                mysqli_stmt_execute($stmt_masuk);
                mysqli_stmt_bind_result($stmt_masuk, $password_db, $status_akun);
                $akun_ditemukan = mysqli_stmt_fetch($stmt_masuk);
                mysqli_stmt_close($stmt_masuk);

                if (!$akun_ditemukan || !password_verify($password, $password_db)) {
                    $pesan = 'NIM atau password salah.';
                } elseif ((int) $status_akun !== 1) {
                    $pesan = 'Akun belum diverifikasi. Silakan verifikasi token terlebih dahulu.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['mahasiswa_nim'] = $nim;
                    $_SESSION['mahasiswa_csrf'] = bin2hex(random_bytes(32));
                    header('Location: ' . tujuanPanduanMahasiswa());
                    exit;
                }
            } catch (mysqli_sql_exception $exception) {
                error_log($exception->getMessage());
                $pesan = 'Login belum dapat diproses karena terjadi gangguan database.';
            }
        }
    } else {
        $pesan = 'Permintaan tidak dikenali.';
    }
}

$csrf_token = $_SESSION['mahasiswa_csrf'];
if ($aksi === 'daftar') {
    $judul = 'Buat Akun Mahasiswa';
    $deskripsi = 'Daftarkan username, email, dan password untuk mengakses panduan akademik.';
} elseif ($aksi === 'verifikasi') {
    $judul = 'Verifikasi Akun';
    $deskripsi = 'Masukkan 6 digit kode token yang dikirimkan ke email Anda.';
} elseif ($aksi === 'lupa_password') {
    $judul = 'Lupa Password';
    $deskripsi = 'Masukkan email terdaftar untuk menerima kode token reset password.';
} elseif ($aksi === 'reset_password') {
    $judul = 'Reset Password';
    $deskripsi = 'Masukkan kode token 6 digit dari email beserta password baru Anda.';
} else {
    $judul = 'Login Mahasiswa';
    $deskripsi = 'Masuk menggunakan username dan password akun mahasiswa.';
}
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
        .login-card {
            width: min(100%, 400px);
            padding: 38px 32px 32px;
            border-top: 5px solid #ffdf00;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 16px 38px rgba(0, 0, 0, .2);
            text-align: center;
        }
        .login-logo { width: 90px; height: 90px; object-fit: contain; }
        h1 { margin: 16px 0 8px; font-size: 25px; }
        .description { margin: 0 0 30px; color: #687080; line-height: 1.5; }
        form { text-align: left; }
        label { display: block; margin: 0 0 8px; font-size: 14px; font-weight: 700; }
        input {
            width: 100%;
            height: 44px;
            margin: 0 0 20px;
            padding: 0 12px;
            border: 1px solid #d5d9df;
            border-radius: 6px;
            font: inherit;
        }
        input:focus { outline: 2px solid #7778d4; border-color: transparent; }
        .otp-input {
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 6px;
        }
        .password-input-wrap { position: relative; margin-bottom: 20px; }
        .password-input-wrap input { margin-bottom: 0; padding-right: 78px; }
        button {
            width: 100%;
            min-height: 44px;
            border: 0;
            border-radius: 6px;
            background: #09086b;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }
        button:hover { background: #14138c; }
        .password-toggle {
            position: absolute;
            top: 6px;
            right: 6px;
            width: auto;
            min-height: 32px;
            padding: 0 8px;
            background: transparent;
            color: #313176;
            font-size: 12px;
        }
        .password-toggle:hover { background: #efeffb; }
        .message {
            margin: -12px 0 20px;
            padding: 10px 12px;
            border-radius: 6px;
            background: #fff2f0;
            color: #9c2c20;
            font-size: 14px;
            line-height: 1.45;
            text-align: left;
        }
        .message.success { background: #edf8ef; color: #256334; }
        .signup-note { margin: 0 0 20px; color: #687080; font-size: 13px; line-height: 1.5; }
        .meta-links { margin-top: 20px; display: grid; gap: 10px; }
        .switch-link, .home-link { display: inline-block; color: #313176; font-size: 14px; }
        .home-link { display: block; margin-top: 16px; color: #687080; text-decoration: none; }
        @media (max-width: 420px) { .login-card { padding: 32px 22px 26px; } }
    </style>
</head>
<body>
    <main class="login-card">
        <img class="login-logo" src="assets/img/logo-upn.png" alt="Logo UPN Veteran Yogyakarta">
        <h1><?php echo htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="description"><?php echo htmlspecialchars($deskripsi, ENT_QUOTES, 'UTF-8'); ?></p>

        <?php if ($pesan !== ''): ?>
            <div class="message<?php echo $pesan_sukses ? ' success' : ''; ?>" role="alert">
                <?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if ($aksi === 'verifikasi'): ?>
            <form method="post" action="login-mahasiswa.php?aksi=verifikasi">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="aksi" value="verifikasi">

                <label for="email_verif">Email Terdaftar</label>
                <input id="email_verif" name="email" type="email" maxlength="100"
                       placeholder="Masukkan email Anda" value="<?php echo htmlspecialchars($email_value, ENT_QUOTES, 'UTF-8'); ?>" required>

                <label for="kode_token">Kode Token (6 Digit)</label>
                <input id="kode_token" class="otp-input" name="kode_token" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                       placeholder="000000" required>

                <button type="submit">Verifikasi Akun</button>
            </form>
            <div class="meta-links">
                <a class="switch-link" href="login-mahasiswa.php?aksi=daftar">Kembali ke pendaftaran</a>
            </div>

        <?php elseif ($aksi === 'lupa_password'): ?>
            <form method="post" action="login-mahasiswa.php?aksi=lupa_password">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="aksi" value="lupa_password">

                <label for="email_lupa">Email Terdaftar</label>
                <input id="email_lupa" name="email" type="email" maxlength="100"
                       placeholder="Masukkan email akun Anda" value="<?php echo htmlspecialchars($email_value, ENT_QUOTES, 'UTF-8'); ?>" required>

                <button type="submit">Kirim Kode Token</button>
            </form>
            <div class="meta-links">
                <a class="switch-link" href="login-mahasiswa.php?aksi=reset_password">Sudah punya kode token? Reset password</a>
                <a class="switch-link" href="login-mahasiswa.php">Kembali ke login</a>
            </div>

        <?php elseif ($aksi === 'reset_password'): ?>
            <form method="post" action="login-mahasiswa.php?aksi=reset_password">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="aksi" value="reset_password">

                <label for="email_reset">Email Terdaftar</label>
                <input id="email_reset" name="email" type="email" maxlength="100"
                       placeholder="Masukkan email akun Anda" value="<?php echo htmlspecialchars($email_value, ENT_QUOTES, 'UTF-8'); ?>" required>

                <label for="kode_token_reset">Kode Token (6 Digit)</label>
                <input id="kode_token_reset" class="otp-input" name="kode_token" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                       placeholder="000000" required>

                <label for="password_baru">Password Baru</label>
                <div class="password-input-wrap">
                    <input id="password_baru" name="password" type="password" autocomplete="new-password"
                           placeholder="Minimal 8 karakter" minlength="8" maxlength="72" required>
                    <button class="password-toggle" type="button" data-target="password_baru" aria-label="Tampilkan password baru" aria-pressed="false">Tampilkan</button>
                </div>

                <label for="konfirmasi_password_baru">Konfirmasi Password Baru</label>
                <div class="password-input-wrap">
                    <input id="konfirmasi_password_baru" name="konfirmasi_password" type="password" autocomplete="new-password"
                           placeholder="Ulangi password baru" minlength="8" maxlength="72" required>
                    <button class="password-toggle" type="button" data-target="konfirmasi_password_baru" aria-label="Tampilkan konfirmasi password baru" aria-pressed="false">Tampilkan</button>
                </div>

                <button type="submit">Simpan Password Baru</button>
            </form>
            <div class="meta-links">
                <a class="switch-link" href="login-mahasiswa.php?aksi=lupa_password">Kirim ulang kode token</a>
                <a class="switch-link" href="login-mahasiswa.php">Kembali ke login</a>
            </div>

        <?php else: ?>
            <form method="post" action="login-mahasiswa.php<?php echo $aksi === 'daftar' ? '?aksi=daftar' : ''; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="aksi" value="<?php echo $aksi === 'daftar' ? 'daftar' : 'masuk'; ?>">

                <label for="nim">Username</label>
                <input id="nim" name="username" type="text" inputmode="numeric" pattern="[0-9]{1,9}" maxlength="9"
                       autocomplete="username" placeholder="Masukan NIM" value="<?php echo htmlspecialchars($nim_value, ENT_QUOTES, 'UTF-8'); ?>" required>

                <?php if ($aksi === 'daftar'): ?>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" maxlength="100"
                           placeholder="122xxxxxx@student.upnyk.ac.id" value="<?php echo htmlspecialchars($email_value, ENT_QUOTES, 'UTF-8'); ?>" required>
                <?php endif; ?>

                <label for="password">Password</label>
                <div class="password-input-wrap">
                    <input id="password" name="password" type="password" autocomplete="<?php echo $aksi === 'daftar' ? 'new-password' : 'current-password'; ?>"
                           placeholder="Masukkan password Anda" minlength="<?php echo $aksi === 'daftar' ? '8' : '1'; ?>" maxlength="72" required>
                    <button class="password-toggle" type="button" data-target="password" aria-label="Tampilkan password" aria-pressed="false">Tampilkan</button>
                </div>

                <?php if ($aksi === 'daftar'): ?>
                    <label for="konfirmasi_password">Konfirmasi Password</label>
                    <div class="password-input-wrap">
                        <input id="konfirmasi_password" name="konfirmasi_password" type="password" autocomplete="new-password"
                               placeholder="Ulangi password" minlength="8" maxlength="72" required>
                        <button class="password-toggle" type="button" data-target="konfirmasi_password" aria-label="Tampilkan konfirmasi password" aria-pressed="false">Tampilkan</button>
                    </div>
                    <p class="signup-note">Kode token verifikasi 6 digit akan dikirimkan ke email yang Anda daftarkan.</p>
                <?php endif; ?>

                <button type="submit"><?php echo $aksi === 'daftar' ? 'Buat Akun' : 'Masuk'; ?></button>
            </form>

            <div class="meta-links">
                <?php if ($aksi === 'daftar'): ?>
                    <a class="switch-link" href="login-mahasiswa.php">Sudah punya akun? Masuk</a>
                <?php else: ?>
                    <a class="switch-link" href="login-mahasiswa.php?aksi=lupa_password">Lupa password?</a>
                    <a class="switch-link" href="login-mahasiswa.php?aksi=daftar">Belum punya akun? Buat akun</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <a class="home-link" href="index.php">Kembali ke Beranda</a>
    </main>
    <script>
        document.querySelectorAll('.password-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.getAttribute('data-target'));
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                button.textContent = tampil ? 'Sembunyikan' : 'Tampilkan';
                button.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
                button.setAttribute('aria-pressed', tampil ? 'true' : 'false');
            });
        });
    </script>
</body>
</html>