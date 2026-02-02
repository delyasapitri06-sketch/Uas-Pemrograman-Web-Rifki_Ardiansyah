<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

// 1. Proteksi akses & Ambil Data Session secara aman
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah session user itu array atau string untuk mendapatkan ID
if (is_array($_SESSION['user'])) {
    $id_user = $_SESSION['user']['id'];
} else {
    // Jika hanya string username, cari ID-nya di database
    $temp_user = $_SESSION['user'];
    $res_u = mysqli_query($conn, "SELECT id FROM users WHERE username='$temp_user' OR nama='$temp_user' LIMIT 1");
    $data_u = mysqli_fetch_assoc($res_u);
    $id_user = $data_u['id'] ?? 0;
}

// 2. Query menggunakan id_user (Bukan username agar tidak error)
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE id_user='$id_user' ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | aRs Shop Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --luxury-gold: #c5a059;
            --luxury-dark: #0a0a0a;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glow: rgba(197, 160, 89, 0.3);
        }

        body { 
            background-color: var(--luxury-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #fff;
            min-height: 100vh;
        }

        h1, h2, h3, .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 2px; }

        .bg-animate {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #0a0a0a 100%);
        }

        .light-blob {
            position: absolute;
            width: 400px; height: 400px;
            background: var(--luxury-gold);
            filter: blur(150px);
            border-radius: 50%;
            opacity: 0.08;
            animation: move 25s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(100%, 80%); }
            to { transform: translate(-10%, -10%); }
        }

        .navbar {
            background: rgba(10, 10, 10, 0.9) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
            padding: 1rem 0;
        }

        .order-container { margin-top: 50px; padding-bottom: 50px; }

        .list-group-item {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
            padding: 25px;
            margin-bottom: 15px;
            border-radius: 0 !important;
            transition: 0.3s ease;
        }

        .list-group-item:hover {
            border-color: var(--luxury-gold) !important;
            background: rgba(255, 255, 255, 0.06) !important;
            transform: scale(1.01);
        }

        .order-number { color: var(--luxury-gold); font-family: 'Marcellus', serif; font-size: 1.1rem; }

        .status-badge {
            background: transparent !important;
            border: 1px solid var(--luxury-gold);
            color: var(--luxury-gold) !important;
            border-radius: 0;
            padding: 8px 15px;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
        }

        .btn-luxury-outline {
            color: var(--luxury-gold);
            border: 1px solid var(--luxury-gold);
            border-radius: 0;
            padding: 10px 30px;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 2px;
            transition: 0.4s;
            text-decoration: none;
        }

        .btn-luxury-outline:hover {
            background: var(--luxury-gold);
            color: #000;
            box-shadow: 0 0 15px var(--glow);
        }

        .empty-state { padding: 100px 0; text-align: center; opacity: 0.5; }
    </style>
</head>
<body>

<div class="bg-animate">
    <div class="light-blob"></div>
</div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand text-white" href="dashboard.php">ARS <span style="font-weight:300">SHOP</span></a>
        <div class="navbar-nav ms-auto">
            <a class="btn-luxury-outline" href="dashboard.php" style="padding: 5px 15px; font-size: 0.7rem;">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</nav>

<div class="container order-container">
    <div class="mb-5 text-center">
        <h3 class="display-6">Riwayat Pesanan</h3>
        <div style="width: 50px; height: 2px; background: var(--luxury-gold); margin: 20px auto;"></div>
    </div>

    <div class="list-group">
        <?php if($orders && mysqli_num_rows($orders) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($orders)): ?>
                <div class="list-group-item d-md-flex justify-content-between align-items-center shadow-sm">
                    <div class="mb-3 mb-md-0">
                        <div class="order-number mb-1">Pesanan #<?= $row['id'] ?></div>
                        <div class="small text-white-50 mb-2">
                            <i class="bi bi-calendar3 me-2"></i><?= date('d M Y H:i', strtotime($row['tanggal'])) ?>
                        </div>
                        <div class="fw-bold" style="color: var(--luxury-gold);">
                            Rp <?= number_format($row['total_harga'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="text-md-end">
                        <span class="badge status-badge"><?= $row['status'] ?></span>
                        <div class="mt-3">
                            <a href="nota.php?id=<?= $row['id'] ?>" class="text-white-50 small text-decoration-none">
                                Lihat Nota <i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-bag-x" style="font-size: 4rem;"></i>
                <p class="mt-3">Belum ada pesanan yang ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-5">
        <a href="dashboard.php" class="btn-luxury-outline">Lanjut Belanja</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>