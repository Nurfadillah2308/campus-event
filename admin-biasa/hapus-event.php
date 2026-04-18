<?php
session_start();
include '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id_event = $_GET['id'];
    $id_org_admin = $_SESSION['id_organisasi'];

    $cek_pemilik = mysqli_query($koneksi, "SELECT * FROM events WHERE id_event = '$id_event' AND id_organisasi = '$id_org_admin'");

    if (mysqli_num_rows($cek_pemilik) > 0) {
        $query_hapus = mysqli_query($koneksi, "DELETE FROM events WHERE id_event = '$id_event'");

        if ($query_hapus) {
            header("Location: event_saya.php?pesan=hapus_berhasil");
        } else {
            echo "Gagal menghapus data: " . mysqli_error($koneksi);
        }
    } else {
        echo "Akses ditolak! Anda tidak punya izin menghapus event ini.";
    }
} else {
    header("Location: event_saya.php");
}
?>