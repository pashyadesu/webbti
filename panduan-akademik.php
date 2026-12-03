<?php
session_start();

if (empty($_SESSION['mahasiswa_nim'])) {
    $kategori_diminta = isset($_GET['kategori']) ? $_GET['kategori'] : 'Kerja Praktik';
    $kategori_tersedia = ['Kerja Praktik', 'Tugas Akhir', 'Hubungi Dosen'];
    $kategori_aktif = in_array($kategori_diminta, $kategori_tersedia, true)
        ? $kategori_diminta
        : 'Kerja Praktik';
    $redirect_kategori = [
        'Kerja Praktik' => 'panduan-akademik.php?kategori=Kerja+Praktik',
        'Tugas Akhir' => 'panduan-akademik.php?kategori=Tugas+Akhir',
        'Hubungi Dosen' => 'panduan-akademik.php?kategori=Hubungi+Dosen',
    ];
    $_SESSION['mahasiswa_redirect'] = $redirect_kategori[$kategori_aktif];
    header('Location: login-mahasiswa.php');
    exit;
}

include 'koneksi.php';

$kategori_diminta = isset($_GET['kategori']) ? $_GET['kategori'] : 'Kerja Praktik';
$kategori_tersedia = ['Kerja Praktik', 'Tugas Akhir', 'Hubungi Dosen'];
$kategori_aktif = in_array($kategori_diminta, $kategori_tersedia, true)
    ? $kategori_diminta
    : 'Kerja Praktik';

$data_kategori = null;
$lampiran = [];
$kontak_dosen = [];

if ($kategori_aktif === 'Hubungi Dosen') {
    $query_dosen = mysqli_query($koneksi, "SELECT TRIM(nidn) AS nidn, TRIM(nama_lengkap) AS nama_lengkap, TRIM(email) AS email FROM dosen ORDER BY nama_lengkap ASC");
    if ($query_dosen === false) {
        throw new RuntimeException('Gagal memuat daftar dosen: ' . mysqli_error($koneksi));
    }
    while ($row_dosen = mysqli_fetch_assoc($query_dosen)) {
        $nidn = $row_dosen['nidn'];
        $email = trim($row_dosen['email'] ?? '');
        $kontak_dosen[] = [
            'nidn' => $nidn,
            'nama_lengkap' => $row_dosen['nama_lengkap'],
            'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '',
        ];
    }
} else {
    $stmt_kategori = mysqli_prepare($koneksi, "SELECT * FROM panduan_kategori WHERE kategori = ?");
    mysqli_stmt_bind_param($stmt_kategori, 's', $kategori_aktif);
    mysqli_stmt_execute($stmt_kategori);
    $q_kategori = mysqli_stmt_get_result($stmt_kategori);
    $data_kategori = mysqli_fetch_assoc($q_kategori);

    $stmt_lampiran = mysqli_prepare($koneksi, "SELECT * FROM panduan_lampiran WHERE kategori = ? ORDER BY jenis, id ASC");
    mysqli_stmt_bind_param($stmt_lampiran, 's', $kategori_aktif);
    mysqli_stmt_execute($stmt_lampiran);
    $q_lampiran = mysqli_stmt_get_result($stmt_lampiran);
    while ($row = mysqli_fetch_assoc($q_lampiran)) {
        $lampiran[$row['jenis']][] = $row;
    }
}
$csrf_token = $_SESSION['mahasiswa_csrf'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Panduan Akademik - Teknik Industri</title>
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
        <style>
            .form-card-wrapper {
                max-width: 920px;
                margin: 30px auto;
                padding: 0 15px;
            }
            .form-card-box {
                background: #ffffff;
                border-radius: 12px;
                padding: 40px 55px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            }
            .form-card-title {
                text-align: center;
                color: #0b2e59;
                font-size: 22px;
                font-weight: 700;
                margin: 0 0 12px 0;
                letter-spacing: 0.5px;
            }
            .form-card-divider {
                border: none;
                height: 2px;
                background-color: #2196f3;
                width: 85%;
                margin: 0 auto 35px auto;
            }
            .form-row-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 20px;
                gap: 20px;
            }
            .form-row-item.align-top {
                align-items: flex-start;
            }
            .form-row-item[hidden] {
                display: none;
            }
            .form-row-item label {
                width: 32%;
                font-weight: 600;
                color: #333333;
                font-size: 15px;
                margin: 0;
            }
            .form-input-gray {
                width: 68%;
                background-color: #ebebeb;
                border: 1px solid #dcdcdc;
                border-radius: 6px;
                padding: 11px 14px;
                font-size: 14px;
                color: #222222;
                outline: none;
                box-sizing: border-box;
                transition: border-color 0.2s, background-color 0.2s;
            }
            .form-input-gray:focus {
                background-color: #ffffff;
                border-color: #2196f3;
            }
            .form-input-gray[readonly] {
                color: #555555;
                cursor: not-allowed;
            }
            .preview-box-gray {
                width: 68%;
                background-color: #f4f6f9;
                border: 1px solid #dcdcdc;
                border-radius: 6px;
                padding: 15px;
                font-size: 14px;
                color: #222222;
                line-height: 1.6;
                box-sizing: border-box;
                min-height: 180px;
                font-family: inherit;
                resize: vertical;
            }
            .preview-box-gray:not(:disabled) {
                background-color: #ffffff;
                border-color: #cbd5e1;
            }
            .preview-box-gray:focus {
                border-color: #2196f3;
                outline: none;
            }
            .status-info-text {
                text-align: right;
                font-size: 13px;
                color: #6c757d;
                margin: 5px 0 25px 0;
            }
            .form-card-actions {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-top: 25px;
            }
            .btn-action-gray {
                background-color: #6c757d;
                color: #ffffff !important;
                padding: 10px 26px;
                border-radius: 6px;
                font-weight: 600;
                font-size: 14px;
                text-decoration: none !important;
                display: inline-block;
                transition: background-color 0.2s;
            }
            .btn-action-gray:hover {
                background-color: #5a6268;
            }
            .btn-action-green {
                background-color: #a3cfb4;
                color: #ffffff !important;
                padding: 10px 26px;
                border-radius: 6px;
                font-weight: 600;
                font-size: 14px;
                text-decoration: none !important;
                display: inline-block;
                pointer-events: none;
                transition: background-color 0.2s;
            }
            .btn-action-green.is-ready {
                background-color: #198754;
                pointer-events: auto;
                cursor: pointer;
            }
            .btn-action-green.is-ready:hover {
                background-color: #157347;
            }

            @media (max-width: 768px) {
                .form-card-box {
                    padding: 25px 20px;
                }
                .form-row-item {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 8px;
                }
                .form-row-item label,
                .form-input-gray,
                .preview-box-gray {
                    width: 100%;
                }
            }
        </style>
    </head>
    <body>
        <div id="preloader"></div>
        <!--NAVIGATION BAR START-->
        <?php include 'layout/navbar.php'; ?>
        <!--NAVIGATION BAR END-->

        <!--CONTENT START-->
        <main>
            <section id="title-content" class="title-content section">
                <div class="section-title">    
                    <h1>PANDUAN AKADEMIK</h1>
                    <div style="display:flex;justify-content:center;align-items:center;gap:12px;flex-wrap:wrap;">
                        <span>Mahasiswa: <?php echo htmlspecialchars($_SESSION['mahasiswa_nim'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <form action="login-mahasiswa.php" method="post" style="margin:0;">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="aksi" value="keluar">
                            <button type="submit" class="btn-custom btn-outline">Keluar</button>
                        </form>
                    </div>
                </div>
            </section>

            <section id="main-content" class="main-content section">
                <div class="tab-menu">
                    <a class="<?php echo ($kategori_aktif == 'Kerja Praktik') ? 'active' : ''; ?>" href="panduan-akademik.php?kategori=Kerja+Praktik">Kerja Praktik</a>
                    <a class="<?php echo ($kategori_aktif == 'Tugas Akhir') ? 'active' : ''; ?>" href="panduan-akademik.php?kategori=Tugas+Akhir">Tugas Akhir</a>
                    <a class="<?php echo ($kategori_aktif == 'Hubungi Dosen') ? 'active' : ''; ?>" href="panduan-akademik.php?kategori=Hubungi+Dosen">Hubungi Dosen</a>
                </div>

                <?php if ($kategori_aktif === 'Hubungi Dosen') { ?>
                <div class="form-card-wrapper">
                    <div class="form-card-box">
                        <h2 class="form-card-title">HUBUNGI DOSEN</h2>
                        <hr class="form-card-divider">

                        <div class="form-row-item">
                            <label for="chat-nama-mhs">Nama Mahasiswa</label>
                            <input type="text" id="chat-nama-mhs" class="form-input-gray" placeholder="Masukkan nama lengkap Anda" required>
                        </div>

                        <div class="form-row-item">
                            <label for="chat-nim-mhs">NIM</label>
                            <input type="text" id="chat-nim-mhs" class="form-input-gray" value="<?php echo htmlspecialchars($_SESSION['mahasiswa_nim'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
                        </div>

                        <div class="form-row-item">
                            <label for="chat-dosen">Nama Dosen</label>
                            <select id="chat-dosen" class="form-input-gray">
                                <option value="">Pilih Nama Dosen</option>
                                <?php foreach ($kontak_dosen as $dosen) {
                                    $nidn_aman = htmlspecialchars($dosen['nidn'], ENT_QUOTES, 'UTF-8');
                                    $nama_dosen_aman = htmlspecialchars($dosen['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                                    $email_dosen_aman = htmlspecialchars($dosen['email'], ENT_QUOTES, 'UTF-8');
                                    $keterangan = $dosen['email'] === '' ? ' (Email belum tersedia)' : '';
                                ?>
                                    <option value="<?php echo $nidn_aman; ?>" data-nama="<?php echo $nama_dosen_aman; ?>" data-email="<?php echo $email_dosen_aman; ?>">
                                        <?php echo $nama_dosen_aman . $keterangan; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-row-item">
                            <label for="chat-keperluan">Keperluan</label>
                            <select id="chat-keperluan" class="form-input-gray">
                                <option value="">Pilih Keperluan</option>
                                <option value="Perwalian / Konsultasi Akademik">Perwalian / Konsultasi Akademik</option>
                                <option value="Kerja Praktik (KP)">Kerja Praktik (KP)</option>
                                <option value="Tugas Akhir (TA)">Tugas Akhir (TA)</option>
                                <option value="Tanda Tangan Berkas">Tanda Tangan Berkas</option>
                                <option value="Transkrip Nilai">Transkrip Nilai</option>
                                <option value="Beasiswa">Beasiswa</option>
                                <option value="lainnya">Lainnya...</option>
                            </select>
                        </div>

                        <div class="form-row-item" id="chat-keperluan-lainnya-container" hidden>
                            <label for="chat-keperluan-lainnya">Rincian Keperluan</label>
                            <input type="text" id="chat-keperluan-lainnya" class="form-input-gray" maxlength="120" placeholder="Contoh: Pengajuan surat rekomendasi">
                        </div>

                        <div class="form-row-item align-top">
                            <label for="chat-pesan-preview">Pratinjau Pesan</label>
                            <textarea id="chat-pesan-preview" class="preview-box-gray" rows="9" placeholder="Silakan isi nama mahasiswa, pilih dosen, dan pilih keperluan untuk melihat pratinjau email." disabled></textarea>
                        </div>

                        <p id="chat-dosen-status" class="status-info-text">Lengkapi data di atas untuk menyiapkan email.</p>

                        <div class="form-card-actions">
                            <a href="panduan-akademik.php?kategori=Kerja+Praktik" class="btn-action-gray">Kembali</a>
                            <a id="chat-dosen-button" class="btn-action-green" aria-disabled="true" tabindex="-1">Kirim Email</a>
                        </div>
                    </div>
                </div>
                <?php } else { ?>
                <div class="list-item">
                    <h2><?php echo strtoupper($kategori_aktif); ?></h2> 
                    <hr style="width: 40%; height: 5px; margin: -25px 25px -10px; background-color: #58b0f3;">
                    
                    <p style="margin-top: 20px;">
                        <?php 
                        if ($data_kategori) {
                            echo nl2br($data_kategori['deskripsi']); 
                        } else {
                            echo "Data deskripsi belum tersedia.";
                        }
                        ?>
                    </p>
                    
                    <p>
                        Buku Panduan <?php echo ($kategori_aktif == 'Kerja Praktik') ? 'KP' : 'TA'; ?> secara lengkap dapat diunduh 
                        <a href="assets/berkas/<?php echo $data_kategori['link_buku'] ?? ''; ?>" target="_blank" rel="noopener noreferrer">Buku Panduan</a>.
                    </p>

                    <div class="link-section" style="margin-top: 30px; margin-bottom: 35px;">
                        <h3>Alur Pelaksanaan <?php echo ($kategori_aktif == 'Kerja Praktik') ? 'KP' : 'TA'; ?></h3>
                        <div style="text-align: center; margin-top: 15px;">
                            <?php 
                            $gambar_alur = ($kategori_aktif == 'Tugas Akhir') ? 'flowchart_ta_1788593801.png' : 'flowchart_kp_1788593791.png';
                            ?>
                            <img src="assets/img/<?php echo $gambar_alur; ?>" alt="Flowchart <?php echo ($kategori_aktif == 'Kerja Praktik') ? 'KP' : 'TA'; ?>" style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        </div>
                    </div>

                    <div class="link-section">
                        <h3>Tautan Penting</h3>
                        <div class="button-grid-2">
                            <?php 
                            if (isset($lampiran['Tautan Penting'])) {
                                foreach ($lampiran['Tautan Penting'] as $lam) { 
                            ?>
                                <a href="<?php echo $lam['url_link']; ?>" class="btn-custom btn-primary">
                                    <span class="btn-icon">🔗</span> <?php echo $lam['judul']; ?>
                                </a>
                            <?php 
                                } 
                            } else { 
                                echo "<p class='text-muted'>Belum ada tautan penting.</p>"; 
                            }
                            ?>
                            <?php if ($kategori_aktif == 'Kerja Praktik') { ?>
                                <a href="form-pengajuan-kp.php" class="btn-custom btn-primary">
                                    <span class="btn-icon">🔗</span> Pengajuan Dosen Pembimbing Kerja Praktik
                                </a>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="link-section">
                        <h3>Unduh Berkas Keperluan <?php echo ($kategori_aktif == 'Kerja Praktik') ? 'KP' : 'TA'; ?></h3>
                        <div class="button-grid">
                            <?php if ($kategori_aktif == 'Kerja Praktik') { ?>
                                <a href="assets/berkas/berkas_1785223867.docx" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Logbook Bimbingan Kerja Praktik
                                </a>
                                <a href="assets/berkas/berkas_1785223914.docx" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Formulir Penilaian Kerja Praktik
                                </a>
                                <a href="assets/berkas/berkas_1785224038.docx" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Template Penulisan Laporan Kerja Praktik
                                </a>
                                <a href="assets/berkas/berkas_1785223815.docx" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Formulir Daftar Hadir Peserta Seminar Kerja Praktik
                                </a>
                                <a href="assets/berkas/berkas_1785223887.docx" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Logbook Kegiatan Kerja Praktik
                                </a>
                                <a href="assets/berkas/berkas_1785224000.docx" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Surat Keterangan Penyelesaian Laporan Kerja Praktik
                                </a>
                            <?php } else { ?>
                                <a href="assets/berkas/berkas_1785222130.docx" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Surat Izin Pengambilan Data Tugas Akhir
                                </a>
                                <a href="assets/berkas/berkas_1785223709.pdf" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Formulir Persyaratan Tugas Akhir 2
                                </a>
                                <a href="assets/berkas/berkas_1785223737.pdf" class="btn-custom btn-outline" download>
                                    <span class="btn-icon">📄</span> Formulir Persyaratan Yudisium
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </section>
        </main>

        <?php if ($kategori_aktif === 'Hubungi Dosen') { ?>
        <script>
            (function () {
                var namaInput = document.getElementById('chat-nama-mhs');
                var dosenSelect = document.getElementById('chat-dosen');
                var keperluanSelect = document.getElementById('chat-keperluan');
                var lainnyaContainer = document.getElementById('chat-keperluan-lainnya-container');
                var lainnyaInput = document.getElementById('chat-keperluan-lainnya');
                var pratinjau = document.getElementById('chat-pesan-preview');
                var status = document.getElementById('chat-dosen-status');
                var tombol = document.getElementById('chat-dosen-button');
                var nimMahasiswa = <?php echo json_encode($_SESSION['mahasiswa_nim'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
                var emailDosenAktif = '';
                var namaDosenAktif = '';

                function formatTitleCase(teks) {
                    return teks.toLowerCase().replace(/(^|\s)\S/g, function (huruf) {
                        return huruf.toUpperCase();
                    });
                }

                function perbaruiTautanEmail() {
                    var posisiKursor = namaInput.selectionStart;
                    namaInput.value = formatTitleCase(namaInput.value);
                    namaInput.setSelectionRange(posisiKursor, posisiKursor);

                    var namaMahasiswa = namaInput.value.trim();
                    var dosenTerpilih = dosenSelect.options[dosenSelect.selectedIndex];
                    var keperluan = keperluanSelect.value;
                    emailDosenAktif = dosenTerpilih ? dosenTerpilih.getAttribute('data-email') : '';
                    namaDosenAktif = dosenTerpilih ? dosenTerpilih.getAttribute('data-nama') : '';
                    var rincian = lainnyaInput.value.trim();

                    lainnyaContainer.hidden = keperluan !== 'lainnya';
                    lainnyaInput.required = keperluan === 'lainnya';
                    tombol.removeAttribute('href');
                    tombol.setAttribute('aria-disabled', 'true');
                    tombol.setAttribute('tabindex', '-1');
                    tombol.classList.remove('is-ready');

                    if (!namaMahasiswa || !dosenSelect.value || !keperluan) {
                        pratinjau.value = '';
                        pratinjau.disabled = true;
                        status.textContent = 'Lengkapi data di atas untuk menyiapkan email.';
                        return;
                    }

                    if (keperluan === 'lainnya' && !rincian) {
                        pratinjau.value = '';
                        pratinjau.disabled = true;
                        status.textContent = 'Tuliskan rincian keperluan terlebih dahulu.';
                        return;
                    }

                    var keperluanFinal = (keperluan === 'lainnya') ? rincian : keperluan;

                    var pesan = "Assalamualaikum warahmatullahi wabarakatuh.\n\n" +
                        "Selamat pagi/siang Bapak/Ibu " + namaDosenAktif + ", mohon maaf mengganggu waktu Bapak/Ibu. " +
                        "Izin memperkenalkan diri, saya " + namaMahasiswa + " NIM " + nimMahasiswa + ", mahasiswa Program Studi Teknik Industri Kelas (TI-X) pada kelas (Mata Kuliah).\n\n" +
                        "Melalui pesan ini, saya bermaksud menghubungi Bapak/Ibu terkait keperluan " + keperluanFinal + ". " +
                        "Mohon arahan dan informasi Bapak/Ibu berkenan untuk bertemu.\n" +
                        "Terima kasih Bapak/Ibu.";

                    pratinjau.disabled = false;
                    pratinjau.value = pesan;

                    if (!emailDosenAktif) {
                        status.textContent = 'Email dosen ini belum tersedia atau tidak valid di sistem.';
                        return;
                    }

                    perbaruiHrefEmail();
                    tombol.removeAttribute('aria-disabled');
                    tombol.removeAttribute('tabindex');
                    tombol.classList.add('is-ready');
                    status.textContent = 'Email untuk ' + namaDosenAktif + ' siap dikirim (pesan dapat diedit pada kotak di atas).';
                }

                function perbaruiHrefEmail() {
                    var namaMahasiswa = namaInput.value.trim();
                    var subjek = 'Konsultasi Akademik - ' + nimMahasiswa + ' - ' + namaMahasiswa;
                    tombol.href = 'mailto:' + emailDosenAktif +
                        '?subject=' + encodeURIComponent(subjek) +
                        '&body=' + encodeURIComponent(pratinjau.value);
                }

                namaInput.addEventListener('input', perbaruiTautanEmail);
                dosenSelect.addEventListener('change', perbaruiTautanEmail);
                keperluanSelect.addEventListener('change', perbaruiTautanEmail);
                lainnyaInput.addEventListener('input', perbaruiTautanEmail);
                pratinjau.addEventListener('input', perbaruiHrefEmail);
                perbaruiTautanEmail();
            }());
        </script>
        <?php } ?>
        <!--CONTENT END-->

        <!--FOOTER START-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER END-->
    </body>
</html>