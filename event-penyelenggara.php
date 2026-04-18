<?php 
include 'config/koneksi.php'; 

if(isset($_GET['id'])) {
    $id_org = $_GET['id'];
} else {
    header("Location: penyelenggara.php");
    exit;
}

$query_org = mysqli_query($koneksi, "SELECT * FROM penyelenggara WHERE id_organisasi = '$id_org'");
$org = mysqli_fetch_array($query_org);

// biar yang diambil itu tetap untuk dari organisasi itu saja
$query_event = mysqli_query($koneksi, "SELECT * FROM events WHERE id_organisasi = '$id_org' ORDER BY tanggal_pelaksanaan ASC");

// untuk hitung nanti jumlah eventnya
$total_event = mysqli_num_rows($query_event);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Organisasi - <?= $org['nama_organisasi']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="isi-utama">

<div class="pengganti-body">
    <header>
        <nav class="navigasi">
            <a href="welcome_page.html"><img src="gambar/logo.png" alt="Logo Naff"></a>
            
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

    <div class="pembungkus-profil">
        <div class="kontainer-profil">
            <img src="gambar/organisasi/<?= $org['logo_file']; ?>" alt="Logo" class="logo-org" onerror="this.src='https://via.placeholder.com/110'">
            <div class="info-org">
                <div class="area-navigasi-kecil">
                    <a href="penyelenggara.php">Penyelenggara</a> / <span><?= $org['nama_organisasi']; ?></span>
                </div>                
                <h2><?= $org['nama_organisasi']; ?></h2>
                <p><?= $org['deskripsi']; ?></p>
                
                <div class="badge-sosmed-wrapper">
                    <div class="total-event-badge">📊 Total <?= $total_event; ?> Event</div>
                    
                    <div class="sosmed-org">
                        <a href="https://instagram.com/<?= $org['instagram_username']; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/<?= $org['whatsapp_no']; ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        <a href="mailto:<?= $org['email_resmi']; ?>"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="konten-utama-beranda">
        <div class="judul-halaman">
            <h2>Semua Event oleh <?= $org['nama_organisasi']; ?></h2>
        </div>

        <div class="wadah-event">
            
            <?php 
            if($total_event > 0) {
                while($row = mysqli_fetch_array($query_event)) {
                    $harga_tampil = ($row['harga'] == 0) ? "Gratis" : "Rp " . number_format($row['harga'], 0, ',', '.');
            ?>

            <div class="kartu-event <?= strtolower($row['kategori']); ?>">
                <div class="posisi-gambar">
                    <img src="gambar/events/<?= $row['gambar_event']; ?>" alt="Poster" class="gambar-event" onerror="this.src='https://via.placeholder.com/600x400'">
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
                            <span class="teks-isi"><?= date('d M Y', strtotime($row['batas_pendaftaran'])); ?></span>
                        </div>
                    </div>

                    <div class="harga-tiket"><span>$</span> <?= $harga_tampil; ?></div>
                    <a href="detail-event.php?id=<?= $row['id_event']; ?>" class="tombol-detail">Lihat Detail ></a>
                </div>
            </div>

            <?php 
                } 
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center; padding: 40px; color: #667085;'>Organisasi ini belum memiliki event aktif.</p>";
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

</body>
</html>