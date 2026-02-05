<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Daftar Kategori Pengunjung</h2>
        <a href="<?= base_url('admin/visitor-categories/create') ?>" style="background: #dd4814; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold;">+ Tambah Kategori</a>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #eee;">
                <th style="padding: 12px;">ID</th>
                <th style="padding: 12px;">Nama Kategori</th>
                <th style="padding: 12px;">Aksi</th>
            </tr>
        </thead>
        <tbody id="visitorCatTableBody"></tbody>
    </table>
</div>

<script>
    async function loadVisitorCategories() {
        const token = localStorage.getItem('access_token');
        const response = await fetch('<?= base_url('api/visitor-categories') ?>', {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await response.json();

        const tableBody = document.getElementById('visitorCatTableBody');
        tableBody.innerHTML = result.data.map(cat => `
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;">${cat.id}</td>
                <td style="padding: 12px;">${cat.name}</td>
                <td style="padding: 12px;">
                    <a href="<?= base_url('admin/visitor-categories/edit') ?>/${cat.id}" style="color: #007bff; margin-right: 10px;">Edit</a>
                    <a href="#" onclick="deleteVisitorCategory(${cat.id})" style="color: #dc3545;">Hapus</a>
                </td>
            </tr>
        `).join('');
    }

    async function deleteVisitorCategory(id) {
        if (!confirm('Yakin ingin menghapus kategori pengunjung ini?')) return;
        const response = await fetch(`<?= base_url('api/visitor-categories') ?>/${id}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await response.json();
        if (result.status) loadVisitorCategories();
    }
    loadVisitorCategories();
</script>
<?= $this->endSection() ?>