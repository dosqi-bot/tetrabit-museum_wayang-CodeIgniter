<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h2 style="margin-bottom: 20px;">Pengaturan Jam Operasional</h2>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #eee;">
                <th style="padding: 12px;">Rentang Hari</th>
                <th style="padding: 12px;">Jam Buka</th>
                <th style="padding: 12px;">Jam Tutup</th>
                <th style="padding: 12px;">Aksi</th>
            </tr>
        </thead>
        <tbody id="opsTableBody"></tbody>
    </table>
</div>

<script>
    async function loadOperationalHours() {
        const token = localStorage.getItem('access_token');
        const response = await fetch('<?= base_url('api/operational-hours') ?>', {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await response.json();

        if (result.status) {
            const tableBody = document.getElementById('opsTableBody');
            tableBody.innerHTML = result.data.map(item => `
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px;">${item.start_day} - ${item.end_day}</td>
                    <td style="padding: 12px;">${item.time_open}</td>
                    <td style="padding: 12px;">${item.time_close}</td>
                    <td style="padding: 12px;">
                        <a href="<?= base_url('admin/operational-hours/edit') ?>/${item.id}" style="color: #007bff; text-decoration: none; font-weight: bold;">Edit Jam</a>
                    </td>
                </tr>
            `).join('');
        }
    }
    loadOperationalHours();
</script>
<?= $this->endSection() ?>