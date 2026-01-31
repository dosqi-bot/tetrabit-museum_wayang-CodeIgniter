<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Museum Wayang</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #dd4814;
            /* Warna khas Museum Wayang */
            --primary-dark: #b53a10;
            --bg-gradient: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --text-color: #333;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logo-area h1 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .login-header h2 {
            font-size: 1.4rem;
            color: var(--text-color);
        }

        .login-header p {
            font-size: 0.9rem;
            color: #777;
            margin-bottom: 30px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }

        /* Container untuk Input Password & Ikon Mata */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 8px rgba(221, 72, 20, 0.1);
        }

        /* Styling Ikon Mata */
        .toggle-password {
            position: absolute;
            right: 15px;
            cursor: pointer;
            color: #999;
            transition: color 0.3s;
            padding: 5px;
        }

        .toggle-password:hover {
            color: var(--primary-color);
        }

        #submitBtn {
            width: 100%;
            padding: 14px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        #submitBtn:hover {
            background-color: var(--primary-dark);
        }

        #submitBtn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        #alert-box {
            display: none;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            text-align: left;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="logo-area">
            <h1>Museum Wayang</h1>
        </div>

        <div class="login-header">
            <h2>Administrator</h2>
            <p>Silakan masuk untuk akses panel kontrol</p>
        </div>

        <div id="alert-box"></div>

        <form id="loginForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" placeholder="admin" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" placeholder="••••••••" required>
                    <i class="fa-solid fa-eye toggle-password" id="eyeIcon"></i>
                </div>
            </div>

            <button type="submit" id="submitBtn">MASUK SEKARANG</button>
        </form>
    </div>



    <script>
        // 1. Logika Toggle Password (Mata)
        const eyeIcon = document.getElementById('eyeIcon');
        const passwordField = document.getElementById('password');

        eyeIcon.addEventListener('click', function() {
            // Toggle tipe input
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);

            // Toggle ikon (mata terbuka / mata tertutup)
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // 2. Logika Fetch API Login
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const alertBox = document.getElementById('alert-box');
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            submitBtn.disabled = true;
            submitBtn.innerText = 'MEMVERIFIKASI...';
            alertBox.style.display = 'none';

            try {
                const response = await fetch('<?= base_url('api/login') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        username,
                        password
                    })
                });

                const result = await response.json();

                if (result.status) {
                    // Simpan data ke localStorage
                    localStorage.setItem('access_token', result.data.token);
                    localStorage.setItem('admin_info', JSON.stringify(result.data.admin));

                    alertBox.style.cssText = "display: block; background: #d4edda; color: #155724; border: 1px solid #c3e6cb;";
                    alertBox.innerText = 'Login Berhasil! Mengalihkan...';

                    setTimeout(() => {
                        window.location.href = '<?= base_url('admin') ?>';
                    }, 1000);
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                alertBox.style.cssText = "display: block; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;";
                alertBox.innerText = error.message || 'Gagal terhubung ke server';
                submitBtn.disabled = false;
                submitBtn.innerText = 'MASUK SEKARANG';
            }
        });
    </script>

</body>

</html>