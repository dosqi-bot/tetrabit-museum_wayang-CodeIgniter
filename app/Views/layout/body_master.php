<?= $this->extend('layout/main') ?>

<?= $this->section('body_master') ?>
<style>
    .sidebar-area {
        width: 250px;
        flex-shrink: 0;
        border-right: 1px solid #ddd;
        background-color: #fff;
    }

    .main-area {
        flex: 1;
        overflow-y: auto;
        /* Hanya area ini yang bisa di-scroll */
        background-color: #f8f9fa;
        padding: 20px;
    }
</style>

<?php if (isset($showSidebar) && $showSidebar === true): ?>
    <div class="sidebar-area">
        <?= $this->include('layout/sidebar') ?>
    </div>
<?php endif; ?>

<div class="main-area">
    <?= $this->renderSection('content') ?>
</div>
<?= $this->endSection() ?>