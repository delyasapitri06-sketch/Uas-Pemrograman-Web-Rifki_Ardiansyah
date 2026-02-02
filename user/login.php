<?php
session_start();
include '../config/config.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Query ke tabel users (pastikan nama tabel sesuai di phpMyAdmin Anda)
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['user'] = $row['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error_msg = "Kredensial tidak valid. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | aRs Shop Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --luxury-gold: #c5a059;
            --glow-color: rgba(197, 160, 89, 0.5);
            --dark-bg: #0a0a0a;
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: var(--dark-bg);
            overflow: hidden;
        }

        /* Latar Belakang Cahaya Bergerak (Menyala) */
        .bg-animate {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #0a0a0a 100%);
            z-index: -1;
        }

        .light-blob {
            position: absolute;
            width: 300px; height: 300px;
            background: var(--luxury-gold);
            filter: blur(120px);
            border-radius: 50%;
            opacity: 0.15;
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(100%, 80%); }
        }

        /* Glassmorphism Card */
        .login-box {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 50px 40px;
            border-radius: 2px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.8);
            width: 100%;
            max-width: 420px;
            border-top: 3px solid var(--luxury-gold);
        }

        .brand-title {
            font-family: 'Marcellus', serif;
            color: #fff;
            letter-spacing: 8px;
            font-size: 2.2rem;
            text-shadow: 0 0 15px var(--glow-color);
        }

        .form-label {
            color: var(--luxury-gold);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            color: #fff;
            padding: 12px;
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--luxury-gold);
            box-shadow: 0 0 10px var(--glow-color);
            color: #fff;
        }

        .btn-gold {
            background: var(--luxury-gold);
            color: #000;
            border: none;
            border-radius: 0;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 14px;
            transition: 0.4s;
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3);
        }

        .btn-gold:hover {
            background: #fff;
            box-shadow: 0 0 25px var(--luxury-gold);
            transform: translateY(-2px);
        }

        .link-footer {
            color: rgba(255, 255, 255, 0.4);
            text-decoration: none;
            font-size: 0.8rem;
            transition: 0.3s;
        }

        .link-footer:hover { color: var(--luxury-gold); }
    </style>
</head>
<body>

    <div class="bg-animate">
        <div class="light-blob"></div>
    </div>

    <div class="d-flex align-items-center justify-content-center h-100">
        <div class="login-box text-center">
            <h1 class="brand-title mb-1">ARS</h1>
            <p class="text-white-50 small mb-5" style="letter-spacing: 3px;">ESTABLISHED 2026</p>

            <?php if(isset($error_msg)): ?>
                <div class="alert alert-danger bg-transparent border-danger text-danger small mb-4 rounded-0">
                    <?= $error_msg ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4 text-start">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="mb-5 text-start">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" name="login" class="btn btn-gold w-100 mb-4">Masuk</button>
                
                <div class="d-flex justify-content-between">
                    <a href="daftar.php" class="link-footer">Create Account</a>
                    <a href="#" class="link-footer">Recovery</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>