<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Daftar Koleksi Wayang</h2>
        <a href="<?= base_url('admin/collections/create') ?>" style="background: #dd4814; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold;">+ Tambah Koleksi</a>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #eee;">
                <th style="padding: 12px;">Gambar</th>
                <th style="padding: 12px;">Nama Koleksi</th>
                <th style="padding: 12px;">Kategori</th>
                <th style="padding: 12px;">Aksi</th>
            </tr>
        </thead>
        <tbody id="collectionTableBody"></tbody>
    </table>
</div>

<script>
    async function loadCollections() {
        // Tambahkan baris ini di dalam fungsi agar mandiri
        const token = localStorage.getItem('access_token');

        try {
            const response = await fetch('<?= base_url('api/collections') ?>', {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            const result = await response.json();

            if (result.status) {
                const tableBody = document.getElementById('collectionTableBody');
                tableBody.innerHTML = result.data.map(item => `
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px;">
                            <img src="<?= base_url('uploads/collections') ?>/${item.image}" 
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; background: #eee;">
                        </td>
                        <td style="padding: 12px;"><strong>${item.name}</strong></td>
                        <td style="padding: 12px;">
                            <span style="background: #eee; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem;">
                                ${item.category_name}
                            </span>
                        </td>
                        <td style="padding: 12px;">
                            <a href="<?= base_url('admin/collections/edit') ?>/${item.id}" style="color: #007bff; margin-right: 10px;">Edit</a>
                            <a href="#" onclick="deleteCollection(${item.id})" style="color: #dc3545;">Hapus</a>
                        </td>
                    </tr>
                `).join('');
            }
        } catch (error) {
            console.error("Gagal memuat data koleksi:", error);
        }
    }

    async function deleteCollection(id) {
        if (!confirm('Hapus koleksi ini?')) return;
        const token = localStorage.getItem('access_token'); // Tambahkan juga di sini
        const response = await fetch(`<?= base_url('api/collections') ?>/${id}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await response.json();
        if (result.status) loadCollections();
    }

    loadCollections();
</script>
<?= $this->endSection() ?>