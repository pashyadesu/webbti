<?php
// Tampilkan error di layar untuk debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'koneksi.php';

session_start();
$yudisium_message = $_SESSION['yudisium_message'] ?? null;
unset($_SESSION['yudisium_message']);

$daftar_dosen = [];
$query_dosen = mysqli_query($koneksi, "SELECT id, nama FROM dosen_wali ORDER BY id ASC");
if ($query_dosen !== false) {
    while ($row_dosen = mysqli_fetch_assoc($query_dosen)) {
        $daftar_dosen[] = $row_dosen['nama'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Yudisium - Teknik Industri</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/img/logo-upn.png" rel="icon">
    <style>
        .form-container-box {
            background: #ffffff;
            width: 100%;
            box-sizing: border-box;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06);
            margin: 20px auto 50px;
            max-width: 950px;
            text-align: left;
        }

        .yudisium-form-wrapper {
            width: calc(100% - 40px);
            max-width: 950px;
            margin: 0 auto;
        }

        .form-title-custom {
            margin: 0 0 25px;
            padding-bottom: 10px;
            border-bottom: 3px solid #58b0f3;
            color: #1e3c72;
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
        }

        .petunjuk-box {
            background-color: #fce8e6;
            border: 1px solid #ffcccc;
            border-left: 5px solid #e74c3c;
            color: #a00;
            padding: 20px;
            border-radius: 4px 8px 8px 4px;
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

        .form-section-title {
            margin: 30px 0 20px;
            padding-bottom: 8px;
            border-bottom: 1px solid #d7e0ed;
            color: #1e3c72;
            font-size: 16px;
            font-weight: 700;
            text-align: left;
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

        .form-label-mockup small {
            display: block;
            margin-top: 4px;
            color: #666;
            font-size: 12px;
            font-weight: 400;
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

        .yudisium-alert {
            margin: 0 0 20px;
            padding: 14px 16px;
            border: 1px solid;
            border-radius: 6px;
            line-height: 1.5;
        }

        .yudisium-alert-success {
            border-color: #b7dfc2;
            background: #eef8f0;
            color: #246b36;
        }

        .yudisium-alert-error {
            border-color: #edc2c2;
            background: #fff2f2;
            color: #8b2929;
        }

        .form-control-mockup, .form-select-mockup {
            width: 100%;
            padding: 10px 14px;
            background-color: #f1f3f5;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            font-family: inherit;
        }

        textarea.form-control-mockup {
            min-height: 72px;
            resize: vertical;
        }

        .form-control-mockup:focus, .form-select-mockup:focus {
            outline: none;
            background-color: #fff;
            border-color: #1e3c72;
        }

        .uppercase-input {
            text-transform: uppercase;
        }

        input[type="file"].form-control-mockup {
            padding: 8px;
            font-size: 13px;
            background: #fff;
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
            margin-bottom: 25px;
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

        @media (max-width: 640px) {
            .yudisium-form-wrapper {
                width: calc(100% - 32px);
            }

            .form-container-box {
                padding: 28px 24px;
            }

            .form-row-mockup {
                flex-direction: column;
                gap: 6px;
            }

            .form-label-mockup {
                flex: none;
                padding-top: 0;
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
                <h1>PENDAFTARAN YUDISIUM</h1>
            </div>
        </section>

        <section id="main-content" class="main-content section">
            <div class="yudisium-form-wrapper">
                <div class="form-container-box">
                    <h2 class="form-title-custom">SURAT PENDAFTARAN YUDISIUM</h2>
                    
                    <div class="petunjuk-box">
                        <h5>Petunjuk Pengisian Form Pendaftaran Yudisium</h5>
                        Mohon mengisi formulir ini dengan lengkap dan teliti sesuai dengan data akademik yang sebenarnya. Pastikan seluruh dokumen yang diunggah berformat <b>PDF</b> dengan ketentuan nama file otomatis tersusun (<b>NIM_Nama File</b>). Periksa kembali setiap jawaban sebelum mengirimkan formulir.
                    </div>

                    <?php if ($yudisium_message !== null): ?>
                        <div class="yudisium-alert yudisium-alert-<?= htmlspecialchars($yudisium_message['type'], ENT_QUOTES, 'UTF-8'); ?>" role="status">
                            <?= htmlspecialchars($yudisium_message['text'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>

                    <form action="proses_yudisium.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Email</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="email" id="email" name="email" autocomplete="email" required placeholder="Masukkan email aktif">
                            </div>
                        </div>

                        <div class="form-section-title">A. Data Mahasiswa</div>
                        
                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Nomor Urut Tugas Akhir<small>(berdasarkan data yang diberikan admin)</small></div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="text" id="nomor_urut_ta" name="nomor_urut_ta" required>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Nama Lengkap<small>(huruf balok)</small></div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup uppercase-input" type="text" id="nama_mahasiswa" name="nama_mahasiswa" required>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Nomor Induk Mahasiswa (NIM)</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="text" id="nim" name="nim" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required placeholder="Masukkan NIM">
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">N.I.K (Nomor Induk Kependudukan - sesuai KTP)</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="text" id="nik" name="nik" inputmode="numeric" required>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Tempat/Tanggal Lahir<small>(sesuai ijazah terakhir)</small></div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="text" id="tempat_tanggal_lahir" name="tempat_tanggal_lahir" placeholder="Contoh: Yogyakarta, 17 Agustus 2000" required>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Jenis Kelamin</div>
                            <div class="form-input-mockup">
                                <select class="form-select-mockup" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Nomor Telepon</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="tel" id="no_hp" name="no_hp" autocomplete="tel" required placeholder="Masukkan nomor telepon aktif">
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Judul TA.02 + Studi Kasus (Bahasa Indonesia)<small> (Judul dengan Huruf Balok dan Studi Kasus dalam Kurung dengan Huruf Kapital)</small></div>
                            <div class="form-input-mockup">
                                <textarea class="form-control-mockup" id="judul_ta" name="judul_ta" required></textarea>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Judul TA.02 + Studi Kasus (Bahasa Inggris)<small>(Judul dengan Huruf Balok dan Studi Kasus dalam Kurung dengan Huruf Kapital)</small></div>
                            <div class="form-input-mockup">
                                <textarea class="form-control-mockup" id="judul_ta_inggris" name="judul_ta_inggris" required></textarea>
                            </div>
                        </div>

                        <div class="form-section-title">B. Data Akademik</div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Tanggal Masuk Kuliah</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="date" id="tanggal_masuk" name="tanggal_masuk" required>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Tanggal Sidang Pendadaran</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="date" id="tanggal_sidang" name="tanggal_sidang">
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Indeks Prestasi Kumulatif<small>(IPK, contoh: 3.80)</small></div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="number" id="ipk" name="ipk" min="0" max="4" step="0.01">
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Jumlah SKS</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="number" id="jumlah_sks" name="jumlah_sks" min="0" step="1">
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Skor Nilai TOEFL</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="number" id="skor_toefl" name="skor_toefl" min="0" step="1">
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Dosen Pembimbing Akademik/Wali</div>
                            <div class="form-input-mockup">
                                <select class="form-select-mockup" name="dosen_pa">
                                    <option value="">Pilih Dosen Pembimbing Akademik</option>
                                    <?php foreach ($daftar_dosen as $dosen): ?>
                                        <option value="<?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-section-title">C. Dosen Pembimbing TA/Skripsi</div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Jumlah Dosen Pembimbing TA</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="number" id="jumlah_pembimbing_ta" name="jumlah_pembimbing_ta" min="1" step="1">
                            </div>
                        </div>

                        <div class="form-section-title">D. Dosen Pembimbing/Ketua Sidang</div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Nama Dosen Pembimbing</div>
                            <div class="form-input-mockup">
                                <select class="form-select-mockup" name="dosen_pembimbing">
                                    <option value="">Pilih Dosen Pembimbing</option>
                                    <?php foreach ($daftar_dosen as $dosen): ?>
                                        <option value="<?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Nama Ketua Sidang</div>
                            <div class="form-input-mockup">
                                <select class="form-select-mockup" name="ketua_sidang">
                                    <option value="">Pilih Ketua Sidang</option>
                                    <?php foreach ($daftar_dosen as $dosen): ?>
                                        <option value="<?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-section-title">E. Dosen Penguji Sidang Pendadaran</div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Dosen Penguji I</div>
                            <div class="form-input-mockup">
                                <select class="form-select-mockup" name="dosen_penguji_1" required>
                                    <option value="">Pilih Dosen Penguji 1</option>
                                    <?php foreach ($daftar_dosen as $dosen): ?>
                                        <option value="<?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Dosen Penguji II</div>
                            <div class="form-input-mockup">
                                <select class="form-select-mockup" name="dosen_penguji_2" required>
                                    <option value="">Pilih Dosen Penguji 2</option>
                                    <?php foreach ($daftar_dosen as $dosen): ?>
                                        <option value="<?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($dosen, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-section-title">F. Data Pelengkap</div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Sekolah Asal<small>(contoh: SMA 1 Cirebon)</small></div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="text" id="sekolah_asal" name="sekolah_asal">
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Nama Orang Tua<small>(sesuai ijazah)</small></div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="text" id="nama_ortu" name="nama_ortu" required>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Alamat Orang Tua<small>(lengkap sampai tingkat provinsi)</small></div>
                            <div class="form-input-mockup">
                                <textarea class="form-control-mockup" id="alamat_ortu" name="alamat_ortu" required></textarea>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Pekerjaan Orang Tua<small>(lengkap dengan jabatan, nama instansi dan kota/kabupaten/provinsi)</small></div>
                            <div class="form-input-mockup">
                                <textarea class="form-control-mockup" id="pekerjaan_ortu" name="pekerjaan_ortu" required></textarea>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Alamat tempat tinggal di Yogyakarta<small>(diisi mahasiswa asal Yogyakarta dan tinggal bersama orang tua)</small></div>
                            <div class="form-input-mockup">
                                <textarea class="form-control-mockup" id="alamat_yogyakarta" name="alamat_yogyakarta" required></textarea>
                            </div>
                        </div>

                        <div class="form-section-title">G. Upload Persyaratan (Format PDF)</div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Formulir Pendaftaran Yudisium Sarjana (F-YD.b)</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_pendaftaran" name="berkas_pendaftaran" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Surat Keterangan Penyelesaian Laporan (F-YD.c)</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_penyelesaian_laporan" name="berkas_penyelesaian_laporan" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Cover, Lembar Pengesahan dan Pernyataan Bermeterai<small>(sudah ditandatangani dan dicap dari fakultas)</small></div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_pengesahan" name="berkas_pengesahan" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Surat Keterangan Bebas Laboratorium (F-YD.b)</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_bebas_lab" name="berkas_bebas_lab" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Transkrip Nilai Final Tanda Tangan Dosen Pembimbing</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_transkrip" name="berkas_transkrip" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Pas Foto Hitam Putih<small>(pakaian jas dan berdasi)</small></div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_foto" name="berkas_foto" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Ijazah SLTA</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_ijazah_slta" name="berkas_ijazah_slta" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Akta Kelahiran</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_akta" name="berkas_akta" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Surat Bebas Perpustakaan Pusat</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_bebas_pustaka_pusat" name="berkas_bebas_pustaka_pusat" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Surat Bebas Perpustakaan Jurusan (Fakultas)</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_bebas_pustaka_jurusan" name="berkas_bebas_pustaka_jurusan" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Sertifikat TOEFL &gt;= 400</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_toefl" name="berkas_toefl" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Kartu Tanda Penduduk (KTP)</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_ktp" name="berkas_ktp" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="form-row-mockup">
                            <div class="form-label-mockup">Surat Penunjukan Pembimbing TA</div>
                            <div class="form-input-mockup">
                                <input class="form-control-mockup" type="file" id="berkas_penunjukan_pembimbing" name="berkas_penunjukan_pembimbing" accept=".pdf" required>
                                <span class="sub-label-text">Upload 1 file yang didukung: <b>PDF</b>. Maks 1 MB.</span>
                            </div>
                        </div>

                        <div class="pernyataan-bawah">
                            Dengan ini saya menyatakan semua data sudah diunggah lengkap sesuai yang dipersyaratkan. Apabila ada data yang tidak sesuai atau belum lengkap, maka saya bersedia menerima sanksi dibatalkan pelaksanaan Yudisium periode ini.
                        </div>

                        <div class="radio-group">
                            <label style="margin-right: 20px; cursor: pointer;">
                                <input type="checkbox" id="pernyataan_setuju" name="pernyataan_setuju" value="1" required> Saya Setuju & Menyatakan Benar
                            </label>
                        </div>

                        <div style="overflow: hidden; margin-top: 25px;">
                            <a href="panduan-akademik.php" class="btn-back-custom" style="float: left;">Kembali</a>
                            <button class="btn-submit-mockup" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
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
                    preloader.style.display = 'none';
                }

                if (mainContent) {
                    mainContent.style.opacity = '1';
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