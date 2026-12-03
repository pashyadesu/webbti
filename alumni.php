<?php
include 'koneksi.php';

// Mengambil data alumni dari database
$query_alumni = mysqli_query($koneksi, "SELECT * FROM alumni ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Alumni - Teknik Industri</title>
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
                <h1>ALUMNI</h1>
                </div>
            </section>
            <section id="main-content" class="main-content section">
                <div class="container">
                    <div class="section-header">
                        <h2>GALERI ALUMNI</h2> 
                        <div class="title-line"></div>
                    </div>
                    <div class="swiper alumni-swiper" data-aos="fade-up" data-aos-delay="200">
                        <div class="swiper-wrapper">
                            
                            <?php 
                            if(mysqli_num_rows($query_alumni) > 0) {
                                while($row = mysqli_fetch_assoc($query_alumni)) { 
                            ?>
                            <!-- Slide Item -->
                            <div class="swiper-slide">
                                <div class="alumni-card">
                                    <div class="card-img">
                                        <img src="<?php echo $url_admin; ?>assets/img/mahasiswa/<?php echo $row['foto']; ?>" alt="<?php echo $row['nama']; ?>"/>
                                    </div>
                                    <div class="card-info">
                                        <h3><?php echo $row['nama']; ?></h3>
                                        <span class="company-badge"><?php echo $row['pekerjaan']; ?></span>
                                        <p class="tahun-lulus">Lulusan Tahun: <?php echo $row['tahun_lulus']; ?></p>
                                        <span class="testimoni-text">"<?php echo nl2br($row['testimoni']); ?>"</span>
                                    </div>
                                </div>
                            </div>
                            <?php 
                                } 
                            } else { 
                                echo "<p class='text-center text-muted w-100'>Belum ada data galeri alumni.</p>"; 
                            } 
                            ?>
                            
                        </div>
                        
                        <!-- Navigasi Bawah (Titik & Panah) -->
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