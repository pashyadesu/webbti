<?php
// 1. Sistem Diagnostik Error
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// 2. Mengambil data Visi, Misi, dan Tujuan dari database
$query_profil = mysqli_query($koneksi, "SELECT visi, misi, tujuan FROM profil_prodi WHERE id = 1");

if (!$query_profil) {
    die("<div style='padding-top: 150px; text-align: center; color: red;'>
            <h3>Gagal Memuat Data!</h3>
            <p>Pesan Error MySQL: " . mysqli_error($koneksi) . "</p>
         </div>");
}

$profil = mysqli_fetch_assoc($query_profil);

// 3. Fungsi untuk mengubah teks berbaris (Enter) menjadi List HTML otomatis (<ol>)
function formatListOl($teks) {
    if (empty(trim($teks))) return "<p>Data belum ditambahkan.</p>";
    
    // Normalisasi enter dari berbagai OS
    $teks = str_replace(array("\r\n", "\r"), "\n", $teks);
    $baris = explode("\n", $teks);
    
    $html = "<ol>";
    foreach ($baris as $b) {
        $b = trim($b);
        if (!empty($b)) {
            // Membungkus setiap baris dengan <li> dan <p> agar formatnya sama persis dengan desain awal Anda
            $html .= "<li><p>" . nl2br($b) . "</p></li>";
        }
    }
    $html .= "</ol>";
    return $html;
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Visi, Misi, dan Tujuan - Teknik Industri</title>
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
                <h1>VISI MISI</h1>
                </div>
            </section>
            <section id="main-content" class="main-content section">
                <div class="list-item">
                    
                    <h2>VISI</h2>
                    <hr style="width: 40%; height: 5px; margin: -25px 25px 15px; background-color: #58b0f3;">
                    <div style="text-align: justify; margin-bottom: 40px; padding: 0 25px;">
                        <?php 
                        if(!empty($profil['visi'])) {
                            echo "<p>" . nl2br(trim($profil['visi'])) . "</p>";
                        } else {
                            echo "<p>Data Visi belum ditambahkan.</p>";
                        }
                        ?>
                    </div>
                    
                    <h2>MISI</h2>
                    <hr style="width: 40%; height: 5px; margin: -25px 25px 15px; background-color: #58b0f3;">
                    <div style="text-align: justify; margin-bottom: 40px;">
                        <?php echo formatListOl($profil['misi']); ?>
                    </div>
                    
                    <h2>TUJUAN</h2>
                    <hr style="width: 40%; height: 5px; margin: -25px 25px 15px; background-color: #58b0f3;">
                    <div style="text-align: justify; margin-bottom: 20px;">
                        <?php echo formatListOl($profil['tujuan']); ?>
                    </div>

                </div>
            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER-->

    </body>
</html>