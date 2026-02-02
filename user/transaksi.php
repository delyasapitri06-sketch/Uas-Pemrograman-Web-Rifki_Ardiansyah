<?php
session_start();
include '../config/config.php';

// Proteksi Halaman
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'];

// Ambil data pesanan berdasarkan user yang login
// Asumsi tabel bernama 'orders' dengan kolom 'username'
$query = "SELECT * FROM orders WHERE username = '$username' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | aRs Shop Luxury</title>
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

        /* Animasi Background */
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
            from { transform: translate(100%, 10%); }
            to { transform: translate(-10%, 80%); }
        }

        /* Navbar */
        .navbar {
            background: rgba(10, 10, 10, 0.9) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
            padding: 1.2rem 0;
        }

        /* Order Card Style */
        .order-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            padding: 25px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .order-card:hover {
            border-color: var(--luxury-gold);
            box-shadow: 0 5px 20px rgba(197, 160, 89, 0.1);
        }

        .status-badge {
            font-size: 0.7rem;
            padding: 5px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 0;
        }

        .status-pending { background: rgba(197, 160, 89, 0.2); color: var(--luxury-gold); border: 1px solid var(--luxury-gold); }
        .status-success { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }

        .order-id { color: var(--luxury-gold); font-weight: 600; font-size: 0.9rem; }
        .order-date { font-size: 0.8rem; color: rgba(255,255,255,0.5); }
        
        .btn-detail {
            border: 1px solid var(--luxury-gold);
            color: var(--luxury-gold);
            background: transparent;
            font-size: 0.75rem;
            padding: 8px 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.4s;
        }

        .btn-detail:hover {
            background: var(--luxury-gold);
            color: #000;
        }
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
            <a class="nav-link text-white-50" href="dashboard.php"><i class="bi bi-house me-2"></i>Beranda</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="display-6">Riwayat Pesanan</h2>
        <div style="width: 50px; height: 2px; background: var(--luxury-gold); margin: 15px auto;"></div>
        <p class="text-white-50 small">Pantau status pengiriman dan detail transaksi Anda.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="order-card shadow-sm">
                    <div class="row align-items-center">
                        <div class="col-md-3 mb-3 mb-md-0">
                            <span class="order-id">#ORD-<?= $row['id'] ?></span>
                            <div class="order-date mt-1"><?= date('d M Y', strtotime($row['tanggal'])) ?></div>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="small text-white-50">Total Pembayaran</div>
                            <div class="fw-bold">Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></div>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <?php if ($row['status'] == 'Lunas'): ?>
                                <span class="status-badge status-success">Selesai</span>
                            <?php else: ?>
                                <span class="status-badge status-pending">Menunggu</span>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <a href="detail_pesanan.php?id=<?= $row['id'] ?>" class="btn btn-detail">Detail</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5 glass-card">
                    <i class="bi bi-bag-x fs-1 text-white-50 mb-3 d-block"></i>
                    <p class="text-white-50">Belum ada riwayat pesanan.</p>
                    <a href="dashboard.php" class="btn btn-outline-warning rounded-0 mt-3">Mulai Belanja</a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>