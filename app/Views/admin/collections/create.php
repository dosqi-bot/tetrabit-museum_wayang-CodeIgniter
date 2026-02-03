<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="max-width: 800px; background: white; padding: 25px; border-radius: 10px;">
    <h3>Tambah Koleksi Wayang</h3>
    <form id="addCollectionForm" enctype="multipart/form-data" style="margin-top: 20px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px;">Nama Koleksi</label>
                <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px;">Kategori</label>
                <select name="category_id" id="categorySelect" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></select>
            </div>
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Deskripsi</label>
            <textarea name="desc" rows="4" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Upload Gambar (Maks 2MB)</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px;">URL Video (Opsional)</label>
            <input type="url" name="video_url" placeholder="https://youtube.com/..." style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <button type="submit" id="saveBtn" style="background: #dd4814; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Simpan Koleksi</button>
    </form>
</div>

<script>
    // Load kategori untuk dropdown
    async function loadCategories() {
        const response = await fetch('<?= base_url('api/categories') ?>', {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await response.json();
        const select = document.getElementById('categorySelect');
        select.innerHTML = '<option value="">-- Pilih Kategori --</option>' +
            result.data.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
    }

    document.getElementById('addCollectionForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const saveBtn = document.getElementById('saveBtn');
        saveBtn.disabled = true;
        saveBtn.innerText = 'Mengupload...';

        const formData = new FormData(e.target); // Gunakan FormData untuk file upload

        try {
            const response = await fetch('<?= base_url('api/collections') ?>', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`
                }, // Content-Type otomatis diatur oleh browser untuk FormData
                body: formData
            });
            const result = await response.json();
            if (result.status) window.location.href = '<?= base_url('admin/collections') ?>';
            else alert('Gagal: ' + JSON.stringify(result.errors));
        } catch (err) {
            alert('Terjadi kesalahan koneksi');
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerText = 'Simpan Koleksi';
        }
    });
    loadCategories();
</script>
<?= $this->endSection() ?>