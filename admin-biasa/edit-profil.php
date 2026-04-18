<?php
session_start();
include '../config/koneksi.php';

$id_org = $_SESSION['id_organisasi'];

$query_ambil = mysqli_query($koneksi, "SELECT * FROM penyelenggara WHERE id_organisasi = '$id_org'");
$data = mysqli_fetch_assoc($query_ambil);

// Proses saat tombol Simpan diklik
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_org = mysqli_real_escape_string($koneksi, $_POST['nama_organisasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $wa = $_POST['whatsapp_no'];
    $email = $_POST['email_resmi'];
    $ig = $_POST['instagram_username'];

    // Cek apakah ada upload logo
    $nama_file = $_FILES['logo_baru']['name'];
    $tmp_name = $_FILES['logo_baru']['tmp_name'];

    $logo_final = ($data) ? $data['logo_file'] : ''; 

    if ($nama_file != "") {
        $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $logo_final = uniqid() . '.' . $ekstensi;
        move_uploaded_file($tmp_name, '../gambar/organisasi/' . $logo_final);
    }

    if ($data) {
        // Jika data SUDAH ADA, maka UPDATE
        $sql = "UPDATE penyelenggara SET 
                nama_organisasi = '$nama_org',
                deskripsi = '$deskripsi',
                whatsapp_no = '$wa',
                email_resmi = '$email',
                instagram_username = '$ig',
                logo_file = '$logo_final'
                WHERE id_organisasi = '$id_org'";
    } else {
        // Jika data BELUM ADA, maka INSERT
        $sql = "INSERT INTO penyelenggara (id_organisasi, nama_organisasi, deskripsi, logo_file, whatsapp_no, instagram_username, email_resmi) 
                VALUES ('$id_org', '$nama_org', '$deskripsi', '$logo_final', '$wa', '$ig', '$email')";
    }

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>
                alert('Profil Berhasil Disimpan!');
                window.location.href = 'profil_organisasi.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil Organisasi - CampusEvent</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            <div class="item-menu"><a href="dashboard.php" class="tautan-menu">🏠 Beranda Utama</a></div>
            <div class="item-menu"><a href="tambahkan-event.php" class="tautan-menu">➕ Buat Postingan</a></div>
            <div class="item-menu"><a href="event_saya.php" class="tautan-menu">📅 Event Saya</a></div>
            <div class="item-menu"><a href="profil_organisasi.php" class="tautan-menu aktif">👤 Profil UKM</a></div>
        </div>
        <a href="../login-admin.php" class="tombol-keluar">🚪 Keluar</a>
    </div>

    <main class="konten-utama-tambah-event">
        <div class="judul-halaman">
            <h2>Pengaturan Profil Organisasi</h2>
            <p>Lengkapi identitas organisasi kamu agar mahasiswa lebih mudah mengenalinya.</p>
        </div>

        <section class="kartu-formulir">
            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="baris-input">
                    <label>Logo Organisasi</label>
                    <input type="file" name="logo_baru" class="kotak-ketik">
                    <?php if($data): ?>
                        <p style="font-size: 12px; color: #718096;">*Kosongkan jika tidak ingin mengganti logo lama.</p>
                    <?php endif; ?>
                </div>

                <div class="baris-input">
                    <label>Nama Organisasi / UKM</label>
                    <input type="text" name="nama_organisasi" class="kotak-ketik" value="<?= $data['nama_organisasi'] ?? ''; ?>" placeholder="Masukkan nama UKM..." required>
                </div>

                <div class="baris-input">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="kotak-ketik" rows="5" placeholder="Ceritakan sedikit tentang organisasi kamu..."><?= $data['deskripsi'] ?? ''; ?></textarea>
                </div>

                <div class="grup-dua-kolom">
                    <div class="baris-input">
                        <label>WhatsApp Admin</label>
                        <input type="tel" name="whatsapp_no" class="kotak-ketik" value="<?= $data['whatsapp_no'] ?? ''; ?>" placeholder="0812...">
                    </div>
                    <div class="baris-input">
                        <label>Email Resmi</label>
                        <input type="email" name="email_resmi" class="kotak-ketik" value="<?= $data['email_resmi'] ?? ''; ?>" placeholder="ukm@kampus.ac.id">
                    </div>
                </div>

                <div class="baris-input">
                    <label>Username Instagram (Tanpa @)</label>
                    <input type="text" name="instagram_username" class="kotak-ketik" value="<?= $data['instagram_username'] ?? ''; ?>" placeholder="contoh: ukm_it">
                </div>

                <button type="submit" class="tombol-posting">Simpan Profil</button>
                <a href="javascript:history.back()" class="batal" style="text-decoration:none; margin-left:15px; color:#718096;">Batal</a>

            </form>
        </section>
    </main>
    <script src="script.js"></script>

</body>
</html>