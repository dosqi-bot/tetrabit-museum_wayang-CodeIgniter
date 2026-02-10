<?= $this->extend('layout/body_master') ?>

<?= $this->section('content') ?>
<div style="margin-bottom: 30px;">
    <h1 style="font-family: 'Poppins', sans-serif; font-size: 1.8rem; font-weight: 700; color: #333; margin: 0;">Dashboard Admin</h1>
    <p style="color: #777; margin-top: 5px;">Selamat datang kembali, Berikut ringkasan data Museum Wayang hari ini.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">

    <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border-left: 6px solid #dd4814; display: flex; align-items: center; gap: 20px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="background: #fff5f2; color: #dd4814; width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-folder-open"></i>
        </div>
        <div>
            <h3 style="font-size: 0.85rem; color: #888; text-transform: uppercase; letter-spacing: 1px; margin: 0;">Total Kategori</h3>
            <p style="font-size: 1.8rem; font-weight: 800; color: #333; margin: 5px 0 0 0;" id="count-category">...</p>
        </div>

    </div>

    <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border-left: 6px solid #3b82f6; display: flex; align-items: center; gap: 20px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="background: #eff6ff; color: #3b82f6; width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-theater-masks"></i>
        </div>
        <div>
            <h3 style="font-size: 0.85rem; color: #888; text-transform: uppercase; letter-spacing: 1px; margin: 0;">Total Koleksi</h3>
            <p style="font-size: 1.8rem; font-weight: 800; color: #333; margin: 5px 0 0 0;" id="count-collection">...</p>
        </div>
    </div>

</div>



<script>
    async function initDashboard() {

        if (!token) {
            window.location.href = '<?= base_url('login') ?>';
            return;
        }

        try {

            const [resCat, resCol] = await Promise.all([
                fetch(`${baseUrl}/api/categories`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                }),
                fetch(`${baseUrl}/api/collections`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                })
            ]);

            const catResult = await resCat.json();
            const colResult = await resCol.json();


            if (catResult.status) {
                document.getElementById('count-category').innerText = catResult.data.length;
            }
            if (colResult.status) {
                document.getElementById('count-collection').innerText = colResult.data.length;
            }

        } catch (error) {
            console.error("Gagal memuat data statistik dashboard:", error);
            document.getElementById('count-category').innerText = "Error";
            document.getElementById('count-collection').innerText = "Error";
        }
    }


    document.addEventListener('DOMContentLoaded', initDashboard);
</script>
<?= $this->endSection() ?>