<?php
include '../config/config.php';

if (isset($_POST['daftar'])) {
    // Menggunakan real_escape_string untuk keamanan tambahan
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pendaftaran Berhasil! Silakan masuk.'); window.location='login.php';</script>";
    } else {
        $error_msg = "Gagal mendaftar: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join | aRs Shop Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --luxury-gold: #c5a059;
            --glow: rgba(197, 160, 89, 0.4);
            --dark-bg: #0a0a0a;
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: var(--dark-bg);
            overflow: hidden;
        }

        /* Latar Belakang Dinamis */
        .bg-animate {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #0a0a0a 100%);
            z-index: -1;
        }

        .light-blob {
            position: absolute;
            width: 350px; height: 350px;
            background: var(--luxury-gold);
            filter: blur(130px);
            border-radius: 50%;
            opacity: 0.12;
            animation: move 22s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(80%, 80%); }
            to { transform: translate(-10%, -10%); }
        }

        /* Glassmorphism Card */
        .register-box {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 50px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.7);
            border-bottom: 3px solid var(--luxury-gold);
        }

        .brand-logo {
            font-family: 'Marcellus', serif;
            color: #fff;
            letter-spacing: 6px;
            font-size: 2rem;
            text-shadow: 0 0 10px var(--glow);
        }

        .form-label {
            color: var(--luxury-gold);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 0;
            color: #fff;
            padding: 12px 15px;
            margin-bottom: 25px;
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--luxury-gold);
            box-shadow: none;
            color: #fff;
        }

        .btn-register {
            background: var(--luxury-gold);
            color: #000;
            border: none;
            border-radius: 0;
            padding: 14px;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            margin-top: 10px;
            transition: 0.4s;
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.2);
        }

        .btn-register:hover {
            background: #fff;
            color: #000;
            box-shadow: 0 0 25px var(--luxury-gold);
            transform: translateY(-2px);
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.8rem;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer-link:hover {
            color: var(--luxury-gold);
        }
    </style>
</head>
<body>

    <div class="bg-animate">
        <div class="light-blob"></div>
    </div>

    <div class="d-flex align-items-center justify-content-center h-100 px-3">
        <div class="register-box text-center">
            <h2 class="brand-logo mb-1">ARS</h2>
            <p class="text-white-50 small mb-5" style="letter-spacing: 3px;">CREATE MEMBERSHIP</p>
            
            <?php if(isset($error_msg)): ?>
                <div class="alert alert-danger bg-transparent border-danger text-danger rounded-0 small mb-4">
                    <?= $error_msg ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="text-start">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Pilih nama unik" required>
                    
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" name="daftar" class="btn btn-register">Daftar Sekarang</button>
                
                <div class="mt-4">
                    <p class="small text-white-50">Sudah memiliki akses? 
                        <a href="login.php" class="footer-link ms-1 text-decoration-underline">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>