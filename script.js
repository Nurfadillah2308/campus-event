function tampilkanPeringatanKosong(keyword, kategori) {
    const notif = document.createElement('div');
    const halamanSekarang = window.location.pathname.split("/").pop();
    
    // 1. Tentukan pesan berdasarkan halaman
    let pesanTeks = "";
    if (halamanSekarang === 'penyelenggara.php') {
        pesanTeks = `⚠️ Penyelenggara "<strong>${keyword}</strong>" tidak ditemukan`;
    } else if (halamanSekarang === 'jadwal.php') {
        pesanTeks = `⚠️ Tidak ada event pada tanggal "<strong>${keyword}</strong>"`;
    } else {
        pesanTeks = `⚠️ Event "<strong>${keyword}</strong>" tidak ditemukan`;
    }

    // 2. Gabungan Gaya CSS (Gagal/Warning pakai Merah)
    Object.assign(notif.style, {
        position: 'fixed',
        top: '-100px',
        left: '50%',
        transform: 'translateX(-50%)',
        backgroundColor: '#f56565', // Merah
        color: 'white',
        padding: '12px 25px',
        borderRadius: '30px',
        boxShadow: '0 10px 25px rgba(0,0,0,0.2)',
        zIndex: '100000',
        transition: 'all 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55)',
        fontFamily: 'Poppins, sans-serif',
        whiteSpace: 'nowrap'
    });

    notif.innerHTML = pesanTeks;
    document.body.appendChild(notif);

    // 3. Animasi Muncul
    setTimeout(() => { notif.style.top = '30px'; }, 100);

    // 4. Animasi Hilang & Redirect
    setTimeout(() => {
        notif.style.top = '-100px';
        setTimeout(() => {
            notif.remove();
            if (halamanSekarang === 'kategori_detail.php') {
                window.location.href = "?jenis=" + kategori;
            } else {
                window.location.href = halamanSekarang;
            }
        }, 500);
    }, 3000);
}

function handleLoginStatus(status) {
    const notif = document.createElement('div');
    let pesan = "";
    let warna = "#f56565"; // Default Merah (Gagal)

    if (status === "success") {
        pesan = "✅ Login Berhasil! Tunggu sebentar...";
        warna = "#48bb78"; // Hijau (Sukses)
    } else if (status === "wrong_password") {
        pesan = "⚠️ Kata sandi salah, coba lagi!";
    } else if (status === "not_found") {
        pesan = "⚠️ Akun tidak terdaftar!";
    }

    // Gaya CSS (Warna dinamis tergantung status)
    Object.assign(notif.style, {
        position: 'fixed',
        top: '-100px',
        left: '50%',
        transform: 'translateX(-50%)',
        backgroundColor: warna,
        color: 'white',
        padding: '12px 25px',
        borderRadius: '30px',
        boxShadow: '0 10px 25px rgba(0,0,0,0.2)',
        zIndex: '100000',
        transition: 'all 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55)',
        fontFamily: 'Poppins, sans-serif',
        fontWeight: '600'
    });

    notif.innerHTML = pesan;
    document.body.appendChild(notif);

    // Animasi Muncul
    setTimeout(() => { notif.style.top = '30px'; }, 100);

    // Logika Pengalihan
    if (status === "success") {
        setTimeout(() => {
            window.location.href = "admin-biasa/dashboard.php";
        }, 1500);
    } else {
        setTimeout(() => {
            notif.style.top = '-100px';
            setTimeout(() => { notif.remove(); }, 500);
        }, 3000);
    }
}

// hamburger

// Tunggu sampai semua dokumen siap
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger');
    const menuNav = document.querySelector('.menu-nav');

    // Cek dulu apakah elemennya ada, biar gak error di console
    if (hamburger && menuNav) {
        hamburger.addEventListener('click', () => {
            // Menambah atau menghapus class 'aktif'
            menuNav.classList.toggle('aktif');
        });

        // Menutup menu otomatis jika user klik di luar area menu
        document.addEventListener('click', (event) => {
            const apakahKlikDiLuar = !hamburger.contains(event.target) && !menuNav.contains(event.target);
            if (apakahKlikDiLuar) {
                menuNav.classList.remove('aktif');
            }
        });
    }
});