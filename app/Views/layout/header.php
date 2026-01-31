<header style="background: #dd4814; color: white; padding: 15px; flex-shrink: 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1); z-index: 100;">
    <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; width: 100%;">
        <h2 style="font-size: 1.2rem;">Museum Wayang</h2>
        <nav id="main-nav" style="display: flex; align-items: center;">
            <a href="<?= base_url('/') ?>" style="color: white; text-decoration: none; margin-left: 20px; font-size: 0.9rem;">Home</a>
            <a href="<?= base_url('koleksi') ?>" style="color: white; text-decoration: none; margin-left: 20px; font-size: 0.9rem;">Koleksi</a>
            <a href="<?= base_url('kunjungan') ?>" style="color: white; text-decoration: none; margin-left: 20px; font-size: 0.9rem;">Kunjungan</a>

            <span id="auth-menu" style="display: flex; align-items: center;">
                <a href="<?= base_url('login') ?>" style="color: white; text-decoration: none; margin-left: 20px; font-size: 0.9rem; border: 1px solid white; padding: 5px 12px; border-radius: 5px; transition: 0.3s;">Login</a>
            </span>
        </nav>
    </div>
</header>

<script>
    // Inisialisasi pengecekan status login dari localStorage
    const token = localStorage.getItem('access_token');
    const authMenu = document.getElementById('auth-menu');

    if (token) {
        // Jika token ditemukan, tampilkan menu khusus admin/user login
        authMenu.innerHTML = `
            <a href="<?= base_url('profile') ?>" style="color: white; text-decoration: none; margin-left: 20px; font-size: 0.9rem;">Profile</a>
            <a href="<?= base_url('admin') ?>" style="color: white; text-decoration: none; margin-left: 20px; font-size: 0.9rem; font-weight: bold;">Dashboard</a>
            <a href="#" onclick="logout()" style="color: #ffdada; text-decoration: none; margin-left: 20px; font-size: 0.9rem; border: 1px solid #ffdada; padding: 5px 12px; border-radius: 5px;">Logout</a>
        `;
    }

    /**
     * Fungsi untuk menghapus sesi login
     */
    function logout() {
        if (confirm('Apakah Anda yakin ingin keluar?')) {
            localStorage.removeItem('access_token');
            localStorage.removeItem('admin_info');
            window.location.href = '<?= base_url('/') ?>';
        }
    }
</script>