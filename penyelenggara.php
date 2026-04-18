<?php 
include 'config/koneksi.php'; 

// 1. Tangkap kata kunci pencarian
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$kategori_pilihan = "Penyelenggara"; // Penanda untuk script.js

// 2. Modifikasi Query untuk Pencarian
if (!empty($keyword)) {
    $query = mysqli_query($koneksi, "SELECT * FROM penyelenggara 
              WHERE nama_organisasi LIKE '%$keyword%' 
              OR deskripsi LIKE '%$keyword%' 
              ORDER BY nama_organisasi ASC");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM penyelenggara ORDER BY nama_organisasi ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Kampus - Penyelenggara</title>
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
                <li><a href="kategori.php">Kategori</a></li>
                <li><a href="jadwal.php">Jadwal</a></li>
                <li><a href="penyelenggara.php" class="aktif">Penyelenggara</a></li>
            </ul>
        </nav>
    </header>

    <main class="konten-utama-penyelenggara">
        <!-- FORM CARI PENYELENGGARA -->
        <form action="" method="GET" class="form-cari">
            <input type="text" name="keyword" class="kotak-cari" 
                   placeholder="Cari penyelenggara resmi..." 
                   value="<?= htmlspecialchars($keyword); ?>">
        </form>

        <div class="judul-halaman">
            <h2>Penyelenggara Resmi</h2>
            <p>Ketahui organisasi dan UKM terpercaya yang siap menghidupkan suasana kampusmu.</p>
        </div>

        <div class="wadah-organisasi">
            <?php 
            if(mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_array($query)) { 
            ?>
                <div class="kartu-organisasi">
                    <div class="pembungkus-logo">
                        <img src="gambar/organisasi/<?php echo $row['logo_file']; ?>" 
                             alt="Logo <?php echo $row['nama_organisasi']; ?>" 
                             class="logo-ukm"
                             onerror="this.src='https://via.placeholder.com/150?text=Logo'">
                    </div>
                    <h3 class="nama-ukm"><?php echo $row['nama_organisasi']; ?></h3>
                    <p class="deskripsi-singkat">
                        <?php 
                        $deskripsi = $row['deskripsi']; 
                        if (strlen($deskripsi) > 80) { // Aku ganti 80 biar lebih pas di kotak
                            echo substr($deskripsi, 0, 80) . "..."; 
                        } else {
                            echo $deskripsi;
                        }
                        ?>
                    </p>
                    <a href="event-penyelenggara.php?id=<?php echo $row['id_organisasi']; ?>" class="tombol-event">Lihat Event</a>
                </div>
            <?php 
                } 
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center; padding: 50px; color: #a0aec0;'>Penyelenggara tidak ditemukan.</p>";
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

<!-- Hubungkan ke script.js untuk notifikasi sakti -->
<script src="script.js"></script>

<?php if (!empty($keyword) && mysqli_num_rows($query) == 0) : ?>
    <script>
        // Panggil fungsi notif meluncur dari atas
        tampilkanPeringatanKosong('<?= htmlspecialchars($keyword) ?>', '<?= $kategori_pilihan ?>');
    </script>
<?php endif; ?>

</body>
</html>