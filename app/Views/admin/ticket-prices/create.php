<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="max-width: 600px; background: white; padding: 25px; border-radius: 10px;">
    <h3>Tambah Harga Tiket</h3>
    <form id="addTicketForm" style="margin-top: 20px;">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Kategori Pengunjung</label>
            <select id="visitorCatId" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></select>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label style="display:block; margin-bottom:5px;">Hari Mulai (e.g. Senin)</label>
                <input type="text" id="startDay" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:5px;">Hari Selesai (e.g. Jumat)</label>
                <input type="text" id="endDay" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
        </div>
        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px;">Harga (Rp)</label>
            <input type="number" id="price" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <button type="submit" id="saveBtn" style="background: #dd4814; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Simpan Harga</button>
    </form>
</div>

<script>
    const token = localStorage.getItem('access_token');
    const baseUrl = '<?= base_url() ?>';
    async function loadVisitorCategories() {
        const response = await fetch('<?= base_url('api/visitor-categories') ?>', {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await response.json();
        const select = document.getElementById('visitorCatId');
        select.innerHTML = '<option value="">-- Pilih Kategori --</option>' +
            result.data.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
    }

    document.getElementById('addTicketForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('saveBtn');
        btn.disabled = true;

        const payload = {
            visitor_category_id: document.getElementById('visitorCatId').value,
            start_day: document.getElementById('startDay').value,
            end_day: document.getElementById('endDay').value,
            price: document.getElementById('price').value
        };

        const response = await fetch('<?= base_url('api/ticket-prices') ?>', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        if (result.status) window.location.href = '<?= base_url('admin/ticket-prices') ?>';
        else btn.disabled = false;
    });
    loadVisitorCategories();
</script>
<?= $this->endSection() ?>