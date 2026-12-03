<?php
include 'koneksi.php';

// 1. Mengambil semua data laboratorium untuk ditampilkan di menu sidebar kiri
$query_all_labs = mysqli_query($koneksi, "SELECT id, nama_lab FROM fasilitas_lab ORDER BY id ASC");
$semua_lab = [];
while($row = mysqli_fetch_assoc($query_all_labs)){
    $semua_lab[] = $row;
}

// 2. Menentukan ID laboratorium mana yang sedang aktif / diklik
// Jika tidak ada parameter ID di URL, jadikan laboratorium pertama sebagai default
$id_aktif = isset($_GET['id']) ? $_GET['id'] : (isset($semua_lab[0]['id']) ? $semua_lab[0]['id'] : null);

// 3. Mengambil detail laboratorium yang sedang aktif
$lab_aktif = null;
if ($id_aktif) {
    $query_detail = mysqli_query($koneksi, "SELECT * FROM fasilitas_lab WHERE id = '$id_aktif'");
    $lab_aktif = mysqli_fetch_assoc($query_detail);
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Laboratorium - Teknik Industri</title>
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
                <h1>LABORATORIUM</h1>
                </div>
            </section>
            <section id="main-content" class="main-content section">
                <div class="lab-layout-container">
                    <!-- MENU LABORATORIUM DINAMIS -->
                    <div class="menu-lab">
                        <?php foreach($semua_lab as $lab) { ?>
                            <a class="<?php echo ($id_aktif == $lab['id']) ? 'active' : ''; ?>" href="laboratorium.php?id=<?php echo $lab['id']; ?>">
                                <?php echo ($lab['nama_lab']); ?>
                            </a>
                        <?php } ?>
                    </div>
                    <!-- KONTEN LABORATORIUM DINAMIS -->
                    <div class="lab-item">
                        <?php if($lab_aktif) { ?>
                            <div class="lab-header">
                                <h2><?php echo strtoupper($lab_aktif['nama_lab']); ?></h2> 
                                <div class="custom-line"></div>
                            </div>
                            <div class="lab-details-wrapper">
                                <div class="lab-text">
                                    <p class="lab-description">
                                        <?php echo nl2br($lab_aktif['deskripsi']); ?>
                                    </p>
                                    <div class="lab-meta">
                                        <p><strong>Kepala Laboratorium:</strong> <?php echo $lab_aktif['kepala_lab']; ?></p>
                                    </div>
                                    <div class="lab-instruments">
                                        <h3>Instrumen Pendukung:</h3>
                                        <ul>
                                            <?php 
                                            // Memecah teks instrumen berdasarkan baris baru (enter) menjadi format list HTML
                                            $instrumen_list = explode("\n", $lab_aktif['instrumen']);
                                            foreach($instrumen_list as $item) {
                                                if(trim($item) != '') {
                                                    echo "<li>" . trim($item) . "</li>";
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                                <div class="lab-image">
                                    <img src="<?php echo $url_admin; ?>assets/img/fasilitas/<?php echo $lab_aktif['gambar']; ?>" alt="<?php echo $lab_aktif['nama_lab']; ?>"/>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="lab-header">
                                <h2>DATA TIDAK DITEMUKAN</h2>
                                <p class="text-muted mt-3">Belum ada data laboratorium yang dimasukkan ke dalam sistem.</p>
                            </div>
                        <?php } ?>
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