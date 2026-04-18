<?php 
include 'config/koneksi.php'; 

if(isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header("Location: beranda.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM events WHERE id_event = '$id'");
$data = mysqli_fetch_array($query);

// kalau ID tidak didapat di database
if(!$data) {
    echo "Event tidak ditemukan!";
    exit;
}

// untuk formaat pnulisan datanya nanti
$tgl = date('d F Y', strtotime($data['tanggal_pelaksanaan']));
$harga_tampil = ($data['harga'] == 0) ? "Gratis" : "Rp " . number_format($data['harga'], 0, ',', '.');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - <?php echo $data['nama_event']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="detail">

<header>
    <nav class="navigasi">
        <a href="welcome_page.html"><img src="gambar/logo.png" alt=""></a>
        <div class="menu-tombol" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        
        <ul class="menu-nav">
            <li><a href="beranda.php">Beranda</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="jadwal.php">Jadwal</a></li>
            <li><a href="penyelenggara.php">penyelenggara</a></li>
        </ul>
    </nav>
</header>

    <div class="bungkus-halaman">
        
        <div class="area-navigasi">
            <a href="javascript:history.back()" class="tombol-kembali">
                <span class="panah-ikon">←</span>
                <span>Kembali Ke Daftar events</span>
            </a>
        </div>

        <div class="posisi-banner">
            <img src="gambar/events/<?php echo $data['gambar_event']; ?>" 
                 alt="Poster Event" class="gambar-banner"
                 onerror="this.src='https://via.placeholder.com/800x400?text=Poster+Event'">
            <span class="label-mengambang"><?php echo $data['kategori']; ?></span>
        </div>
        
        <h1 class="judul-halaman-detail"><?php echo $data['nama_event']; ?></h1>

        <div class="tata-letak">
            <div class="bagian-deskripsi">
                <h3>Deskripsi Lengkap</h3>
                <div class="teks-konten">
                    <?php echo nl2br($data['deskripsi_event']); ?>
                </div>
            </div>

            <div class="panel-kanan">
                <h3>Detail Event</h3>
                
                <div class="baris-info">
                    <span class="ikon">📅</span>
                    <div>
                        <span class="label-abu">Tanggal</span>
                        <span class="isi-tebal"><?php echo $tgl; ?></span>
                    </div>
                </div>

                <div class="baris-info">
                    <span class="ikon">📍</span>
                    <div>
                        <span class="label-abu">Lokasi</span>
                        <span class="isi-tebal"><?php echo $data['lokasi']; ?></span>
                    </div>
                </div>

                <div class="baris-info">
                    <span class="ikon">⏳</span>
                    <div>
                        <span class="label-abu">Batas Pendaftaran</span>
                        <span class="isi-tebal" style="color: #e53e3e;"><?php echo $data['batas_pendaftaran']; ?></span>
                    </div>
                </div>

                <div class="area-harga">
                    <span class="biaya-teks">Biaya Join:</span>
                    <span class="harga-utama"><?php echo $harga_tampil; ?></span>
                </div>

                <a href="<?php echo $data['link_daftar']; ?>" target="_blank" class="tombol-utama">Daftar Sekarang</a>
                
                <a href="https://wa.me/<?= $data['nomor_telpon']; ?>?text=Halo,%20saya%20mau%20tanya%20terkait%20event%20<?= urlencode($data['nama_event']); ?>" 
                class="tombol-kontak">
                💬 Tanya Panitia via WhatsApp
                </a>
            </div>
        </div>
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