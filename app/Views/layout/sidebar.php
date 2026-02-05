<?php
$uri = service('uri');
$segment = $uri->getSegment(2);
?>

<aside class="modern-sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-title">
            <i class="fas fa-shield-alt"></i>
            <h3>Admin Panel</h3>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="section-label">Menu Utama</div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="<?= base_url('admin') ?>"
                        class="nav-link <?= ($segment == '' || $segment == 'dashboard') ? 'active' : '' ?>">
                        <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
                        <span class="nav-text">Dashboard</span>
                        <span class="nav-badge">Analytics</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="nav-section">
            <div class="section-label">Manajemen Data</div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="<?= base_url('admin/categories') ?>"
                        class="nav-link <?= ($segment == 'categories') ? 'active' : '' ?>">
                        <span class="nav-icon"><i class="fas fa-folder-open"></i></span>
                        <span class="nav-text">Kategori Wayang</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('admin/collections') ?>"
                        class="nav-link <?= ($segment == 'collections') ? 'active' : '' ?>">
                        <span class="nav-icon"><i class="fas fa-theater-masks"></i></span>
                        <span class="nav-text">Koleksi Wayang</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('admin/visitor-categories') ?>"
                        class="nav-link <?= ($segment == 'visitor-categories') ? 'active' : '' ?>">
                        <span class="nav-icon"><i class="fas fa-users"></i></span>
                        <span class="nav-text">Kategori Pengunjung</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('admin/ticket-prices') ?>"
                        class="nav-link <?= ($segment == 'ticket-prices') ? 'active' : '' ?>">
                        <span class="nav-icon"><i class="fas fa-ticket-alt"></i></span>
                        <span class="nav-text">Harga Tiket</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('admin/operational-hours') ?>"
                        class="nav-link <?= ($segment == 'operational-hours') ? 'active' : '' ?>">
                        <span class="nav-icon"><i class="fas fa-clock"></i></span>
                        <span class="nav-text">Jam Operasional</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <a href="<?= base_url('/') ?>" class="footer-link">
                <i class="fas fa-globe"></i>
                <span>Lihat Website</span>
            </a>
            <a href="#" class="footer-link" onclick="logout()">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>

<style>
    .modern-sidebar {
        width: 280px;
        background: linear-gradient(180deg, #ffffff 0%, #fcfcfc 100%);
        border-right: 1px solid #eaeaea;
        height: 100vh;
        padding: 25px 0;
        position: fixed;
        left: 0;
        top: 0;
        z-index: 999;
        box-shadow: 5px 0 25px rgba(0, 0, 0, 0.03);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        overflow-y: auto;
        overflow-x: hidden;
    }

    .modern-sidebar.collapsed {
        width: 80px;
    }

    .modern-sidebar.collapsed .nav-text,
    .modern-sidebar.collapsed .section-label,
    .modern-sidebar.collapsed .user-info,
    .modern-sidebar.collapsed .sidebar-title h3,
    .modern-sidebar.collapsed .nav-badge,
    .modern-sidebar.collapsed .footer-link span {
        display: none;
    }

    .modern-sidebar.collapsed .sidebar-toggle i {
        transform: rotate(180deg);
    }

    .modern-sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 15px 0;
    }

    .modern-sidebar.collapsed .nav-icon {
        margin-right: 0;
        font-size: 1.3rem;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 25px 25px;
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 25px;
    }

    .sidebar-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sidebar-title i {
        color: #dd4814;
        font-size: 1.2rem;
        background: #fff5f2;
        padding: 10px;
        border-radius: 10px;
    }

    .sidebar-title h3 {
        font-size: 0.85rem;
        text-transform: uppercase;
        color: #777;
        letter-spacing: 1.5px;
        margin: 0;
        font-weight: 700;
        white-space: nowrap;
    }

    .sidebar-toggle {
        background: #fff5f2;
        border: none;
        border-radius: 10px;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #dd4814;
        transition: all 0.3s ease;
    }

    .sidebar-toggle:hover {
        background: #ffddd0;
        transform: scale(1.05);
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        padding: 0 25px 25px;
        margin-bottom: 25px;
        border-bottom: 1px solid #f0f0f0;
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: linear-gradient(135deg, #dd4814 0%, #ff8b5e 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        margin-right: 15px;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(221, 72, 20, 0.2);
    }

    .user-info h4 {
        font-size: 0.95rem;
        font-weight: 600;
        margin: 0 0 4px 0;
        color: #333;
    }

    .user-info p {
        font-size: 0.8rem;
        color: #888;
        margin: 0;
    }

    .sidebar-nav {
        padding: 0 15px;
    }

    .nav-section {
        margin-bottom: 30px;
    }

    .section-label {
        font-size: 0.75rem;
        color: #aaa;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
        margin: 0 10px 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid #f0f0f0;
    }

    .nav-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .nav-item {
        margin-bottom: 5px;
        position: relative;
    }

    .nav-link {
        display: flex;
        align-items: center;
        text-decoration: none;
        padding: 14px 20px;
        border-radius: 12px;
        font-size: 0.9rem;
        color: #555;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .nav-link:hover {
        background: #fff5f2;
        color: #dd4814;
        transform: translateX(5px);
    }

    .nav-link.active {
        background: linear-gradient(135deg, #fff5f2 0%, #ffe8e0 100%);
        color: #dd4814;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(221, 72, 20, 0.1);
    }

    .nav-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background: linear-gradient(180deg, #dd4814 0%, #ff8b5e 100%);
        border-radius: 0 2px 2px 0;
    }

    .nav-icon {
        margin-right: 15px;
        font-size: 1.1rem;
        width: 24px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .nav-text {
        flex: 1;
        white-space: nowrap;
    }

    .nav-badge {
        background: #e9ecef;
        color: #6c757d;
        font-size: 0.7rem;
        padding: 3px 8px;
        border-radius: 10px;
        margin-left: 10px;
    }

    .nav-badge.new {
        background: #dc3545;
        color: white;
    }

    .sidebar-footer {
        margin-top: 40px;
        padding: 20px 10px 0;
        border-top: 1px solid #f0f0f0;
    }

    .footer-link {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #777;
        font-size: 0.85rem;
        padding: 12px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .footer-link:hover {
        background: #f8f9fa;
        color: #dd4814;
    }

    .footer-link i {
        width: 20px;
        text-align: center;
    }

    /* Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .nav-item {
        animation: fadeIn 0.3s ease forwards;
        opacity: 0;
    }

    .nav-item:nth-child(1) {
        animation-delay: 0.1s;
    }

    .nav-item:nth-child(2) {
        animation-delay: 0.15s;
    }

    .nav-item:nth-child(3) {
        animation-delay: 0.2s;
    }

    .nav-item:nth-child(4) {
        animation-delay: 0.25s;
    }

    .nav-item:nth-child(5) {
        animation-delay: 0.3s;
    }

    .nav-item:nth-child(6) {
        animation-delay: 0.35s;
    }

    /* Mobile Responsive */
    @media (max-width: 992px) {
        .modern-sidebar {
            transform: translateX(-100%);
            width: 300px;
        }

        .modern-sidebar.mobile-active {
            transform: translateX(0);
            box-shadow: 10px 0 40px rgba(0, 0, 0, 0.15);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const bodyWrapper = document.getElementById('bodyWrapper');

        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            // Baris ini yang akan menggeser konten utama
            if (bodyWrapper) bodyWrapper.classList.toggle('sidebar-collapsed');

            const icon = this.querySelector('i');
            icon.style.transform = sidebar.classList.contains('collapsed') ? 'rotate(180deg)' : 'rotate(0deg)';
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });

        // Cek status terakhir saat refresh
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
            if (bodyWrapper) bodyWrapper.classList.add('sidebar-collapsed');
        }
    });
</script>