<?php
include 'koneksi.php';

// Mengambil konten fasilitas perpustakaan
$query_perpus = mysqli_query($koneksi, "SELECT konten FROM fasilitas_umum WHERE kategori='Perpustakaan'");
$data_perpus = mysqli_fetch_assoc($query_perpus);
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Perpustakaan - Teknik Industri</title>
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
        <style>
            .dynamic-content p {
                text-align: justify;
                margin-bottom: 15px;
            }
            .dynamic-content ul, .dynamic-content ol {
                padding-left: 40px; /* Menggeser poin agar sejajar dengan paragraf */
                margin-bottom: 20px;
                text-align: justify;
            }
            .dynamic-content li {
                margin-bottom: 8px; /* Memberi jarak antar poin agar tidak terlalu rapat */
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
                <h1>PERPUSTAKAAN</h1>
                </div>
            </section>
            <section id="main-content" class="main-content section">
                <div class="list-item">
                    <h2>PERPUSTAKAAN</h2> 
                    <hr style="width: 40%; height: 5px; margin: -25px 25px -10px; background-color: #58b0f3;">
                    <div class="dynamic-content" style="margin-top: 20px;">
                        <?php 
                        // Mencetak konten editor teks secara langsung
                        if ($data_perpus && !empty($data_perpus['konten'])) {
                            echo $data_perpus['konten'];
                        } else {
                            echo "<p>Deskripsi perpustakaan belum ditambahkan.</p>";
                        }
                        ?>
                    </div>
                </div>
            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER START-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER END-->
    </body>
</html>