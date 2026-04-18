<?php 
include 'config/koneksi.php'; 

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

$kategori_pilihan = "Semua Kategori"; 

if (!empty($keyword)) {
    $query = mysqli_query($koneksi, "SELECT * FROM events 
              WHERE nama_event LIKE '%$keyword%' 
              OR kategori LIKE '%$keyword%' 
              ORDER BY id_event DESC"); 
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM events ORDER BY id_event DESC");
}

$jumlah_data = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Kampus - Beranda</title>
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
            <li><a href="#" class="aktif">Beranda</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="jadwal.php">Jadwal</a></li>
            <li><a href="penyelenggara.php">Penyelenggara</a></li>
        </ul>
    </nav>
</header>
<div class="isi-utama">

    <main class="konten-utama-beranda">
<!-- get supaya kata kunci muncul di URL -->
        <form action="" method="GET" class="form-cari">
            <input type="text" name="keyword" class="kotak-cari" placeholder="Cari event..." 
                value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
        </form>
        <div class="judul-halaman">
            <h2>Event Terbaru</h2>
            <p>Temukan event-event yang baru di update</p>
        </div>

<div class="wadah-event">
    
    <?php while($row = mysqli_fetch_assoc($query)) : ?>
    
    <div class="kartu-event <?= strtolower($row['kategori']); ?>">
    <div class="posisi-gambar">
        <img src="gambar/events/<?= $row['gambar_event']; ?>" 
             alt="Poster Event" 
             class="gambar-event"
             onerror="this.src='https://via.placeholder.com/600x400?text=Poster+Event'">
        <span class="label-kategori"><?= $row['kategori']; ?></span>
    </div>
    
    <div class="info-event">
        <h3><?= $row['nama_event']; ?></h3>
        
        <div class="baris-info">
            <span class="ikon-info">🕒</span>
            <div>
                <span class="label-kecil">Pelaksanaan</span>
                <span class="teks-isi"><?= date('d F Y', strtotime($row['tanggal_pelaksanaan'])); ?></span>
            </div>
        </div>
        
        <div class="baris-info">
            <span class="ikon-info">📍</span>
            <div>
                <span class="label-kecil">Lokasi</span>
                <span class="teks-isi"><?= $row['lokasi']; ?></span>
            </div>
        </div> 

        <div class="baris-info">
            <span class="ikon-info">📅</span>
            <div>
                <span class="label-kecil">Batas Daftar</span>
                <span class="teks-isi"><?= date('d M', strtotime($row['batas_pendaftaran'])); ?></span>
            </div>
        </div>

        <div class="harga-tiket">
            <span>$</span> 
            <?php 
                if ($row['harga'] == 0) {
                    echo "Gratis";
                } else {
                    echo "Rp " . number_format($row['harga'], 0, ',', '.');
                }
            ?>
        </div>

        <a href="detail-event.php?id=<?= $row['id_event']; ?>" class="tombol-detail">Lihat Detail ></a>
    </div>
</div>

    <?php endwhile; ?>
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

<?php if (!empty($keyword) && mysqli_num_rows($query) == 0) : ?>
    <script>
        tampilkanPeringatanKosong('<?= htmlspecialchars($keyword) ?>', '<?= $kategori_pilihan ?>');
    </script>
<?php endif; ?>
</body>

</html>