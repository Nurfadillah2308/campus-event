<?php
session_start();
include '../config/koneksi.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['admin_status'])) {
    header("Location: ../login-admin.php");
    exit;
}

// 2. Ambil ID Organisasi dari session
$id_org = $_SESSION['id_organisasi'];

// Query simpel karena kategori sudah ada di dalam tabel events
$query = mysqli_query($koneksi, "SELECT * FROM events 
                                 WHERE id_organisasi = '$id_org' 
                                 ORDER BY tanggal_pelaksanaan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Event Saya - CampusEvent</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="menu-samping">
        <a href="../welcome_page.html"><img src="../gambar/logo.png" alt="Logo" style="width: 80%; margin-bottom: 20px;"></a>
        <div class="menu-tombol" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="daftar-menu">
            <div class="item-menu">
                <a href="dashboard.php" class="tautan-menu">🏠 Beranda Utama</a>
            </div>
            <div class="item-menu">
                <a href="tambahkan-event.php" class="tautan-menu">➕ Buat Postingan</a>
            </div>
            <div class="item-menu">
                <a href="event_saya.php" class="tautan-menu aktif">📅 Event Saya</a>
            </div>
            <div class="item-menu">
                <a href="profil_organisasi.php" class="tautan-menu">👤 Profil UKM</a>
            </div>
        </div>
        
        <a href="../login-admin.php" class="tombol-keluar">🚪 Keluar</a>
    </div>

    <main class="isi-konten">
        <div class="baris-atas">
            <div class="judul-halaman">
                <h2>Event Saya</h2>
                <p>Kelola dan pantau semua kegiatan organisasimu dengan mudah.</p>
            </div>
        </div>

        <div class="wadah-grid-event">
            
            <?php 
            if(mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) { 
            ?>
            <div class="kartu-event">
                <div class="posisi-gambar">
                    <img src="../gambar/events/<?php echo $row['gambar_event']; ?>" alt="Poster" class="gambar-event">
                    <span class="label-kategori"><?php echo $row['kategori']; ?></span>
                </div>
                <div class="info-event">
                    <h3><?php echo $row['nama_event']; ?></h3>
                    
                    <div class="baris-info">
                        <span class="ikon-info">🕒</span>
                        <div>
                            <span class="label-kecil">Pelaksanaan</span>
                            <span class="teks-isi"><?php echo date('d F Y', strtotime($row['tanggal_pelaksanaan'])); ?></span>
                        </div>
                    </div>

                    <div class="baris-info">
                        <span class="ikon-info">📍</span>
                        <div>
                            <span class="label-kecil">Lokasi</span>
                            <span class="teks-isi"><?php echo $row['lokasi']; ?></span>
                        </div>
                    </div> 

                    <div class="baris-info">
                        <span class="ikon-info">📅</span>
                        <div>
                            <span class="label-kecil">Batas Daftar</span>
                            <span class="teks-isi"><?php echo date('d M', strtotime($row['batas_pendaftaran'])); ?></span>
                        </div>
                    </div>

                    <div class="harga-tiket">
                        <span>$</span> <?php echo ($row['harga'] == 0) ? 'Gratis' : number_format($row['harga'], 0, ',', '.'); ?>
                    </div>

                    <div class="bawah-kartu">
                        <a href="edit-event.php?id=<?= $row['id_event']; ?>&from=event_saya" class="tombol-aksi edit">Edit Data</a>
                        <a href="hapus-event.php?id=<?php echo $row['id_event']; ?>" 
                           class="tombol-aksi hapus" 
                           onclick="return confirm('Yakin ingin menghapus event ini?')">Hapus</a>
                    </div>
                </div>
            </div>
            <?php 
                } 
            } else {
                echo "<div style='grid-column: 1/-1; text-align: center; padding: 50px;'>
                        <h3>Belum ada event.</h3>
                        <p>Silakan buat postingan pertama Anda!</p>
                      </div>";
            }
            ?>

        </div>
    </main>
    <script src="script.js"></script>

</body>
</html>