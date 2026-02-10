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
    // Fungsi untuk mengambil data kategori dari API
    async function loadCategories() {
        // Ambil token langsung dari localStorage agar aman
        const localToken = localStorage.getItem('access_token');

        try {
            const response = await fetch('<?= base_url('api/categories') ?>', {
                headers: {

                    'Authorization': `Bearer ${localToken}`
                }
            });

            const result = await response.json();
            const select = document.getElementById('categorySelect');

            if (result.status && result.data) {

                select.innerHTML = '<option value="">-- Pilih Kategori --</option>' +
                    result.data.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
            } else {
                console.error("Gagal mengambil data: ", result.message);
                select.innerHTML = '<option value="">Gagal memuat kategori</option>';
            }
        } catch (err) {
            console.error("Kesalahan koneksi API Kategori:", err);
            document.getElementById('categorySelect').innerHTML = '<option value="">Error Koneksi</option>';
        }
    }


    document.getElementById('addCollectionForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const saveBtn = document.getElementById('saveBtn');
        const localToken = localStorage.getItem('access_token');

        saveBtn.disabled = true;
        saveBtn.innerText = 'Mengupload...';

        const formData = new FormData(e.target);

        try {
            const response = await fetch('<?= base_url('api/collections') ?>', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${localToken}`
                },
                body: formData
            });

            const result = await response.json();
            if (result.status) {
                alert('Koleksi berhasil disimpan!');
                window.location.href = '<?= base_url('admin/collections') ?>';
            } else {
                alert('Gagal simpan: ' + JSON.stringify(result.errors || result.message));
            }
        } catch (err) {
            alert('Terjadi kesalahan koneksi saat menyimpan');
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerText = 'Simpan Koleksi';
        }
    });


    loadCategories();
</script>
<?= $this->endSection() ?>