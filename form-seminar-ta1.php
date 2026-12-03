<?php
include 'koneksi.php';

$pesan = '';
$tipe_pesan = '';
$berhasil_submit = false;
$daftar_dosen_wali = [];

// Mengambil daftar dosen secara dinamis dari database
$query_dosen_wali = mysqli_query($koneksi, "SELECT id, nama FROM dosen_wali ORDER BY id ASC");
if ($query_dosen_wali !== false) {
    while ($row_dosen = mysqli_fetch_assoc($query_dosen_wali)) {
        $daftar_dosen_wali[] = $row_dosen['nama'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = strtoupper(mysqli_real_escape_string($koneksi, $_POST['nama_mahasiswa']));
    $ttl = mysqli_real_escape_string($koneksi, $_POST['ttl']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nomor = mysqli_real_escape_string($koneksi, $_POST['nomor']);
    $judul = strtoupper(mysqli_real_escape_string($koneksi, $_POST['judul']));
    $nama_pembimbing = mysqli_real_escape_string($koneksi, $_POST['nama_pembimbing']);
    $tanggal_mulai_bimbingan = mysqli_real_escape_string($koneksi, $_POST['tanggal_mulai_bimbingan']);
    $tanggal_draft_setuju = mysqli_real_escape_string($koneksi, $_POST['tanggal_draft_setuju']);

    // Helper Upload File (Max 2MB / 2097152 bytes) dengan parameter ekstensi yang diizinkan
    function uploadFile($fileInput, $prefix, $nim, $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png']) {
        if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES[$fileInput]['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExtensions) && $_FILES[$fileInput]['size'] <= 2097152) {
                $namaBaru = $prefix . "_" . $nim . "_" . time() . "." . $ext;
                $tujuan = "assets/berkas/" . $namaBaru;
                if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $tujuan)) {
                    return $namaBaru;
                }
            }
        }
        return '';
    }

    $ktm = uploadFile('ktm', 'KTM', $nim, ['pdf', 'jpg', 'jpeg', 'png']);
    $setuju_seminar = uploadFile('setuju_seminar', 'FormSetuju', $nim, ['pdf', 'jpg', 'jpeg', 'png']);
    $transkrip_nilai_baru = uploadFile('transkrip_nilai_baru', 'Transkrip', $nim, ['pdf', 'jpg', 'jpeg', 'png']);
    $krp = uploadFile('krp', 'KRP', $nim, ['pdf', 'jpg', 'jpeg', 'png']);
    $bukti_draft = uploadFile('bukti_draft', 'BuktiDraft', $nim, ['jpg', 'jpeg', 'png']);
    $sertifikat_ilmiah = uploadFile('sertifikat_ilmiah', 'SertifIlmiah', $nim, ['pdf', 'jpg', 'jpeg', 'png']);
    $hasil_plagiarisme = uploadFile('hasil_plagiarisme', 'Plagiarisme', $nim, ['pdf']);
    $bukti_laporan_kp = uploadFile('bukti_laporan_kp', 'LaporanKP', $nim, ['pdf', 'jpg', 'jpeg', 'png']);

    if ($nim && $nama) {
        $query = "INSERT INTO pendaftaran_seminar_ta1 
                  (nim, nama_mahasiswa, ttl, nomor, judul, nama_pembimbing, tanggal_mulai_bimbingan, tanggal_draft_setuju, ktm, setuju_seminar, transkrip_nilai_baru, krp, bukti_draft, sertifikat_ilmiah, hasil_plagiarisme, bukti_laporan_kp) 
                  VALUES ('$nim', '$nama', '$ttl', '$nomor', '$judul', '$nama_pembimbing', '$tanggal_mulai_bimbingan', '$tanggal_draft_setuju', '$ktm', '$setuju_seminar', '$transkrip_nilai_baru', '$krp', '$bukti_draft', '$sertifikat_ilmiah', '$hasil_plagiarisme', '$bukti_laporan_kp')";

        if (mysqli_query($koneksi, $query)) {
            $pesan = "Pendaftaran Seminar Tugas Akhir - 1 berhasil dikirim!";
            $tipe_pesan = "success";
            $berhasil_submit = true;
        } else {
            $pesan = "Gagal menyimpan data ke database: " . mysqli_error($koneksi);
            $tipe_pesan = "danger";
        }
    } else {
        $pesan = "Mohon lengkapi data utama terlebih dahulu atau pastikan seluruh dokumen berformat sesuai dan berukuran maksimal 2 MB!";
        $tipe_pesan = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Seminar Tugas Akhir - 1 - Teknik Industri</title>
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

        /* Box Petunjuk Pengisian dengan Garis Merah di Sisi Kiri */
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
            font-weight: 500;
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

    <!-- NAVBAR START -->
    <?php include 'layout/navbar.php'; ?>
    <!-- NAVBAR END -->

    <!-- MAIN CONTENT START -->
    <main>
        <section id="title-content" class="title-content section">
            <div class="section-title">    
                <h1>PENDAFTARAN SEMINAR TUGAS AKHIR - 1</h1>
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
                            <a href="panduan-akademik.php" class="btn-back-custom">
                                Kembali
                            </a>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="form-container-box">
                        
                        <div class="petunjuk-box">
                            <b>Petunjuk Pengisian Form Pendaftaran Seminar Tugas Akhir -1 (TA):</b>
                            Mohon mengisi formulir ini dengan lengkap dan teliti sesuai dengan data akademik yang sebenarnya. Pastikan seluruh informasi yang dicantumkan sudah benar dan ukuran berkas maksimal 2 MB.
                        </div>

                        <?php if (!empty($pesan)): ?>
                            <div class="alert alert-danger">
                                <?= $pesan; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <!-- Nama Mahasiswa (Auto Uppercase) -->
                            <div class="form-row-mockup">
                                <label>Nama Mahasiswa</label>
                                <input type="text" class="input-mockup" name="nama_mahasiswa" style="text-transform: uppercase;" required placeholder="Masukkan Nama Lengkap">
                            </div>

                            <!-- Tempat dan Tanggal Lahir -->
                            <div class="form-row-mockup">
                                <label>Tempat dan Tanggal Lahir</label>
                                <input type="text" class="input-mockup" name="ttl" required placeholder="Contoh: Yogyakarta, 17 Agustus 2003">
                            </div>

                            <!-- Nomor Mahasiswa (NIM) -->
                            <div class="form-row-mockup">
                                <label>Nomor Induk Mahasiswa (NIM)</label>
                                <input type="text" class="input-mockup" name="nim" maxlength="9" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 9)" required placeholder="Masukkan NIM">
                            </div>

                            <!-- Nomor WhatsApp -->
                            <div class="form-row-mockup">
                                <label>Nomor WhatsApp</label>
                                <input type="text" class="input-mockup" name="nomor" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13)" required placeholder="Contoh: 081234567890">
                            </div>

                            <!-- Judul TA-1 (Auto Uppercase) -->
                            <div class="form-row-mockup align-top">
                                <label>Judul TA-1</label>
                                <textarea class="input-mockup" name="judul" style="text-transform: uppercase;" required placeholder="Masukkan Judul Tugas Akhir 1"></textarea>
                            </div>

                            <!-- Nama Pembimbing TA (Dropdown dari database) -->
                            <div class="form-row-mockup">
                                <label>Nama Pembimbing TA</label>
                                <select class="input-mockup" name="nama_pembimbing" required>
                                    <option value="" disabled selected>Pilih Dosen Pembimbing</option>
                                    <?php foreach ($daftar_dosen_wali as $dosen): ?>
                                        <option value="<?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Tanggal Mulai Bimbingan -->
                            <div class="form-row-mockup">
                                <label>Tanggal Mulai Bimbingan</label>
                                <input type="date" class="input-mockup" name="tanggal_mulai_bimbingan" required>
                            </div>

                            <!-- Tanggal draft TA-1 disetujui -->
                            <div class="form-row-mockup">
                                <label>Tanggal draft TA-1 disetujui untuk diseminarkan</label>
                                <input type="date" class="input-mockup" name="tanggal_draft_setuju" required>
                            </div>

                            <!-- Kartu Mahasiswa -->
                            <div class="form-row-mockup align-top">
                                <label>Kartu Tanda Mahasiswa (KTM)</label>
                                <div>
                                    <input type="file" class="input-mockup" name="ktm" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file yang didukung: PDF atau image. Maks 2 MB.</span>
                                </div>
                            </div>

                            <!-- Form Persetujuan Seminar -->
                            <div class="form-row-mockup align-top">
                                <label>Form Persetujuan Seminar TA-1 oleh Pembimbing</label>
                                <div>
                                    <input type="file" class="input-mockup" name="setuju_seminar" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file yang didukung: PDF atau image. Maks 2 MB.</span>
                                </div>
                            </div>

                            <!-- Transkrip Nilai Terbaru -->
                            <div class="form-row-mockup align-top">
                                <label>Transkrip Nilai Terbaru</label>
                                <div>
                                    <input type="file" class="input-mockup" name="transkrip_nilai_baru" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file yang didukung: PDF, drawing, atau image. Maks 2 MB.</span>
                                </div>
                            </div>

                            <!-- Kartu Rencana Pendidikan (KRP) -->
                            <div class="form-row-mockup align-top">
                                <label>Kartu Rencana Pendidikan (KRP)</label>
                                <div>
                                    <input type="file" class="input-mockup" name="krp" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file yang didukung: PDF, drawing, atau image. Maks 2 MB.</span>
                                </div>
                            </div>

                            <!-- Bukti pengumpulan draft -->
                            <div class="form-row-mockup align-top">
                                <label>Bukti pengumpulan 4 eksemplar draft TA-1 di Jurusan (Foto dari daftar nama pengumpulan draft TA-1)</label>
                                <div>
                                    <input type="file" class="input-mockup" name="bukti_draft" accept=".jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file yang didukung: image. Maks 2 MB.</span>
                                </div>
                            </div>

                            <!-- Sertifikat pertemuan ilmiah -->
                            <div class="form-row-mockup align-top">
                                <label>Sertifikat keikutsertaan dalam pertemuan ilmiah (1 file, minimal 3 sertifikat yang berbeda)</label>
                                <div>
                                    <input type="file" class="input-mockup" name="sertifikat_ilmiah" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file yang didukung: PDF atau image. Maks 2 MB.</span>
                                </div>
                            </div>

                            <!-- Hasil pengecekan plagiarisme -->
                            <div class="form-row-mockup align-top">
                                <label>Hasil pengecekan/pemeriksaan plagiarisme (turnitin, dll)</label>
                                <div>
                                    <input type="file" class="input-mockup" name="hasil_plagiarisme" accept=".pdf" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file yang didukung: PDF. Maks 2 MB.</span>
                                </div>
                            </div>

                            <!-- Bukti laporan KP -->
                            <div class="form-row-mockup align-top">
                                <label>Bukti telah mengumpulkan Laporan Kerja Praktik di Perpustakaan</label>
                                <div>
                                    <input type="file" class="input-mockup" name="bukti_laporan_kp" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="sub-label-text">Upload 1 file yang didukung: PDF atau image. Maks 2 MB.</span>
                                </div>
                            </div>

                            <!-- TOMBOL ACTION -->
                            <div class="form-actions-mockup">
                                <a href="panduan-akademik.php" class="btn-back-custom">Kembali</a>
                                <button type="submit" class="btn-submit-mockup">Submit</button>
                            </div>

                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </section>
    </main>
    <!-- MAIN CONTENT END -->

    <!-- FOOTER START -->
    <?php include 'layout/footer.php'; ?>
    <!-- FOOTER END -->
</body>
</html>