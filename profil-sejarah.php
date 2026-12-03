<?php
include 'koneksi.php';

// 2. Mengambil data khusus kolom 'sejarah' dari tabel profil_prodi
$query_profil = mysqli_query($koneksi, "SELECT sejarah FROM profil_prodi WHERE id = 1");

// Cek koneksi database
if (!$query_profil) {
    die("<div style='padding-top: 150px; text-align: center; color: red;'>
            <h3>Gagal Memuat Data!</h3>
            <p>Pesan Error MySQL: " . mysqli_error($koneksi) . "</p>
         </div>");
}

$profil = mysqli_fetch_assoc($query_profil);
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sejarah - Teknik Industri</title>
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    </head>
    <body>
        <div id="preloader"></div>
        <!--NAVIGATION BAR-->
        <?php include 'layout/navbar.php'; ?>
        <!--NAVIGATION BAR-->

        <!--CONTENT START-->
        <main>
            <section id="title-content" class="title-content section">
                <div class="section-title">   
                <h1>SEJARAH</h1>
                </div>
            </section>
            <section id="main-content" class="main-content section">
                <div class="list-item">
                    <h2>SEJARAH</h2> 
                    <hr style="width: 40%; height: 5px; margin: -25px 25px 15px; background-color: #58b0f3;">
                    
                    <!-- AREA DATA DINAMIS DARI DATABASE -->
                    <div style="text-align: justify;">
                        <?php 
                        if(!empty($profil['sejarah'])) {
                            // 1. Normalisasi enter dari berbagai jenis sistem operasi (Windows/Mac/Linux)
                            $teks_sejarah = str_replace(array("\r\n", "\r"), "\n", $profil['sejarah']);
                            
                            // 2. Pecah teks setiap kali ada 2 enter (baris kosong / ganti paragraf)
                            $paragraf = explode("\n\n", $teks_sejarah);
                            
                            // 3. Tampilkan setiap pecahan dengan dibungkus tag <p> otomatis
                            foreach ($paragraf as $p) {
                                $p = trim($p);
                                if (!empty($p)) {
                                    // Gunakan nl2br() juga agar enter 1 kali (tanpa baris kosong) tetap menjadi baris baru
                                    echo "<p style='margin-bottom: 15px;'>" . nl2br($p) . "</p>";
                                }
                            }
                        } else {
                            echo "<p>Data sejarah Program Studi belum ditambahkan. Silakan perbarui melalui Dashboard Admin.</p>";
                        }
                        ?>
                    </div>
                    <!-- AKHIR AREA DATA DINAMIS -->

                </div>
            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER-->
        
    </body>
</html>