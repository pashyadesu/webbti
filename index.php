<?php
include 'koneksi.php';

$q_utama = mysqli_query($koneksi, "SELECT * FROM halaman_utama WHERE id = 1");
$d_utama = mysqli_fetch_assoc($q_utama);

if(!$d_utama) {
    $d_utama = [
        'banner_images' => '', 'teks_selamat_datang' => 'SELAMAT DATANG', 
        'teks_program_studi' => '', 'gelar_lulusan' => '-', 'akreditasi' => '-', 
        'ketua_program' => '-', 'masa_studi' => '-', 'pengertian_ti' => '', 'video_profil' => ''
    ];
}

$q_akreditasi = mysqli_query($koneksi, "SELECT * FROM logo_akreditasi");
$q_bidang = mysqli_query($koneksi, "SELECT * FROM bidang_pengetahuan ORDER BY id ASC");
$q_karir = mysqli_query($koneksi, "SELECT * FROM prospek_karir ORDER BY id ASC");
$q_admin = mysqli_query($koneksi, "SELECT * FROM administrasi ORDER BY id ASC");

// =========================================================================
// 1. AMBIL BERITA JURUSAN & ARTIKEL DARI DATABASE LOKAL
// =========================================================================
// Sesuai enum di database: 'Berita' dan 'Artikel'
$q_berita_jurusan = mysqli_query($koneksi, "SELECT * FROM berita WHERE kategori = 'Berita' ORDER BY tanggal_publikasi DESC LIMIT 3");
$q_artikel        = mysqli_query($koneksi, "SELECT * FROM berita WHERE kategori = 'Artikel' ORDER BY tanggal_publikasi DESC LIMIT 3");

// =========================================================================
// 2. AMBIL BERITA UNIVERSITAS DARI WEBSITE EKSTERNAL (Menggunakan Scraping)
// =========================================================================
$url_univ = "https://www.upnyk.ac.id/semua-berita"; 
$berita_univ = [];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url_univ);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36');
$html_data = curl_exec($ch);
curl_close($ch);

if (!empty($html_data)) {
    $dom = new DOMDocument();
    @$dom->loadHTML(mb_convert_encoding($html_data, 'HTML-ENTITIES', 'UTF-8'));
    $xpath = new DOMXPath($dom);

    $judul_nodes = $xpath->query('//h3/a | //h4/a');
    
    $count = 0;
    foreach ($judul_nodes as $node) {
        if ($count >= 3) break; 
        
        $judul = trim($node->textContent);
        $link = $node->getAttribute('href');
        
        if (strpos($link, 'http') !== 0) {
            $link = "https://www.upnyk.ac.id" . $link;
        }

        $gambar = "";
        $tanggal_asli = date('d F Y'); // Fallback (cadangan) ke hari ini
        
        $parent = $node;
        for ($i = 0; $i < 5; $i++) { 
            if ($parent == null) break;
            $parent = $parent->parentNode;
            
            // 1. Ekstraksi Gambar
            if (empty($gambar)) {
                $imgs = $xpath->query('.//img', $parent);
                if ($imgs->length > 0) {
                    $gambar = $imgs->item(0)->getAttribute('src');
                    if (strpos($gambar, 'http') !== 0) {
                        $gambar = "https://www.upnyk.ac.id" . $gambar;
                    }
                }
            }
            
            // 2. Ekstraksi Tanggal (Sapu Bersih Semua Teks)
            // Memastikan sistem hanya mencari jika tanggal masih bernilai fallback
            if ($tanggal_asli === date('d F Y')) {
                // Ambil seluruh teks mentah di dalam wadah berita, lalu rapikan spasinya
                $isi_teks = preg_replace('/\s+/', ' ', $parent->textContent);
                
                // Cari teks yang memiliki pola: [1/2 Angka] [Spasi] [Nama Bulan] [Spasi] [4 Angka]
                if (preg_match('/([0-9]{1,2})\s+(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember|Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)\s+([0-9]{4})/i', $isi_teks, $cocok)) {
                    $tanggal_asli = $cocok[0]; 
                }
            }
        }

        if (!empty($judul)) {
            $berita_univ[] = [
                'judul' => $judul,
                'link' => $link,
                'tanggal' => $tanggal_asli,
                'deskripsi' => 'Baca selengkapnya mengenai liputan kegiatan dan informasi terbaru langsung di portal web pusat UPN "Veteran" Yogyakarta...',
                'gambar' => $gambar
            ];
            $count++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Teknik Industri - Program Sarjana Teknik Industri UPN "Veteran" Yogyakarta</title>
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
        
        <style>
            /* --- DESAIN NAVIGATION BAR --- */
            main { padding-top: 0 !important; }

            .banner-home .swiper-button-prev,
            .banner-home .swiper-button-next {
                top: 55% !important;
            }

            /* --- COMPACT INTERACTIVE CARDS --- */
            .card.interactive-card {
                background: #ffffff;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                border-radius: 10px;
                overflow: hidden;
                position: relative;
                padding: 20px;
                margin-bottom: 20px;
                border-bottom: 4px solid var(--blue-grad-start);
                box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            }
            .card.interactive-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 30px rgba(0,0,100,0.1);
                border-bottom: 4px solid var(--yellow-grad-start);
            }

            /* --- DESAIN HEADER COMPACT --- */
            h2.section-main {
                display: flex;
                align-items: center;
                background: linear-gradient(90deg, var(--blue-grad-start) 0%, var(--blue-grad-end) 100%);
                color: #ffffff !important;
                border-radius: 6px;
                font-style: italic; 
                font-weight: bold;
                letter-spacing: 0.5px;
                margin-bottom: 15px;
                overflow: hidden;
                box-shadow: 0 3px 8px rgba(0,0,0,0.15);
                padding: 0;
                min-height: 45px;
                font-size: 1.2rem;
            }
            h2.section-main::before {
                content: '';
                display: inline-block;
                width: 45px;
                height: 45px;
                background: linear-gradient(180deg, var(--yellow-grad-start) 0%, var(--yellow-grad-end) 100%);
                margin-right: 15px;
                align-self: stretch;
            }

            /* --- HIGHLIGHT TEXT & DIVIDER --- */
            .highlight-text {
                font-size: 1em;
                color: var(--text-navy);
                border-left: 4px solid var(--cyan-accent);
                padding: 14px 20px;
                background: rgba(0, 174, 239, 0.05);
                border-radius: 0 6px 6px 0;
                margin-top: 15px;
                margin-bottom: 15px;
                margin-left: 0;
                width: 100%;
                box-sizing: border-box;
            }
            hr.divider {
                border: 0; height: 3px;
                background: linear-gradient(90deg, var(--cyan-accent), var(--blue-grad-end));
                margin: 20px 0; border-radius: 2px;
            }
            .readable-text { text-align: justify; max-width: 900px;}

            /* --- 14 BIDANG PENGETAHUAN --- */
            .knowledge-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
                gap: 15px;
            }
            .knowledge-card {
                padding: 16px 14px;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                transition: transform 0.35s ease, box-shadow 0.35s ease, background 0.35s ease;
                border: 1px solid rgba(0,0,0,0.05);
                border-top: 4px solid var(--cyan-accent); 
                background: #ffffff;
                display: flex;
                flex-direction: column;
                color: var(--text-navy);
                font-size: 0.9em;
                line-height: 1.35;
            }
            .knowledge-card:hover {
                transform: translateY(-6px) scale(1.02);
                box-shadow: 0 15px 25px rgba(0,0,100,0.12);
                background: linear-gradient(180deg, #ffffff 0%, #f0f8ff 100%);
            }
            .knowledge-icon {
                font-size: 1.6em;
                display: flex;
                align-items: center;
                height: 40px;
                margin-bottom: 8px;
            }
            .knowledge-icon img {
                height: 35px;
                width: auto;
                object-fit: contain;
            }
            .knowledge-card strong {
                font-size: 1em;
                display: block;
                margin-bottom: 5px;
                color: var(--blue-grad-start);
            }

            .knowledge-card:nth-child(1)  { border-top-color: #00AEEF; } .knowledge-card:nth-child(1)  strong { color: #00AEEF; }
            .knowledge-card:nth-child(2)  { border-top-color: #0a0a85; } .knowledge-card:nth-child(2)  strong { color: #0a0a85; }
            .knowledge-card:nth-child(3)  { border-top-color: #d97706; } .knowledge-card:nth-child(3)  strong { color: #d97706; }
            .knowledge-card:nth-child(4)  { border-top-color: #16a34a; } .knowledge-card:nth-child(4)  strong { color: #16a34a; }
            .knowledge-card:nth-child(5)  { border-top-color: #dc2626; } .knowledge-card:nth-child(5)  strong { color: #dc2626; }
            .knowledge-card:nth-child(6)  { border-top-color: #9333ea; } .knowledge-card:nth-child(6)  strong { color: #9333ea; }
            .knowledge-card:nth-child(7)  { border-top-color: #ea580c; } .knowledge-card:nth-child(7)  strong { color: #ea580c; }
            .knowledge-card:nth-child(8)  { border-top-color: #0d9488; } .knowledge-card:nth-child(8)  strong { color: #0d9488; }
            .knowledge-card:nth-child(9)  { border-top-color: #db2777; } .knowledge-card:nth-child(9)  strong { color: #db2777; }
            .knowledge-card:nth-child(10) { border-top-color: #4f46e5; } .knowledge-card:nth-child(10) strong { color: #4f46e5; }
            .knowledge-card:nth-child(11) { border-top-color: #65a30d; } .knowledge-card:nth-child(11) strong { color: #65a30d; }
            .knowledge-card:nth-child(12) { border-top-color: #0891b2; } .knowledge-card:nth-child(12) strong { color: #0891b2; }
            .knowledge-card:nth-child(13) { border-top-color: #b45309; } .knowledge-card:nth-child(13) strong { color: #b45309; }
            .knowledge-card:nth-child(14) { border-top-color: #7c3aed; } .knowledge-card:nth-child(14) strong { color: #7c3aed; }

            /* --- GRID LIST (PROSPEK KARIR) --- */
            .interactive-list {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 10px;
                padding: 0;
                list-style: none;
                margin: 0;
            }
            .interactive-list li {
                padding: 12px 15px;
                border-radius: 8px;
                background: linear-gradient(90deg, var(--blue-grad-start), var(--blue-grad-end));
                border: 1px solid rgba(0,0,0,0.05);
                transition: background 0.3s ease, transform 0.3s ease, color 0.3s ease;
                border-left: 5px solid var(--cyan-accent);
                color: #ffffff;
                font-size: 0.95em;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            .interactive-list li strong {
                color: #ffffff;
                transition: color 0.3s ease;
            }
            .interactive-list li:hover {
                background: var(--contrast-color);
                color: var(--text-navy);
                transform: translateX(4px);
                border-left-color: var(--yellow-grad-start);
            }
            .interactive-list li:hover strong {
                color: var(--yellow-grad-end);
            }
            .interactive-list li .karir-desc {
                max-height: 0;
                opacity: 0;
                overflow: hidden;
                margin-top: 0;
                font-size: 0.85em;
                line-height: 1.4;
                transition: all 0.4s ease;
                color: rgba(255, 255, 255, 0.8);
            }
            .interactive-list li:hover .karir-desc {
                max-height: 150px;
                opacity: 0.9;
                margin-top: 8px;
                color: var(--text-navy);
            }

            /* --- COMPACT VIDEO --- */
            .video-container { margin: 15px 0; }
            .video-container video {
                transition: transform 0.5s ease;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                display: block;
            }
            .video-container:hover video { transform: scale(1.01); }
            h1, h3 { color: var(--blue-grad-start); font-weight: bold; margin-bottom: 10px;}

            /* --- FULLSCREEN CONTENT CONTAINER --- */
            .content-wrapper.content-container {
                width: 100%; max-width: 100%;
                margin: 0 auto;
                padding: 0 clamp(16px, 5vw, 70px);
                box-sizing: border-box;
            }
            @media (min-width: 1600px) {
                .content-wrapper.content-container { max-width: 1800px; }
            }
            .content-wrapper.content-container .card.interactive-card {
                padding: clamp(18px, 2.5vw, 32px);
            }

            /* --- ADMINISTRASI --- */
            .admin-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
                gap: 22px 18px;
            }
            .admin-card {
                display: flex; flex-direction: column;
                align-items: center; text-align: center;
                text-decoration: none; gap: 12px;
            }
            .admin-icon-box {
                width: 100%; aspect-ratio: 16 / 9;
                display: flex; align-items: center; justify-content: center;
                background: linear-gradient(135deg, var(--blue-grad-start), var(--blue-grad-end));
                border-radius: 8px; font-size: 2.6em;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                overflow: hidden;
            }
            .admin-icon-box img {
                height: 50%;
                width: auto;
                object-fit: contain;
                filter: brightness(0) invert(1);
            }
            .admin-card:hover .admin-icon-box {
                transform: translateY(-4px); box-shadow: 0 10px 18px rgba(0,0,0,0.18);
            }
            .admin-label {
                font-weight: bold; color: var(--cyan-accent);
                font-size: 0.95em; line-height: 1.35;
                transition: color 0.3s ease;
            }
            .admin-card:hover .admin-label { color: var(--blue-grad-start); }

            /* --- CTA PENDAFTARAN --- */
            .cta-box {
                background: linear-gradient(90deg, var(--blue-grad-start) 0%, var(--blue-grad-end) 100%);
                border-radius: 10px; padding: 30px 20px;
                text-align: center; color: #ffffff;
            }
            .cta-box p { color: #e0f2fe; margin: 8px auto 0; max-width: 600px; font-size: 0.95em; }
            .cta-box .btn-cta {
                display: inline-block; margin-top: 18px;
                background: var(--yellow-grad-start);
                color: var(--blue-grad-start) !important;
                font-weight: bold; padding: 10px 30px;
                border-radius: 30px; text-decoration: none;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            }
            .cta-box .btn-cta:hover { transform: translateY(-3px); box-shadow: 0 8px 16px rgba(0,0,0,0.2); }

            /* --- INFO STRIP --- */
            .info-strip {
                display: grid; grid-template-columns: repeat(4, 1fr);
                background: linear-gradient(90deg, var(--blue-grad-start) 0%, var(--blue-grad-end) 100%);
                border-radius: 12px; padding: 26px 15px;
                box-shadow: 0 12px 25px rgba(0,0,77,0.25);
            }
            .info-strip .info-item {
                text-align: center; padding: 0 12px; position: relative;
            }
            .info-strip .info-item:not(:last-child)::after {
                content: ''; position: absolute; right: 0; top: 12%;
                height: 76%; width: 1px; background: rgba(255,255,255,0.25);
            }
            .info-strip .info-label {
                display: block; font-size: 0.85em;
                color: rgba(255,255,255,0.8); margin-bottom: 6px;
            }
            .info-strip .info-value {
                display: block; font-size: 1.15em; font-weight: bold;
                color: #ffffff; line-height: 1.3;
            }
            @media (max-width: 768px) {
                .info-strip { grid-template-columns: repeat(2, 1fr); gap: 22px 10px; }
                .info-strip .info-item:nth-child(2)::after { display: none; }
                .info-strip .info-item:not(:last-child)::after { display: none; }
            }

            /* --- BERITA & ARTIKEL --- */
            .news-grid {
                display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;
            }
            .news-card {
                background: #ffffff; border-radius: 10px; overflow: hidden;
                border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                display: flex; flex-direction: column; text-decoration: none;
            }
            .news-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,100,0.1); }
            .news-thumb {
                height: 160px; display: flex; align-items: center; justify-content: center;
                background: linear-gradient(135deg, var(--blue-grad-start), var(--blue-grad-end));
            }
            .news-thumb img { width: 100%; height: 100%; object-fit: cover; }
            .news-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
            .news-date {
                font-size: 0.72em; color: var(--cyan-accent); font-weight: bold;
                text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;
            }
            .news-title {
                font-size: 0.98em; color: var(--text-navy); font-weight: bold;
                margin-bottom: 8px; line-height: 1.35;
            }
            .news-excerpt {
                font-size: 0.85em; color: var(--text-navy); opacity: 0.85;
                margin-bottom: 12px; flex: 1; line-height: 1.4;
            }
            .news-link { font-size: 0.85em; font-weight: bold; color: var(--blue-grad-start); }
            .news-more-wrap { text-align: center; margin-top: 22px; }
            .btn-outline-news {
                display: inline-block; border: 2px solid var(--blue-grad-start);
                color: var(--blue-grad-start); font-weight: bold; padding: 8px 26px;
                border-radius: 30px; text-decoration: none; transition: all 0.3s ease;
            }
            .btn-outline-news:hover { background: var(--blue-grad-start); color: #ffffff; }

            /* --- TABS KHUSUS BERITA --- */
            .news-tabs-container {
                display: flex; justify-content: center; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px;
            }
            .news-tab-btn {
                background: transparent; border: 2px solid transparent; color: #64748b; padding: 8px 24px; border-radius: 30px; font-weight: bold; font-size: 0.95em; cursor: pointer; transition: all 0.3s ease;
            }
            .news-tab-btn:hover { color: var(--blue-grad-start); background: #f1f5f9; }
            .news-tab-btn.active { background: var(--blue-grad-start); color: #ffffff; border-color: var(--blue-grad-start); box-shadow: 0 4px 10px rgba(0,0,100,0.15); }
            .news-tab-content { display: none; animation: fadeInTab 0.4s ease-in-out; }
            .news-tab-content.active { display: block; }
            @keyframes fadeInTab { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

            /* --- DEFINISI SEJAJAR DENGAN VIDEO --- */
            .definition-flex {
                display: grid; grid-template-columns: 1.05fr 1fr;
                gap: clamp(20px, 3vw, 40px); align-items: center; margin: 10px 0 25px;
            }
            .definition-flex .definition-video .video-container { margin: 0; }
            @media (max-width: 900px) {
                .definition-flex { grid-template-columns: 1fr; }
                .definition-flex .definition-video { order: -1; }
            }

            /* --- ACCREDITED BY --- */
            .accredited-section {
                background: #f4f5f7; 
                border-radius: 12px;
                padding: 28px clamp(18px, 3vw, 40px); 
                margin: 10px 0;
            }
            .accredited-header h2 {
                color: var(--blue-grad-start); 
                font-weight: bold; 
                font-size: 1.3em;
                display: inline-block; 
                margin: 0 0 15px; 
                padding-bottom: 10px;
                border-bottom: 3px solid var(--yellow-grad-start);
            }
            .accredited-list {
                display: flex;
                flex-direction: column;
                gap: 50px;
                margin-top: 15px;
            }
            .accredited-item {
                /* Menggunakan Grid agar kotak logo dan dokumen sejajar */
                display: grid;
                grid-template-columns: 300px 1fr; /* Lebar statis untuk area logo */
                gap: 25px;
                align-items: stretch; /* MEMAKSA kotak logo memanjang/sejajar sama persis dengan tinggi sertifikat */
                background: transparent;
            }
            .accredited-logo-wrapper {
                display: flex;
                flex-direction: column;
                justify-content: center; /* Posisi logo dan tombol di tengah secara vertikal */
                align-items: center;
                gap: 20px;
                background: #ffffff;
                padding: 30px 20px; 
                border-radius: 12px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.05);
                border: 1px solid rgba(0,0,0,0.05);
            }
            .accredited-logo-wrapper img {
                max-width: 100%;
                max-height: 140px;
                object-fit: contain;
            }
            .btn-download-cert {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: var(--blue-grad-start);
                color: #ffffff !important;
                padding: 12px 25px;
                border-radius: 30px;
                font-size: 0.95em;
                font-weight: bold;
                text-decoration: none;
                transition: all 0.3s ease;
                width: 100%;
                max-width: 250px;
            }
            .btn-download-cert:hover {
                background: var(--yellow-grad-start);
                color: var(--blue-grad-start) !important;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(255, 222, 0, 0.4);
            }
            .accredited-doc-wrapper {
                width: 100%;
                /* Mengatur aspect-ratio agar proporsi sama persis dengan kertas landscape (misal A4: 297/210) 
                   Ini yang akan menghilangkan ruang abu-abu kosong (space) pada PDF bawaan browser */
                aspect-ratio: 297 / 210; 
                max-height: 480px; 
                border-radius: 12px;
                overflow: hidden; /* Memotong ujung tajam iframe */
                box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                background: #ffffff;
            }
            .accredited-doc-wrapper iframe {
                width: 100%;
                height: 100%;
                border: none;
                display: block; /* Menghilangkan spasi bawah bawaan iframe */
            }
            
            @media (max-width: 900px) {
                .accredited-item {
                    grid-template-columns: 1fr;
                }
                .accredited-doc-wrapper {
                    height: auto;
                }
            }
        </style>
    </head>
    <body>
        <div id="preloader"></div>
        <!--NAVIGATION BAR-->
        <?php include 'layout/navbar.php'; ?>

        <!--CONTENT START-->
        <main>
            <!-- BANNER DINAMIS -->
            <section id="banner-home" class="banner-home section">
                <div class="container-fluid p-0" data-aos="zoom-out" data-aos-duration="1200">
                    <div class="banner-home-slider swiper init-swiper">
                        <div class="swiper-wrapper">
                            <?php 
                            if(!empty($d_utama['banner_images'])) {
                                $banners = explode(',', $d_utama['banner_images']);
                                foreach($banners as $banner) {
                                    echo '<div class="swiper-slide"><div class="banner-home-item"><img src="'.$url_admin.'assets/img/'.trim($banner).'" alt="Banner" class="img-fluid" style="width: 100%;"></div></div>';
                                }
                            } else {
                                echo '<div class="swiper-slide"><div class="banner-home-item"><img src="'.$url_admin.'assets/img/banner-1.png" alt="Hero Default" class="img-fluid" style="width: 100%;"></div></div>';
                            }
                            ?>
                        </div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </div>
            </section>

            <section id="content-home" class="content-home section">
                <div class="content-wrapper content-container">
                    
                    <div class="highlight-text" data-aos="fade-in" data-aos-delay="200">
                        <?php echo nl2br($d_utama['teks_program_studi']); ?>
                    </div>
                    
                    <!-- INFO STRIP DINAMIS -->
                    <div class="info-strip" data-aos="fade-up" data-aos-delay="120">
                        <div class="info-item">
                            <span class="info-label">Gelar Lulusan</span>
                            <span class="info-value"><?php echo $d_utama['gelar_lulusan']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Akreditasi</span>
                            <span class="info-value"><?php echo $d_utama['akreditasi']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Koordinator Program Studi</span>
                            <span class="info-value"><?php echo $d_utama['ketua_program']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Durasi Studi</span>
                            <span class="info-value"><?php echo $d_utama['masa_studi']; ?></span>
                        </div>
                    </div>

                    <!-- PENGERTIAN & VIDEO DINAMIS -->
                    <div class="definition-flex">
                        <div class="definition-text">
                            <h3 data-aos="fade-up" style="margin-top: 0;">Apa itu Teknik Industri?</h3>
                            <div class="readable-text" data-aos="fade-up" style="font-size: 0.95em;">
                                <?php echo $d_utama['pengertian_ti']; ?>
                            </div>
                        </div>
                        <div class="definition-video">
                            <div class="video-container" data-aos="zoom-in" data-aos-delay="300">
                                <?php if(!empty($d_utama['video_profil'])): ?>
                                    <video controls width="100%" autoplay loop muted playsinline>
                                        <source src="<?php echo $url_admin; ?>assets/vid/<?php echo $d_utama['video_profil']; ?>" type="video/mp4">
                                        Browser Anda tidak mendukung pemutaran video.
                                    </video>
                                <?php else: ?>
                                    <div style="background:#ddd; width:100%; height:250px; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#666;">
                                        Video Profil Belum Tersedia
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                        
                    <!-- BIDANG PENGETAHUAN DINAMIS -->
                    <div class="main-home card interactive-card" data-aos="fade-up" data-aos-delay="100">
                        <h3 data-aos="fade-up" style="margin-top: 20px;">14 Bidang Pengetahuan (<i>Knowledge Areas</i>):</h3>
                        <div class="knowledge-grid">
                            <?php 
                            if(mysqli_num_rows($q_bidang) > 0) {
                                while($row_bidang = mysqli_fetch_assoc($q_bidang)) { 
                            ?>
                            <div class="knowledge-card">
                                <span class="knowledge-icon">
                                    <?php if(!empty($row_bidang['ikon'])): ?>
                                        <img src="<?php echo $url_admin; ?>assets/img/<?php echo $row_bidang['ikon']; ?>" alt="icon">
                                    <?php else: ?>
                                        📌
                                    <?php endif; ?>
                                </span>
                                <strong><?php echo $row_bidang['judul']; ?></strong>
                                <?php echo $row_bidang['deskripsi'] ?? $row_bidang['penjelasan'] ?? ''; ?>
                            </div>
                            <?php 
                                } 
                            } else {
                                echo "<p class='text-muted'>Data bidang pengetahuan belum ditambahkan.</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- PROSPEK KARIER DINAMIS -->
                    <div class="main-home card interactive-card" data-aos="fade-up" data-aos-delay="250">
                        <h2 class="section-main">PROSPEK KARIER</h2>
                        <ul class="interactive-list">
                            <?php 
                            $delay_karir = 100;
                            if(mysqli_num_rows($q_karir) > 0) {
                                while($row_karir = mysqli_fetch_assoc($q_karir)) { 
                                    echo '<li data-aos="flip-up" data-aos-delay="'.$delay_karir.'">';
                                    echo '<strong>' . $row_karir['nama_karir'] . '</strong>';
                                    $desc_karir = $row_karir['penjelasan'] ?? $row_karir['deskripsi'] ?? '';
                                    if(!empty($desc_karir)) {
                                        echo '<span class="karir-desc">' . $desc_karir . '</span>';
                                    }
                                    echo '</li>';
                                    $delay_karir += 50;
                                }
                            } else {
                                echo "<li class='text-muted'>Data prospek karir belum tersedia.</li>";
                            }
                            ?>
                        </ul>
                    </div>

                    <!-- ADMINISTRASI DINAMIS -->
                    <div class="main-home card interactive-card" data-aos="fade-up" data-aos-delay="100">
                        <h2 class="section-main">ADMINISTRASI</h2>
                        <div class="admin-grid">
                            <?php 
                            if(mysqli_num_rows($q_admin) > 0) {
                                while($row_admin = mysqli_fetch_assoc($q_admin)) { 
                                    $tautan_admin = ($row_admin['jenis_tautan'] == 'link') ? $row_admin['url_atau_file'] : $url_admin . 'assets/dokumen/informasi/' . $row_admin['url_atau_file'];
                            ?>
                            <a href="<?php echo $tautan_admin; ?>" target="_blank" class="admin-card">
                                <div class="admin-icon-box">
                                    <?php if(!empty($row_admin['ikon'])): ?>
                                        <img src="<?php echo $url_admin; ?>assets/img/<?php echo $row_admin['ikon']; ?>" alt="icon">
                                    <?php else: ?>
                                        <span style="font-size:0.5em; filter:none; color:#fff;">📌</span>
                                    <?php endif; ?>
                                </div>
                                <span class="admin-label"><?php echo $row_admin['judul']; ?></span>
                            </a>
                            <?php 
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- ACCREDITED BY DINAMIS -->
                    <div class="accredited-section" data-aos="fade-up">
                        <div class="accredited-header">
                            <h2>Accredited by</h2>
                        </div>
                        <div class="accredited-list">
                            <?php 
                            if(mysqli_num_rows($q_akreditasi) > 0) {
                                while($row_akre = mysqli_fetch_assoc($q_akreditasi)) { 
                            ?>
                                <div class="accredited-item">
                                    <!-- Bagian Kiri: Kotak Logo + Tombol Download -->
                                    <div class="accredited-logo-wrapper">
                                        <img src="<?php echo $url_admin; ?>assets/img/<?php echo $row_akre['file_logo']; ?>" alt="<?php echo $row_akre['nama_instansi']; ?>">
                                        
                                        <!-- Tombol Download memanggil atribut "download" -->
                                        <?php if(!empty($row_akre['isi_dokumen'])): ?>
                                            <a href="<?php echo $url_admin; ?>assets/dokumen/akreditasi/<?php echo $row_akre['isi_dokumen']; ?>" download class="btn-download-cert">
                                                <i class="bi bi-download"></i> Unduh Sertifikat
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Bagian Kanan: Tampilan Fixed Dokumen -->
                                    <?php if(!empty($row_akre['isi_dokumen'])): ?>
                                    <div class="accredited-doc-wrapper">
                                        <!-- Penambahan "view=FitH" (Fit Horizontal), "toolbar=0", "navpanes=0", dan "scrollbar=0" untuk membuang semua batasan warna abu-abu dari PDF viewer browser -->
                                        <iframe src="<?php echo $url_admin; ?>assets/dokumen/akreditasi/<?php echo $row_akre['isi_dokumen']; ?>#toolbar=0&navpanes=0&scrollbar=0&view=FitH" title="Sertifikat Akreditasi"></iframe>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            <?php 
                                }
                            } else {
                                echo "<p class='text-muted'>Logo akreditasi belum ditambahkan.</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- SECTION 1: BERITA (DENGAN TABS)              -->
                    <!-- ============================================ -->
                    <div class="main-home card interactive-card" data-aos="fade-up" data-aos-delay="100">
                        <h2 class="section-main">BERITA</h2>
                        
                        <!-- TAB NAVIGASI -->
                        <div class="news-tabs-container">
                            <button class="news-tab-btn active" onclick="openNewsTab(event, 'tab-univ')">Berita Universitas</button>
                            <button class="news-tab-btn" onclick="openNewsTab(event, 'tab-jurusan')">Berita Jurusan</button>
                        </div>

                        <!-- TAB CONTENT: BERITA UNIVERSITAS (EKSTERNAL) -->
                        <div id="tab-univ" class="news-tab-content active">
                            <div class="news-grid">
                                <?php 
                                if(!empty($berita_univ)) {
                                    foreach($berita_univ as $row_eksternal) { 
                                ?>
                                <a href="<?php echo $row_eksternal['link']; ?>" target="_blank" rel="noopener" class="news-card">
                                    <div class="news-thumb" style="position: relative;">
                                        <?php if(!empty($row_eksternal['gambar'])): ?>
                                            <img src="<?php echo $row_eksternal['gambar']; ?>" alt="Cover Eksternal">
                                        <?php else: ?>
                                            <span style="font-size:2em; color:#fff;">🌐</span>
                                        <?php endif; ?>
                                        <span class="badge-kategori" style="position: absolute; top: 15px; right: 15px; background: var(--yellow-grad-end); color: var(--bg-light); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">Berita</span>
                                    </div>
                                    <div class="news-body">
                                        <span class="news-date"><?php echo $row_eksternal['tanggal']; ?></span>
                                        <h3 class="news-title"><?php echo $row_eksternal['judul']; ?></h3>
                                        <div class="news-excerpt">
                                            <?php echo $row_eksternal['deskripsi']; ?>
                                        </div>
                                        <span class="news-link">Baca di Website Pusat ↗</span>
                                    </div>
                                </a>
                                <?php 
                                    }
                                } else {
                                    echo "<p class='text-muted w-100 text-center py-4' style='grid-column: 1 / -1;'>Berita Universitas gagal dimuat atau belum tersedia.</p>";
                                }
                                ?>
                            </div>

                            <div class="news-more-wrap">
                                <a href="https://www.upnyk.ac.id/semua-berita" target="_blank" rel="noopener" class="btn-outline-news">Lihat Semua Berita</a>
                            </div>
                        </div>

                        <!-- TAB CONTENT: BERITA JURUSAN (LOKAL) -->
                        <div id="tab-jurusan" class="news-tab-content">
                            <div class="news-grid">
                                <?php 
                                if(mysqli_num_rows($q_berita_jurusan) > 0) {
                                    while($row_berita = mysqli_fetch_assoc($q_berita_jurusan)) { 
                                ?>
                                <a href="detail-berita.php?slug=<?php echo $row_berita['slug']; ?>" class="news-card">
                                    <div class="news-thumb" style="position: relative;">
                                        <?php if(!empty($row_berita['gambar_thumbnail'])): ?>
                                            <img src="<?php echo $url_admin; ?>assets/img/berita/<?php echo $row_berita['gambar_thumbnail']; ?>" alt="Cover Berita">
                                        <?php else: ?>
                                            <span style="font-size:2em; color:#fff;">📰</span>
                                        <?php endif; ?>
                                        <span class="badge-kategori" style="position: absolute; top: 15px; right: 15px; background: var(--yellow-grad-end); color: var(--bg-light); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;"><?php echo $row_berita['kategori']; ?></span>
                                    </div>
                                    <div class="news-body">
                                        <span class="news-date"><?php echo date('d F Y', strtotime($row_berita['tanggal_publikasi'])); ?></span>
                                        <h3 class="news-title"><?php echo $row_berita['judul']; ?></h3>
                                        <div class="news-excerpt">
                                            <?php echo substr(strip_tags($row_berita['isi_berita']), 0, 100); ?>...
                                        </div>
                                        <span class="news-link">Baca selengkapnya &rarr;</span>
                                    </div>
                                </a>
                                <?php 
                                    }
                                } else {
                                    echo "<p class='text-muted w-100 text-center py-4' style='grid-column: 1 / -1;'>Belum ada Berita Jurusan yang dipublikasikan.</p>";
                                }
                                ?>
                            </div>

                            <div class="news-more-wrap">
                                <a href="berita.php" class="btn-outline-news">Lihat Semua Berita</a>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- SECTION 2: ARTIKEL (TERPISAH DARI TAB)       -->
                    <!-- ============================================ -->
                    <div class="main-home card interactive-card" data-aos="fade-up" data-aos-delay="150">
                        <h2 class="section-main">ARTIKEL</h2>
                        <div class="news-grid">
                            <?php 
                            if(mysqli_num_rows($q_artikel) > 0) {
                                while($row_artikel = mysqli_fetch_assoc($q_artikel)) { 
                            ?>
                            <a href="detail-berita.php?slug=<?php echo $row_artikel['slug']; ?>" class="news-card">
                                <div class="news-thumb" style="position: relative;">
                                    <?php if(!empty($row_artikel['gambar_thumbnail'])): ?>
                                        <img src="<?php echo $url_admin; ?>assets/img/berita/<?php echo $row_artikel['gambar_thumbnail']; ?>" alt="Cover Artikel">
                                    <?php else: ?>
                                        <span style="font-size:2em; color:#fff;">📝</span>
                                    <?php endif; ?>
                                    <span class="badge-kategori" style="position: absolute; top: 15px; right: 15px; background: var(--blue-grad-start); color: var(--bg-light); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;"><?php echo $row_artikel['kategori']; ?></span>
                                </div>
                                <div class="news-body">
                                    <span class="news-date"><?php echo date('d F Y', strtotime($row_artikel['tanggal_publikasi'])); ?></span>
                                    <h3 class="news-title"><?php echo $row_artikel['judul']; ?></h3>
                                    <div class="news-excerpt">
                                        <?php echo substr(strip_tags($row_artikel['isi_berita']), 0, 100); ?>...
                                    </div>
                                    <span class="news-link">Baca selengkapnya &rarr;</span>
                                </div>
                            </a>
                            <?php 
                                }
                            } else {
                                echo "<p class='text-muted w-100 text-center py-4' style='grid-column: 1 / -1;'>Belum ada Artikel yang dipublikasikan.</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- CTA PENDAFTARAN -->
                    <div class="cta-box" data-aos="fade-up" data-aos-delay="100">
                        <h2 style="color:#ffffff; margin-bottom:0;">Tertarik Bergabung dengan Kami?</h2>
                        <p>Mulai langkah menuju karier di dunia industri bersama Program Studi Teknik Industri UPN "Veteran" Yogyakarta.</p>
                        <a href="https://pmb.upnyk.ac.id" target="_blank" rel="noopener" class="btn-cta">Info Pendaftaran Mahasiswa Baru</a>
                    </div>
                </div>
            </section>
        </main>

        <!--FOOTER-->
        <?php include 'layout/footer.php'; ?>
        
        <script>
            window.addEventListener('load', function() {
                document.body.classList.add('loaded');
            });

            AOS.init({
                once: true, offset: 30, duration: 600, easing: 'ease-in-out-cubic'
            });

            const bannerSwiper = new Swiper('.banner-home-slider', {
                loop: true, speed: 1000, effect: "fade", autoplay: { delay: 5000 },
                navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
                autoHeight: true,
                breakpoints: {
                    0: { autoHeight: false },
                    769: { autoHeight: true }
                }
            });

            function toggleMenu() {
                document.getElementById('mobileMenu').classList.toggle('active');
            }

            // --- JAVASCRIPT UNTUK TAB BERITA ---
            function openNewsTab(evt, tabName) {
                var i, tabcontent, tablinks;
                // Sembunyikan semua tab content
                tabcontent = document.getElementsByClassName("news-tab-content");
                for (i = 0; i < tabcontent.length; i++) {
                    tabcontent[i].classList.remove("active");
                }
                // Hilangkan kelas active pada semua tombol
                tablinks = document.getElementsByClassName("news-tab-btn");
                for (i = 0; i < tablinks.length; i++) {
                    tablinks[i].classList.remove("active");
                }
                // Tampilkan tab yang diklik dan tandai tombolnya
                document.getElementById(tabName).classList.add("active");
                evt.currentTarget.classList.add("active");
            }
        </script>
    </body>
</html>