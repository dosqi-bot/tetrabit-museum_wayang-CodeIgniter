<?= $this->extend('layout/main') ?>

<?= $this->section('body_master') ?>
<style>
    .admin-wrapper {
        display: flex;
        min-height: 100vh;
        flex-direction: column;
    }

    .content-wrapper {
        display: flex;
        flex: 1;
        position: relative;
    }

    /* Container utama yang akan bergeser saat sidebar ditekuk */
    .main-container {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        margin-left: var(--sidebar-width);
        transition: var(--transition);
    }

    /* Hilangkan margin saat sidebar mengecil */
    .sidebar-collapsed .main-container {
        margin-left: var(--sidebar-collapsed);
    }

    .main-area {
        flex: 1;
        padding: 30px;
    }

    @media (max-width: 992px) {
        .main-container {
            margin-left: 0 !important;
        }
    }
</style>

<div class="admin-wrapper" id="bodyWrapper">
    <?= $this->include('layout/header') ?>

    <div class="content-wrapper">
        <?= $this->include('layout/sidebar') ?>

        <div class="main-container" id="mainContainer">
            <main class="main-area">
                <?= $this->renderSection('content') ?>
            </main>
            <?= $this->include('layout/footer') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>