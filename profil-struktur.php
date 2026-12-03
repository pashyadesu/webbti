<?php
// 1. Sistem Diagnostik Error
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// 2. Mengambil data gambar struktur dari tabel profil_prodi
$query_profil = mysqli_query($koneksi, "SELECT gambar_struktur FROM profil_prodi WHERE id = 1");
$profil = mysqli_fetch_assoc($query_profil);

// 3. Mengambil data nama pejabat dari tabel struktur_organisasi
$query_struktur = mysqli_query($koneksi, "SELECT * FROM struktur_organisasi ORDER BY urutan ASC");

// Mengelompokkan data berdasarkan kategori agar mudah ditampilkan di dua tabel yang berbeda
$data_prodi = [];
$data_lab = [];

if ($query_struktur) {
    while ($row = mysqli_fetch_assoc($query_struktur)) {
        if ($row['kategori'] == 'Program Studi') {
            $data_prodi[] = $row;
        } elseif ($row['kategori'] == 'Laboratorium') {
            $data_lab[] = $row;
        }
    }
} else {
    die("<div style='padding-top: 150px; text-align: center; color: red;'><h3>Gagal Memuat Data Struktur!</h3><p>" . mysqli_error($koneksi) . "</p></div>");
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Struktur Organisasi - Teknik Industri</title>
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    </head>
    <body>
        <!--NAVIGATION BAR-->
        <?php include 'layout/navbar.php'; ?>
        <!--NAVIGATION BAR-->

        <!--CONTENT START-->
        <main>
            <section id="title-content" class="title-content section">
                <div class="section-title">    
                <h1>STRUKTUR ORGANISASI</h1>
                </div>
            </section>
            
            <section id="main-content" class="main-content section">
                <div class="list-item">
                    
                    <!-- TABEL PROGRAM STUDI -->
                    <h2>PROGRAM STUDI</h2>
                    <div class="table-organisasi">
                        <table>
                            <tbody>
                                <?php 
                                if (count($data_prodi) > 0) {
                                    foreach ($data_prodi as $prodi) { 
                                ?>
                                    <tr>
                                        <td style="width: 30%;"><?php echo $prodi['jabatan']; ?></td>
                                        <td><?php echo $prodi['nama_pejabat']; ?></td>
                                    </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='2' style='text-align: center;'>Data belum ditambahkan</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- TABEL LABORATORIUM -->
                    <h2>LABORATORIUM</h2>
                    <div class="table-organisasi">
                        <table>
                            <tbody>
                                <?php 
                                if (count($data_lab) > 0) {
                                    foreach ($data_lab as $lab) { 
                                ?>
                                    <tr>
                                        <td style="width: 50%;"><?php echo $lab['jabatan']; ?></td>
                                        <td><?php echo $lab['nama_pejabat']; ?></td>
                                    </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='2' style='text-align: center;'>Data belum ditambahkan</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- GAMBAR BAGAN STRUKTUR ORGANISASI -->
                <?php 
                // Cek apakah admin sudah mengunggah gambar baru
                if (!empty($profil['gambar_struktur']) && $profil['gambar_struktur'] != 'struktur-default.png') { 
                ?>
                    <img src="<?php echo $url_admin; ?>assets/img/<?php echo $profil['gambar_struktur']; ?>" style="width: 90%; height: auto; margin: 20px auto; display: block;" alt="Bagan Struktur Organisasi"/>
                <?php 
                } else { 
                    // Gambar default jika admin belum mengunggah gambar dari database
                ?>
                    <img src="assets/img/organisasi.png" style="width: 90%; height: auto; margin: 20px auto; display: block;" alt="Bagan Struktur Default"/>
                <?php } ?>

            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER-->

    </body>
</html>