<?php
session_start();
include '../config/config.php';

// 1. Proteksi Login & Ambil ID User
if (!isset($_SESSION['user'])) { 
    header("Location: login.php"); 
    exit; 
}

// Logika cerdas mengambil ID User
if (is_array($_SESSION['user'])) {
    $id_user = $_SESSION['user']['id'];
} else {
    $nama_user = $_SESSION['user'];
    $ambil_user = mysqli_query($conn, "SELECT id FROM users WHERE nama = '$nama_user' LIMIT 1");
    $data_user = mysqli_fetch_assoc($ambil_user);
    $id_user = $data_user['id'] ?? 0;
}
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
            --dark-gold: #a67c00;
            --luxury-dark: #0a0a0a;
            --glass-bg: rgba(15, 15, 15, 0.85); /* Dipergelap agar teks putih/emas menonjol */
            --glow: rgba(197, 160, 89, 0.4);
        }

        body { 
            background-color: var(--luxury-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #ffffff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Shadow agar teks tidak tabrakan dengan blob */
        h2, .fw-bold, .btn-luxury {
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        h2 { font-family: 'Marcellus', serif; letter-spacing: 3px; }

        .bg-animate {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: radial-gradient(circle at 50% 50%, #151515 0%, #000000 100%);
        }

        .light-blob {
            position: absolute;
            width: 500px; height: 500px;
            background: var(--luxury-gold);
            filter: blur(160px);
            border-radius: 50%;
            opacity: 0.12; /* Sedikit lebih terang tapi di belakang glass */
            animation: move 25s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(70%, 40%); }
            to { transform: translate(-5%, -5%); }
        }

        /* Kontainer diperkuat blurnya dan warnanya lebih solid dark */
        .order-container {
            margin-top: 50px;
            background: var(--glass-bg);
            backdrop-filter: blur(25px); 
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(197, 160, 89, 0.2);
            padding: 40px;
            border-radius: 4px; /* Sedikit rounded agar rapi */
        }

        .table { 
            color: #ffffff; 
            border-color: rgba(197, 160, 89, 0.2); 
            vertical-align: middle;
        }

        .table thead th {
            border-bottom: 2px solid var(--luxury-gold);
            color: var(--luxury-gold);
            font-family: 'Marcellus', serif;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1.5px;
            padding: 18px;
            background: rgba(0,0,0,0.2);
        }

        .table tbody td { 
            padding: 22px 15px; 
            background: transparent;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        /* Status Badges dengan kontras tinggi */
        .status-pill { 
            padding: 6px 14px; 
            font-size: 0.7rem; 
            font-weight: 700; 
            letter-spacing: 1px;
            border-radius: 3px; 
            text-transform: uppercase;
        }
        .pending { background: #f1c40f; color: #000; }
        .proses { background: #3498db; color: #fff; }
        .selesai { background: #2ecc71; color: #000; }

        .btn-luxury {
            color: var(--luxury-gold);
            border: 2px solid var(--luxury-gold); /* Lebih tebal agar jelas */
            background: rgba(0,0,0,0.3);
            border-radius: 0;
            padding: 10px 22px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: 0.4s;
            text-decoration: none;
        }

        .btn-luxury:hover {
            background: var(--luxury-gold);
            color: #000;
            box-shadow: 0 0 20px var(--glow);
            text-shadow: none;
        }

        .btn-back {
            color: #fff;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
            border-bottom: 1px solid transparent;
        }
        .btn-back:hover { 
            color: var(--luxury-gold); 
            border-bottom: 1px solid var(--luxury-gold);
        }
        
        .order-id { color: var(--luxury-gold); font-size: 1.1rem; }
    </style>
</head>
<body>

<div class="bg-animate">
    <div class="light-blob"></div>
</div>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <a href="dashboard.php" class="btn-back mb-3 d-inline-block">
                <i class="bi bi-arrow-left me-2"></i>KEMBALI KE DASHBOARD
            </a>
            <h2 class="m-0 fw-bold">RIWAYAT <span style="color: var(--luxury-gold); font-weight: 300;">PESANAN</span></h2>
        </div>
        <div class="text-end d-none d-md-block">
            <p class="small text-white-50 mb-0">Identity</p>
            <span class="small fw-bold text-uppercase" style="color: var(--luxury-gold); letter-spacing: 1px;"><?= is_array($_SESSION['user']) ? $_SESSION['user']['nama'] : $_SESSION['user'] ?></span>
        </div>
    </div>

    <div class="order-container shadow-lg">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Waktu Transaksi</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM orders WHERE id_user = '$id_user' ORDER BY tanggal DESC");
                    
                    if (mysqli_num_rows($query) > 0):
                        while($row = mysqli_fetch_assoc($query)):
                    ?>
                    <tr>
                        <td class="fw-bold order-id">#ORD-<?= $row['id'] ?></td>
                        <td>
                            <div class="fw-semibold small"><?= date('d M Y', strtotime($row['tanggal'])) ?></div>
                            <div class="text-white-50 small"><?= date('H:i', strtotime($row['tanggal'])) ?> WIB</div>
                        </td>
                        <td class="fw-bold text-white">
                            Rp <?= number_format($row['total_harga'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <span class="status-pill <?= strtolower($row['status']) ?>">
                                <?= strtoupper($row['status']) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="nota.php?id=<?= $row['id'] ?>" class="btn-luxury">
                                <i class="bi bi-receipt me-2"></i> DETAIL NOTA
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-cart-x mb-3 d-block opacity-50" style="font-size: 4rem; color: var(--luxury-gold);"></i>
                            <h5 class="text-white">Belum Ada Transaksi</h5>
                            <p class="text-white-50 small">Silakan kunjungi katalog untuk mulai berbelanja.</p>
                            <a href="dashboard.php" class="btn-luxury mt-3 d-inline-block">Belanja Sekarang</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>