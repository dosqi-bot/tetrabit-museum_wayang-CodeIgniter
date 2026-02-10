<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="max-width: 600px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; margin-bottom: 20px;">
        <a href="<?= base_url('admin/visitor-categories') ?>" style="text-decoration: none; color: #666; margin-right: 15px;">← Kembali</a>
        <h3 style="margin: 0;">Edit Kategori Pengunjung</h3>
    </div>

    <div id="loading-msg" style="text-align: center; padding: 20px; color: #999;">Memuat data...</div>

    <form id="editVisitorCategoryForm" style="display: none;">
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px; font-size: 0.9rem;">Nama Kategori</label>
            <input type="text" id="editCatName" required
                style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 8px; outline-color: #dd4814;">
        </div>

        <button type="submit" id="updateBtn"
            style="background: #dd4814; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
            Simpan Perubahan
        </button>
    </form>
</div>

<script>
    const token = localStorage.getItem('access_token');
    const visitorCatId = '<?= $id ?>';
    const loadingMsg = document.getElementById('loading-msg');
    const editForm = document.getElementById('editVisitorCategoryForm');


    async function getDetail() {
        try {
            const response = await fetch(`<?= base_url('api/visitor-categories') ?>/${visitorCatId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            const result = await response.json();
            if (result.status) {
                document.getElementById('editCatName').value = result.data.name;
                loadingMsg.style.display = 'none';
                editForm.style.display = 'block';
            }
        } catch (error) {
            loadingMsg.innerText = 'Gagal memuat data.';
        }
    }


    editForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('updateBtn');
        btn.disabled = true;

        try {
            const response = await fetch(`<?= base_url('api/visitor-categories') ?>/${visitorCatId}`, {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`,

                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({
                    'name': document.getElementById('editCatName').value
                })
            });

            const result = await response.json();
            if (result.status) {
                alert('Kategori berhasil diperbarui!');
                window.location.href = '<?= base_url('admin/visitor-categories') ?>';
            } else {
                alert('Gagal: ' + (result.message || 'Terjadi kesalahan sistem'));
            }
        } catch (error) {
            console.error("Update Error:", error);
            alert('Gagal menyimpan data. Periksa koneksi.');
        } finally {
            btn.disabled = false;
        }
    });

    getDetail();
</script>
<?= $this->endSection() ?>