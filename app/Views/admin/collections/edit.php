<?= $this->extend('layout/body_master') ?>

<?= $this->section('content') ?>
<div style="max-width: 800px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; margin-bottom: 20px;">
        <a href="<?= base_url('admin/collections') ?>" style="text-decoration: none; color: #666; margin-right: 15px;">← Kembali</a>
        <h3 style="margin: 0;">Edit Koleksi Wayang</h3>
    </div>

    <div id="loading-status" style="text-align: center; padding: 40px; color: #999;">
        Memuat data koleksi...
    </div>

    <form id="editCollectionForm" enctype="multipart/form-data" style="display: none;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight: bold;">Nama Koleksi</label>
                <input type="text" name="name" id="editName" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight: bold;">Kategori</label>
                <select name="category_id" id="editCategorySelect" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></select>
            </div>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight: bold;">Deskripsi</label>
            <textarea name="desc" id="editDesc" rows="4" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight: bold;">Gambar Saat Ini</label>
            <div id="currentImagePreview" style="margin-bottom: 10px;"></div>
            <label style="font-size: 0.8rem; color: #666;">Ganti Gambar (Biarkan kosong jika tidak ingin mengubah):</label>
            <input type="file" name="image" accept="image/*" style="display: block; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; font-weight: bold;">URL Video</label>
            <input type="url" name="video_url" id="editVideo" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>

        <button type="submit" id="updateBtn" style="background: #dd4814; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
            Simpan Perubahan
        </button>
    </form>
</div>

<script>
    const collectionId = '<?= $id ?>';
    // Variabel 'token' sudah ada secara global dari header.php

    async function initPage() {
        try {
            // 1. Load Categories
            const catRes = await fetch('<?= base_url('api/categories') ?>', {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            const catResult = await catRes.json();
            const select = document.getElementById('editCategorySelect');
            select.innerHTML = catResult.data.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');

            // 2. Load Collection Detail
            const colRes = await fetch(`<?= base_url('api/collections') ?>/${collectionId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            const colResult = await colRes.json();

            if (colResult.status) {
                const data = colResult.data;
                document.getElementById('editName').value = data.name;
                document.getElementById('editCategorySelect').value = data.category_id;
                document.getElementById('editDesc').value = data.desc;
                document.getElementById('editVideo').value = data.video_url || '';

                document.getElementById('currentImagePreview').innerHTML = `
                    <img src="<?= base_url('uploads/collections') ?>/${data.image}" style="width: 150px; border-radius: 8px; border: 1px solid #eee;">
                `;

                document.getElementById('loading-status').style.display = 'none';
                document.getElementById('editCollectionForm').style.display = 'block';
            }
        } catch (err) {
            document.getElementById('loading-status').innerHTML = '<span style="color:red;">Gagal memuat data.</span>';
        }
    }

    document.getElementById('editCollectionForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('updateBtn');
        btn.disabled = true;
        btn.innerText = 'Menyimpan...';

        const formData = new FormData(e.target);
        // Karena CI4 multipart terkadang sulit menerima PUT murni via FormData, 
        // kita kirim via POST dengan spoofing _method agar diterima controller update()
        formData.append('_method', 'PUT');

        try {
            const response = await fetch(`<?= base_url('api/collections') ?>/${collectionId}`, {
                method: 'POST', // Spoofing method
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                body: formData
            });
            const result = await response.json();
            if (result.status) {
                alert('Koleksi berhasil diperbarui!');
                window.location.href = '<?= base_url('admin/collections') ?>';
            } else {
                alert('Error: ' + JSON.stringify(result.errors || result.message));
            }
        } catch (err) {
            alert('Terjadi kesalahan jaringan');
        } finally {
            btn.disabled = false;
            btn.innerText = 'Simpan Perubahan';
        }
    });

    initPage();
</script>
<?= $this->endSection() ?>