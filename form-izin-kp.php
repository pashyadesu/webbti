<?php
include 'koneksi.php';

$pesan = '';
$tipe_pesan = '';
$data_cetak = null;
$dosen_wali_options = [];

function formatTanggalIndo($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    $timestamp = strtotime($tanggal);
    $tgl = date('j', $timestamp);
    $bln = $bulan[(int) date('n', $timestamp)];
    $thn = date('Y', $timestamp);

    return $tgl . ' ' . $bln . ' ' . $thn;
}

$query_dosen_wali = mysqli_query($koneksi, "SELECT id, nama, nip FROM dosen_wali ORDER BY id ASC");
if ($query_dosen_wali === false) {
    $pesan = 'Gagal memuat daftar dosen wali: ' . mysqli_error($koneksi);
    $tipe_pesan = 'danger';
} else {
    while ($row_dosen_wali = mysqli_fetch_assoc($query_dosen_wali)) {
        $dosen_wali_options[] = $row_dosen_wali;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $npm = mysqli_real_escape_string($koneksi, $_POST['npm']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['program_studi']);
    $program = mysqli_real_escape_string($koneksi, $_POST['program']);
    $sks = (int) $_POST['capaian_sks'];
    $ipk = (float) $_POST['ipk'];
    $pimpinan = mysqli_real_escape_string($koneksi, $_POST['pimpinan']);
    $nama_instansi = mysqli_real_escape_string($koneksi, $_POST['nama_instansi']);
    $alamat_instansi = mysqli_real_escape_string($koneksi, $_POST['alamat_instansi']);
    $tgl_mulai = mysqli_real_escape_string($koneksi, $_POST['tgl_mulai']);
    $tgl_selesai = mysqli_real_escape_string($koneksi, $_POST['tgl_selesai']);

    $formatted_tgl_mulai = formatTanggalIndo($tgl_mulai);
    $formatted_tgl_selesai = formatTanggalIndo($tgl_selesai);
    $tgl_pelaksanaan_str = $formatted_tgl_mulai . ' - ' . $formatted_tgl_selesai;

    $id_dosen_wali = isset($_POST['dosen_wali']) ? (int) $_POST['dosen_wali'] : 0;
    $id_nip_dosen_wali = isset($_POST['nip_dosen_wali']) ? (int) $_POST['nip_dosen_wali'] : 0;
    $row_dosen_wali = null;

    if ($id_dosen_wali > 0 && $id_dosen_wali === $id_nip_dosen_wali) {
        $query_dosen_wali_terpilih = mysqli_query(
            $koneksi,
            "SELECT nama, nip FROM dosen_wali WHERE id = $id_dosen_wali"
        );
        if ($query_dosen_wali_terpilih === false) {
            $pesan = 'Gagal memuat data dosen wali: ' . mysqli_error($koneksi);
            $tipe_pesan = 'danger';
        } else {
            $row_dosen_wali = mysqli_fetch_assoc($query_dosen_wali_terpilih);
        }
    }

    if ($row_dosen_wali === null && $pesan === '') {
        $pesan = 'Silakan pilih nama dosen wali dan NIP yang sesuai.';
        $tipe_pesan = 'danger';
    }

    $dosen_wali = $row_dosen_wali ? $row_dosen_wali['nama'] : '';
    $nip_dosen_wali = $row_dosen_wali ? (string) $row_dosen_wali['nip'] : '';

    // Ketua Jurusan dipatenkan langsung dari server agar tidak bisa dimanipulasi dari form
    $ketua_jurusan = "Ir. Andreas Mahendro K., S.T., M.Sc., M.Sc., Ph.D";
    $nip_ketua_jurusan = "198111172022031001";

    if ($row_dosen_wali !== null && $pesan === '') {
        $pesan = 'Data permohonan izin KP siap dicetak. Silakan klik tombol di bawah untuk mencetak dokumen.';
        $tipe_pesan = 'success';
        $data_cetak = [
            'nama' => $nama,
            'npm' => $npm,
            'jurusan' => $jurusan,
            'prodi' => $prodi,
            'program' => $program,
            'sks' => $sks,
            'ipk' => $ipk,
            'pimpinan' => $pimpinan,
            'nama_instansi' => $nama_instansi,
            'alamat_instansi' => $alamat_instansi,
            'tgl_pelaksanaan' => $tgl_pelaksanaan_str,
            'dosen_wali' => $dosen_wali,
            'nip_dosen_wali' => $nip_dosen_wali,
            'ketua_jurusan' => $ketua_jurusan,
            'nip_ketua_jurusan' => $nip_ketua_jurusan,
            'tgl_surat' => formatTanggalIndo(date('Y-m-d'))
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
    <title>Surat Izin KP - Teknik Industri</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/form-confirmation.css" rel="stylesheet">
    <link href="assets/img/logo-upn.png" rel="icon">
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
    }

    .form-section-title {
        color: #1e3c72;
        border-bottom: 1px solid #d7e0ed;
        padding-bottom: 8px;
        margin: 28px 0 18px;
        font-size: 18px;
    }

    .form-group-custom {
        margin-bottom: 20px;
        min-width: 0;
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
        font-family: inherit;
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

    .form-container-box .form-group-custom.align-top {
        align-items: start;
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

    /* Tombol Submit berwarna hijau sesuai permintaan */
    .btn-cetak-custom {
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

    .btn-cetak-custom:hover {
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

    /* Preview F4: 215mm x 330mm */
    .surat-page {
        width: 215mm;
        max-width: calc(100% - 32px);
        min-height: 330mm;
        margin: 0 auto 32px;
        padding: 15mm 20mm;
        background: #fff;
        box-shadow: 0 2px 14px rgba(0, 0, 0, 0.16);
        box-sizing: border-box;
        font-family: "Times New Roman", Times, serif;
        font-size: 11pt;
        line-height: 1.45;
        color: #000;
    }

    #area-cetak table {
        width: 100%;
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
        vertical-align: top;
    }

    #area-cetak .data-table {
        width: calc(100% - 20px);
        margin-left: 20px;
        margin-bottom: 12px;
    }

    #area-cetak .ttd-wrapper {
        width: 100%;
        margin-top: 8px;
    }

    #area-cetak .ttd-row {
        display: flex;
        justify-content: space-between;
        width: 100%;
    }

    #area-cetak .ttd-box {
        width: 48%;
        text-align: center;
    }

    #area-cetak .ttd-kajur-box {
        width: 100%;
        text-align: center;
        margin-top: 22px;
    }

    #area-cetak .ttd-space {
        height: 55px;
    }

    @media (max-width: 640px) {
        .form-container-box {
            padding: 24px 20px;
        }

        .row-custom {
            display: block;
        }

        .form-container-box .form-group-custom {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .surat-page {
            width: 100%;
            min-height: 0;
            padding: 32px 24px;
        }

        .preview-actions {
            flex-direction: column;
        }
    }

    @media print {
        @page {
            size: 215mm 330mm portrait;
            margin: 15mm 20mm;
        }

        html, body {
            width: auto !important;
            max-width: none !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            font-family: "Times New Roman", Times, serif !important;
            font-size: 11pt !important;
            line-height: 1.45 !important;
            color: #000 !important;
            overflow: visible !important;
        }

        .no-print,
        header,
        nav,
        footer,
        #preloader {
            display: none !important;
        }

        main {
            display: none !important;
        }

        #area-cetak {
            display: block !important;
            position: static !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .surat-page {
            width: 100% !important;
            max-width: 100% !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            page-break-inside: avoid;
            break-inside: avoid;
        }
    }
    </style>
</head>
<body>
    <div id="preloader"></div>

    <?php include 'layout/navbar.php'; ?>

    <main class="no-print">
        <section id="title-content" class="title-content section">
            <div class="section-title">
                <h1>FORMULIR IZIN KP</h1>
            </div>
        </section>

        <section id="main-content" class="main-content section">
            <div class="list-item" style="max-width: 900px; margin: 0 auto;">
                <?php if ($data_cetak): ?>
                    <div style="padding: 40px 0; text-align: center;">
                        <div class="alert-custom-success">
                            <i class="fa fa-check-circle" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                            <?= e($pesan); ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="form-container-box">
                        <h2 class="form-title-custom" style="text-align: center;">SURAT PERMOHONAN IZIN KERJA PRAKTIK</h2>

                        <?php if (!empty($pesan)): ?>
                            <div class="alert alert-danger" role="alert" style="padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                                <?= e($pesan); ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" data-confirm-message="Pastikan seluruh data yang Anda isi sudah benar. Apakah Anda yakin ingin melanjutkan?">
                            <h3 class="form-section-title">A. Data Mahasiswa</h3>
                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label for="nama">Nama Mahasiswa</label>
                                    <input id="nama" type="text" class="form-control-custom" name="nama" required>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="npm">NIM</label>
                                    <input id="npm" type="text" class="form-control-custom" name="npm" required>
                                </div>
                            </div>

                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label for="jurusan">Jurusan</label>
                                    <select id="jurusan" class="form-select-custom" name="jurusan">
                                        <option value="Teknik Industri" selected>Teknik Industri</option>
                                        <option value="Teknik Kimia">Teknik Kimia</option>
                                        <option value="Teknik Informatika">Teknik Informatika</option>
                                    </select>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="program_studi">Program Studi</label>
                                    <select id="program_studi" class="form-select-custom" name="program_studi">
                                        <option value="Teknik Industri" selected>Teknik Industri</option>
                                        <option value="Teknik Kimia">Teknik Kimia</option>
                                        <option value="Teknik Informatika">Teknik Informatika</option>
                                    </select>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="program">Program</label>
                                    <select id="program" class="form-select-custom" name="program">
                                        <option value="Sarjana" selected>Sarjana</option>
                                        <option value="Diploma Tiga">Diploma Tiga</option>
                                        <option value="Magister">Magister</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label for="capaian_sks">Capaian SKS</label>
                                    <input id="capaian_sks" type="number" class="form-control-custom" name="capaian_sks" placeholder="Misal: 110" required>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="ipk">IPK Terakhir</label>
                                    <input id="ipk" type="number" step="0.01" class="form-control-custom" name="ipk" placeholder="Misal: 3.50" required>
                                </div>
                            </div>

                            <h3 class="form-section-title">B. Data Instansi Tujuan</h3>
                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label for="pimpinan">Pimpinan (Jabatan)</label>
                                    <input id="pimpinan" type="text" class="form-control-custom" name="pimpinan" placeholder="Contoh: Direktur Utama / Kepala Divisi HRD" required>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="nama_instansi">Nama Instansi / Perusahaan</label>
                                    <input id="nama_instansi" type="text" class="form-control-custom" name="nama_instansi" required>
                                </div>
                            </div>
                            <div class="form-group-custom align-top">
                                <label for="alamat_instansi">Alamat Instansi</label>
                                <textarea id="alamat_instansi" class="form-control-custom" name="alamat_instansi" rows="2" required></textarea>
                            </div>
                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label for="tgl_mulai">Tanggal Mulai Pelaksanaan</label>
                                    <input id="tgl_mulai" type="date" class="form-control-custom" name="tgl_mulai" required>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="tgl_selesai">Tanggal Selesai Pelaksanaan</label>
                                    <input id="tgl_selesai" type="date" class="form-control-custom" name="tgl_selesai" required>
                                </div>
                            </div>

                            <h3 class="form-section-title">C. Data Pejabat Verifikasi</h3>
                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label for="dosen_wali">Nama Dosen Wali</label>
                                    <select id="dosen_wali" class="form-select-custom" name="dosen_wali" required>
                                        <option value="">Pilih nama dosen wali</option>
                                        <?php foreach ($dosen_wali_options as $dosen): ?>
                                            <option value="<?= e($dosen['id']); ?>"><?= e($dosen['nama']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="nip_dosen_wali">NIP Dosen Wali</label>
                                    <select id="nip_dosen_wali" class="form-select-custom" name="nip_dosen_wali" required>
                                        <option value="">Pilih NIP dosen wali</option>
                                        <?php foreach ($dosen_wali_options as $dosen): ?>
                                            <option value="<?= e($dosen['id']); ?>"><?= e($dosen['nip'] ?: 'NIP/NIK tidak tersedia'); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Nama dan NIP Ketua Jurusan dipatenkan (readonly) -->
                            <div class="row-custom">
                                <div class="col-custom form-group-custom">
                                    <label for="ketua_jurusan">Nama Ketua Jurusan</label>
                                    <input id="ketua_jurusan" type="text" class="form-control-custom" name="ketua_jurusan" value="Ir. Andreas Mahendro K., S.T., M.Sc., M.Sc., Ph.D" readonly style="background-color: #e9ecef; cursor: not-allowed;">
                                </div>
                                <div class="col-custom form-group-custom">
                                    <label for="nip_ketua_jurusan">NIP Ketua Jurusan</label>
                                    <input id="nip_ketua_jurusan" type="text" class="form-control-custom" name="nip_ketua_jurusan" value="198111172022031001" readonly style="background-color: #e9ecef; cursor: not-allowed;">
                                </div>
                            </div>

                            <div style="display: flex; justify-content: space-between; margin-top: 25px;">
                                <a href="panduan-akademik.php" class="btn-back-custom">Kembali</a>
                                <button type="submit" class="btn-cetak-custom">Cetak</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php if ($data_cetak): ?>
    <div id="area-cetak" style="display:none;">
        <div class="surat-page">
            <div style="text-align: right; font-weight: bold; font-size: 11pt; margin-bottom: 10px;">
                Form: Akd.11/UN62.12
            </div>

            <table style="margin-bottom: 16px;">
                <tr><td style="width: 100px;">Lampiran</td><td>: Tiga lembar</td></tr>
                <tr><td>Hal</td><td>: <b>Permohonan Izin Kerja Praktik</b></td></tr>
            </table>

            <div style="margin-bottom: 16px;">
                Yth. Wakil Dekan Bidang Akademik<br>
                Fakultas Teknik Industri<br>
                UPN “Veteran” Yogyakarta
            </div>

            <p style="margin-bottom: 8px;">Dengan hormat yang bertanda tangan di bawah ini:</p>

            <table class="data-table">
                <tr><td style="width: 180px;">nama</td><td>: <?= e($data_cetak['nama']); ?></td></tr>
                <tr><td>NPM</td><td>: <?= e($data_cetak['npm']); ?></td></tr>
                <tr><td>jurusan</td><td>: <?= e($data_cetak['jurusan']); ?></td></tr>
                <tr><td>program studi</td><td>: <?= e($data_cetak['prodi']); ?></td></tr>
                <tr><td>program</td><td>: <?= e($data_cetak['program']); ?></td></tr>
                <tr><td>Capaian SKS</td><td>: <?= e($data_cetak['sks']); ?> SKS</td></tr>
                <tr><td>IPK</td><td>: <?= e($data_cetak['ipk']); ?></td></tr>
            </table>

            <p style="text-align: justify; margin-bottom: 8px;">
                dengan ini mengajukan permohonan kepada Wakil Dekan Bidang Akademik Fakultas Teknik Industri untuk berkenan memberikan izin dan menerbitkan surat permohonan izin kerja praktik kepada,
            </p>

            <table class="data-table">
                <tr><td style="width: 180px;">pimpinan</td><td>: <?= e($data_cetak['pimpinan']); ?></td></tr>
                <tr><td>nama instansi</td><td>: <?= e($data_cetak['nama_instansi']); ?></td></tr>
                <tr><td>alamat instansi</td><td>: <?= e($data_cetak['alamat_instansi']); ?></td></tr>
                <tr><td>tanggal pelaksanaan</td><td>: <?= e($data_cetak['tgl_pelaksanaan']); ?></td></tr>
            </table>

            <p style="margin-bottom: 4px;">Bersama ini dilampirkan:</p>
            <ol style="margin-top: 0; padding-left: 40px; margin-bottom: 14px;">
                <li>Fotokopi Kartu Tanda Mahasiswa (KTM) yang masih berlaku;</li>
                <li>Fotokopi Kartu Rencana Studi (KRS) yang masih berlaku dan telah dilegalisasi atau Surat Pernyataan Pengambilan Kerja Praktik; dan</li>
                <li>Transkrip Akademik Sementara.</li>
            </ol>

            <p style="margin-bottom: 16px;">Demikian, atas perhatian dan terkabulnya permohonan ini diucapkan terima kasih.</p>

            <div class="ttd-wrapper">
                <div class="ttd-row">
                    <div class="ttd-box">
                        <div style="margin-bottom: 14px;">&nbsp;</div>
                        Mengetahui,<br>
                        Dosen Wali
                        <div class="ttd-space"></div>
                        <b><u><?= e($data_cetak['dosen_wali']); ?></u></b><br>
                        NIP <?= e($data_cetak['nip_dosen_wali']); ?>
                    </div>
                    <div class="ttd-box">
                        <div style="margin-bottom: 14px;">Yogyakarta, <?= e($data_cetak['tgl_surat']); ?></div>
                        Hormat Saya,<br>
                        &nbsp;
                        <div class="ttd-space"></div>
                        <b><u><?= e($data_cetak['nama']); ?></u></b><br>
                        NPM <?= e($data_cetak['npm']); ?>
                    </div>
                </div>

                <div class="ttd-kajur-box">
                    Menyetujui,<br>
                    Ketua Jurusan
                    <div class="ttd-space"></div>
                    <b><u><?= e($data_cetak['ketua_jurusan']); ?></u></b><br>
                    NIP <?= e($data_cetak['nip_ketua_jurusan']); ?>
                </div>
            </div>
        </div>

        <div class="preview-actions no-print">
            <button onclick="window.print()" class="btn-print-custom">
                <i class="fa fa-print"></i> Cetak Surat Permohonan Izin KP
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
        const pilihanNipDosenWali = document.getElementById('nip_dosen_wali');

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

    <?php include 'layout/footer.php'; ?>
</body>
</html>