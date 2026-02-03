<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="max-width: 600px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; margin-bottom: 20px;">
        <a href="<?= base_url('admin/visitor-categories') ?>" style="text-decoration: none; color: #666; margin-right: 15px;">← Kembali</a>
        <h3 style="margin: 0;">Tambah Kategori Pengunjung</h3>
    </div>

    <form id="addVisitorCategoryForm">
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px; font-size: 0.9rem;">Nama Kategori</label>
            <input type="text" id="catName" placeholder="Contoh: Pelajar, Turis Mancanegara" required
                style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 8px; outline-color: #dd4814;">
        </div>

        <button type="submit" id="saveBtn"
            style="background: #dd4814; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
            Simpan Kategori
        </button>
    </form>
</div>

<script>
    document.getElementById('addVisitorCategoryForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const saveBtn = document.getElementById('saveBtn');
        saveBtn.disabled = true;
        saveBtn.innerText = 'Menyimpan...';

        const nameValue = document.getElementById('catName').value;

        try {
            const response = await fetch('<?= base_url('api/visitor-categories') ?>', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`, // Menggunakan token global dari header
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    'name': nameValue
                })
            });

            const result = await response.json();
            if (result.status) {
                window.location.href = '<?= base_url('admin/visitor-categories') ?>';
            } else {
                alert('Gagal: ' + JSON.stringify(result.errors || result.message));
            }
        } catch (error) {
            alert('Terjadi kesalahan koneksi');
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerText = 'Simpan Kategori';
        }
    });
</script>
<?= $this->endSection() ?>