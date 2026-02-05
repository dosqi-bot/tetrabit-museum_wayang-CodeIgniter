<?= $this->extend('layout/body_master') ?>
<?= $this->section('content') ?>
<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Daftar Harga Tiket</h2>
        <a href="<?= base_url('admin/ticket-prices/create') ?>" style="background: #dd4814; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold;">+ Tambah Harga</a>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #eee;">
                <th style="padding: 12px;">Kategori Pengunjung</th>
                <th style="padding: 12px;">Hari (Mulai - Selesai)</th>
                <th style="padding: 12px;">Harga</th>
                <th style="padding: 12px;">Aksi</th>
            </tr>
        </thead>
        <tbody id="ticketTableBody"></tbody>
    </table>
</div>

<script>
    async function loadTicketPrices() {
        const token = localStorage.getItem('access_token');
        const response = await fetch('<?= base_url('api/ticket-prices') ?>', {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await response.json();

        const tableBody = document.getElementById('ticketTableBody');
        tableBody.innerHTML = result.data.map(item => `
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;">${item.visitor_category_name}</td>
                <td style="padding: 12px;">${item.start_day} - ${item.end_day}</td>
                <td style="padding: 12px;"><strong>Rp ${parseInt(item.price).toLocaleString('id-ID')}</strong></td>
                <td style="padding: 12px;">
                    <a href="<?= base_url('admin/ticket-prices/edit') ?>/${item.id}" style="color: #007bff; margin-right: 10px;">Edit</a>
                    <a href="#" onclick="deleteTicket(${item.id})" style="color: #dc3545;">Hapus</a>
                </td>
            </tr>
        `).join('');
    }

    async function deleteTicket(id) {
        if (!confirm('Hapus pengaturan harga ini?')) return;
        const response = await fetch(`<?= base_url('api/ticket-prices') ?>/${id}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        const result = await response.json();
        if (result.status) loadTicketPrices();
    }
    loadTicketPrices();
</script>
<?= $this->endSection() ?>