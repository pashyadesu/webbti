<?php
include 'koneksi.php';

$pesan = '';
$tipe_pesan = '';
$berhasil_submit = false;
$daftar_dosen_wali = [];
$query_dosen_wali = mysqli_query($koneksi, "SELECT nama FROM dosen_wali ORDER BY nama ASC");

if ($query_dosen_wali === false) {
    $pesan = 'Gagal memuat daftar dosen wali: ' . mysqli_error($koneksi);
    $tipe_pesan = 'danger';
} else {
    while ($row_dosen_wali = mysqli_fetch_assoc($query_dosen_wali)) {
        $daftar_dosen_wali[] = $row_dosen_wali['nama'];
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $query_dosen_wali !== false) {
    $email                  = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nama_mahasiswa         = mysqli_real_escape_string($koneksi, $_POST['nama_mahasiswa']);
    $nim                    = mysqli_real_escape_string($koneksi, $_POST['no_mahasiswa']);
    $no_hp                  = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $tgl_mulai_bimbingan    = mysqli_real_escape_string($koneksi, $_POST['tanggal_mulai_bimbingan']);
    $tgl_acc_seminar        = mysqli_real_escape_string($koneksi, $_POST['tanggal_acc_seminar']);
    $judul_kp               = mysqli_real_escape_string($koneksi, $_POST['judul_tugas_khusus_kp']);
    $nama_perusahaan        = mysqli_real_escape_string($koneksi, $_POST['nama_perusahaan']);
    $alamat_perusahaan      = mysqli_real_escape_string($koneksi, $_POST['alamat_perusahaan']);
    $nama_dosen_pembimbing_input = trim($_POST['nama_dosen_pembimbing'] ?? '');
    $dosen_pembimbing       = mysqli_real_escape_string($koneksi, $nama_dosen_pembimbing_input);
    $nilai_dari_perusahaan  = mysqli_real_escape_string($koneksi, $_POST['nilai_dari_perusahaan']);

    if (!in_array($nama_dosen_pembimbing_input, $daftar_dosen_wali, true)) {
        $pesan = 'Silakan pilih nama dosen pembimbing dari daftar dosen wali.';
        $tipe_pesan = 'danger';
    } else {
    // Helper Upload File Tunggal (PDF/JPG/PNG Max 5MB = 5242880 bytes)
    function uploadBerkasSeminar($fileInput, $prefix, $nim) {
        if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES[$fileInput]['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            if (in_array($ext, $allowed) && $_FILES[$fileInput]['size'] <= 5242880) {
                if (!is_dir('assets/berkas')) {
                    mkdir('assets/berkas', 0777, true);
                }
                $namaBaru = $prefix . "_" . $nim . "_" . time() . "_" . rand(100, 999) . "." . $ext;
                $tujuan = "assets/berkas/" . $namaBaru;
                if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $tujuan)) {
                    return $namaBaru;
                }
            }
        }
        return '';
    }

    // Proses Upload Seluruh Berkas Wajib
    $scan_krp                 = uploadBerkasSeminar('scan_krp', 'KRP_SemKP', $nim);
    $scan_transkrip           = uploadBerkasSeminar('scan_transkrip', 'Transkrip_SemKP', $nim);
    $scan_ktm                 = uploadBerkasSeminar('scan_ktm', 'KTM_SemKP', $nim);
    $scan_surat_penerimaan_kp = uploadBerkasSeminar('scan_surat_penerimaan_kp', 'SuratPenerimaan_SemKP', $nim);
    $scan_nilai_perusahaan    = uploadBerkasSeminar('scan_nilai_perusahaan', 'NilaiPerusahaan_SemKP', $nim);
    $scan_surat_penunjukan_dospem = uploadBerkasSeminar('scan_surat_penunjukan_dospem', 'SuratDospem_SemKP', $nim);
    $scan_bukti_acc_seminar   = uploadBerkasSeminar('scan_bukti_acc_seminar', 'ACC_SemKP', $nim);
    $form_mengikuti_seminar_kp = uploadBerkasSeminar('form_mengikuti_seminar_kp', 'FormIkut_SemKP', $nim);

    // Validasi Seluruh File Berkas Wajib Diunggah
    if (
        !empty($scan_krp) && !empty($scan_transkrip) && !empty($scan_ktm) &&
        !empty($scan_surat_penerimaan_kp) && !empty($scan_nilai_perusahaan) &&
        !empty($scan_surat_penunjukan_dospem) && !empty($scan_bukti_acc_seminar) &&
        !empty($form_mengikuti_seminar_kp)
    ) {
        // Query Insert ke tabel pendaftaran_seminar_kp
        $query = "INSERT INTO pendaftaran_seminar_kp (
                    email, nama_mahasiswa, nim, no_hp, 
                    tgl_mulai_bimbingan, tgl_acc_seminar, judul_kp, 
                    nama_perusahaan, alamat_perusahaan, dosen_pembimbing, nilai_dari_perusahaan,
                    scan_krp, scan_transkrip, scan_ktm, scan_surat_penerimaan_kp,
                    scan_nilai_perusahaan, scan_surat_penunjukan_dospem, scan_bukti_acc_seminar, 
                    form_mengikuti_seminar_kp, status
                  ) VALUES (
                    '$email', '$nama_mahasiswa', '$nim', '$no_hp', 
                    '$tgl_mulai_bimbingan', '$tgl_acc_seminar', '$judul_kp', 
                    '$nama_perusahaan', '$alamat_perusahaan', '$dosen_pembimbing', '$nilai_dari_perusahaan',
                    '$scan_krp', '$scan_transkrip', '$scan_ktm', '$scan_surat_penerimaan_kp',
                    '$scan_nilai_perusahaan', '$scan_surat_penunjukan_dospem', '$scan_bukti_acc_seminar', 
                    '$form_mengikuti_seminar_kp', 'Pending'
                  )";

        if (mysqli_query($koneksi, $query)) {
            $pesan = "Pendaftaran Seminar Kerja Praktik (KP) berhasil dikirim!";
            $tipe_pesan = "success";
            $berhasil_submit = true;
        } else {
            $pesan = "Gagal menyimpan ke database: " . mysqli_error($koneksi);
            $tipe_pesan = "danger";
        }
    } else {
        $pesan = "Gagal mengunggah berkas! Pastikan semua berkas wajib diunggah dengan format .PDF/.JPG/.PNG dan ukuran maksimal 5 MB per file.";
        $tipe_pesan = "danger";
    }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Seminar KP - Teknik Industri</title>
    <!-- CSS Utama & Assets Website -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/form-confirmation.css" rel="stylesheet">
    <link href="assets/img/logo-upn.png" rel="icon">
    <!-- Font Awesome Icons -->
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

        /* Box Petunjuk Pengisian dengan Garis Merah di Sebelah Kiri */
        .petunjuk-box {
            background-color: #fce8e6;
            border-left: 5px solid #d9534f;
            border-radius: 4px;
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

        /* Layout Form Menyamping Sesuai Mockup */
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
        .form-row-mockup label span.req {
            color: red;
        }

        /* Input Style Sesuai Mockup (Background Abu-Abu Terang) */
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
        .input-mockup:focus {
            background-color: #fff;
            border-color: #58b0f3;
            outline: none;
        }
        textarea.input-mockup {
            height: 100px;
            resize: vertical;
        }

        .file-hint {
            color: red;
            font-size: 11px;
            margin-top: 4px;
            display: block;
        }

        /* Tombol Aksi (Submit & Kembali) - Bentuk Persegi Panjang */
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

    <!-- NAVBAR INTEGRASI SAMAN -->
    <?php include 'layout/navbar.php'; ?>

    <main>
        <section id="title-content" class="title-content section">
            <div class="section-title">    
                <h1>PENDAFTARAN SEMINAR KERJA PRAKTIK</h1>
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
                            <a href="panduan-akademik.php" class="btn-back-custom">Kembali</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="form-container-box">

                        <!-- Box Petunjuk Pengisian Mockup -->
                        <div class="petunjuk-box">
                            <b>Petunjuk Pengisian Form Pendaftaran Seminar Kerja Praktik (KP)</b>
                            Mohon mengisi formulir ini dengan lengkap dan teliti sesuai dengan data yang sebenarnya. Pastikan seluruh informasi yang dicantumkan telah sesuai dengan data akademik dan dokumen pendukung yang dimiliki. Periksa kembali setiap jawaban sebelum mengirimkan formulir untuk menghindari kesalahan dalam proses pendaftaran Seminar Kerja Praktik.
                        </div>

                        <?php if (!empty($pesan)): ?>
                            <div class="alert alert-danger">
                                <?= $pesan; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data" data-confirm-message="Pastikan seluruh data dan berkas yang Anda isi sudah benar. Apakah Anda yakin ingin mengirim pendaftaran seminar KP?">
                            
                            <!-- Email -->
                            <div class="form-row-mockup">
                                <label>Email<span class="req"></span></label>
                                <input type="email" class="input-mockup" name="email" required placeholder="Masukkan Email Aktif">
                            </div>

                            <!-- Nama Mahasiswa -->
                            <div class="form-row-mockup">
                                <label>Nama Mahasiswa<span class="req"></span></label>
                                <input type="text" class="input-mockup" name="nama_mahasiswa" required placeholder="Masukkan Nama Lengkap">
                            </div>

                            <!-- No Mahasiswa -->
                            <div class="form-row-mockup">
                                <label>Nomor Induk Mahasiswa (NIM)<span class="req"></span></label>
                                <input type="text" class="input-mockup" name="no_mahasiswa" required placeholder="Masukkan NIM Mahasiswa">
                            </div>

                            <!-- Nomor Telepon -->
                            <div class="form-row-mockup">
                                <label>Nomor Telepon<span class="req"></span></label>
                                <input type="tel" class="input-mockup" name="no_telp" required placeholder="Masukkan No. Handphone/WhatsApp">
                            </div>

                            <!-- Tanggal Mulai Bimbingan -->
                            <div class="form-row-mockup">
                                <label>Tanggal Mulai Bimbingan<span class="req"></span></label>
                                <input type="date" class="input-mockup" name="tanggal_mulai_bimbingan" required>
                            </div>

                            <!-- Tanggal ACC Seminar -->
                            <div class="form-row-mockup">
                                <label>Tanggal ACC Seminar<span class="req"></span></label>
                                <input type="date" class="input-mockup" name="tanggal_acc_seminar" required>
                            </div>

                            <!-- Judul Tugas Khusus KP -->
                            <div class="form-row-mockup align-top">
                                <label>Judul Tugas Khusus KP<span class="req"></span></label>
                                <textarea class="input-mockup" name="judul_tugas_khusus_kp" required placeholder="Masukkan Judul Laporan KP"></textarea>
                            </div>

                            <!-- Nama Perusahaan -->
                            <div class="form-row-mockup">
                                <label>Nama Perusahaan<span class="req"></span></label>
                                <input type="text" class="input-mockup" name="nama_perusahaan" required placeholder="Masukkan Nama Perusahaan Tempat KP">
                            </div>

                            <!-- Alamat Perusahaan -->
                            <div class="form-row-mockup">
                                <label>Alamat Perusahaan<span class="req"></span></label>
                                <input type="text" class="input-mockup" name="alamat_perusahaan" required placeholder="Masukkan Alamat Perusahaan">
                            </div>

                            <!-- Nama Dosen Pembimbing dari daftar dosen wali -->
                            <div class="form-row-mockup">
                                <label>Nama Dosen Pembimbing<span class="req"></span></label>
                                <select class="input-mockup" name="nama_dosen_pembimbing" required>
                                    <option value="" disabled selected>Pilih Dosen Pembimbing</option>
                                    <?php foreach ($daftar_dosen_wali as $nama_dosen_wali) {
                                        $nama_dosen_wali_aman = htmlspecialchars($nama_dosen_wali, ENT_QUOTES, 'UTF-8');
                                        echo "<option value=\"{$nama_dosen_wali_aman}\">{$nama_dosen_wali_aman}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Nilai Dari Perusahaan -->
                            <div class="form-row-mockup">
                                <label>Nilai Dari Perusahaan<span class="req"></span></label>
                                <input type="text" class="input-mockup" name="nilai_dari_perusahaan" required placeholder="Contoh: A / 85 / Sangat Baik">
                            </div>

                            <!-- Scan KRP -->
                            <div class="form-row-mockup align-top">
                                <label>Scan KRP<span class="req"></span></label>
                                <div>
                                    <input type="file" class="input-mockup" name="scan_krp" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 5 MB.</span>
                                </div>
                            </div>

                            <!-- Scan Transkrip Nilai Terbaru -->
                            <div class="form-row-mockup align-top">
                                <label>Scan Transkrip Nilai Terbaru<span class="req"></span></label>
                                <div>
                                    <input type="file" class="input-mockup" name="scan_transkrip" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 5 MB.</span>
                                </div>
                            </div>

                            <!-- Scan KTM -->
                            <div class="form-row-mockup align-top">
                                <label>Scan KTM<span class="req"></span></label>
                                <div>
                                    <input type="file" class="input-mockup" name="scan_ktm" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 5 MB.</span>
                                </div>
                            </div>

                            <!-- Scan Surat Tanda Penerimaan KP dari Perusahaan -->
                            <div class="form-row-mockup align-top">
                                <label>Scan Surat Tanda Penerimaan KP dari Perusahaan<span class="req"></span></label>
                                <div>
                                    <input type="file" class="input-mockup" name="scan_surat_penerimaan_kp" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 5 MB.</span>
                                </div>
                            </div>

                            <!-- Scan Nilai dari Perusahaan -->
                            <div class="form-row-mockup align-top">
                                <label>Scan Nilai dari Perusahaan<span class="req"></span></label>
                                <div>
                                    <input type="file" class="input-mockup" name="scan_nilai_perusahaan" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 5 MB.</span>
                                </div>
                            </div>

                            <!-- Scan Surat Pertunjukan Dosen Pembimbing KP -->
                            <div class="form-row-mockup align-top">
                                <label>Scan Surat Pertunjukan Dosen Pembimbing KP<span class="req"></span></label>
                                <div>
                                    <input type="file" class="input-mockup" name="scan_surat_penunjukan_dospem" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 5 MB.</span>
                                </div>
                            </div>

                            <!-- Scan Bukti Persetujuan Seminar oleh Dosen Pembimbing -->
                            <div class="form-row-mockup align-top">
                                <label>Scan Bukti Persetujuan Seminar oleh Dosen Pembimbing<span class="req"></span></label>
                                <div>
                                    <input type="file" class="input-mockup" name="scan_bukti_acc_seminar" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 5 MB.</span>
                                </div>
                            </div>

                            <!-- Form Mengikuti Seminar KP -->
                            <div class="form-row-mockup align-top">
                                <label>Form Mengikuti Seminar KP<span class="req"></span></label>
                                <div>
                                    <input type="file" class="input-mockup" name="form_mengikuti_seminar_kp" accept=".pdf,.jpg,.jpeg,.png" required style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 5 MB.</span>
                                </div>
                            </div>

                            <!-- Tombol Aksi (Kembali & Submit) -->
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

    <!-- FOOTER INTEGRASI SAMAN -->
    <?php include 'layout/footer.php'; ?>
    <script src="assets/js/form-confirmation.js"></script>
</body>
</html>