<?php

include 'koneksi.php';

$pesan = '';
$tipe_pesan = '';
$berhasil_submit = false;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $nama = trim($_POST['nama_mahasiswa'] ?? '');
    $npm = trim($_POST['npm'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $judul_ta = trim($_POST['judul_ta'] ?? '');
    $ipk = (float) ($_POST['ipk'] ?? 0);
    $kbk = trim($_POST['bidang_kajian'] ?? '');

    // Helper Upload File Tunggal (PDF Max 2MB / 2097152 bytes)
    function uploadSingleFile($fileInput, $prefix, $npm, $wajib = true) {
        if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES[$fileInput]['name'], PATHINFO_EXTENSION));
            if ($ext === 'pdf' && $_FILES[$fileInput]['size'] <= 2097152) {
                $namaBaru = $prefix . "_" . $npm . "_" . time() . "." . $ext;
                $tujuan = "assets/berkas/" . $namaBaru;
                if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $tujuan)) {
                    return $namaBaru;
                }
            }
        }
        return $wajib ? '' : null; 
    }

    // Helper Upload Multiple Files (Max 5 PDF, Max 2MB per file)
    function uploadMultipleFiles($fileInput, $prefix, $npm) {
        $uploadedFiles = [];
        if (isset($_FILES[$fileInput])) {
            $totalFiles = count($_FILES[$fileInput]['name']);
            $limit = min($totalFiles, 5);

            for ($i = 0; $i < $limit; $i++) {
                if ($_FILES[$fileInput]['error'][$i] === 0) {
                    $ext = strtolower(pathinfo($_FILES[$fileInput]['name'][$i], PATHINFO_EXTENSION));
                    if ($ext === 'pdf' && $_FILES[$fileInput]['size'][$i] <= 2097152) {
                        $namaBaru = $prefix . "_" . ($i + 1) . "_" . $npm . "_" . time() . "." . $ext;
                        $tujuan = "assets/berkas/" . $namaBaru;
                        if (move_uploaded_file($_FILES[$fileInput]['tmp_name'][$i], $tujuan)) {
                            $uploadedFiles[] = $namaBaru;
                        }
                    }
                }
            }
        }
        return implode(',', $uploadedFiles);
    }

    $file_transkrip = uploadSingleFile('transkrip_nilai', 'Transkrip', $npm, true);
    $file_krp = uploadSingleFile('krp', 'KRP', $npm, true);
    $file_sertif_kkl = uploadSingleFile('sertif_kkl', 'SertifKKL', $npm, false); // Opsional
    $file_sertifikat_kp = uploadSingleFile('sertifikat_kp', 'SertifikatKP', $npm, true);
    $file_sertif_ilmiah = uploadMultipleFiles('sertifikat_ilmiah', 'SertifIlmiah', $npm);
    $file_sinopsis = uploadSingleFile('sinopsis', 'SinopsisTA', $npm, true);

    // Validasi file wajib diisi
    if (
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $no_hp !== '' &&
        $judul_ta !== '' &&
        $kbk !== '' &&
        $file_transkrip &&
        $file_krp &&
        $file_sertifikat_kp &&
        $file_sertif_ilmiah &&
        $file_sinopsis
    ) {
        try {
            $query = "INSERT INTO pengajuan_pembimbing_ta
                      (nim, nama_mahasiswa, email, no_hp, judul_ta, ipk, transkrip_nilai, krp, sertif_kkl, sertifikat_kp, sertif_ilmiah, bidang_kbk, sinopsis)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param(
                $stmt,
                'sssssdsssssss',
                $npm,
                $nama,
                $email,
                $no_hp,
                $judul_ta,
                $ipk,
                $file_transkrip,
                $file_krp,
                $file_sertif_kkl,
                $file_sertifikat_kp,
                $file_sertif_ilmiah,
                $kbk,
                $file_sinopsis
            );
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Pengajuan Dosen Pembimbing Tugas Akhir (TA) berhasil dikirim!";
            $tipe_pesan = "success";
            $berhasil_submit = true;
        } catch (mysqli_sql_exception $e) {
            $pesan = "Gagal menyimpan ke database: " . $e->getMessage();
            $tipe_pesan = "danger";
        }
    } else {
        $pesan = !filter_var($email, FILTER_VALIDATE_EMAIL)
            ? "Masukkan alamat email yang valid."
            : "Pastikan seluruh kolom wajib diisi serta semua berkas wajib berformat .PDF dan berukuran maksimal 2 MB.";
        $tipe_pesan = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Dosen Pembimbing TA - Teknik Industri</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/img/logo-upn.png" rel="icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        .form-container-box { 
            background: #ffffff; 
            padding: 35px; 
            border-radius: 12px; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.08); 
            margin-top: 20px; 
            margin-bottom: 40px; 
        }

        /* Box Petunjuk Pengisian dengan Aksen Garis Merah di Kiri */
        .petunjuk-box {
            background-color: #fce8e6;
            border-radius: 4px 8px 8px 4px;
            border-left: 5px solid #e74c3c;
            color: #333;
            padding: 16px 20px;
            margin-bottom: 30px;
            font-size: 13px;
            line-height: 1.6;
        }
        .petunjuk-box b {
            font-size: 14px;
            display: block;
            margin-bottom: 6px;
            color: #000;
        }

        /* Layout Form Menyamping */
        .form-row-mockup {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 20px;
            align-items: center;
            margin-bottom: 18px;
        }
        .form-row-mockup.align-top {
            align-items: flex-start;
        }
        .form-row-mockup label {
            font-size: 13px;
            font-weight: 700;
            color: #000;
            line-height: 1.4;
        }

        /* Sub Label Text Warna Merah di Bawah Input */
        .sub-label-text {
            font-size: 11px;
            color: #e74c3c;
            margin-top: 4px;
            display: block;
            font-weight: 500;
        }

        /* Input Style (Background Abu-Abu Terang) */
        .input-mockup {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e0e0e0;
            background-color: #f2f2f2;
            border-radius: 4px;
            font-size: 13px;
            box-sizing: border-box;
            transition: 0.2s;
        }
        .input-mockup::placeholder {
            color: #888888;
        }
        .input-mockup:focus {
            background-color: #fff;
            border-color: #58b0f3;
            outline: none;
        }
        textarea.input-mockup {
            height: 100px;
            resize: vertical;
        }

        /* Tombol Aksi */
        .form-actions-mockup {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
        }
        .btn-submit-mockup {
            background-color: #10a352;
            color: #ffffff;
            padding: 10px 32px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: 0.2s;
        }
        .btn-submit-mockup:hover {
            background-color: #0d8a44;
        }

        .btn-back-custom { 
            background-color: #6c757d; 
            color: #fff; 
            padding: 10px 25px; 
            border-radius: 4px; 
            text-decoration: none; 
            font-weight: bold; 
            font-size: 14px; 
            display: inline-block; 
            transition: 0.2s;
        }
        .btn-back-custom:hover {
            background-color: #5a6268;
            color: #fff;
        }

        .alert-custom-success { 
            background-color: #d4edda; 
            color: #155724; 
            padding: 20px; 
            border-radius: 8px; 
            margin: 20px auto; 
            max-width: 700px; 
            border: 1px solid #c3e6cb; 
            text-align: center; 
        }
        .alert-danger { 
            padding: 15px; 
            border-radius: 6px; 
            margin-bottom: 20px; 
            background-color: #f8d7da; 
            color: #721c24; 
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .form-row-mockup {
                grid-template-columns: 1fr;
                gap: 6px;
            }
            .form-actions-mockup {
                flex-direction: column-reverse;
                gap: 15px;
            }
            .form-actions-mockup a,
            .form-actions-mockup button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div id="preloader"></div>
    <?php include 'layout/navbar.php'; ?>

    <main>
        <section id="title-content" class="title-content section">
            <div class="section-title">    
                <h1>PENGAJUAN DOSEN PEMBIMBING TA</h1>
            </div>
        </section>

        <section id="main-content" class="main-content section">
            <div class="list-item" style="max-width: 900px; margin: 0 auto;">
                
                <?php if ($berhasil_submit): ?>
                    <div style="padding: 40px 0;">
                        <div class="alert-custom-success">
                            <i class="fa fa-check-circle" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                            <?= $pesan; ?>
                        </div>
                        <div style="text-align: center; margin-top: 30px;">
                            <a href="panduan-akademik.php#tugas-akhir" class="btn-back-custom">Kembali</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="form-container-box">

                        <div class="petunjuk-box">
                            <b>Petunjuk Pengisian Form Pengajuan Dosen Pembimbing Tugas Akhir (TA)</b>
                            Mohon mengisi formulir ini dengan lengkap dan teliti sesuai dengan data akademik yang sebenarnya. Pastikan seluruh informasi telah sesuai sebelum melakukan submit.
                        </div>

                        <?php if (!empty($pesan)): ?>
                            <div class="alert alert-danger">
                                <?= $pesan; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <div class="form-row-mockup">
                                <label>Email</label>
                                <input type="email" class="input-mockup" name="email" required placeholder="Masukkan email aktif">
                            </div>

                            <div class="form-row-mockup">
                                <label>Nama Mahasiswa</label>
                                <input type="text" class="input-mockup" name="nama_mahasiswa" required placeholder="Masukkan Nama Lengkap">
                            </div>

                            <div class="form-row-mockup">
                                <label>Nomor Induk Mahasiswa (NIM)</label>
                                <input type="text" class="input-mockup" name="npm" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required placeholder="Masukkan NIM">
                            </div>

                            <div class="form-row-mockup">
                                <label>Nomor Telepon</label>
                                <input type="text" class="input-mockup" name="no_hp" required placeholder="Contoh: 085123456789">
                            </div>

                            <div class="form-row-mockup align-top">
                                <label>Judul TA</label>
                                <textarea class="input-mockup" name="judul_ta" rows="3" required placeholder="Masukkan judul Tugas Akhir"></textarea>
                            </div>

                            <div class="form-row-mockup">
                                <label>IPK</label>
                                <input type="number" step="0.01" min="0.00" max="4.00" class="input-mockup" name="ipk" required placeholder="Contoh: 3.50">
                            </div>

                            <div class="form-row-mockup align-top">
                                <label>Transkrip Nilai</label>
                                <div>
                                    <input type="file" class="input-mockup" name="transkrip_nilai" accept=".pdf" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file PDF. Maks 2 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup align-top">
                                <label>Kartu Rencana Pendidikan (KRP)</label>
                                <div>
                                    <input type="file" class="input-mockup" name="krp" accept=".pdf" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file PDF. Maks 2 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup align-top">
                                <label>Sertifikat Kuliah Kerja Lapangan (KKL)</label>
                                <div>
                                    <input type="file" class="input-mockup" name="sertif_kkl" accept=".pdf" style="padding: 6px;">
                                    <span class="sub-label-text">Jika sudah ada. Maks 2 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup align-top">
                                <label>Sertifikat Kerja Praktik</label>
                                <div>
                                    <input type="file" class="input-mockup" name="sertifikat_kp" accept=".pdf" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file PDF. Maks 2 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup align-top">
                                <label>Sertifikat keikutsertaan kegiatan pertemuan ilmiah</label>
                                <div>
                                    <input type="file" class="input-mockup" name="sertifikat_ilmiah[]" accept=".pdf" multiple required style="padding: 6px;">
                                    <span class="sub-label-text">Upload maksimum 5 file PDF. Maks 2 MB per file.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <label>Bidang Kajian Tugas Akhir yang diminati</label>
                                <select class="input-mockup" name="bidang_kajian" required>
                                    <option value="" disabled selected>Pilih Bidang Kajian (KBK)</option>
                                    <option value="Rekayasa Sistem Produksi dan Optimasi Industri (SPOI)">Rekayasa Sistem Produksi dan Optimasi Industri (SPOI)</option>
                                    <option value="Rekayasa Perancangan Sistem Industri dan Ergonomi (PSIE)">Rekayasa Perancangan Sistem Industri dan Ergonomi (PSIE)</option>
                                    <option value="Rekayasa Kualitas Proses dan Desain Produk (KPDP)">Rekayasa Kualitas Proses dan Desain Produk (KPDP)</option>
                                    <option value="Rekayasa Rantai Pasok dan Tekno Ekonomi (RPTE)">Rekayasa Rantai Pasok dan Tekno Ekonomi (RPTE)</option>
                                </select>
                            </div>

                            <div class="form-row-mockup align-top">
                                <label>Ringkasan permasalahan yang akan dikaji (Sinopsis)</label>
                                <div>
                                    <input type="file" class="input-mockup" name="sinopsis" accept=".pdf" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file PDF. Maks 2 MB.</span>
                                </div>
                            </div>

                            <div class="form-actions-mockup">
                                <a href="panduan-akademik.php#tugas-akhir" class="btn-back-custom">Kembali</a>
                                <button type="submit" class="btn-submit-mockup">Submit</button>
                            </div>

                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </section>
    </main>

    <?php include 'layout/footer.php'; ?>
</body>
</html>