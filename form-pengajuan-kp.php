<?php
include 'koneksi.php';

$pesan = '';
$tipe_pesan = '';
$berhasil_submit = false;
$daftar_dosen_wali = [];
$query_daftar_dosen_wali = mysqli_query($koneksi, "SELECT nama FROM dosen_wali ORDER BY nama ASC");

if ($query_daftar_dosen_wali === false) {
    $pesan = 'Gagal memuat daftar dosen wali: ' . mysqli_error($koneksi);
    $tipe_pesan = 'danger';
} else {
    while ($row_dosen_wali = mysqli_fetch_assoc($query_daftar_dosen_wali)) {
        $daftar_dosen_wali[] = $row_dosen_wali['nama'];
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $query_daftar_dosen_wali !== false) {
    $dosen_pilihan     = trim($_POST['dosen_pilihan'] ?? '');
    $dosen_alternatif  = trim($_POST['dosen_alternatif'] ?? '');
    $nama_perusahaan   = trim($_POST['nama_perusahaan'] ?? '');
    $no_surat          = trim($_POST['no_surat'] ?? '');
    $gambaran_alur     = trim($_POST['gambaran_singkat_alur_produksi'] ?? '');
    $produk_diproduksi = trim($_POST['produk_yang_diproduksi'] ?? '');
    $tanggal_mulai     = trim($_POST['tanggal_mulai'] ?? '');
    $tanggal_selesai   = trim($_POST['tanggal_selesai'] ?? '');
    $tanggal_mulai_obj = DateTime::createFromFormat('!Y-m-d', $tanggal_mulai);
    $tanggal_selesai_obj = DateTime::createFromFormat('!Y-m-d', $tanggal_selesai);
    
    // Validasi backend: Dosen Pilihan & Alternatif tidak boleh sama
    if (
        (!empty($dosen_pilihan) && !empty($dosen_alternatif) && $dosen_pilihan === $dosen_alternatif) ||
        (!empty($dosen_pilihan) && !in_array($dosen_pilihan, $daftar_dosen_wali, true)) ||
        (!empty($dosen_alternatif) && !in_array($dosen_alternatif, $daftar_dosen_wali, true))
    ) {
        $pesan = "Pastikan dosen utama dan alternatif berasal dari daftar dosen wali, serta pilih dosen yang berbeda.";
        $tipe_pesan = "danger";
    } elseif (
        !empty($tanggal_mulai) && !empty($tanggal_selesai) && (
            !$tanggal_mulai_obj ||
            !$tanggal_selesai_obj ||
            $tanggal_mulai_obj->format('Y-m-d') !== $tanggal_mulai ||
            $tanggal_selesai_obj->format('Y-m-d') !== $tanggal_selesai ||
            $tanggal_mulai > $tanggal_selesai
        )
    ) {
        $pesan = "Tanggal mulai dan tanggal selesai tidak valid. Tanggal selesai harus sama atau setelah tanggal mulai.";
        $tipe_pesan = "danger";
    } else {
        $nama_mhs_1 = trim($_POST['nama_mahasiswa_1'] ?? '');
        $nim_mhs_1  = trim($_POST['nim_mahasiswa_1'] ?? '');
        $nama_mhs_2 = trim($_POST['nama_mahasiswa_2'] ?? '');
        $nim_mhs_2  = trim($_POST['nim_mahasiswa_2'] ?? '');
        $nama_mhs_3 = trim($_POST['nama_mahasiswa_3'] ?? '');
        $nim_mhs_3  = trim($_POST['nim_mahasiswa_3'] ?? '');
        $nama_mhs_4 = trim($_POST['nama_mahasiswa_4'] ?? '');
        $nim_mhs_4  = trim($_POST['nim_mahasiswa_4'] ?? '');
        $alamat_perusahaan   = trim($_POST['alamat_perusahaan'] ?? '');
        $no_hp               = trim($_POST['no_hp'] ?? '');

        // Helper & Validasi Upload File Scan Surat Penerimaan (Maks 2MB = 2097152 bytes, Format PDF)
        $file_scan_surat = '';
        $upload_error = false;

        if (isset($_FILES['scan_surat_penerimaan']) && $_FILES['scan_surat_penerimaan']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['scan_surat_penerimaan']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['scan_surat_penerimaan']['name'], PATHINFO_EXTENSION));
                $allowed = ['pdf'];
                if (!in_array($ext, $allowed)) {
                    $pesan = "Format file scan surat harus PDF.";
                    $tipe_pesan = "danger";
                    $upload_error = true;
                } elseif ($_FILES['scan_surat_penerimaan']['size'] > 2097152) { // 2 MB
                    $pesan = "Ukuran file scan surat melebihi batas maksimal 2 MB.";
                    $tipe_pesan = "danger";
                    $upload_error = true;
                } else {
                    if (!is_dir('assets/berkas')) {
                        mkdir('assets/berkas', 0777, true);
                    }
                    $namaBaru = "ScanSurat_" . preg_replace('/[^A-Za-z0-9_-]/', '', $nim_mhs_1) . "_" . uniqid() . "." . $ext;
                    $tujuan = "assets/berkas/" . $namaBaru;
                    if (move_uploaded_file($_FILES['scan_surat_penerimaan']['tmp_name'], $tujuan)) {
                        $file_scan_surat = $namaBaru;
                    }
                }
            } else {
                $pesan = "Gagal mengunggah file. Pastikan ukuran file tidak melebihi batas maksimal 2 MB.";
                $tipe_pesan = "danger";
                $upload_error = true;
            }
        }

        if (!$upload_error) {
            $query = "INSERT INTO pengajuan_pembimbing_kp (
                        nim, nama_mahasiswa, no_hp, nama_perusahaan,
                        pilihan_pembimbing_1, pilihan_pembimbing_2, berkas_proposal, status,
                        no_surat, gambaran_singkat_alur_produksi, produk_yang_diproduksi,
                        nim_mahasiswa_2, nama_mahasiswa_2, nim_mahasiswa_3, nama_mahasiswa_3,
                        nim_mahasiswa_4, nama_mahasiswa_4, alamat_perusahaan, tanggal_mulai, tanggal_selesai
                      ) VALUES (
                        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                      )";

            try {
                $status_pengajuan = 'Pending';
                $stmt = mysqli_prepare($koneksi, $query);
                mysqli_stmt_bind_param(
                    $stmt,
                    'ssssssssssssssssssss',
                    $nim_mhs_1,
                    $nama_mhs_1,
                    $no_hp,
                    $nama_perusahaan,
                    $dosen_pilihan,
                    $dosen_alternatif,
                    $file_scan_surat,
                    $status_pengajuan,
                    $no_surat,
                    $gambaran_alur,
                    $produk_diproduksi,
                    $nim_mhs_2,
                    $nama_mhs_2,
                    $nim_mhs_3,
                    $nama_mhs_3,
                    $nim_mhs_4,
                    $nama_mhs_4,
                    $alamat_perusahaan,
                    $tanggal_mulai,
                    $tanggal_selesai
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $pesan = "Pengajuan Dosen Pembimbing Kerja Praktik (KP) berhasil dikirim!";
                $tipe_pesan = "success";
                $berhasil_submit = true;
            } catch (mysqli_sql_exception $e) {
                $pesan = "Gagal menyimpan pengajuan ke database: " . $e->getMessage();
                $tipe_pesan = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Dosen Pembimbing KP - Teknik Industri</title>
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
        .input-mockup::placeholder {
            color: #888888;
        }
        .input-mockup:focus {
            background-color: #fff;
            border-color: #58b0f3;
            outline: none;
        }
        textarea.input-mockup {
            height: 120px;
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

    <!-- NAVBAR INTEGRASI SAMAN -->
    <?php include 'layout/navbar.php'; ?>

    <main>
        <section id="title-content" class="title-content section">
            <div class="section-title">    
                <h1>PENGAJUAN DOSEN PEMBIMBING KP</h1>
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
                            <b>Petunjuk Pengisian Form Pengajuan Dosen Pembimbing Kerja Praktik (KP)</b>
                            Mohon mengisi formulir ini dengan lengkap dan teliti sesuai dengan data yang sebenarnya. Pastikan seluruh informasi yang dicantumkan telah sesuai dengan data akademik dan dokumen pendukung yang dimiliki. Periksa kembali setiap jawaban sebelum mengirimkan formulir untuk menghindari kesalahan dalam proses pengajuan dosen pembimbing Kerja Praktik.
                        </div>

                        <?php if (!empty($pesan)): ?>
                            <div class="alert alert-danger">
                                <?= $pesan; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data" data-confirm-message="Pastikan seluruh data dan berkas yang Anda isi sudah benar. Apakah Anda yakin ingin mengirim pengajuan KP?">
                            
                            <!-- Dosen Pilihan -->
                            <div class="form-row-mockup">
                                <label>Dosen Pilihan</label>
                                <select class="input-mockup" name="dosen_pilihan">
                                    <option value="" selected>Pilih Dosen Utama</option>
                                    <?php foreach ($daftar_dosen_wali as $nama_dosen_wali) {
                                        $nama_dosen_wali_aman = htmlspecialchars($nama_dosen_wali, ENT_QUOTES, 'UTF-8');
                                        echo "<option value=\"{$nama_dosen_wali_aman}\">{$nama_dosen_wali_aman}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Dosen Alternatif -->
                            <div class="form-row-mockup">
                                <label>Dosen Alternatif</label>
                                <select class="input-mockup" name="dosen_alternatif">
                                    <option value="" selected>Pilih Dosen Alternatif</option>
                                    <?php foreach ($daftar_dosen_wali as $nama_dosen_wali) {
                                        $nama_dosen_wali_aman = htmlspecialchars($nama_dosen_wali, ENT_QUOTES, 'UTF-8');
                                        echo "<option value=\"{$nama_dosen_wali_aman}\">{$nama_dosen_wali_aman}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Nama Perusahaan -->
                            <div class="form-row-mockup">
                                <label>Nama Perusahaan</label>
                                <input type="text" class="input-mockup" name="nama_perusahaan" placeholder="Masukkan nama perusahaan">
                            </div>

                            <!-- Nomor Surat Perusahaan -->
                            <div class="form-row-mockup">
                                <label>Nomor Surat Perusahaan</label>
                                <input type="text" class="input-mockup" name="no_surat" placeholder="Masukkan nomor surat perusahaan">
                            </div>

                            <!-- Gambaran Singkat Alur Produksi -->
                            <div class="form-row-mockup align-top">
                                <label>Gambaran Singkat Alur Produksi</label>
                                <textarea class="input-mockup" name="gambaran_singkat_alur_produksi" placeholder="Masukkan gambaran singkat alur produksi"></textarea>
                            </div>

                            <!-- Produk yang Diproduksi -->
                            <div class="form-row-mockup">
                                <label>Produk yang Diproduksi</label>
                                <input type="text" class="input-mockup" name="produk_yang_diproduksi" placeholder="Masukkan produk yang diproduksi">
                            </div>

                            <!-- Mahasiswa 1 -->
                            <div class="form-row-mockup">
                                <label>Nama Mahasiswa 1</label>
                                <input type="text" class="input-mockup" name="nama_mahasiswa_1" placeholder="Masukkan Nama Mahasiswa 1">
                            </div>
                            <div class="form-row-mockup">
                                <label>NIM Mahasiswa 1</label>
                                <input type="text" class="input-mockup" name="nim_mahasiswa_1" placeholder="Masukkan NIM Mahasiswa 1">
                            </div>

                            <!-- Mahasiswa 2 -->
                            <div class="form-row-mockup">
                                <label>Nama Mahasiswa 2</label>
                                <input type="text" class="input-mockup" name="nama_mahasiswa_2" placeholder="Masukkan Nama Mahasiswa 2 (Opsional)">
                            </div>
                            <div class="form-row-mockup">
                                <label>NIM Mahasiswa 2</label>
                                <input type="text" class="input-mockup" name="nim_mahasiswa_2" placeholder="Masukkan NIM Mahasiswa 2 (Opsional)">
                            </div>

                            <!-- Mahasiswa 3 -->
                            <div class="form-row-mockup">
                                <label>Nama Mahasiswa 3</label>
                                <input type="text" class="input-mockup" name="nama_mahasiswa_3" placeholder="Masukkan Nama Mahasiswa 3 (Opsional)">
                            </div>
                            <div class="form-row-mockup">
                                <label>NIM Mahasiswa 3</label>
                                <input type="text" class="input-mockup" name="nim_mahasiswa_3" placeholder="Masukkan NIM Mahasiswa 3 (Opsional)">
                            </div>

                            <!-- Mahasiswa 4 -->
                            <div class="form-row-mockup">
                                <label>Nama Mahasiswa 4</label>
                                <input type="text" class="input-mockup" name="nama_mahasiswa_4" placeholder="Masukkan Nama Mahasiswa 4 (Opsional)">
                            </div>
                            <div class="form-row-mockup">
                                <label>NIM Mahasiswa 4</label>
                                <input type="text" class="input-mockup" name="nim_mahasiswa_4" placeholder="Masukkan NIM Mahasiswa 4 (Opsional)">
                            </div>

                            <!-- Alamat Perusahaan -->
                            <div class="form-row-mockup">
                                <label>Alamat Perusahaan</label>
                                <input type="text" class="input-mockup" name="alamat_perusahaan" placeholder="Masukkan alamat perusahaan">
                            </div>

                            <!-- Tanggal Pelaksanaan -->
                            <div class="form-row-mockup">
                                <label>Tanggal Mulai Pelaksanaan</label>
                                <input type="date" class="input-mockup" name="tanggal_mulai">
                            </div>
                            <div class="form-row-mockup">
                                <label>Tanggal Selesai Pelaksanaan</label>
                                <input type="date" class="input-mockup" name="tanggal_selesai">
                            </div>

                            <!-- Nomor Telepon -->
                            <div class="form-row-mockup">
                                <label>Nomor Telepon (No Handphone / WhatsApp)</label>
                                <input type="text" class="input-mockup" name="no_hp" placeholder="Contoh: 085123456789 (Rina)">
                            </div>

                            <!-- Scan Surat Penerimaan -->
                            <div class="form-row-mockup align-top">
                                <label>Scan Surat Penerimaan dari Perusahaan</label>
                                <div>
                                    <input type="file" class="input-mockup" name="scan_surat_penerimaan" accept=".pdf" style="padding: 6px;">
                                    <span class="file-hint">Upload 1 supported file: PDF. Max 2 MB.</span>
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

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const dosenPilihan = document.querySelector('select[name="dosen_pilihan"]');
        const dosenAlternatif = document.querySelector('select[name="dosen_alternatif"]');
        const tanggalMulai = document.querySelector('input[name="tanggal_mulai"]');
        const tanggalSelesai = document.querySelector('input[name="tanggal_selesai"]');
        const fileInput = document.querySelector('input[name="scan_surat_penerimaan"]');

        if (dosenPilihan && dosenAlternatif) {
            function updateOptions() {
                const selectedUtama = dosenPilihan.value;

                Array.from(dosenAlternatif.options).forEach(option => {
                    if (option.value === selectedUtama && option.value !== "") {
                        option.disabled = true;
                        if (dosenAlternatif.value === selectedUtama) {
                            dosenAlternatif.value = "";
                        }
                    } else {
                        option.disabled = false;
                    }
                });
            }

            dosenPilihan.addEventListener('change', updateOptions);
        }

        if (tanggalMulai && tanggalSelesai) {
            tanggalMulai.addEventListener('change', function() {
                tanggalSelesai.min = tanggalMulai.value;
                if (tanggalSelesai.value && tanggalSelesai.value < tanggalMulai.value) {
                    tanggalSelesai.value = '';
                }
            });
        }

        // Validasi ukuran file di sisi klien (frontend) sebelum submit
        if (fileInput) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const fileSize = this.files[0].size; // dalam bytes
                    const maxSize = 2 * 1024 * 1024; // 2 MB
                    if (fileSize > maxSize) {
                        alert('Ukuran file terlalu besar! Maksimal ukuran file adalah 2 MB.');
                        this.value = ''; // Reset input file
                    }
                }
            });
        }

    });
    </script>
    <script src="assets/js/form-confirmation.js"></script>
</body>
</html>