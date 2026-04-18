<?php
session_start();
include '../config/koneksi.php'; 

// Ambil ID Organisasi dari Session 
$id_org = $_SESSION['id_organisasi'];
$nama_admin = $_SESSION['username'];

$query_org = mysqli_query($koneksi, "SELECT nama_organisasi FROM penyelenggara WHERE id_organisasi = '$id_org'");
$data_org = mysqli_fetch_assoc($query_org);
$nama_ukm = $data_org['nama_organisasi'];

// Total Event
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM events WHERE id_organisasi = '$id_org'");
$total = mysqli_fetch_assoc($q_total)['total'];

// Event Aktif 
$tgl_sekarang = date('Y-m-d');
$q_aktif = mysqli_query($koneksi, "SELECT COUNT(*) as aktif FROM events WHERE id_organisasi = '$id_org' AND tanggal_pelaksanaan >= '$tgl_sekarang'");
$aktif = mysqli_fetch_assoc($q_aktif)['aktif'];

// Event Selesai
$q_selesai = mysqli_query($koneksi, "SELECT COUNT(*) as selesai FROM events WHERE id_organisasi = '$id_org' AND tanggal_pelaksanaan < '$tgl_sekarang'");
$selesai = mysqli_fetch_assoc($q_selesai)['selesai'];

//  Daftar Event Khusus Organisasi Ini
$query_event = mysqli_query($koneksi, "SELECT * FROM events WHERE id_organisasi = '$id_org' ORDER BY tanggal_pelaksanaan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Admin - <?php echo $nama_ukm; ?></title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Menu Samping (Sidebar) -->
    <div class="menu-samping">
        <a href="../welcome_page.html"><img src="../gambar/logo.png" alt="Logo" style="width: 80%; margin-bottom: 20px;"></a>
        <div class="menu-tombol" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="daftar-menu">
            <div class="item-menu"><a href="dashboard.php" class="tautan-menu aktif">🏠 Beranda Utama</a></div>
            <div class="item-menu"><a href="tambahkan-event.php" class="tautan-menu">➕ Buat Postingan</a></div>
            <div class="item-menu"><a href="event_saya.php" class="tautan-menu">📅 Event Saya</a></div>
            <div class="item-menu"><a href="profil_organisasi.php" class="tautan-menu">👤 Profil UKM</a></div>
        </div>
        <a href="../login-admin.php" class="tombol-keluar">🚪 Keluar</a>
    </div>


    <div class="isi-utama">
        
        <div class="atas-konten">
            <div class="tulisan-salam">
                <h1>Dashboard Admin</h1>
                <p>Selamat bekerja, <strong><?php echo $nama_admin; ?></strong>!</p>
            </div>
            <div class="profil-admin">
                <h4><?php echo $nama_ukm; ?></h4>
                <span>Status: Pengelola Konten</span>
            </div>
        </div>

        <div class="bungkus-lebar-sama">
            
            <!-- Statistik Dinamis -->
            <div class="baris-statistik">
                <div class="kotak-angka">
                    <label>Event Aktif</label>
                    <div class="angka-besar"><?php echo $aktif; ?></div>
                </div>
                <div class="kotak-angka">
                    <label>Event yang Selesai</label>
                    <div class="angka-besar"><?php echo $selesai; ?></div>
                </div>
                <div class="kotak-angka">
                    <label>Total Event</label>
                    <div class="angka-besar"><?php echo $total; ?></div>
                </div>
            </div>

            <!-- Kotak Putih Tempat Tabel -->
            <div class="kotak-tabel">
                <div class="header-tabel">
                    <h3>Daftar Event <?php echo $nama_ukm; ?></h3>
                    <a href="tambahkan-event.php" class="tombol-tambah">+ Tambah Event Baru</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($query_event) > 0) { 
                            while($row = mysqli_fetch_assoc($query_event)) { 
                                // Logika penentuan status
                                $is_selesai = ($row['tanggal_pelaksanaan'] < $tgl_sekarang);
                        ?>
                        <tr>
                            <td class="nama-acara"><?php echo $row['nama_event']; ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_pelaksanaan'])); ?></td>
                            <td>
                                <?php if($is_selesai): ?>
                                    <span class="teks-live" style="color: #a0aec0; background: #edf2f7;">Selesai</span>
                                <?php else: ?>
                                    <span class="teks-live" style="background: #e6fffa; color: #319795;">Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit-event.php?id=<?php echo $row['id_event']; ?>" class="aksi-edit">Edit</a>
                                <a href="hapus-event.php?id=<?php echo $row['id_event']; ?>" 
                                   class="aksi-hapus" 
                                   onclick="return confirm('Yakin ingin menghapus event ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } 
                        } else { ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px;">Belum ada event yang diposting.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="script.js"></script>

</body>
</html>