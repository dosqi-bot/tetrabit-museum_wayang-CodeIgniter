<?= $this->extend('layout/body_master') ?>

<?= $this->section('content') ?>
<div style="max-width: 600px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; margin-bottom: 20px;">
        <a href="<?= base_url('admin/categories') ?>" style="text-decoration: none; color: #666; margin-right: 15px;">← Kembali</a>
        <h3 style="margin: 0;">Edit Kategori</h3>
    </div>

    <div id="loading-state" style="padding: 20px; text-align: center; color: #999;">
        Sedang memuat data...
    </div>

    <form id="editCategoryForm" style="display: none;">
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px; font-size: 0.9rem;">Nama Kategori</label>
            <input type="text" id="catName" required
                style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 8px; outline-color: #dd4814;">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" id="saveBtn"
                style="background: #dd4814; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
                Simpan Perubahan
            </button>
            <a href="<?= base_url('admin/categories') ?>"
                style="padding: 12px 25px; text-decoration: none; color: #666; border: 1px solid #ddd; border-radius: 8px;">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    const categoryId = '<?= $id ?>';
    const statusMsg = document.getElementById('status-message');
    const editForm = document.getElementById('editCategoryForm');

    // 1. Ambil Data Lama (Detail Category)
    async function getCategoryDetail() {
        // Cek apakah token tersedia (diambil dari header)
        if (!token) {
            statusMsg.innerHTML = '<span style="color:red;">Sesi habis, silakan login ulang.</span>';
            return;
        }

        try {
            const response = await fetch(`<?= base_url('api/categories') ?>/${categoryId}`, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`, // Menggunakan token global
                    'Accept': 'application/json'
                }
            });
            const result = await response.json();

            if (result.status) {
                document.getElementById('catName').value = result.data.name;
                document.getElementById('loading-state').style.display = 'none';
                document.getElementById('editCategoryForm').style.display = 'block';
            } else {
                alert('Gagal mengambil data: ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    document.getElementById('editCategoryForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const saveBtn = document.getElementById('saveBtn');
        saveBtn.disabled = true;
        saveBtn.innerText = 'Menyimpan...';

        const name = document.getElementById('catName').value;

        try {
            const response = await fetch(`<?= base_url('api/categories') ?>/${categoryId}`, {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                // Mengirim body dalam format x-www-form-urlencoded sesuai requestRawInput di controller
                body: new URLSearchParams({
                    'name': name
                })
            });

            const result = await response.json();

            if (result.status) {
                alert('Kategori berhasil diperbarui!');
                window.location.href = '<?= base_url('admin/categories') ?>';
            } else {
                alert('Gagal: ' + result.message);
            }
        } catch (error) {
            alert('Terjadi kesalahan koneksi');
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerText = 'Simpan Perubahan';
        }
    });

    // Jalankan saat halaman dibuka
    getCategoryDetail();
</script>
<?= $this->endSection() ?>