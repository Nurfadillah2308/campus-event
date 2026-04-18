<?php 
include 'config/koneksi.php'; 

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$kategori_pilihan = "Jadwal";
$hari_ini = date('Y-m-d');
$pesan_tambahan = "";

if (!empty($keyword)) {
    $query = mysqli_query($koneksi, "SELECT * FROM events WHERE tanggal_pelaksanaan >= '$keyword' ORDER BY tanggal_pelaksanaan ASC");
    
    $cek_exact = mysqli_query($koneksi, "SELECT * FROM events WHERE tanggal_pelaksanaan = '$keyword'");
    if (mysqli_num_rows($cek_exact) == 0) {
        $pesan_tambahan = "Tidak ada event pada tanggal tersebut. Menampilkan event terdekat setelahnya:";
    } else {
        $pesan_tambahan = "Menampilkan hasil untuk tanggal " . date('d M Y', strtotime($keyword)) . " dan event mendatang lainnya:";
    }
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM events WHERE tanggal_pelaksanaan >= '$hari_ini' ORDER BY tanggal_pelaksanaan ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Kampus - Jadwal Terdekat</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
<div class="isi-utama">
    <header>
        <nav class="navigasi">
            <a href="welcome_page.html"><img src="gambar/logo.png" alt="Logo"></a>
            <div class="menu-tombol" id="hamburger">
                <span></span><span></span><span></span>
            </div>
            <ul class="menu-nav">
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="kategori.php">Kategori</a></li>
                <li><a href="jadwal.php" class="aktif">Jadwal</a></li>
                <li><a href="penyelenggara.php">Penyelenggara</a></li>
            </ul>
        </nav>
    </header>

    <main class="konten-utama-jadwal">
        <form action="" method="GET" class="form-cari">
            <input type="date" name="keyword" class="kotak-cari" 
                   value="<?= htmlspecialchars($keyword); ?>" 
                   onchange="this.form.submit()"> 
        </form>

        <div class="judul-halaman">
            <h2>Jadwal Event Terdekat</h2>
            <p>Jangan sampai ketinggalan, catat tanggalnya!</p>
        </div>

        <?php if (!empty($pesan_tambahan)): ?>
            <p style="text-align: center; color: #718096; margin-bottom: 20px; font-style: italic; font-size: 14px;">
                <?= $pesan_tambahan; ?>
            </p>
        <?php endif; ?>

        <div class="wadah-list">
            <?php 
            if(mysqli_num_rows($query) > 0) {
                while($data = mysqli_fetch_array($query)) {
                    $tanggal_raw = $data['tanggal_pelaksanaan'];
                    $hari = date('d', strtotime($tanggal_raw));
                    $bulan = date('M', strtotime($tanggal_raw));
                    $kat_css = strtolower($data['kategori']);
            ?>

            <div class="kartu-jadwal <?php echo $kat_css; ?>">
                <div class="kotak-tanggal">
                    <span class="hari"><?php echo $hari; ?></span>
                    <span class="bulan"><?php echo $bulan; ?></span>
                </div>
                <div class="info-detail">
                    <span class="kategori-kecil"><?php echo ucfirst($data['kategori']); ?></span>
                    <h3 class="nama-event"><?php echo $data['nama_event']; ?></h3>
                    <p class="lokasi-event">📍 <?php echo $data['lokasi']; ?></p>
                </div>
                <div class="tombol-kanan">
                    <a href="detail-event.php?id=<?php echo $data['id_event']; ?>" class="cek-event">Detail</a>
                </div>
            </div>

            <?php 
                } 
            } else {
                echo "<p style='text-align: center; padding: 50px; color: #a0aec0;'>Belum ada event mendatang yang tersedia.</p>";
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

<script src="script.js"></script>
</body>
</html>