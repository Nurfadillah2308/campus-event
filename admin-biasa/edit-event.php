<?php
session_start();
include '../config/koneksi.php';

$id_org_admin = $_SESSION['id_organisasi'];

if (isset($_GET['id'])) {
    $id_event = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM events WHERE id_event = '$id_event' AND id_organisasi = '$id_org_admin'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "Data tidak ditemukan atau Anda tidak memiliki akses!";
        exit;
    }
} else {
    if (mysqli_query($koneksi, $sql)) {
    echo "<script>
            alert('Data berhasil diperbarui!');
            window.history.go(-2); 
          </script>";
    exit;
}
}

// Proses Update saat tombol diklik
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_event = mysqli_real_escape_string($koneksi, $_POST['nama_event']);
    $kategori = $_POST['kategori'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $batas_daftar = $_POST['batas_pendaftaran'];
    $biaya = $_POST['harga'];
    $tgl_pelaksanaan = $_POST['tanggal_pelaksanaan'];
    $lokasi = $_POST['lokasi'];
    $link = $_POST['link_daftar'];
    $wa = $_POST['nomor_telpon'];

    $sql = "UPDATE events SET 
            nama_event = '$nama_event',
            kategori = '$kategori',
            deskripsi_event = '$deskripsi',
            batas_pendaftaran = '$batas_daftar',
            harga = '$biaya',
            tanggal_pelaksanaan = '$tgl_pelaksanaan',
            lokasi = '$lokasi',
            link_daftar = '$link',
            nomor_telpon = '$wa'
            WHERE id_event = '$id_event' AND id_organisasi = '$id_org_admin'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: event_saya.php?pesan=update_berhasil");
        exit;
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
    <title>Edit Event - CampusEvent</title>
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
            <div class="item-menu"><a href="event_saya.php" class="tautan-menu aktif">📅 Event Saya</a></div>
            <div class="item-menu"><a href="profil_organisasi.php" class="tautan-menu">👤 Profil UKM</a></div>
        </div>
        <a href="../login-admin.php" class="tombol-keluar">🚪 Keluar</a>
    </div>

    <main class="konten-utama-tambah-event">
        <div class="judul-halaman">
            <h2>Edit Postingan Event</h2>
            <p>Perbarui informasi event kamu agar tetap akurat bagi mahasiswa.</p>
        </div>

        <section class="kartu-formulir">
            <form action="" method="POST">
                
                <div class="baris-input">
                    <label>Nama Event</label>
                    <input type="text" name="nama_event" class="kotak-ketik" value="<?= $data['nama_event']; ?>" required>
                </div>

                <div class="baris-input">
                    <label>Kategori Event</label>
                    <select name="kategori" class="kotak-pilih">
                        <option value="Akademik" <?= ($data['kategori'] == 'Akademik') ? 'selected' : ''; ?>>Akademik</option>
                        <option value="Sosial" <?= ($data['kategori'] == 'Sosial') ? 'selected' : ''; ?>>Sosial</option>
                        <option value="Seni" <?= ($data['kategori'] == 'Seni') ? 'selected' : ''; ?>>Seni</option>
                        <option value="Kompetisi" <?= ($data['kategori'] == 'Kompetisi') ? 'selected' : ''; ?>>Kompetisi</option>
                    </select>
                </div>

                <div class="baris-input">
                    <label>Deskripsi Event</label>
                    <textarea name="deskripsi" class="kotak-ketik" rows="5"><?= $data['deskripsi_event']; ?></textarea>
                </div>

                <div class="grup-dua-kolom">
                    <div class="baris-input">
                        <label>Batas Akhir Pendaftaran</label>
                        <input type="date" name="batas_pendaftaran" class="kotak-ketik" value="<?= $data['batas_pendaftaran']; ?>">
                    </div>
                    <div class="baris-input">
                        <label>Biaya Pendaftaran (Angka)</label>
                        <input type="number" name="harga" class="kotak-ketik" value="<?= $data['harga']; ?>">
                    </div>
                </div>

                <div class="grup-dua-kolom">
                    <div class="baris-input">
                        <label>Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal_pelaksanaan" class="kotak-ketik" value="<?= $data['tanggal_pelaksanaan']; ?>">
                    </div>
                    <div class="baris-input">
                        <label>Lokasi / Tempat</label>
                        <input type="text" name="lokasi" class="kotak-ketik" value="<?= $data['lokasi']; ?>">
                    </div>
                </div>

                <div class="grup-dua-kolom">
                    <div class="baris-input">
                        <label>Link Pendaftaran</label>
                        <input type="url" name="link_daftar" class="kotak-ketik" value="<?= $data['link_daftar']; ?>">
                    </div>
                    <div class="baris-input">
                        <label>Nomor WhatsApp</label>
                        <input type="tel" name="nomor_telpon" class="kotak-ketik" value="<?= $data['nomor_telpon']; ?>">
                    </div>
                </div>

                <button type="submit" class="tombol-posting">Simpan Perubahan</button>
                <a href="event_saya.php" class="batal" style="text-decoration: none; color: #718096; margin-left: 15px;">Batal</a>

            </form>
        </section>
    </main>
    <script src="script.js"></script>

</body>
</html>