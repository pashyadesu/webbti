<?php
// Tampilkan error di layar untuk debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'koneksi.php';

$pesan = '';
$tipe_pesan = '';
$berhasil_kirim = false;
$daftar_dosen = [];

// Mengambil daftar dosen secara dinamis dari database
$query_dosen = mysqli_query($koneksi, "SELECT id, nama FROM dosen_wali ORDER BY id ASC");
if ($query_dosen !== false) {
    while ($row_dosen = mysqli_fetch_assoc($query_dosen)) {
        $daftar_dosen[] = $row_dosen['nama'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nama lengkap dan judul otomatis dijadikan huruf balok (uppercase)
    $nama = strtoupper(trim($_POST['nama_lengkap'] ?? ''));
    $nim = trim($_POST['nomor_mahasiswa'] ?? '');
    $telp = trim($_POST['nomor_telp'] ?? '');
    $judul = strtoupper(trim($_POST['judul_draft_ta2'] ?? ''));
    $studi_kasus = trim($_POST['keterangan_studi_kasus'] ?? '');
    $tgl_seminar1 = $_POST['tanggal_seminar_ta1'] ?? '';
    $tgl_bimbingan1 = $_POST['tanggal_bimbingan_pertama'] ?? '';
    $tgl_acc = $_POST['tanggal_acc'] ?? '';
    $jml_bimbingan = (int) ($_POST['banyaknya_bimbingan'] ?? 0);
    $dosen_pembimbing = trim($_POST['dosen_pembimbing'] ?? '');
    $dosen_penguji1 = trim($_POST['dosen_penguji_1'] ?? '');
    $dosen_penguji2 = trim($_POST['dosen_penguji_2'] ?? '');
    $persetujuan = isset($_POST['persetujuan_pernyataan']) ? $_POST['persetujuan_pernyataan'] : '';

    if ($persetujuan !== 'Setuju') {
        $pesan = "Anda harus mencentang persetujuan pernyataan sebelum mengirimkan formulir!";
        $tipe_pesan = "danger";
    } else {
        $target_dir = "assets/berkas/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Helper upload file khusus PDF dengan format nama: NIM_NamaFile.pdf
        function uploadPdfFile($file_key, $nim, $prefix_nama, $target_dir, $max_size = 1048576) {
            if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
                $nama_file = $_FILES[$file_key]['name'];
                $tmp_file = $_FILES[$file_key]['tmp_name'];
                $file_size = $_FILES[$file_key]['size'];
                $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
                
                if ($ext === 'pdf' && $file_size <= $max_size) {
                    $nama_baru = $nim . "_" . $prefix_nama . "_" . time() . ".pdf";
                    if (move_uploaded_file($tmp_file, $target_dir . $nama_baru)) {
                        return $nama_baru;
                    }
                }
            }
            return null;
        }

        $ktm             = uploadPdfFile('upload_ktm', $nim, 'KTM', $target_dir, 1048576);
        $krp             = uploadPdfFile('upload_krp', $nim, 'KRP', $target_dir, 1048576);
        $logbook         = uploadPdfFile('upload_logbook', $nim, 'Logbook', $target_dir, 1048576);
        $surat_persetujuan= uploadPdfFile('surat_persetujuan_ta', $nim, 'SuratPersetujuanTA', $target_dir, 1048576);
        $draft_ta        = uploadPdfFile('draft_tugas_akhir', $nim, 'DraftTA2', $target_dir, 10485760); // Maks 10 MB
        $kuitansi        = uploadPdfFile('kuitansi_pembayaran_ta', $nim, 'KuitansiTA', $target_dir, 1048576);
        $transkrip       = uploadPdfFile('transkrip_terakhir', $nim, 'Transkrip', $target_dir, 1048576);
        $lembar_revisi   = uploadPdfFile('lembar_revisi_ta1', $nim, 'LembarRevisiTA1', $target_dir, 1048576);
        $turnitin        = uploadPdfFile('bukti_uji_turnitin', $nim, 'Turnitin', $target_dir, 1048576);

        $query = "INSERT INTO pendaftaran_seminar_ta2
                  (nama_lengkap, nomor_mahasiswa, nomor_telp, judul_draft_ta2, keterangan_studi_kasus, tanggal_seminar_ta1, tanggal_bimbingan_pertama, tanggal_acc, banyaknya_bimbingan, dosen_pembimbing, dosen_penguji_1, dosen_penguji_2, upload_ktm, upload_krp, upload_logbook, surat_persetujuan_ta, draft_tugas_akhir, kuitansi_pembayaran_ta, transkrip_terakhir, lembar_revisi_ta1, bukti_uji_turnitin)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);

        if ($stmt && mysqli_stmt_bind_param(
            $stmt,
            'ssssssssi' . str_repeat('s', 12),
            $nama,
            $nim,
            $telp,
            $judul,
            $studi_kasus,
            $tgl_seminar1,
            $tgl_bimbingan1,
            $tgl_acc,
            $jml_bimbingan,
            $dosen_pembimbing,
            $dosen_penguji1,
            $dosen_penguji2,
            $ktm,
            $krp,
            $logbook,
            $surat_persetujuan,
            $draft_ta,
            $kuitansi,
            $transkrip,
            $lembar_revisi,
            $turnitin
        ) && mysqli_stmt_execute($stmt)) {
            $pesan = "Pendaftaran Sidang Tugas Akhir 2 berhasil dikirim dan menunggu verifikasi Administrator!";
            $tipe_pesan = "success";
            $berhasil_kirim = true;
        } else {
            $pesan = "Gagal menyimpan ke database atau pastikan seluruh berkas berformat PDF serta ukuran sesuai (Maks 1 MB untuk berkas umum, Maks 10 MB untuk Draft TA): " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($koneksi));
            $tipe_pesan = "danger";
        }
        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Sidang Tugas Akhir 2 - Teknik Industri</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/img/logo-upn.png" rel="icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
    .form-container-box {
        background: #ffffff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.06);
        margin-top: 20px;
        margin-bottom: 50px;
    }
    .petunjuk-box {
        background-color: #fff3f3;
        border: 1px solid #ffcccc;
        border-left: 5px solid #d9534f; /* Tambahan garis merah di sebelah kiri */
        color: #a00;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
        font-size: 14px;
        line-height: 1.6;
    }
    .petunjuk-box h5 {
        font-weight: bold;
        margin-bottom: 8px;
        color: #900;
        font-size: 15px;
    }
    .form-row-mockup {
        display: flex;
        align-items: flex-start;
        margin-bottom: 22px;
        gap: 20px;
    }
    .form-label-mockup {
        flex: 0 0 280px;
        font-weight: 600;
        color: #222;
        font-size: 14px;
        padding-top: 10px;
    }
    .form-input-mockup {
        flex: 1;
    }
    .sub-label-text {
        font-size: 12.5px;
        color: #e74c3c;
        margin-top: 5px;
        display: block;
        font-weight: 500;
    }
    .form-control-mockup, .form-select-mockup {
        width: 100%;
        padding: 10px 14px;
        background-color: #f1f3f5;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
    }
    .form-control-mockup:focus, .form-select-mockup:focus {
        background-color: #fff;
        border-color: #1e3c72;
        outline: none;
    }
    .uppercase-input {
        text-transform: uppercase;
    }
    .pernyataan-bawah {
        font-size: 13.5px;
        color: #333;
        line-height: 1.6;
        margin: 30px 0 15px 0;
        text-align: justify;
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        border-left: 4px solid #1e3c72;
        font-weight: 600;
    }
    .radio-group {
        margin-bottom: 20px;
        font-weight: 600;
    }
    .btn-submit-mockup {
        background-color: #00b050;
        color: #fff;
        padding: 12px 35px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        font-size: 15px;
        float: right;
        transition: 0.2s;
    }
    .btn-submit-mockup:hover {
        background-color: #009643;
    }
    .alert-custom-success {
        background-color: #d4edda;
        color: #155724;
        padding: 25px;
        border-radius: 8px;
        margin: 30px auto;
        border: 1px solid #c3e6cb;
        font-size: 16px;
        text-align: center;
    }
    .btn-back-custom {
        background-color: #6c757d;
        color: #fff;
        padding: 12px 25px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
    }
    #preloader.hidden {
        display: none !important;
        opacity: 0;
        visibility: hidden;
    }
    </style>
</head>
<body>
    <div id="preloader"></div>

    <?php include 'layout/navbar.php'; ?>

    <main>
        <section id="title-content" class="title-content section">
            <div class="section-title">    
                <h1>PENDAFTARAN SIDANG TUGAS AKHIR 2</h1>
            </div>
        </section>

        <section id="main-content" class="main-content section">
            <div class="list-item" style="max-width: 950px; margin: 0 auto;">
                
                <?php if ($berhasil_kirim): ?>
                    <div style="padding: 40px 0; text-align: center;">
                        <div class="alert-custom-success">
                            <i class="fa fa-check-circle" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                            <?= $pesan; ?>
                        </div>
                        <div style="margin-top: 25px;">
                            <a href="panduan-akademik.php" class="btn-back-custom">
                                <i class="fa fa-arrow-left"></i> Kembali ke Beranda / Akademik
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="form-container-box">
                        
                        <div class="petunjuk-box">
                            <h5>Petunjuk Pengisian Form Pendaftaran Pendadaran Tugas Akhir -2 (TA)</h5>
                            Mohon mengisi formulir ini dengan lengkap dan teliti sesuai dengan data akademik yang sebenarnya. Pastikan seluruh dokumen yang diunggah berformat <b>PDF</b> dengan ketentuan nama file otomatis tersusun (<b>NIM_Nama File</b>). Periksa kembali setiap jawaban sebelum mengirimkan formulir.
                        </div>

                        <?php if (!empty($pesan)): ?>
                            <div class="alert alert-danger" style="padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                                <?= $pesan; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Nama Lengkap</div>
                                <div class="form-input-mockup"><input type="text" class="form-control-mockup uppercase-input" name="nama_lengkap" required></div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Nomor Induk Mahasiswa (NIM)</div>
                                <div class="form-input-mockup"><input type="text" class="form-control-mockup" name="nomor_mahasiswa" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Masukkan angka saja" required></div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Nomor Telepon</div>
                                <div class="form-input-mockup"><input type="text" class="form-control-mockup" name="nomor_telp" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Masukkan angka saja" required></div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Judul Draft TA-2</div>
                                <div class="form-input-mockup"><textarea class="form-control-mockup uppercase-input" name="judul_draft_ta2" rows="2" required></textarea></div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Keterangan Studi Kasus</div>
                                <div class="form-input-mockup"><input type="text" class="form-control-mockup" name="keterangan_studi_kasus" required></div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Tanggal Seminar TA-1</div>
                                <div class="form-input-mockup"><input type="date" class="form-control-mockup" name="tanggal_seminar_ta1" required></div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Tanggal Bimbingan Pertama</div>
                                <div class="form-input-mockup"><input type="date" class="form-control-mockup" name="tanggal_bimbingan_pertama" required></div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Tanggal ACC</div>
                                <div class="form-input-mockup"><input type="date" class="form-control-mockup" name="tanggal_acc" required></div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Banyaknya Bimbingan</div>
                                <div class="form-input-mockup"><input type="number" class="form-control-mockup" name="banyaknya_bimbingan" placeholder="Contoh: 8" required></div>
                            </div>

                            <!-- Dropdown Dosen Pembimbing (Dari Database) -->
                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Dosen Pembimbing</div>
                                <div class="form-input-mockup">
                                    <select class="form-select-mockup" name="dosen_pembimbing" required>
                                        <option value="">Pilih Dosen Pembimbing</option>
                                        <?php foreach ($daftar_dosen as $dosen): ?>
                                            <option value="<?= htmlspecialchars($dosen); ?>"><?= htmlspecialchars($dosen); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Dropdown Dosen Penguji 1 (Dari Database) -->
                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Dosen Penguji 1</div>
                                <div class="form-input-mockup">
                                    <select class="form-select-mockup" name="dosen_penguji_1" required>
                                        <option value="">Pilih Dosen Penguji 1</option>
                                        <?php foreach ($daftar_dosen as $dosen): ?>
                                            <option value="<?= htmlspecialchars($dosen); ?>"><?= htmlspecialchars($dosen); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Dropdown Dosen Penguji 2 (Dari Database) -->
                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Dosen Penguji 2</div>
                                <div class="form-input-mockup">
                                    <select class="form-select-mockup" name="dosen_penguji_2" required>
                                        <option value="">Pilih Dosen Penguji 2</option>
                                        <?php foreach ($daftar_dosen as $dosen): ?>
                                            <option value="<?= htmlspecialchars($dosen); ?>"><?= htmlspecialchars($dosen); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Kartu Tanda Mahasiswa (KTM)</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="upload_ktm" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Kartu Rencana Pendidikan (KRP)</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="upload_krp" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Upload Logbook</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="upload_logbook" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Surat Persetujuan TA</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="surat_persetujuan_ta" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Draft Tugas Akhir</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="draft_tugas_akhir" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 10 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Kuitansi Pembayaran TA</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="kuitansi_pembayaran_ta" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Transkrip Terakhir</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="transkrip_terakhir" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Lembar Revisi TA-1</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="lembar_revisi_ta1" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                                </div>
                            </div>

                            <div class="form-row-mockup">
                                <div class="form-label-mockup">Bukti Uji Turnitin (&le;20%)</div>
                                <div class="form-input-mockup">
                                    <input type="file" class="form-control-mockup" name="bukti_uji_turnitin" accept=".pdf" required>
                                    <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                                </div>
                            </div>

                            <div class="pernyataan-bawah">
                                Dengan ini saya menyatakan semua data sudah lengkap sesuai yang dipersyaratkan, apabila ada data yang tidak sesuai maka saya bersedia menerima sanksi dibatalkan pelaksanaan Ujian Pendadaran Skripsi/TA.2 periode ini.
                            </div>

                            <div class="radio-group">
                                <label style="margin-right: 20px; cursor: pointer;">
                                    <input type="radio" name="persetujuan_pernyataan" value="Setuju" required> Saya Setuju & Menyatakan Benar
                                </label>
                            </div>

                            <div style="overflow: hidden; margin-top: 20px;">
                                <a href="panduan-akademik.php" class="btn-back-custom" style="float: left;">Kembali</a>
                                <button type="submit" class="btn-submit-mockup">Submit</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </section>
    </main>

    <?php include 'layout/footer.php'; ?>
    <script>
        (function () {
            function hidePreloader() {
                var preloader = document.getElementById('preloader');
                var mainContent = document.querySelector('main');

                if (preloader) {
                    preloader.classList.add('hidden');
                    preloader.style.display = 'none';
                }

                if (mainContent) {
                    mainContent.style.opacity = '1';
                    mainContent.style.transform = 'translateY(0)';
                }
            }

            if (document.readyState === 'complete' || document.readyState === 'interactive') {
                setTimeout(hidePreloader, 100);
            } else {
                window.addEventListener('DOMContentLoaded', function () {
                    setTimeout(hidePreloader, 100);
                });
            }
        })();
    </script>
</body>
</html>