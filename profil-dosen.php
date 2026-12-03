<?php
include 'koneksi.php'; 
$query_semua_dosen = mysqli_query($koneksi, "
    SELECT * FROM dosen 
    ORDER BY 
        CASE 
            WHEN nidn = '00-1711-8104' THEN 1
            WHEN nidn = '00-1910-7601' THEN 2
            WHEN nidn = '00-1202-8906' THEN 3
            WHEN nidn = '00-1409-6807' THEN 4
            ELSE 5
        END ASC,

        CASE jabatan_fungsional
            WHEN 'Guru Besar' THEN 1
            WHEN 'Lektor Kepala' THEN 2
            WHEN 'Lektor' THEN 3
            WHEN 'Asisten Ahli' THEN 4
            ELSE 5
        END ASC,

        CASE
            WHEN nama_lengkap LIKE 'Dr.%' THEN 1
            WHEN nama_lengkap LIKE 'Ir.%' THEN 1
            ELSE 2
        END ASC,
        
        nama_lengkap ASC
");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dosen - Teknik Industri</title>
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
        
        <!-- CSS TAMBAHAN KHUSUS UNTUK EFEK HOVER KARTU DOSEN -->
        <style>
            .dosen-card {
                background: #ffffff;
                border-radius: 15px;
                padding: 15px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                border: 1px solid #eaeaea;
                transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
                height: 100%;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            /* Efek saat kartu diarahkan kursor */
            .dosen-card:hover {
                transform: translateY(-8px); /* Mengangkat kartu ke atas */
                box-shadow: 0 15px 25px rgba(0, 0, 0, 0.15); /* Bayangan lebih tebal */
                border-color: #58b0f3; /* Garis tepi menjadi biru muda */
            }

            .dosen-img-wrapper {
                overflow: hidden;
                border-radius: 10px;
                margin-bottom: 15px;
            }

            .dosen-img-wrapper img {
                transition: transform 0.4s ease;
                min-width: 250px;
                max-width: 250px;
                height: auto;
                object-fit: cover;
                margin: auto;
                display: block;
            }

            /* Efek zoom pada gambar saat kartu di-hover */
            .dosen-card:hover .dosen-img-wrapper img {
                transform: scale(1.08); 
            }

            .dosen-name {
                color: #00004d;
                transition: color 0.3s ease;
                font-size: 1.05rem;
            }

            .dosen-card:hover .dosen-name {
                color: #00AEEF; /* Teks nama berubah warna */
            }

            .btn-lihat-profil {
                display: inline-block;
                margin-top: 8px;
                font-size: 0.85rem;
                color: #58b0f3;
                font-weight: bold;
                border: 1px solid #58b0f3;
                padding: 4px 12px;
                border-radius: 20px;
                transition: background 0.3s, color 0.3s;
            }

            .dosen-card:hover .btn-lihat-profil {
                background: #58b0f3;
                color: white;
            }
        </style>
    </head>
    <body>
        <div id="preloader"></div>
        <!--NAVIGATION BAR-->
        <?php include 'layout/navbar.php'; ?>
        <!--NAVIGATION BAR-->

        <!--CONTENT START-->
        <main>
            
            <!-- JUDUL HALAMAN -->
            <div class="title-content" style="background-color: transparent; padding-top: 0; margin-bottom: 10px;">
                <h1 style="border: none; letter-spacing: 2px;">DOSEN</h1>
            </div>

            <!-- AREA DAFTAR FOTO DOSEN -->
            <section id="main-content" class="main-content section">
                <div class="list-item" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 25px;">
                     
                    <?php 
                    if(mysqli_num_rows($query_semua_dosen) > 0) {
                        while($row = mysqli_fetch_assoc($query_semua_dosen)) { 
                    ?>
                    
                    <div class="container-item">
                        <!-- Tag link <a> sekarang membungkus SELURUH KARTU -->
                        <a href="<?php echo ($current_page == 'detail-dosen.php') ? 'active' : ''; ?>detail-dosen.php?nidn=<?php echo $row['nidn']; ?>" style="text-decoration: none; color: inherit; display: block; height: 100%;">
                            
                            <div class="dosen-card">
                                <div class="dosen-img-wrapper">
                                    <img src="<?php echo $url_admin; ?>assets/img/<?php echo $row['foto_dosen']; ?>" alt="Foto <?php echo $row['nama_lengkap']; ?>"/>
                                </div>
                                <p style="text-align: center; margin: 0;">
                                    <strong class="dosen-name"><?php echo $row['nama_lengkap']; ?></strong>
                                    <br>
                                    <!-- Indikator visual tambahan agar terlihat bisa diklik -->
                                    <span class="btn-lihat-profil">Lihat Profil &rarr;</span>
                                </p>
                            </div>

                        </a>
                    </div>

                    <?php 
                        } 
                    } else {
                        echo "<div style='padding: 50px; text-align: center; width: 100%;'>";
                        echo "<h3>Belum ada data dosen di database.</h3>";
                        echo "<p>Silakan input data dosen melalui form tambah data di Dashboard Admin.</p>";
                        echo "</div>";
                    }
                    ?>

                </div>
            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER-->
        
    </body>
</html>