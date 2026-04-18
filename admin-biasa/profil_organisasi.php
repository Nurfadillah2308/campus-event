<?php
session_start();
include '../config/koneksi.php';

$id_org = $_SESSION['id_organisasi'];

$query = mysqli_query($koneksi, "SELECT * FROM penyelenggara WHERE id_organisasi = '$id_org'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data organisasi tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil UKM - Admin CampusEvent</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

   <!-- Menu Samping (Sidebar) -->
    <div class="menu-samping">
    <div class="menu-tombol" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>    
    <a href="../welcome_page.html"><img src="../gambar/logo.png" alt="Logo" style="width: 80%; margin-bottom: 20px;"></a>
        <div class="daftar-menu">
            <div class="item-menu">
                <a href="dashboard.php" class="tautan-menu">🏠 Beranda Utama</a>
            </div>
            <div class="item-menu">
                <a href="tambahkan-event.php" class="tautan-menu">➕ Buat Postingan</a>
            </div>
            <div class="item-menu">
                <a href="event_saya.php" class="tautan-menu">📅 Event Saya</a>
            </div>
            <div class="item-menu">
                <a href="profil_organisasi.php" class="tautan-menu aktif">👤 Profil UKM</a>
            </div>
        </div>
        
        <a href="../login-admin.php" class="tombol-keluar">🚪 Keluar</a>
    </div>

    <!-- AREA UTAMA PROFIL -->
    <main class="konten-profil">
        
        <section class="kartu-identitas">
            <img src="../gambar/organisasi/<?php echo $data['logo_file']; ?>" alt="Logo UKM" class="foto-profil-bulat">
            
            <h2><?php echo $data['nama_organisasi']; ?></h2>
            
            <p>
                <?php echo $data['deskripsi']; ?>
            </p>
            
            <button class="btn-edit-profil">
                <a href="edit-profil.php" style="text-decoration: none; color: white;">Edit Profil & Deskripsi</a>
            </button>
        </section>

        <div class="judul-seksi">
            <span>Informasi Kontak & Media Sosial</span>
            <div class="garis-hijau"></div>
        </div>

        <div class="wadah-kotak-kontak">
            
            <div class="kartu-kontak">
                <h4>WhatsApp Admin</h4>
                <div class="isi-kontak">📱 <?php echo $data['whatsapp_no']; ?></div>
            </div>

            <div class="kartu-kontak">
                <h4>Instagram</h4>
                <div class="isi-kontak">📸 @<?php echo $data['instagram_username']; ?></div>
            </div>

            <div class="kartu-kontak">
                <h4>Email Organisasi</h4>
                <div class="isi-kontak">📧 <?php echo $data['email_resmi']; ?></div>
            </div>

        </div>

    </main>
    <script src="script.js"></script>

</body>
</html>