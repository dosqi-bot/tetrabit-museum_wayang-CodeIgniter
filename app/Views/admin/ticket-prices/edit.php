<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="max-width: 600px; background: white; padding: 25px; border-radius: 10px;">
    <h3>Edit Harga Tiket</h3>
    <form id="editTicketForm" style="margin-top: 20px; display: none;">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Kategori Pengunjung</label>
            <select id="editVisitorCatId" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></select>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label>Hari Mulai</label>
                <input type="text" id="editStartDay" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div>
                <label>Hari Selesai</label>
                <input type="text" id="editEndDay" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
        </div>
        <div style="margin-bottom: 20px;">
            <label>Harga (Rp)</label>
            <input type="number" id="editPrice" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        <button type="submit" id="updateBtn" style="background: #dd4814; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Update Harga</button>
    </form>
</div>

<script>
    const token = localStorage.getItem('access_token');
    const ticketId = '<?= $id ?>';

    async function initEdit() {

        const catRes = await fetch('<?= base_url('api/visitor-categories') ?>', {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const catResult = await catRes.json();
        document.getElementById('editVisitorCatId').innerHTML = catResult.data.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');


        const res = await fetch(`<?= base_url('api/ticket-prices') ?>/${ticketId}`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await res.json();

        if (result.status) {
            document.getElementById('editVisitorCatId').value = result.data.visitor_category_id;
            document.getElementById('editStartDay').value = result.data.start_day;
            document.getElementById('editEndDay').value = result.data.end_day;
            document.getElementById('editPrice').value = result.data.price;
            document.getElementById('editTicketForm').style.display = 'block';
        }
    }

    document.getElementById('editTicketForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            visitor_category_id: document.getElementById('editVisitorCatId').value,
            start_day: document.getElementById('editStartDay').value,
            end_day: document.getElementById('editEndDay').value,
            price: document.getElementById('editPrice').value
        };

        const response = await fetch(`<?= base_url('api/ticket-prices') ?>/${ticketId}`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        if ((await response.json()).status) window.location.href = '<?= base_url('admin/ticket-prices') ?>';
    });
    initEdit();
</script>
<?= $this->endSection() ?>