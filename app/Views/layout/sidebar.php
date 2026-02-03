<?php
$uri = service('uri');
$segment = $uri->getSegment(2);
?>

<aside style="width: 250px; background: #fff; border-right: 1px solid #ddd; height: 100%; padding: 25px 20px; flex-shrink: 0;">
    <h3 style="font-size: 0.75rem; text-transform: uppercase; color: #aaa; letter-spacing: 1.5px; margin-bottom: 20px; font-weight: 700;">Admin Panel</h3>

    <ul style="list-style: none; padding: 0;">
        <li style="margin-bottom: 10px;">
            <a href="<?= base_url('admin') ?>"
                style="display: flex; align-items: center; text-decoration: none; padding: 10px; border-radius: 8px; font-size: 0.9rem; 
               <?= ($segment == '' || $segment == 'dashboard') ? 'background: #fff5f2; color: #dd4814; font-weight: 600;' : 'color: #555;' ?>">
                <span style="margin-right: 10px;">📊</span> Dashboard
            </a>
        </li>

        <li style="margin: 20px 0 10px 10px; font-size: 0.7rem; color: #ccc; text-transform: uppercase; font-weight: bold;">Manajemen Data</li>

        <li style="margin-bottom: 5px;">
            <a href="<?= base_url('admin/categories') ?>"
                style="display: flex; align-items: center; text-decoration: none; padding: 10px; border-radius: 8px; font-size: 0.9rem;
               <?= ($segment == 'categories') ? 'background: #fff5f2; color: #dd4814; font-weight: 600;' : 'color: #555;' ?>">
                <span style="margin-right: 10px;">📁</span> Kategori Wayang
            </a>
        </li>

        <li style="margin-bottom: 5px;">
            <a href="<?= base_url('admin/collections') ?>"
                style="display: flex; align-items: center; text-decoration: none; padding: 10px; border-radius: 8px; font-size: 0.9rem;
               <?= ($segment == 'collections') ? 'background: #fff5f2; color: #dd4814; font-weight: 600;' : 'color: #555;' ?>">
                <span style="margin-right: 10px;">🎭</span> Koleksi Wayang
            </a>
        </li>

        <li style="margin-bottom: 5px;">
            <a href="<?= base_url('admin/visitor-categories') ?>"
                style="display: flex; align-items: center; text-decoration: none; padding: 10px; border-radius: 8px; font-size: 0.9rem;
               <?= ($segment == 'visitor-categories') ? 'background: #fff5f2; color: #dd4814; font-weight: 600;' : 'color: #555;' ?>">
                <span style="margin-right: 10px;">👥</span> Kategori Pengunjung
            </a>
        </li>

        <li style="margin-bottom: 5px;">
            <a href="<?= base_url('admin/ticket-prices') ?>"
                style="display: flex; align-items: center; text-decoration: none; padding: 10px; border-radius: 8px; font-size: 0.9rem;
               <?= ($segment == 'ticket-prices') ? 'background: #fff5f2; color: #dd4814; font-weight: 600;' : 'color: #555;' ?>">
                <span style="margin-right: 10px;">🎟️</span> Harga Tiket
            </a>
        </li>
    </ul>
</aside>