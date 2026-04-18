<?php
session_start();
include '../config/koneksi.php';

$id_org_admin = $_SESSION['id_organisasi'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_event = mysqli_real_escape_string($koneksi, $_POST['nama_event']);
    $kategori   = $_POST['kategori'];
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $batas_daftar = $_POST['batas_pendaftaran'];
    $biaya      = $_POST['harga']; 
    $tgl_pelaksanaan = $_POST['tanggal_pelaksanaan'];
    $lokasi     = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $link       = mysqli_real_escape_string($koneksi, $_POST['link_daftar']);
    $wa         = $_POST['nomor_telpon'];

    // --- LOGIKA UPLOAD GAMBAR ---
    $nama_file  = $_FILES['gambar_event']['name'];
    $tmp_name   = $_FILES['gambar_event']['tmp_name'];
    $error_file = $_FILES['gambar_event']['error'];

    if ($error_file === 0) {
        $ekstensiValid = ['jpg', 'jpeg', 'png'];
        $ekstensiGambar = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        if (in_array($ekstensiGambar, $ekstensiValid)) {
            $namaFileBaru = uniqid() . '.' . $ekstensiGambar;
                        move_uploaded_file($tmp_name, '../gambar/events/' . $namaFileBaru);

            $sql = "INSERT INTO events (id_organisasi, nama_event, deskripsi_event, tanggal_pelaksanaan, batas_pendaftaran, lokasi, kategori, harga, gambar_event, link_daftar, nomor_telpon) 
                    VALUES ('$id_org_admin', '$nama_event', '$deskripsi', '$tgl_pelaksanaan', '$batas_daftar', '$lokasi', '$kategori', '$biaya', '$namaFileBaru', '$link', '$wa')";

            if (mysqli_query($koneksi, $sql)) {
                echo "<script>
                        alert('Event Berhasil Diposting!');
                        window.location.href = 'event_saya.php';
                      </script>";
                exit;
            } else {
                echo "Gagal simpan: " . mysqli_error($koneksi);
            }
        } else {
            echo "<script>alert('Format gambar harus jpg/jpeg/png!');</script>";
        }
    } else {
        echo "<script>alert('Wajib upload poster event!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Event Baru - CampusEvent</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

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
                <a href="tambahkan-event.php" class="tautan-menu aktif">➕ Buat Postingan</a>
            </div>
            <div class="item-menu">
                <a href="event_saya.php" class="tautan-menu">📅 Event Saya</a>
            </div>
            <div class="item-menu">
                <a href="profil_organisasi.php" class="tautan-menu">👤 Profil UKM</a>
            </div>
        </div>
        <a href="../login-admin.php" class="tombol-keluar">🚪 Keluar</a>
    </div>

    <main class="konten-utama-tambah-event">
        <div class="judul-halaman">
            <h2>Buat Postingan Event</h2>
            <p>Isi detail informasi event kamu di bawah ini agar mudah dipahami mahasiswa.</p>
        </div>

        <section class="kartu-formulir">
            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="baris-input">
                    <label>Nama Event</label>
                    <input type="text" name="nama_event" class="kotak-ketik" placeholder="Contoh: Workshop Web Development" required>
                </div>

                <div class="baris-input">
                    <label>Kategori Event</label>
                    <select name="kategori" class="kotak-pilih" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Akademik">Akademik</option>
                        <option value="Sosial">Sosial</option>
                        <option value="Seni">Seni</option>
                        <option value="Kompetisi">Kompetisi</option>
                    </select>
                </div>

                <div class="baris-input">
                    <label>Deskripsi Event</label>
                    <textarea name="deskripsi" class="kotak-ketik" rows="5" placeholder="Jelaskan detail acaramu..."></textarea>
                </div>

                <div class="grup-dua-kolom">
                    <div class="baris-input">
                        <label>Batas Akhir Pendaftaran</label>
                        <input type="date" name="batas_pendaftaran" class="kotak-ketik" required>
                    </div>
                    <div class="baris-input">
                        <label>Biaya Pendaftaran (Angka Saja)</label>
                        <input type="number" name="harga" class="kotak-ketik" placeholder="Contoh: 50000 atau 0 untuk Gratis" required>
                    </div>
                </div>

                <div class="grup-dua-kolom">
                    <div class="baris-input">
                        <label>Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal_pelaksanaan" class="kotak-ketik" required>
                    </div>
                    <div class="baris-input">
                        <label>Lokasi / Tempat</label>
                        <input type="text" name="lokasi" class="kotak-ketik" placeholder="Contoh: Gedung A Lt. 2" required>
                    </div>
                </div>

                <div class="grup-dua-kolom">
                    <div class="baris-input">
                        <label>Link Pendaftaran</label>
                        <input type="url" name="link_daftar" class="kotak-ketik" placeholder="https://linkdaftar.com">
                    </div>
                    <div class="baris-input">
                        <label>Nomor WhatsApp</label>
                        <input type="tel" name="nomor_telpon" class="kotak-ketik" placeholder="Contoh: 08123456789">
                    </div>
                </div>

                <div class="baris-input">
                    <label>Upload Pamflet / Foto Event</label>
                    <input type="file" name="gambar_event" class="kotak-ketik input-file" required>
                </div>


                <button type="submit" class="tombol-posting">Posting Event Sekarang</button>
                <a href="javascript:history.back()" class="batal" style="text-decoration: none; color: #718096; margin-left: 15px;">
                    Batal dan Kembali
                </a>
            </form>
        </section>
    </main>
    <script src="script.js"></script>

</body>
</html>