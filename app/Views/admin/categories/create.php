<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="max-width: 600px; background: white; padding: 25px; border-radius: 10px;">
    <h3>Tambah Kategori Baru</h3>
    <form id="addCategoryForm" style="margin-top: 20px;">
        <div style="margin-bottom: 15px;">
            <label>Nama Kategori</label>
            <input type="text" id="catName" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <button type="submit" style="background: #dd4814; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">Simpan</button>
        <a href="<?= base_url('admin/categories') ?>">Batal</a>
    </form>
</div>

<script>
    document.getElementById('addCategoryForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const token = localStorage.getItem('access_token');
        const response = await fetch('<?= base_url('api/categories') ?>', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                'name': document.getElementById('catName').value
            })
        });
        const result = await response.json();
        if (result.status) window.location.href = '<?= base_url('admin/categories') ?>';
    });
</script>
<?= $this->endSection() ?>