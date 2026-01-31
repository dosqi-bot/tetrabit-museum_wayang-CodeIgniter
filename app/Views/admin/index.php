<?= $this->extend('layout/body_master') ?>

<?= $this->section('content') ?>
<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h1 style="color: #333; margin-bottom: 10px;">Dashboard Admin</h1>
    <p style="color: #666;">Selamat datang di panel kendali Museum Wayang.</p>

    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div style="background: #fdf2f0; padding: 20px; border-left: 5px solid #dd4814; border-radius: 5px;">
            <h3 style="font-size: 0.9rem; color: #dd4814;">Total Kategori</h3>
            <p style="font-size: 1.5rem; font-weight: bold; margin-top: 5px;" id="count-category">0</p>
        </div>
        <div style="background: #f0f7ff; padding: 20px; border-left: 5px solid #007bff; border-radius: 5px;">
            <h3 style="font-size: 0.9rem; color: #007bff;">Total Koleksi</h3>
            <p style="font-size: 1.5rem; font-weight: bold; margin-top: 5px;" id="count-collection">0</p>
        </div>
    </div>

</div>

<script>
    // Contoh sederhana proteksi halaman: 
    // Jika tidak ada token di localStorage, tendang balik ke login
    if (!localStorage.getItem('access_token')) {
        window.location.href = '<?= base_url('login') ?>';
    }

    // Kamu bisa menambahkan fetch data statistik di sini nanti
</script>
<?= $this->endSection() ?>