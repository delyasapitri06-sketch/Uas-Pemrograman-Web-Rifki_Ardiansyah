<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}

$query = "SELECT * FROM orders ORDER BY tanggal DESC";
$orders = mysqli_query($conn, $query);

if (!$orders) {
    die("Error Database: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management | ARS CORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --admin-blue: #3498db;
            --admin-dark: #050a14;
            --header-blue: #2ecc71; /* Diubah ke warna terang agar teks hitam masuk, atau tetap biru cerah */
            --gold: #d4af37;
        }

        body { 
            background-color: var(--admin-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #ffffff;
            background: radial-gradient(circle at top right, #0a1e3d 0%, #050a14 100%);
            min-height: 100vh;
        }

        h5, .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 2px; }

        .navbar {
            background: rgba(0, 0, 0, 0.9) !important;
            backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--admin-blue);
            padding: 1rem 0;
        }

        .table-container {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
        }

        /* HEADER TABEL DENGAN TULISAN HITAM */
        .table thead { 
            background-color: #ffffff !important; /* Latar belakang putih agar tulisan hitam terlihat jelas */
        }

        .table thead th { 
            color: #000000 !important; /* TULISAN HITAM PEKAT */
            font-weight: 900; /* Super Bold */
            text-transform: uppercase; 
            font-size: 0.85rem; 
            letter-spacing: 1.5px; 
            padding: 20px 15px;
            border: none;
        }

        .table { margin-bottom: 0; vertical-align: middle; width: 100%; }
        .table tbody td { 
            background: transparent !important;
            color: #ffffff !important;
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.9rem;
        }

        .order-id { color: var(--admin-blue); font-weight: 700; }
        .text-price { color: var(--gold); font-weight: 700; font-size: 1rem; }
        .time-text { color: #3498db; font-size: 0.8rem; font-weight: 600; }

        .status-pill {
            font-size: 0.7rem;
            padding: 6px 12px;
            font-weight: 700;
            border-radius: 4px;
            display: inline-block;
            border: 1px solid;
        }
        .status-pending { background: rgba(241, 196, 15, 0.1); color: #f1c40f; border-color: #f1c40f; }
        .status-proses { background: rgba(52, 152, 219, 0.1); color: #3498db; border-color: #3498db; }
        .status-selesai { background: rgba(46, 204, 113, 0.1); color: #2ecc71; border-color: #2ecc71; }

        .btn-detail {
            border: 1px solid var(--admin-blue);
            color: var(--admin-blue);
            background: transparent;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 8px 16px;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-detail:hover {
            background: var(--admin-blue);
            color: #fff !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">ARS <span style="color: var(--admin-blue); font-weight: 300;">CORE</span></a>
        <div class="ms-auto">
            <a href="index.php" class="text-white text-decoration-none small me-4">DASHBOARD</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-0">LOGOUT</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="mb-4">
        <h5 class="text-uppercase mb-1">Daftar Transaksi</h5>
        <p class="text-white-50 small">Kelola data pesanan dengan navigasi kontras tinggi.</p>
    </div>

    <div class="table-container shadow-lg">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID ORDER</th>
                        <th>WAKTU TRANSAKSI</th>
                        <th>TOTAL NOMINAL</th>
                        <th>STATUS PENGIRIMAN</th>
                        <th class="text-end">KONTROL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($orders) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td><span class="order-id">#ORD-<?= $row['id'] ?></span></td>
                            <td>
                                <div class="fw-bold"><?= date('d M Y', strtotime($row['tanggal'])) ?></div>
                                <div class="time-text"><?= date('H:i', strtotime($row['tanggal'])) ?> WIB</div>
                            </td>
                            <td><span class="text-price">IDR <?= number_format($row['total_harga'], 0, ',', '.') ?></span></td>
                            <td>
                                <span class="status-pill status-<?= strtolower($row['status'] ?? 'pending') ?>">
                                    <?= strtoupper($row['status'] ?? 'PENDING') ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="detail_pesanan.php?id=<?= $row['id'] ?>" class="btn-detail">
                                    RINCIAN <i class="bi bi-chevron-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-white-50">Belum ada pesanan masuk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>