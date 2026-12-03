<?php
include 'koneksi.php';

$pesan = '';
$data_cetak = null;
$dosen_wali_options = [];

$query_dosen_wali = mysqli_query($koneksi, "SELECT id, nama, nip FROM dosen_wali ORDER BY id ASC");
if ($query_dosen_wali === false) {
    $pesan = 'Gagal memuat daftar dosen wali: ' . mysqli_error($koneksi);
} else {
    while ($row_dosen_wali = mysqli_fetch_assoc($query_dosen_wali)) {
        $dosen_wali_options[] = $row_dosen_wali;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_mahasiswa']);
    $npm = mysqli_real_escape_string($koneksi, $_POST['npm']);
    $semester = mysqli_real_escape_string($koneksi, $_POST['semester']);
    $tahun_akademik = mysqli_real_escape_string($koneksi, $_POST['tahun_akademik']);

    $id_dosen_wali = isset($_POST['dosen_wali']) ? (int) $_POST['dosen_wali'] : 0;
    $id_nidn_dosen_wali = isset($_POST['nidn_dosen_wali']) ? (int) $_POST['nidn_dosen_wali'] : 0;
    $row_dosen_wali = null;

    if ($id_dosen_wali > 0 && $id_dosen_wali === $id_nidn_dosen_wali) {
        $query_dosen_wali_terpilih = mysqli_query(
            $koneksi,
            "SELECT nama, nip FROM dosen_wali WHERE id = $id_dosen_wali"
        );
        if ($query_dosen_wali_terpilih !== false) {
            $row_dosen_wali = mysqli_fetch_assoc($query_dosen_wali_terpilih);
        }
    }

    if ($row_dosen_wali === null) {
        $pesan = 'Silakan pilih Dosen Wali dan NIP yang sesuai terlebih dahulu.';
    } else {
        $data_cetak = [
            'nama' => ucwords(strtolower($nama)),
            'npm' => $npm,
            'semester' => $semester,
            'tahun_akademik' => $tahun_akademik,
            'dosen_wali' => $row_dosen_wali['nama'],
            'nidn_dosen_wali' => (string) $row_dosen_wali['nip'],
            'tgl_surat' => date('d F Y')
        ];
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pernyataan KP - Teknik Industri</title>
    <!-- Style Utama Website -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/form-confirmation.css" rel="stylesheet">
    <link href="assets/img/logo-upn.png" rel="icon">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
    .form-container-box {
        background: #ffffff;
        padding: 35px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        margin-top: 20px;
        margin-bottom: 40px;
    }

    .form-title-custom {
        color: #1e3c72;
        font-weight: 700;
        border-bottom: 3px solid #58b0f3;
        padding-bottom: 10px;
        margin-bottom: 25px;
        text-align: center;
    }

    .form-group-custom {
        margin-bottom: 20px;
    }

    .form-group-custom label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
    }

    .form-control-custom, .form-select-custom {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #cccccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .row-custom {
        display: flex;
        gap: 20px;
    }

    .col-custom {
        flex: 1;
    }

    .form-container-box .row-custom {
        display: block;
    }

    .form-container-box .col-custom {
        width: 100%;
    }

    .form-container-box .form-group-custom {
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 20px;
        align-items: center;
        margin-bottom: 18px;
    }

    .form-container-box .form-group-custom label {
        margin-bottom: 0;
    }

    .form-container-box .form-control-custom,
    .form-container-box .form-select-custom {
        background-color: #f2f2f2;
        border-color: #e0e0e0;
        border-radius: 4px;
        font-size: 13px;
        transition: 0.2s;
    }

    .form-container-box .form-control-custom:focus,
    .form-container-box .form-select-custom:focus {
        background-color: #fff;
        border-color: #58b0f3;
        outline: none;
    }

    .btn-Cetak-custom {
        background-color: #28a745;
        color: #fff;
        padding: 12px 25px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-Cetak-custom:hover {
        background-color: #218838;
    }

    .btn-print-custom {
        background-color: #28a745;
        color: #fff;
        padding: 14px 30px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        font-size: 16px;
        transition: 0.3s;
    }

    .btn-back-custom {
        background-color: #6c757d;
        color: #fff;
        padding: 12px 25px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
        font-size: 14px;
    }

    .preview-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 16px;
        margin: 0 auto 32px;
        padding: 0 16px;
    }

    .alert-custom-success {
        background-color: #d4edda;
        color: #155724;
        padding: 20px;
        border-radius: 8px;
        margin: 20px auto;
        max-width: 700px;
        border: 1px solid #c3e6cb;
        font-size: 16px;
    }

    #area-cetak {
        padding: 24px 0;
    }

    .surat-page {
        width: calc(100% - 32px);
        max-width: 794px;
        min-height: 1123px;
        margin: 0 auto 32px;
        padding: 56px 76px;
        background: #fff;
        box-shadow: 0 2px 14px rgba(0, 0, 0, 0.16);
        box-sizing: border-box;
        font-family: "Times New Roman", Times, serif;
        font-size: 11pt;
        line-height: 1.5;
        color: #000;
    }

    .kop-container {
        display: table;
        width: 100%;
        border-bottom: 3px double #000;
        padding-bottom: 8px;
        margin-bottom: 15px;
    }

    .kop-logo {
        display: table-cell;
        width: 15%;
        vertical-align: middle;
        text-align: center;
    }

    .kop-logo img {
        display: block;
        width: 75px;
        max-width: 100%;
        height: auto;
        margin: 0 auto;
    }

    .kop-teks {
        display: table-cell;
        width: 85%;
        vertical-align: middle;
        text-align: center;
        line-height: 1.2;
    }

    #area-cetak table {
        border: 0;
        border-radius: 0;
        border-collapse: collapse;
        border-spacing: 0;
        box-shadow: none;
        overflow: visible;
        background: transparent;
    }

    #area-cetak table tr,
    #area-cetak table tr:first-child,
    #area-cetak table tr:not(:first-child):nth-child(even),
    #area-cetak table tr:not(:first-child):nth-child(odd),
    #area-cetak table tr:not(:first-child):hover {
        background: transparent;
    }

    #area-cetak table td,
    #area-cetak table th {
        padding: 0;
        border: 0;
        color: #000;
        font-size: inherit;
        font-weight: inherit;
        letter-spacing: normal;
        text-align: inherit;
        text-transform: none;
    }

    #area-cetak .data-table {
        width: 100%;
        margin-bottom: 15px;
    }

    @media (max-width: 640px) {
        .surat-page {
            min-height: 0;
            padding: 32px 24px;
        }

        .kop-logo {
            width: 20%;
        }

        .form-container-box .form-group-custom {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .kop-teks {
            width: 80%;
        }

        .kop-logo img {
            width: 56px;
        }
    }

    /* Print Style Presisi A4 */
    @media print {
        @page { size: A4 portrait; margin: 15mm 20mm; }
        body { background: #fff !important; font-family: "Times New Roman", Times, serif !important; font-size: 12pt !important; color: #000 !important; }
        body * { visibility: hidden; }
        #area-cetak, #area-cetak * { visibility: visible; }
        #area-cetak { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 0; }
        .surat-page { width: 100%; max-width: none; min-height: 0; margin: 0; padding: 0; box-shadow: none; }
        .no-print { display: none !important; }
        #area-cetak { padding: 0; }
    }
    </style>
</head>
<body>
    <div id="preloader"></div>

    <!-- NAVBAR START -->
    <?php include 'layout/navbar.php'; ?>
    <!-- NAVBAR END -->

    <!-- MAIN CONTENT START -->
    <main class="no-print">
        <section id="title-content" class="title-content section">
            <div class="section-title">    
                <h1>FORMULIR PERNYATAAN PRAKTIK</h1>
            </div>
        </section>

        <section id="main-content" class="main-content section">
            <div class="list-item" style="max-width: 900px; margin: 0 auto;">
                
                <?php if ($data_cetak): ?>
                    <div style="padding: 40px 0; text-align: center;">
                        <div class="alert-custom-success">
                            <i class="fa fa-check-circle" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                            <?= e($pesan ?: 'Data surat pernyataan siap dicetak. Silakan klik tombol di bawah untuk mencetak dokumen.'); ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="form-container-box">
                        <h2 class="form-title-custom">SURAT PERNYATAAN KERJA PRAKTIK</h2>

                        <?php if (!empty($pesan)): ?>
                            <div class="alert alert-danger" role="alert" style="padding: 15px; border-radius: 6px; margin-bottom: 20px; color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb;">
                                <?= e($pesan); ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" data-confirm-message="Pastikan seluruh data yang Anda isi sudah benar. Apakah Anda yakin ingin melanjutkan?">
                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label>Nama Mahasiswa</label>
                                    <input type="text" class="form-control-custom" name="nama_mahasiswa" required>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label>NIM</label>
                                    <input type="text" class="form-control-custom" name="npm" required>
                                </div>
                            </div>

                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label>Semester</label>
                                    <select class="form-select-custom" name="semester">
                                        <option value="Ganjil">Ganjil</option>
                                        <option value="Genap">Genap</option>
                                    </select>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label>Tahun Akademik</label>
                                    <input type="text" class="form-control-custom" name="tahun_akademik" placeholder="Contoh: 2026/2027" required>
                                </div>
                            </div>

                            <!-- Dropdown Dosen Wali & NIP Dosen Wali -->
                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label for="dosen_wali">Nama Dosen Wali</label>
                                    <select id="dosen_wali" class="form-select-custom" name="dosen_wali" required>
                                        <option value="">Pilih Dosen Wali</option>
                                        <?php foreach ($dosen_wali_options as $dosen): ?>
                                            <option value="<?= e($dosen['id']); ?>"><?= e($dosen['nama']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="nidn_dosen_wali">NIP Dosen Wali</label>
                                    <select id="nidn_dosen_wali" class="form-select-custom" name="nidn_dosen_wali" required>
                                        <option value="">Pilih NIP Dosen Wali</option>
                                        <?php foreach ($dosen_wali_options as $dosen): ?>
                                            <option value="<?= e($dosen['id']); ?>"><?= e($dosen['nip'] ?: 'NIP/NIK tidak tersedia'); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div style="display: flex; justify-content: space-between; margin-top: 25px;">
                                <a href="panduan-akademik.php" class="btn-back-custom">Kembali</a>
                                <button type="submit" class="btn-Cetak-custom">Cetak</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </section>
    </main>
    <!-- MAIN CONTENT END -->

    <!-- AREA CETAK SURAT -->
    <?php if ($data_cetak): ?>
    <div id="area-cetak" style="display:none;">
        <div class="surat-page">
            <!-- KOP SURAT -->
            <div class="kop-container">
                <div class="kop-logo">
                    <img src="assets/img/logo-upn.png" alt="Logo UPN">
                </div>
                <div class="kop-teks">
                    <div style="font-size: 10pt; text-transform: uppercase;">KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</div>
                    <div style="font-size: 11pt; font-weight: bold; text-transform: uppercase;">UNIVERSITAS PEMBANGUNAN NASIONAL "VETERAN" YOGYAKARTA</div>
                    <div style="font-size: 11pt; font-weight: bold; text-transform: uppercase;">FAKULTAS TEKNIK INDUSTRI</div>
                    <div style="font-size: 11pt; font-weight: bold; text-transform: uppercase;">PROGRAM STUDI TEKNIK INDUSTRI</div>
                    <div style="font-size: 8pt;">Jl. Babarsari No. 2 Tambakbayan Yogyakarta 55281, Telepon & Fax (0274) 485323</div>
                </div>
            </div>

            <!-- JUDUL SURAT -->
            <div style="text-align: center; margin-bottom: 20px;">
                <h4 style="font-weight: bold; text-decoration: underline; margin-bottom: 2px; font-size: 12pt;">SURAT PERNYATAAN</h4>
                <p style="margin-top: 0; margin-bottom: 0; font-size: 11pt;">Tentang</p>
                <p style="margin-top: 0; margin-bottom: 20px; font-size: 11pt;">Mengikuti Kerja Praktik</p>
            </div>

            <table class="data-table" style="margin-bottom: 15px;">
                <tr>
                    <td colspan="2" style="padding-bottom: 4px;">Yang bertanda tangan di bawah :</td>
                </tr>
                <tr>
                    <td style="width: 180px; padding-bottom: 2px;">Nama Mahasiswa</td>
                    <td style="padding-bottom: 2px;">: <?= e($data_cetak['nama']); ?></td>
                </tr>
                <tr>
                    <td style="padding-bottom: 12px;">Nomor Mahasiswa</td>
                    <td style="padding-bottom: 12px;">: <?= e($data_cetak['npm']); ?></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-bottom: 4px;">Menyatakan akan mengambil mata kuliah Kerja Praktik (KP) pada</td>
                </tr>
                <tr>
                    <td style="padding-bottom: 2px;">Semester</td>
                    <td style="padding-bottom: 2px;">: <?= e($data_cetak['semester']); ?></td>
                </tr>
                <tr>
                    <td>Tahun Akademik</td>
                    <td>: <?= e($data_cetak['tahun_akademik']); ?></td>
                </tr>
            </table>

            <p style="text-align: justify; margin-bottom: 10px;">
                Apabila sampai batas waktu yang telah ditentukan (pada waktu perwalian) belum juga mengambil Mata Kuliah KP, maka mahasiswa yang bersangkutan akan mendapatkan sanksi dari Program Studi berupa:
            </p>
            <div style="text-align: justify; margin-bottom: 25px;">
                <div style="margin-bottom: 5px;">1. Dianggap GUGUR SEBAGAI PESERTA KP</div>
                <div>2. Diwajibkan mendaftar kembali dan mengisi formulir KP beserta syarat-syarat yang ditentukan Program Studi. (Bagi mahasiswa yang ingin mengajukan KP)</div>
            </div>

          <table style="width: 100%;">
                <tr>
                    <td style="width: 50%; vertical-align: top; padding-left: 0; text-align: left;">
                        <br><br>
                        Mengetahui,<br>
                        Dosen Wali<br><br><br><br>
                        <b><u><?= e($data_cetak['dosen_wali']); ?></u></b><br>
                        <b>NIP <?= e($data_cetak['nidn_dosen_wali']); ?></b>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding-left: 100px; text-align: left;">
                        Yogyakarta, <?= e($data_cetak['tgl_surat']); ?><br><br><br>
                        Yang membuat pernyataan,<br><br><br>
                        <br>
                        <b><u><?= e($data_cetak['nama']); ?></u></b><br>
                        <b>NIM <?= e($data_cetak['npm']); ?></b>
                    </td>
                </tr>
            </table>

            <div style="margin-top: 40px; font-size: 9pt;">
                Catatan : Masing-masing Dosen Wali mohon mencatat mahasiswa Ybs untuk keperluan pengecekan semester depan.
            </div>
        </div>

        <div class="preview-actions no-print">
            <button onclick="window.print()" class="btn-print-custom">
                <i class="fa fa-print"></i> Cetak Surat Pernyataan KP
            </button>
            <a href="panduan-akademik.php" class="btn-back-custom">
                <i class="fa fa-arrow-left"></i> Kembali ke Panduan Akademik
            </a>
        </div>
    </div>
    <script>
        document.getElementById('area-cetak').style.display = 'block';
    </script>
    <?php endif; ?>

    <script>
        const pilihanNamaDosenWali = document.getElementById('dosen_wali');
        const pilihanNipDosenWali = document.getElementById('nidn_dosen_wali');

        if (pilihanNamaDosenWali && pilihanNipDosenWali) {
            pilihanNamaDosenWali.addEventListener('change', function () {
                pilihanNipDosenWali.value = pilihanNamaDosenWali.value;
            });
            pilihanNipDosenWali.addEventListener('change', function () {
                pilihanNamaDosenWali.value = pilihanNipDosenWali.value;
            });
        }
    </script>
    <script src="assets/js/form-confirmation.js"></script>

    <!-- FOOTER START -->
    <?php include 'layout/footer.php'; ?>
    <!-- FOOTER END -->
</body>
</html>