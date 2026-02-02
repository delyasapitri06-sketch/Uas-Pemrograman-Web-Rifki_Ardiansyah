<?php
session_start();
if (isset($_POST['login'])) {
    if ($_POST['username'] == "admin" && $_POST['password'] == "admin123") {
        $_SESSION['admin'] = "Administrator";
        header("Location: index.php");
    } else {
        $error = "Akses Ditolak: Kredensial Salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | aRs Shop Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Perbedaan warna: Biru Royal & Silver untuk Admin */
            --admin-blue: #3498db;
            --admin-silver: #ecf0f1;
            --luxury-dark: #050505;
            --glass-bg: rgba(255, 255, 255, 0.05);
        }

        body { 
            background-color: var(--luxury-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Animasi Background Biru */
        .bg-animate {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: radial-gradient(circle at bottom right, #0a192f 0%, #050505 100%);
        }

        .light-blob {
            position: absolute;
            width: 500px; height: 500px;
            background: var(--admin-blue);
            filter: blur(150px);
            border-radius: 50%;
            opacity: 0.15;
            animation: move 15s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-20%, -20%); }
            to { transform: translate(20%, 20%); }
        }

        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        h3 { 
            font-family: 'Marcellus', serif; 
            letter-spacing: 4px; 
            color: var(--admin-silver);
            text-transform: uppercase;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            color: #fff;
            padding: 12px 15px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--admin-blue);
            box-shadow: 0 0 15px rgba(52, 152, 219, 0.3);
            color: #fff;
        }

        .btn-admin {
            background: transparent;
            border: 1px solid var(--admin-blue);
            color: var(--admin-blue);
            border-radius: 0;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: 0.4s;
        }

        .btn-admin:hover {
            background: var(--admin-blue);
            color: #fff;
            box-shadow: 0 0 20px rgba(52, 152, 219, 0.5);
        }

        .error-msg {
            background: rgba(231, 76, 60, 0.2);
            border-left: 3px solid #e74c3c;
            color: #e74c3c;
            padding: 10px;
            font-size: 0.8rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .brand-footer {
            margin-top: 30px;
            font-size: 0.65rem;
            letter-spacing: 3px;
            color: rgba(255,255,255,0.3);
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<div class="bg-animate">
    <div class="light-blob"></div>
</div>

<div class="login-card text-center">
    <i class="bi bi-shield-lock mb-3 d-block" style="font-size: 2.5rem; color: var(--admin-blue);"></i>
    <h3>Admin Panel</h3>
    <p class="small text-white-50 mb-4">Authorized Access Only</p>

    <?php if (isset($error)): ?>
        <div class="error-msg">
            <i class="bi bi-exclamation-triangle me-2"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="text-start">
            <label class="small text-white-50 mb-1 ms-1">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>
        <div class="text-start">
            <label class="small text-white-50 mb-1 ms-1">Security Key</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" name="login" class="btn btn-admin w-100 mt-2">Initialize Session</button>
    </form>

    <div class="brand-footer">
        aRs Shop Luxury • Admin Core
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>