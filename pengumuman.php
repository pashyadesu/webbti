<?php
include 'koneksi.php';

// Mengambil data pengumuman dari database
$query_pengumuman = mysqli_query($koneksi, "SELECT * FROM pengumuman ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pengumuman - Teknik Industri</title>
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
                <h1>PENGUMUMAN</h1>
                </div>
            </section>
            
            <div class="announcement-container">
                <?php 
                if(mysqli_num_rows($query_pengumuman) > 0) {
                    $delay = 0;
                    while($row = mysqli_fetch_assoc($query_pengumuman)) { 
                ?>
                <!-- KARTU PENGUMUMAN -->
                <div class="announcement-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    
                    <h2 class="announcement-title" style="margin-top: 15px;"><?php echo $row['judul']; ?></h2>
                    
                    <div class="announcement-body">
                        <?php echo nl2br($row['deskripsi']); ?>
                    </div>
                    
                    <div class="btn-group">
                        <?php 
                        if(!empty($row['dokumen'])) { 
                            // Memecah teks dokumen dari database menjadi array
                            $dokumen_array = explode(',', $row['dokumen']);
                            $teks_dasar = !empty($row['btn_teks']) ? $row['btn_teks'] : 'Unduh Lampiran';
                            
                            $no_dok = 1;
                            foreach($dokumen_array as $file) {
                                // Jika file yang diunggah lebih dari 1, otomatis tambahkan angka urut
                                $teks_tombol = (count($dokumen_array) > 1) ? $teks_dasar . " " . $no_dok : $teks_dasar;
                                ?>
                                <a href="<?php echo $url_admin; ?>assets/dokumen/informasi/<?php echo trim($file); ?>" class="download-btn" target="_blank" download>
                                    <?php echo $teks_tombol; ?>
                                </a>
                                <?php
                                $no_dok++;
                            }
                        } 
                        ?>
                    </div>
                    
                </div>
                <?php 
                        $delay += 100; // Efek muncul bergantian
                    } 
                } else {
                    echo "<p style='text-align: center; width: 100%; margin-top: 20px;'>Belum ada pengumuman terbaru saat ini.</p>";
                }
                ?>
            </div>
        </main>
        <!--CONTENT END-->

        <!--FOOTER START-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER END-->
    </body>
</html>