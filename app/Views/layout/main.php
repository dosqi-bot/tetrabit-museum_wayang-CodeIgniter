<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Museum Wayang' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #dd4814;
            --primary-light: #fff5f2;
            --bg-color: #f8f9fa;
            --sidebar-width: 280px;
            --sidebar-collapsed: 80px;
            --header-height: 70px;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-color);
            margin: 0;
        }
    </style>
</head>

<body>
    <?= $this->renderSection('body_master') ?>

    <script>
        // Token Global agar bisa diakses semua halaman admin
        const token = localStorage.getItem('access_token');
        const baseUrl = '<?= base_url() ?>';
    </script>
</body>

</html>