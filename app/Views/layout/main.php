<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Wayang App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
            /* Kunci layar agar tidak scroll seluruhnya */
        }

        /* Slot untuk Body Master */
        .body-wrapper {
            flex: 1;
            display: flex;
            overflow: hidden;
        }
    </style>
</head>

<body>

    <?= $this->include('layout/header') ?>

    <div class="body-wrapper">
        <?= $this->renderSection('body_master') ?>
    </div>

    <?= $this->include('layout/footer') ?>

</body>

</html>