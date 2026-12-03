<?php
include 'koneksi.php';
$nidn_terpilih = $_GET['nidn'];
$query_detail = mysqli_query($koneksi, "SELECT * FROM dosen WHERE nidn='$nidn_terpilih'");
$detail = mysqli_fetch_assoc($query_detail);
$query_sidebar = mysqli_query($koneksi, "SELECT nidn, nama_lengkap FROM dosen ORDER BY 
    TRIM(BOTH ' ' FROM REPLACE(REPLACE(REPLACE(nama_lengkap, 'Dr.', ''), 'Ir.', ''), 'Prof.', '')) ASC");

// Fungsi A: Mengubah teks dengan 'Enter' menjadi List HTML (<ul> atau <ol>)
function formatList($teks, $tipe = 'ul') {
    if (empty(trim($teks))) return "-"; // Jika kosong, tampilkan strip
    
    $baris = explode("\n", trim($teks)); // Pecah teks setiap ada Enter (baris baru)
    $html = "<$tipe>";
    foreach ($baris as $b) {
        $b = trim($b);
        if (!empty($b)) {
            $html .= "<li>" . $b . "</li>"; // Bungkus dengan tag list
        }
    }
    $html .= "</$tipe>";
    return $html;
}

// Fungsi B: Mengubah Link URL menjadi Gambar yang bisa diklik
function formatPublikasi($teks) {
    if (empty(trim($teks))) return "-";
    
    $baris = explode("\n", trim($teks)); // Pecah teks setiap ada Enter
    $html = '<div class="publikasi-container">';
    
    foreach ($baris as $url) {
        $url = trim($url);
        if (!empty($url)) {
            // Cek apakah link mengandung kata tertentu, lalu panggil gambarnya
            if (strpos(strtolower($url), 'scholar.google') !== false) {
                $html .= '<a href="'.$url.'" target="_blank"><img src="assets/img/logo-google-scholar.png" alt="Google Scholar"/></a>';
            } elseif (strpos(strtolower($url), 'sinta') !== false) {
                $html .= '<a href="'.$url.'" target="_blank"><img src="assets/img/logo-sinta.png" alt="Sinta"/></a>';
            } elseif (strpos(strtolower($url), 'scopus') !== false) {
                $html .= '<a href="'.$url.'" target="_blank"><img src="assets/img/logo-scopus.png" alt="Scopus"/></a>';
            } else {
                // Tampilan cadangan jika link yang dimasukkan selain 3 di atas
                $html .= '<a href="'.$url.'" target="_blank" style="background:#1e3a8a; color:white; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:bold; font-size:13px; display:inline-block;">Buka Tautan</a>';
            }
        }
    }
    
    $html .= '</div>';
    return $html;
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $detail['nama_lengkap']; ?> - Teknik Industri</title>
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
            <section id="main-content" class="main-content section">
                <div class="dosen-layout-container">
                    <div class="list-dosen">
                        <?php 
                        // 1. Tarik seluruh data dosen tanpa pusing fungsi SQL yang rumit
                        $query_sidebar = mysqli_query($koneksi, "SELECT nidn, nama_lengkap FROM dosen");
                        
                        $dosen_array = [];
                        $gelar = ['Dr.', 'Ir.', 'Prof.', 'dr.', 'ir.', 'prof.']; // Mencakup variasi kecil juga
                        
                        while($row = mysqli_fetch_assoc($query_sidebar)) {
                            $nama_asli = $row['nama_lengkap'];
                            
                            // Buat nama versi bersih khusus untuk acuan abjad (huruf kecil semua agar seragam)
                            $nama_bersih = trim(str_ireplace($gelar, '', $nama_asli));
                            
                            $dosen_array[] = [
                                'nidn' => $row['nidn'],
                                'nama_lengkap' => $nama_asli,
                                'sort_key' => strtolower($nama_bersih) // Acuan urutan abjad
                            ];
                        }
                        
                        // 2. Urutkan array berdasarkan abjad 'sort_key' secara otomatis menggunakan PHP (A-Z)
                        usort($dosen_array, function($a, $b) {
                            return strcmp($a['sort_key'], $b['sort_key']);
                        });
                        
                        // 3. Tampilkan hasilnya ke layar
                        foreach($dosen_array as $row_sidebar) { 
                            $class_active = ($row_sidebar['nidn'] == $nidn_terpilih) ? 'class="active"' : '';
                            
                            $nama_lengkap = $row_sidebar['nama_lengkap'];
                            
                            // Daftar gelar lengkap untuk dihapus dari tampilan visual sidebar
                            $gelar_tampilan = [
                                'Dr.', 'Ir.', 'Prof.', 'dr.', 'ir.', 'prof.',
                                ', S.T.', ', M.T.', ', M.Sc.', ', Ph.D.', 
                                ', S.TP.', ', S.Si.', ', IPU', ', D.Eng.', ', ASEAN Eng.',
                                ', M.Eng.', ', S.Pd.', ', M.M.', ', M.Or.', ', MSIE.'
                            ];
                            
                            $nama_tanpa_gelar = trim(str_ireplace($gelar_tampilan, '', $nama_lengkap));
                            $nama_tanpa_gelar = rtrim($nama_tanpa_gelar, ',');
                        ?>
                            <a <?php echo $class_active; ?> href="detail-dosen.php?nidn=<?php echo $row_sidebar['nidn']; ?>">
                                <?php echo $nama_tanpa_gelar; ?>
                            </a>
                        <?php } ?>
                    </div>

                    <div class="dosen-item">
                        <div class="dosen-header">
                            <h2><?php echo $detail['nama_lengkap']; ?></h2> 
                            <div class="nav-dosen">
                                <a href="profil-dosen.php">Dosen</a> > <?php echo $detail['nama_lengkap']; ?>
                            </div>
                        </div>
                        
                        <div class="dosen-details-wrapper">
                            <div class="dosen-image">
                                <img src="<?php echo $url_admin; ?>assets/img/<?php echo $detail['foto_dosen']; ?>" alt="Foto <?php echo $detail['nama_lengkap']; ?>"/>
                            </div>
                            
                            <div class="dosen-content">
                                <div class="biodata-dosen">
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td style="width: 30%;">Riwayat Pendidikan</td>
                                                <td><?php echo formatList($detail['riwayat_pendidikan'], 'ul'); ?></td>
                                            </tr>
                                            <tr>
                                                <td>E-mail</td>
                                                <td><?php echo $detail['email']; ?></td>
                                            </tr>
                                            <tr>
                                                <td>NIDN / NUPTK</td>
                                                <td><?php echo $detail['nidn']; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Jabatan Fungsional</td>
                                                <td><?php echo $detail['jabatan_fungsional']; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="dosen-matkul">
                                    <h3>Mata kuliah yang diampu:</h3>
                                    <?php echo formatList($detail['mata_kuliah'], 'ul'); ?>
                                </div>
                                
                                <div class="dosen-penelitian">
                                    <h3>Penelitian:</h3>
                                    <?php echo formatList($detail['penelitian'], 'ul'); ?>
                                </div>
                                
                                <?php 
                                // Cek apakah data pengabdian di database TIDAK kosong
                                if (!empty(trim($detail['pengabdian_masyarakat']))) { 
                                ?>
                                    <div class="dosen-pengabdian">
                                        <h3>Pengabdian Masyarakat:</h3>
                                        <?php echo formatList($detail['pengabdian_masyarakat'], 'ul'); ?>
                                    </div>
                                <?php 
                                } // Penutup kurung kurawal fungsi IF 
                                ?>
                                
                                <div class="dosen-publikasi">
                                    <h3>Publikasi:</h3>
                                    <?php echo formatPublikasi($detail['publikasi']); ?>
                                </div>
                            </div>
                        </div>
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