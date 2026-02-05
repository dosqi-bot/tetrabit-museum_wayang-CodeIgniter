<?php
$uri = service('uri');
?>

<header class="modern-header">
    <div class="header-container">
        <div class="header-left">
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">
                <i class="fas fa-bars"></i>
            </button>
            <h2 class="site-title">Museum Wayang</h2>
        </div>

        <nav class="main-navigation" id="mainNavigation">
            <div class="nav-links">
                <a href="<?= base_url('/') ?>" class="nav-link <?= ($uri->getSegment(1) == '') ? 'active' : '' ?>">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="<?= base_url('koleksi') ?>" class="nav-link <?= ($uri->getSegment(1) == 'koleksi') ? 'active' : '' ?>">
                    <i class="fas fa-mask"></i>
                    <span>Koleksi</span>
                </a>
                <a href="<?= base_url('kunjungan') ?>" class="nav-link <?= ($uri->getSegment(1) == 'kunjungan') ? 'active' : '' ?>">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Kunjungan</span>
                </a>
            </div>

            <div class="auth-section" id="authMenu">
                <a href="<?= base_url('login') ?>" class="auth-btn login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login</span>
                </a>
            </div>
        </nav>
    </div>
</header>

<style>
    .modern-header {
        background: linear-gradient(135deg, #dd4814 0%, #ff6b35 100%);
        color: white;
        padding: 0;
        height: 90px;
        box-shadow: 0 4px 20px rgba(221, 72, 20, 0.25);
        position: sticky;
        top: 0;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .modern-header:hover {
        box-shadow: 0 6px 25px rgba(221, 72, 20, 0.35);
    }

    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
        height: 100%;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .mobile-menu-toggle {
        display: none;
        background: rgba(255, 255, 255, 0.15);
        border: none;
        border-radius: 8px;
        color: white;
        width: 40px;
        height: 40px;
        cursor: pointer;
        transition: all 0.3s ease;
        align-items: center;
        justify-content: center;
    }

    .mobile-menu-toggle:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: scale(1.05);
    }

    .mobile-menu-toggle i {
        font-size: 1.2rem;
    }

    .site-title {
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .main-navigation {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .nav-links {
        display: flex;
        gap: 10px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 500;
        padding: 10px 18px;
        border-radius: 10px;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.15);
        color: white;
        transform: translateY(-2px);
    }

    .nav-link.active {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        font-weight: 600;
    }

    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        width: 20px;
        height: 3px;
        background: white;
        border-radius: 2px;
    }

    .nav-link i {
        font-size: 1rem;
    }

    .auth-section {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .auth-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 500;
        padding: 10px 20px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .login-btn {
        background: white;
        color: #dd4814;
        border: 2px solid white;
    }

    .login-btn:hover {
        background: rgba(255, 255, 255, 0.9);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
    }

    .profile-btn {
        background: transparent;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.4);
    }

    .profile-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
    }

    .dashboard-btn {
        background: linear-gradient(135deg, #ff6b35 0%, #ff8b5e 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
    }

    .dashboard-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
    }

    .logout-btn {
        background: rgba(255, 107, 107, 0.1);
        color: #ff6b6b;
        border: 2px solid rgba(255, 107, 107, 0.3);
    }

    .logout-btn:hover {
        background: rgba(255, 107, 107, 0.2);
        border-color: #ff6b6b;
    }

    /* Mobile Responsive */
    @media (max-width: 992px) {
        .header-container {
            padding: 0 20px;
        }

        .mobile-menu-toggle {
            display: flex;
        }

        .main-navigation {
            position: fixed;
            top: 70px;
            left: 0;
            right: 0;
            background: white;
            flex-direction: column;
            padding: 20px;
            gap: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transform: translateY(-100%);
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
            z-index: 999;
        }

        .main-navigation.active {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .nav-links {
            flex-direction: column;
            width: 100%;
            gap: 10px;
        }

        .nav-link {
            color: #333;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .nav-link:hover {
            background: #fff5f2;
            color: #dd4814;
        }

        .nav-link.active {
            background: #fff5f2;
            color: #dd4814;
            border-color: #ffd1c1;
        }

        .nav-link.active::after {
            display: none;
        }

        .auth-section {
            flex-direction: column;
            width: 100%;
            gap: 10px;
        }

        .auth-btn {
            width: 100%;
            justify-content: center;
        }

        .login-btn {
            background: #dd4814;
            color: white;
        }
    }

    @media (max-width: 576px) {
        .site-title {
            font-size: 1.2rem;
        }

        .header-container {
            padding: 0 15px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mainNavigation = document.getElementById('mainNavigation');
        const authMenu = document.getElementById('authMenu');

        // Check login status
        const token = localStorage.getItem('access_token');

        if (token) {
            authMenu.innerHTML = `
                <a href="<?= base_url('profile') ?>" class="auth-btn profile-btn">
                    <i class="fas fa-user-circle"></i>
                    <span>Profile</span>
                </a>
                <a href="<?= base_url('admin') ?>" class="auth-btn dashboard-btn">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" onclick="logout()" class="auth-btn logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            `;
        }

        // Toggle mobile menu
        mobileMenuToggle.addEventListener('click', function() {
            mainNavigation.classList.toggle('active');
            const icon = this.querySelector('i');
            if (mainNavigation.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mobileMenuToggle.contains(event.target) &&
                !mainNavigation.contains(event.target) &&
                mainNavigation.classList.contains('active')) {
                mainNavigation.classList.remove('active');
                mobileMenuToggle.querySelector('i').classList.remove('fa-times');
                mobileMenuToggle.querySelector('i').classList.add('fa-bars');
            }
        });

        // Close menu on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 992) {
                mainNavigation.classList.remove('active');
                mobileMenuToggle.querySelector('i').classList.remove('fa-times');
                mobileMenuToggle.querySelector('i').classList.add('fa-bars');
            }
        });
    });

    function logout() {
        if (confirm('Apakah Anda yakin ingin keluar?')) {
            localStorage.removeItem('access_token');
            localStorage.removeItem('admin_info');
            window.location.href = '<?= base_url('/') ?>';
        }
    }
</script>