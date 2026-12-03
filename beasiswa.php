<?php
include 'koneksi.php';

// Mengambil data beasiswa dari database
$query_beasiswa = mysqli_query($koneksi, "SELECT * FROM beasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Beasiswa - Teknik Industri</title>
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
                <h1>BEASISWA</h1>
                </div>
            </section>
            <section class="scholarship-section">
                <div class="scholarship-grid">
                    <?php 
                    if(mysqli_num_rows($query_beasiswa) > 0) {
                        $delay = 0;
                        while($row = mysqli_fetch_assoc($query_beasiswa)) { 
                    ?>
                    <div class="scholarship-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="<?php echo $delay; ?>">
                        <div class="card-top-border" style="background: linear-gradient(90deg, #1e3a8a, #3b82f6);"></div>
                        <div class="scholarship-content">
                            <!-- Menampilkan Poster -->
                            <img src="<?php echo $url_admin; ?>assets/img/mahasiswa/<?php echo $row['gambar']; ?>" alt="<?php echo $row['judul']; ?>" class="scholarship-poster">
                            
                            <h3 class="scholarship-title"><?php echo $row['judul']; ?></h3>
                            <p class="scholarship-desc"><?php echo nl2br($row['deskripsi']); ?></p>
                            
                            <a href="<?php echo $row['link_daftar']; ?>" class="btn-apply" target="_blank">Lihat Detail & Daftar</a>
                        </div>
                    </div>
                    <?php 
                            $delay += 100; // Efek animasi muncul bergantian
                        } 
                    } else {
                        echo "<p style='text-align: center; width: 100%;'>Belum ada informasi beasiswa saat ini.</p>";
                    }
                    ?>
                </div>
            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER START-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER END-->
    </body>
</html>