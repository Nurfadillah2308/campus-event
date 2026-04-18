<?php 
include 'config/koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Kampus - Pilih Kategori</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="pengganti-body">

<header>
    <nav class="navigasi">
        <a href="welcome_page.html"><img src="gambar/logo.png" alt="Logo"></a>
        
        <div class="menu-tombol" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        
        <ul class="menu-nav">
            <li><a href="beranda.php">Beranda</a></li>
            <li><a href="kategori.php" class="aktif">Kategori</a></li>
            <li><a href="jadwal.php">Jadwal</a></li>
            <li><a href="penyelenggara.php">Penyelenggara</a></li>
        </ul>   
    </nav>
</header>
<div class="isi-utama">

    <main class="pembungkus-konten">
        <form action="beranda.php" method="GET">
            <input type="text" name="keyword" class="kotak-cari" placeholder="Cari semua event di sini...">
        </form>

        <div class="header-kategori">
            <h2>Kategori Event</h2>
            <p>Pilih kategori untuk melihat event yang tersedia</p>
        </div>

        <div class="wadah-kategori">
            
            <!-- KARTU AKADEMIK -->
            <div class="kartu-kategori">
                <div class="ikon-kategori">📗</div>
                <div class="nama-kategori">
                    <a href="kategori_detail.php?jenis=Akademik">Akademik</a> 
                </div>
                <div class="jumlah-event">
                    <?php
                        $ambil_akademik = mysqli_query($koneksi, "SELECT * FROM events WHERE kategori = 'Akademik'");
                        echo mysqli_num_rows($ambil_akademik) . " event tersedia";
                    ?>
                </div>
            </div>

            <!-- KARTU KOMPETISI -->
            <div class="kartu-kategori">
                <div class="ikon-kategori">🏆</div>
                <div class="nama-kategori">
                    <a href="kategori_detail.php?jenis=Kompetisi">Kompetisi</a> 
                </div>
                <div class="jumlah-event">
                    <?php
                        $ambil_kompetisi = mysqli_query($koneksi, "SELECT * FROM events WHERE kategori = 'Kompetisi'");
                        echo mysqli_num_rows($ambil_kompetisi) . " event tersedia";
                    ?>
                </div>
            </div>

            <!-- KARTU SENI -->
            <div class="kartu-kategori">
                <div class="ikon-kategori">🎵</div>
                <div class="nama-kategori">
                    <a href="kategori_detail.php?jenis=Seni">Seni</a> 
                </div>
                <div class="jumlah-event">
                    <?php
                        $ambil_seni = mysqli_query($koneksi, "SELECT * FROM events WHERE kategori = 'Seni'");
                        echo mysqli_num_rows($ambil_seni) . " event tersedia";
                    ?>
                </div>
            </div>

            <!-- KARTU SOSIAL -->
            <div class="kartu-kategori">
                <div class="ikon-kategori">🤝</div>
                <div class="nama-kategori">
                    <a href="kategori_detail.php?jenis=Sosial">Sosial</a> 
                </div>
                <div class="jumlah-event">
                    <?php
                        $ambil_sosial = mysqli_query($koneksi, "SELECT * FROM events WHERE kategori = 'Sosial'");
                        echo mysqli_num_rows($ambil_sosial) . " event tersedia";
                    ?>
                </div>
            </div>

        </div>
    </main>
</div>
    <footer class="footer-modern">
        <div class="footer-content">
            <div class="footer-brand">
                <img src="gambar/logo.png" alt="">
                <p>Pusat informasi event mahasiswa UINAM. Wadah kolaborasi untuk berbagi keseruan dan inspirasi di kampus.</p>
            </div>
            <div class="footer-action">
                <div class="admin-box">
                    <span class="label-admin">Punya Organisasi?</span>
                    <p>Daftar sebagai admin untuk kelola event-mu sendiri secara mandiri.</p>
                    <a href="https://wa.me/6285757685058?text=Halo%20Admin" class="btn-wa-admin">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="">
                        Daftar Admin
                    </a>
                </div>
            </div>
        </div>
    </footer>
</div>
    <script src="script.js"></script>

</body>
</html>