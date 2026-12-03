<?php
include 'koneksi.php'; // Sesuaikan path koneksi jika berbeda folder

// Mengambil deskripsi dari tabel akademik
$q_akademik = mysqli_query($koneksi, "SELECT capaian_pembelajaran FROM akademik WHERE id = 1");
$d_akademik = mysqli_fetch_assoc($q_akademik);

// Mengambil data baris CPL
$q_cpl = mysqli_query($koneksi, "SELECT * FROM cpl_items ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Capaian Pembelajaran - Teknik Industri</title>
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
                <h1>CAPAIAN PEMBELAJARAN</h1>
                </div>
            </section>
            <section id="main-content" class="main-content section">
                <div class="list-item">
                    <h2>CAPAIAN PEMBELAJARAN LULUSAN</h2> 
                    <hr style="width: 40%; height: 5px; margin: -25px 25px -10px; background-color: #58b0f3;">
                    
                    <!-- Menampilkan Deskripsi Dinamis dari Database -->
                    <p style="margin-top: 20px;">
                        <?php echo nl2br($d_akademik['capaian_pembelajaran']); ?>
                    </p>

                    <div class="table-cpl">
                        <table>
                            <tbody>
                                <tr>
                                    <td style="width: 10%; text-align: center; font-weight: bold;">Kode-CPL</td>
                                    <td style="text-align: center; font-weight: bold;">Rumusan CPL</td>
                                    <td style="width: 20%; text-align: center; font-weight: bold;">Aspek CPL</td>
                                </tr>
                                
                                <!-- Looping Data CPL dari Database -->
                                <?php 
                                if(mysqli_num_rows($q_cpl) > 0) {
                                    while($row = mysqli_fetch_assoc($q_cpl)) { 
                                ?>
                                <tr>
                                    <td style="text-align: center;"><?php echo $row['kode_cpl']; ?></td>
                                    <td style="text-align: justify;"><?php echo nl2br($row['rumusan_cpl']); ?></td>
                                    <td style="text-align: center;"><?php echo nl2br($row['aspek_cpl']); ?></td>
                                </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='3' style='text-align: center;'>Data CPL belum tersedia.</td></tr>";
                                }
                                ?>

                            </tbody>
                        </table>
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