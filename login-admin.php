<?php
session_start();
include 'config/koneksi.php';

$status_login = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = mysqli_real_escape_string($koneksi, $_POST['user_input']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE email = '$user_input' OR username = '$user_input'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        // Cek password 
        if ($password === $row['password']) {
            $_SESSION['admin_status'] = "login";
            $_SESSION['id_admin'] = $row['id_admin'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['id_organisasi'] = $row['id_organisasi'];

            $status_login = "success";
        } else {
            $status_login = "wrong_password";
        }
    } else {
        $status_login = "not_found";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - CampusEvent</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="body-login">
    <div class="kotak-login">
        <div class="logo">
            <img src="gambar/logo.png" alt="logo">
        </div>
        <p class="sub-judul">Silakan login untuk mengelola event organisasi Anda.</p>

        <form action="" method="POST">
            <div class="grup-input-login">
                <label>Email / Nama Pengguna</label>
                <input type="text" name="user_input" placeholder="Masukkan email atau username..." required>
            </div>

            <div class="grup-input-login">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="Masukkan kata sandi..." required>
            </div>

            <button type="submit" class="tombol-masuk">Masuk Sekarang</button>
        </form>

        <div class="link-bawah">
            <p>Bukan Admin? <a href="welcome_page.html">Kembali</a></p>
        </div>
    </div>
</div>

<script src="script.js"></script>

<?php if ($status_login != ""): ?>
    <script>
        handleLoginStatus("<?= $status_login ?>");
    </script>
<?php endif; ?>

</body>
</html>