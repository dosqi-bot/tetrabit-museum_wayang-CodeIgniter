<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="max-width: 600px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h3>Edit Jam Operasional</h3>
    <form id="editOpsForm" style="margin-top: 20px; display: none;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label>Hari Mulai</label>
                <input type="text" id="startDay" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div>
                <label>Hari Selesai</label>
                <input type="text" id="endDay" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
            <div>
                <label>Jam Buka</label>
                <input type="time" id="timeOpen" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div>
                <label>Jam Tutup</label>
                <input type="time" id="timeClose" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
        </div>
        <button type="submit" id="updateBtn" style="background: #dd4814; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Update Jam Operasional</button>
    </form>
</div>

<script>
    const token = localStorage.getItem('access_token');

    const opsId = '<?= $id ?>';

    async function getOpsDetail() {
        const res = await fetch(`<?= base_url('api/operational-hours') ?>/${opsId}`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await res.json();

        if (result.status) {
            document.getElementById('startDay').value = result.data.start_day;
            document.getElementById('endDay').value = result.data.end_day;
            document.getElementById('timeOpen').value = result.data.time_open;
            document.getElementById('timeClose').value = result.data.time_close;
            document.getElementById('editOpsForm').style.display = 'block';
        }
    }

    document.getElementById('editOpsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('updateBtn');
        btn.disabled = true;

        const payload = {
            start_day: document.getElementById('startDay').value,
            end_day: document.getElementById('endDay').value,
            time_open: document.getElementById('timeOpen').value,
            time_close: document.getElementById('timeClose').value
        };

        const response = await fetch(`<?= base_url('api/operational-hours') ?>/${opsId}`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        if (result.status) {
            alert(result.message);
            window.location.href = '<?= base_url('admin/operational-hours') ?>';
        } else {
            alert('Gagal update: ' + result.message);
            btn.disabled = false;
        }
    });

    getOpsDetail();
</script>
<?= $this->endSection() ?>