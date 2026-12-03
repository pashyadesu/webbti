<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Jadwal Seminar - Teknik Industri</title>
        <link href="assets/css/style.css?v=20261130-schedule-table-2" rel="stylesheet">
        <link href="assets/img/logo-upn.png" rel="icon">
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    </head>
    <body>
        <div id="preloader"></div>
        <?php include 'layout/navbar.php'; ?>

        <main>
            <section id="title-content" class="title-content section">
                <div class="section-title">
                    <h1>JADWAL SEMINAR</h1>
                </div>
            </section>

            <section class="section" id="jadwal-seminar-sidang">
                <h2 class="schedule-section-title">JADWAL SEMINAR DAN SIDANG YANG AKAN DILAKSANAKAN</h2>
                <?php include 'layout/jadwal-seminar-list.php'; ?>
            </section>
        </main>

        <?php include 'layout/footer.php'; ?>
    </body>
</html>
