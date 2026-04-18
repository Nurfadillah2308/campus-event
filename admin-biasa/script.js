document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('hamburger');
    
    // Script ini otomatis mencari mana yang ada: menu-nav (user) atau menu-samping (admin)
    const nav = document.querySelector('.menu-nav') || document.querySelector('.menu-samping');

    if (btn && nav) {
        btn.onclick = function(e) {
            e.stopPropagation();
            nav.classList.toggle('aktif');
            console.log("Menu Berhasil di-Toggle!");
        };

        // Klik di luar menu untuk menutup
        document.addEventListener('click', function(e) {
            if (!nav.contains(e.target) && !btn.contains(e.target)) {
                nav.classList.remove('aktif');
            }
        });
    }
});