<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem CRUD PBO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #C0392B;
            --primary-dark: #A93226;
            --beige: #F0E2CF;
            --beige-dark: #E3CDAF;
            --text: #2B1A19;
            --shadow: 0 10px 30px rgba(0,0,0,0.12);
            --radius: 14px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F1DCC6 url('gambar/background.jpg');
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content:'';
            position: absolute;
            top:0; left:0; right:0;
            height: 48px;
            background: var(--primary);
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 24px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        /* LEFT BOX */
        .login-left {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 32px;
            text-align: center; /* === LOGIN TITLE DI TENGAH === */
        }

        .brand-title {
            font-weight: 800;
            color: var(--text);
            font-size: 32px;   /* sedikit dibesarkan */
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .brand-subtitle {
            color: #6a514c;
            margin-bottom: 24px;
        }

        .form-label {
            font-weight: 700;
            color: var(--text);
            text-align: left;
            display: block;
        }

        .pill-input {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 999px;
            padding: 12px 18px;
            font-weight: 700;
        }

        .pill-input::placeholder {
            color: #f8e2dc;
        }

        .btn-login {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 999px;
            padding: 12px 20px;
            font-weight: 800;
            width: 100%;
            box-shadow: 0 8px 20px rgba(192,57,43,0.35);
        }

        /* RIGHT PANEL */
        .login-right {
            text-align: center;
            position: relative;
        }

        /* === Tulisan dipindah ke atas logo === */
        .welcome-text {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 16px;
            color: var(--text);
        }

        .logo-circle {
            background: white;
            border-radius: 50%;
            width: 240px;
            height: 240px;
            margin: 0 auto;
            display: grid;
            place-items: center;
            box-shadow: var(--shadow);
            border: 6px solid var(--primary);
        }

        .logo-circle img {
            max-width: 160px;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        
        <!-- LEFT SIDE -->
        <div class="login-left">
            <div class="brand-title">LOG IN</div>
            <div class="brand-subtitle">Sign in to continue</div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div class="flex-grow-1"><?php echo $error; ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3 text-start">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control pill-input" id="username" name="username" required placeholder="USERNAME">
                </div>

                <div class="mb-4 text-start">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control pill-input" id="password" name="password" required placeholder="PASSWORD">
                </div>

                <button type="submit" class="btn btn-login">LOG IN</button>
            </form>
        </div>

        <!-- RIGHT SIDE -->
        <div class="login-right">
            <div class="welcome-text">Selamat datang di Kebab Aba Zaid </div>

            <div class="logo-circle">
                <img src="gambar/tukang_kebab.png" alt="Logo">
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
