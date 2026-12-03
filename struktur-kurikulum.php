<?php
include 'koneksi.php';

// Mengambil deskripsi dari tabel akademik
$q_akademik = mysqli_query($koneksi, "SELECT struktur_kurikulum, diagram_alir FROM akademik WHERE id = 1");
$d_akademik = mysqli_fetch_assoc($q_akademik);

// Mengambil seluruh data kurikulum dan mengelompokkannya per semester
$query = mysqli_query($koneksi, "SELECT * FROM kurikulum ORDER BY semester ASC, id ASC");
$data_kurikulum = [];
while($row = mysqli_fetch_assoc($query)) {
    $data_kurikulum[$row['semester']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Struktur Kurikulum - Teknik Industri</title>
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
                <h1>STRUKTUR KURIKULUM</h1>
                </div>
            </section>
            <section id="main-content" class="main-content section">
                <div class="list-item">
                    <h2>STRUKTUR KURIKULUM</h2> 
                    <hr style="width: 40%; height: 5px; margin: -25px 25px -10px; background-color: #58b0f3;">
                    <p style="margin-top: 20px;">
                        <?php echo nl2br($d_akademik['struktur_kurikulum']); ?>
                    </p>
                </div>

                <!-- Looping Otomatis per Semester (1 - 9) -->
                <?php 
                for($smt = 1; $smt <= 9; $smt++) { 
                    // Cek apakah semester ini memiliki data mata kuliah
                    if(isset($data_kurikulum[$smt])) {
                        // Jika 9, maka itu adalah Mata Kuliah Pilihan
                        $nama_bagian = ($smt == 9) ? "Mata Kuliah Pilihan" : "Semester " . $smt;
                        $id_toggle = ($smt == 9) ? "semesterpilihan" : "semester" . $smt;
                        $label_kolom_terakhir = ($smt == 9) ? "Kelompok Bidang Kajian" : "Prasyarat Mata Kuliah";
                ?>

                <div class="toggle-container">
                    <div class="toggle-menu">
                        <button class="toggle-header" onclick="toggleContent('<?php echo $id_toggle; ?>')"><?php echo $nama_bagian; ?></button>
                        <div id="<?php echo $id_toggle; ?>" class="toggle-content">
                            <table>
                                <tbody>
                                    <tr>
                                        <td style="width: 5%; text-align: center; font-weight: bold;">No</td>
                                        <td style="width: 10%; text-align: center; font-weight: bold;">Kode MK</td>
                                        <td style="width: 35%; text-align: center; font-weight: bold;">Mata Kuliah</td>
                                        <td style="width: 5%; text-align: center; font-weight: bold;">SKS</td>
                                        <td style="text-align: center; font-weight: bold;"><?php echo $label_kolom_terakhir; ?></td>
                                    </tr>
                                    
                                    <?php 
                                    $no = 1;
                                    $total_sks = 0;
                                    foreach($data_kurikulum[$smt] as $mk) { 
                                        $total_sks += $mk['sks'];
                                    ?>
                                    <tr>
                                        <td style="text-align: center;"><?php echo $no++; ?></td>
                                        <td style="text-align: center;"><?php echo $mk['kode_mk']; ?></td>
                                        <td><?php echo $mk['nama_mk']; ?></td>
                                        <td style="text-align: center;"><?php echo $mk['sks']; ?></td>
                                        <td style="text-align: center;"><?php echo !empty($mk['prasyarat']) ? $mk['prasyarat'] : '-'; ?></td>
                                    </tr>
                                    <?php } ?>

                                    <!-- Total SKS Bawah -->
                                    <tr>
                                        <td colspan="3" style="text-align: right; font-weight: bold;">Total SKS</td>
                                        <td style="text-align: center; font-weight: bold;"><?php echo $total_sks; ?></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php 
                    } 
                } 
                ?>

                <?php if(!empty($d_akademik['diagram_alir'])): ?>
                <div class="list-item" style="margin-top: 50px;">
                    <h2>DIAGRAM ALIR KURIKULUM</h2> 
                    <hr style="width: 40%; height: 5px; margin: -25px 25px -10px; background-color: #58b0f3;">
                    <div style="margin-top: 30px; text-align: center;">
                        <img src="<?php echo $url_admin; ?>assets/img/<?php echo $d_akademik['diagram_alir']; ?>" alt="Diagram Alir Kurikulum" style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    </div>
                </div>
                <?php endif; ?>
            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER START-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER END-->
    </body>
</html>