<?php 
include 'config/koneksi.php'; 

$kategori_pilihan = isset($_GET['jenis']) ? $_GET['jenis'] : 'Akademik';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

if (!empty($keyword)) {
    $query = mysqli_query($koneksi, "SELECT * FROM events 
              WHERE kategori = '$kategori_pilihan' 
              AND (nama_event LIKE '%$keyword%' OR lokasi LIKE '%$keyword%')
              ORDER BY tanggal_pelaksanaan ASC");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM events 
              WHERE kategori = '$kategori_pilihan' 
              ORDER BY tanggal_pelaksanaan ASC");
}

// Deskripsi Kategori
$deskripsi_kategori = [
    'Akademik'  => 'Daftar event seputar edukasi, seminar, dan pelatihan terbaru di kampus.',
    'Kompetisi' => 'Asah kemampuanmu! Ikuti berbagai lomba dan turnamen bergengsi antar mahasiswa.',
    'Seni'      => 'Ekspresikan dirimu melalui pameran, pertunjukan musik, dan festival budaya.',
    'Sosial'    => 'Mari berbagi kebaikan melalui aksi kemanusiaan dan pengabdian masyarakat.'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Kampus - Kategori <?php echo $kategori_pilihan; ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="isi-utama">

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

    <main class="pembungkus-konten">
        <form action="" method="GET" class="form-cari">
            <input type="hidden" name="jenis" value="<?php echo $kategori_pilihan; ?>">
            <input type="text" name="keyword" class="kotak-cari" 
                   placeholder="Cari event di kategori <?php echo $kategori_pilihan; ?>..."
                   value="<?php echo htmlspecialchars($keyword); ?>">
        </form>

        <div class="area-navigasi-kecil">
            <a href="kategori.php">Kategori</a> / <span><?php echo $kategori_pilihan; ?></span>
        </div>

        <div class="header-kategori">
            <h2>Event <?php echo $kategori_pilihan; ?></h2>
            <p><?php echo isset($deskripsi_kategori[$kategori_pilihan]) ? $deskripsi_kategori[$kategori_pilihan] : 'Daftar event terbaru di kampus.'; ?></p>
        </div>

        <div class="wadah-event">
            <?php 
            if(mysqli_num_rows($query) > 0) {
                while($data = mysqli_fetch_array($query)) {
                    $tgl = date('d F Y', strtotime($data['tanggal_pelaksanaan']));
                    $batas = date('d M', strtotime($data['batas_pendaftaran']));
                    $harga_tampil = ($data['harga'] == 0) ? "Gratis" : "Rp " . number_format($data['harga'], 0, ',', '.');
            ?>
                <div class="kartu-event">
                    <div class="posisi-gambar">
                        <img src="gambar/events/<?php echo $data['gambar_event']; ?>" 
                             alt="Poster" class="gambar-event" 
                             onerror="this.src='https://via.placeholder.com/600x400?text=No+Poster'">
                        <span class="label-kategori"><?php echo $data['kategori']; ?></span>
                    </div>
                    <div class="info-event">
                        <h3><?php echo $data['nama_event']; ?></h3>
                        <div class="baris-info">
                            <span class="ikon-info">🕒</span>
                            <div>
                                <span class="label-kecil">Pelaksanaan</span>
                                <span class="teks-isi"><?php echo $tgl; ?></span>
                            </div>
                        </div>

                        <div class="baris-info">
                            <span class="ikon-info">📍</span>
                            <div>
                                <span class="label-kecil">Lokasi</span>
                                <span class="teks-isi"><?php echo $data['lokasi']; ?></span>
                            </div>
                        </div> 

                        <div class="baris-info">
                            <span class="ikon-info">📅</span>
                            <div>
                                <span class="label-kecil">Batas Daftar</span>
                                <span class="teks-isi"><?php echo $batas; ?></span>
                            </div>
                        </div> 
                        <div class="harga-tiket"><span>$</span> <?php echo $harga_tampil; ?></div>
                        <a href="detail-event.php?id=<?php echo $data['id_event']; ?>" class="tombol-detail">Lihat Detail ></a>
                    </div>
                </div>
            <?php 
                } 
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center; padding: 50px; color: #a0aec0;'>Event tidak ditemukan.</p>";
            }
            ?>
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

<!-- Hubungkan ke file JS kamu -->
<script src="script.js"></script>

<?php 
// POP-UP JALAN JIKA USER CARI TAPI HASIL DATABASE 0
if (!empty($keyword) && mysqli_num_rows($query) == 0) : 
?>
    <script>
        // Pastikan di script.js sudah ada fungsi tampilkanPeringatanKosong
        tampilkanPeringatanKosong('<?= htmlspecialchars($keyword) ?>', '<?= $kategori_pilihan ?>');
    </script>
<?php endif; ?>

</body>
</html>