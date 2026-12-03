<?php
include 'koneksi.php'; // Sesuaikan path jika letak file koneksi.php berbeda

// Mengambil seluruh berita dari database diurutkan dari yang terbaru
$q_berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal_publikasi DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Berita & Artikel - Teknik Industri</title>
        <link href="assets/css/style.css" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        
        <style>
            /* --- WIDE CONTAINER --- */
            /* Menggantikan .container bawaan agar ruang kosong berkurang */
            .wide-container {
                max-width: 1500px; /* Lebar maksimal konten, bisa diperbesar/diperkecil */
                margin: 0 auto;
                padding: 0 clamp(20px, 4vw, 50px);
            }

            /* --- FILTER SORTIR --- */
            .filter-container {
                display: flex;
                justify-content: flex-start; /* PERUBAHAN: Membuat tombol rata kiri */
                gap: 15px;
                margin-bottom: 40px;
                flex-wrap: wrap;
            }
            .filter-btn {
                background: #f1f5f9;
                border: 2px solid transparent;
                color: #64748b;
                padding: 8px 25px;
                border-radius: 30px;
                font-weight: bold;
                font-size: 0.95em;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .filter-btn:hover {
                color: var(--blue-grad-start);
                border-color: #cbd5e1;
            }
            .filter-btn.active {
                background: var(--blue-grad-start);
                color: #ffffff;
                border-color: var(--blue-grad-start);
                box-shadow: 0 4px 10px rgba(0,0,100,0.15);
            }

            /* --- LIST BERITA VERTIKAL (MENGURUT KE BAWAH) --- */
            .news-vertical-container {
                display: flex;
                flex-direction: column;
                gap: 30px;
                width: 100%; /* PERUBAHAN: Menghapus batas max-width 1000px agar penuh */
            }
            .news-list-item {
                display: flex;
                gap: 30px;
                background: #ffffff;
                padding: 20px;
                border-radius: 12px;
                text-decoration: none;
                color: inherit;
                border: 1px solid #f1f5f9;
                box-shadow: 0 2px 10px rgba(0,0,0,0.02);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .news-list-item:hover {
                transform: translateX(5px);
                box-shadow: 0 10px 25px rgba(0,0,0,0.08);
                border-color: #e2e8f0;
            }
            .news-list-img {
                flex: 0 0 380px; /* PERUBAHAN: Gambar sedikit dilebarkan agar seimbang dengan konten yang melebar */
                height: 240px;
                border-radius: 8px;
                overflow: hidden;
                background: var(--blue-grad-start);
                position: relative;
            }
            .news-list-img img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.5s ease;
            }
            .news-list-item:hover .news-list-img img {
                transform: scale(1.05);
            }
            
            /* Label Kategori di Pojok Gambar */
            .badge-kategori-list {
                position: absolute;
                top: 15px;
                right: 15px;
                background: var(--yellow-grad-end);
                color: var(--bg-light);
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: bold;
                box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            }

            .news-list-content {
                display: flex;
                flex-direction: column;
                justify-content: center;
                flex: 1;
            }
            .news-list-title {
                font-size: 1.4rem;
                color: var(--text-navy);
                font-weight: 800;
                margin-bottom: 12px;
                line-height: 1.3;
                transition: color 0.3s;
            }
            .news-list-item:hover .news-list-title {
                color: var(--blue-grad-start);
            }
            .news-list-meta {
                display: flex;
                gap: 15px;
                font-size: 0.9rem;
                color: #64748b;
                margin-bottom: 15px;
                flex-wrap: wrap;
            }
            .news-list-meta span {
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .news-list-meta i {
                color: var(--cyan-accent);
            }
            .news-list-excerpt {
                font-size: 1rem;
                color: #475569;
                line-height: 1.6;
                margin-bottom: 0;
            }

            /* Responsive Design untuk Layar HP */
            @media (max-width: 768px) {
                .news-list-item {
                    flex-direction: column;
                    padding: 0;
                    overflow: hidden;
                }
                .news-list-img {
                    flex: 0 0 220px;
                    border-radius: 0;
                }
                .news-list-content {
                    padding: 20px;
                }
                .badge-kategori-list {
                    top: 10px; right: 10px;
                }
            }
        </style>
    </head>
    <body>
        <div id="preloader"></div>
        
        <!--NAVIGATION BAR START-->
        <?php include 'layout/navbar.php'; ?>
        <!--NAVIGATION BAR END-->

        <!--CONTENT START-->
        <main>
            <!-- Bagian Judul Halaman -->
            <section id="title-content" class="title-content section">
                <div class="section-title">    
                    <h1>BERITA & ARTIKEL</h1>
                </div>
            </section>
            
            <!-- Bagian Konten Berita -->
            <section id="berita-list" class="prestasi-section">
                <!-- PERUBAHAN: Mengganti class container menjadi wide-container -->
                <div class="wide-container">
                    
                    <!-- Tombol Filter Sortir -->
                    <div class="filter-container" data-aos="fade-up">
                        <button class="filter-btn active" data-filter="all">Semua Publikasi</button>
                        <button class="filter-btn" data-filter="Berita">Berita</button>
                        <button class="filter-btn" data-filter="Artikel">Artikel</button>
                    </div>
                    
                    <!-- Wadah List Vertikal -->
                    <div class="news-vertical-container">
                        <?php 
                        $delay = 100;
                        if(mysqli_num_rows($q_berita) > 0) {
                            while($row = mysqli_fetch_assoc($q_berita)) { 
                        ?>
                        <!-- Elemen ditambahkan atribut data-category untuk kebutuhan JS Filter -->
                        <a href="detail-berita.php?slug=<?php echo $row['slug']; ?>" class="news-list-item" data-category="<?php echo $row['kategori']; ?>" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                            
                            <!-- Bagian Gambar Kiri -->
                            <div class="news-list-img">
                                <?php if(!empty($row['gambar_thumbnail'])): ?>
                                    <img src="<?php echo $url_admin; ?>assets/img/berita/<?php echo $row['gambar_thumbnail']; ?>" alt="<?php echo $row['judul']; ?>">
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; display:flex; align-items:center; justify-content:center; color:white; font-size:4em;">📰</div>
                                <?php endif; ?>
                                
                                <!-- Label Kategori Pojok -->
                                <span class="badge-kategori-list" style="<?php echo ($row['kategori'] == 'Artikel') ? 'background: var(--blue-grad-start);' : ''; ?>">
                                    <?php echo $row['kategori']; ?>
                                </span>
                            </div>
                            
                            <!-- Bagian Teks Kanan -->
                            <div class="news-list-content">
                                <h3 class="news-list-title"><?php echo $row['judul']; ?></h3>
                                
                                <div class="news-list-meta">
                                    <span><i class="bi bi-calendar3"></i> <?php echo date('d F Y', strtotime($row['tanggal_publikasi'])); ?></span>
                                    <span><i class="bi bi-person"></i> <?php echo !empty($row['penulis']) ? $row['penulis'] : 'Admin Prodi'; ?></span>
                                    <span><i class="bi bi-folder2-open"></i> <?php echo $row['kategori']; ?></span>
                                </div>
                                
                                <p class="news-list-excerpt">
                                    <?php echo substr(strip_tags($row['isi_berita']), 0, 250); ?>...
                                </p>
                            </div>
                            
                        </a>
                        <?php 
                                $delay = ($delay >= 300) ? 100 : $delay + 100;
                            } 
                        } else {
                            echo "<div class='text-center w-100 text-muted' style='padding: 50px 20px;'>Belum ada berita atau artikel yang dipublikasikan.</div>";
                        }
                        ?>
                    </div>

                </div>
            </section>
        </main>
        <!--CONTENT END-->

        <!--FOOTER START-->
        <?php include 'layout/footer.php'; ?>
        <!--FOOTER END-->
        
        <!-- SCRIPT -->
        <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
        <script>
            window.addEventListener('load', function() {
                document.body.classList.add('loaded');
            });
            
            AOS.init({ once: true, offset: 30, duration: 600, easing: 'ease-in-out-cubic' });

            // LOGIKA FILTER BERITA & ARTIKEL
            const filterBtns = document.querySelectorAll('.filter-btn');
            const newsItems = document.querySelectorAll('.news-list-item');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Hapus class active dari semua tombol
                    filterBtns.forEach(b => b.classList.remove('active'));
                    // Tambahkan class active ke tombol yang diklik
                    btn.classList.add('active');

                    const filterValue = btn.getAttribute('data-filter');

                    // Sembunyikan atau tampilkan item berdasarkan kategori
                    newsItems.forEach(item => {
                        const itemCategory = item.getAttribute('data-category');
                        
                        if (filterValue === 'all' || itemCategory === filterValue) {
                            item.style.display = 'flex';
                            // Sedikit animasi agar perpindahan halus
                            item.style.animation = 'fadeIn 0.5s ease';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        </script>
        <style>
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </body>
</html>