<?php
include 'koneksi.php';

// Mengambil nilai slug dari URL
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($koneksi, $_GET['slug']) : '';

// Mencari berita di database berdasarkan slug
$query = mysqli_query($koneksi, "SELECT * FROM berita WHERE slug = '$slug'");
$berita = mysqli_fetch_assoc($query);

// Jika tidak ada berita dengan slug tersebut, arahkan kembali ke daftar berita
if(!$berita) {
    header("Location: berita.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul tab otomatis berubah sesuai judul berita -->
    <title><?php echo $berita['judul']; ?> - Teknik Industri UPNVYK</title>
    
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/img/logo-upn.png" rel="icon">
    
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        .article-container {
            max-width: 1200px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-top: 30px;
        }
        .article-title {
            color: var(--blue-grad-start);
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 15px;
        }
        .article-meta {
            display: flex;
            gap: 20px;
            align-items: center;
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f1f5f9;
        }
        .article-meta span i {
            color: var(--cyan-accent);
            margin-right: 5px;
        }
        .article-hero-img {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .article-content {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #334155;
            text-align: justify;
        }
        .article-content p {
            margin: 0 0 15px 0 !important;
        }
        .article-content ul, 
        .article-content ol {
            margin: 0 0 20px 0 !important;
            padding-left: 25px !important;
        }
        .article-content li {
            margin-bottom: 10px;
            text-align: justify;
        }
        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 15px 0;
        }
        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--blue-grad-start);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        .back-button:hover { color: var(--cyan-accent); }
        
        @media (max-width: 768px) {
            .article-container { padding: 25px 20px; }
            .article-title { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
    <div id="preloader"></div>
    
    <!--NAVIGATION BAR-->
    <?php include 'layout/navbar.php'; ?>

    <main>
        <div class="content-wrapper content-container">
            
            <div class="article-container" data-aos="fade-up">
                
                <a href="berita.php" class="back-button"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Publikasi</a>
                
                <h1 class="article-title"><?php echo $berita['judul']; ?></h1>
                
                <div class="article-meta">
                    <span><i class="bi bi-calendar3"></i> <?php echo date('d F Y', strtotime($berita['tanggal_publikasi'])); ?></span>
                    <span><i class="bi bi-person-circle"></i> <?php echo !empty($berita['penulis']) ? $berita['penulis'] : 'Admin Prodi'; ?></span>
                </div>
                
                <?php if(!empty($berita['gambar_thumbnail'])): ?>
                    <img src="<?php echo $url_admin; ?>assets/img/berita/<?php echo $berita['gambar_thumbnail']; ?>" alt="<?php echo $berita['judul']; ?>" class="article-hero-img">
                <?php endif; ?>
                
                <div class="article-content">
                    <!-- TIDAK PERLU strip_tags karena format tebal, miring, list, dll dari TinyMCE harus tampil sesuai aslinya -->
                    <?php echo $berita['isi_berita']; ?>
                </div>
                
            </div>
            
        </div>
    </main>

    <!--FOOTER-->
    <?php include 'layout/footer.php'; ?>
    
    <script>
        window.addEventListener('load', function() { document.body.classList.add('loaded'); });
        AOS.init({ once: true, offset: 30, duration: 600, easing: 'ease-in-out-cubic' });
        function toggleMenu() { document.getElementById('mobileMenu').classList.toggle('active'); }
    </script>
</body>
</html>