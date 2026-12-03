<?php
include 'koneksi.php';

// Mengambil data prestasi dari database
$query_prestasi = mysqli_query($koneksi, "SELECT * FROM prestasi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Prestasi - Teknik Industri</title>
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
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
                <h1>PRESTASI</h1>
                </div>
            </section>
            <section id="prestasi-unggulan" class="prestasi-section">
                <div class="container">
                    <h2 class="section-title-center" data-aos="fade-up">Prestasi Unggulan</h2>
                    <div class="swiper prestasi-swiper" data-aos="fade-up" data-aos-delay="200">
                        <div class="swiper-wrapper">
                            <?php 
                            if(mysqli_num_rows($query_prestasi) > 0) {
                                while($row = mysqli_fetch_assoc($query_prestasi)) { 
                            ?>
                            <div class="swiper-slide">
                                <div class="prestasi-card">
                                    <div class="prestasi-img">
                                        <img src="<?php echo $url_admin; ?>assets/img/informasi/<?php echo $row['gambar']; ?>" alt="<?php echo $row['judul']; ?>">
                                        <span class="badge-kategori"><?php echo $row['tingkat']; ?></span>
                                    </div>
                                    <div class="prestasi-info">
                                        <span class="prestasi-date"><?php echo $row['tanggal']; ?></span>
                                        <h3><?php echo $row['judul']; ?></h3>
                                        <p class="prestasi-author"><?php echo $row['nama_mahasiswa']; ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php 
                                } 
                            } else {
                                echo "<p class='text-center w-100' style='padding: 20px;'>Belum ada data prestasi yang diunggah.</p>";
                            }
                            ?>
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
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