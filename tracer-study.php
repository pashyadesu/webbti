<?php
include 'koneksi.php';

// Mengambil data tracer study dari database
$query_tracer = mysqli_query($koneksi, "SELECT * FROM tracer_study WHERE id = 1");
$data_tracer = mysqli_fetch_assoc($query_tracer);
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tracer Study - Teknik Industri</title>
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
                <h1>TRACER STUDY</h1>
                </div>
            </section>    
            <section id="main-content" class="main-content section">
                <div class="list-item">
                    <div class="dynamic-content">
                        <?php echo $data_tracer['konten']; ?>
                    </div>
                    <ol style="margin-top: 20px;">
                        <li style="margin-bottom: 20px;">
                            <p>
                            <strong>Alumni Sudah Bekerja (<i>Full-time / Part-time</i>)</strong><br>
                            Silakan isi melalui tautan berikut:<br>
                            <a href="<?php echo $data_tracer['link_bekerja']; ?>" class="btn-tracer" target="_blank">Isi di sini!</a>
                            </p>
                        </li>
                        <li style="margin-bottom: 20px;">
                            <p>
                            <strong>Alumni Berwiraswasta Ataupun <i>Freelance</i></strong><br>
                            Silakan isi melalui tautan berikut:<br>
                            <a href="<?php echo $data_tracer['link_wiraswasta']; ?>" class="btn-tracer" target="_blank">Isi di sini!</a>
                            </p>
                        </li>
                        <li style="margin-bottom: 20px;">
                            <p>
                            <strong>Alumni Lanjut Studi</strong><br>
                            Silakan isi melalui tautan berikut:<br>
                            <a href="<?php echo $data_tracer['link_lanjut_studi']; ?>" class="btn-tracer" target="_blank">Isi di sini!</a>
                            </p>
                        </li>
                        <li style="margin-bottom: 20px;">
                            <p>
                            <strong>Alumni Belum Bekerja</strong><br>
                            Silakan isi melalui tautan berikut:<br>
                            <a href="<?php echo $data_tracer['link_belum_bekerja']; ?>" class="btn-tracer" target="_blank">Isi di sini!</a>
                            </p>
                        </li>
                    </ol>
                </div>
            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER START-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER END-->
    </body>
</html>