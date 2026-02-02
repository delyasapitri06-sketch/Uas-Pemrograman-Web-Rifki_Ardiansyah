<?php
session_start();
include '../config/config.php';

// Proteksi Halaman Admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil Data Statistik Ringkas
$total_produk = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));
$total_pesanan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users")); // Asumsi ada tabel users
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | aRs Shop Core</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --admin-blue: #3498db;
            --admin-dark: #050505;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --sidebar-width: 260px;
        }

        body { 
            background-color: var(--admin-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #fff;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .brand-name { font-family: 'Marcellus', serif; letter-spacing: 2px; }

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: rgba(10, 10, 10, 0.95);
            border-right: 1px solid rgba(52, 152, 219, 0.2);
            padding: 30px 20px;
            z-index: 1000;
        }

        .nav-link {
            color: rgba(255,255,255,0.6) !important;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            padding: 12px 15px !important;
            margin-bottom: 5px;
            transition: 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--admin-blue) !important;
            background: rgba(52, 152, 219, 0.05);
            border-left: 3px solid var(--admin-blue);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
        }

        /* Glass Card */
        .stat-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 30px;
            transition: 0.4s;
        }

        .stat-card:hover {
            border-color: var(--admin-blue);
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background: rgba(52, 152, 219, 0.1);
            color: var(--admin-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .stat-value { font-size: 2rem; font-weight: 600; }
        .stat-label { color: rgba(255,255,255,0.5); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; }

        .btn-logout {
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 0;
            padding: 8px 20px;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #e74c3c;
            border-color: #e74c3c;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand-name mb-5 text-center">
        <h4 class="mb-0">ARS <span style="color: var(--admin-blue); font-weight: 300;">CORE</span></h4>
        <small style="font-size: 0.6rem; opacity: 0.5; letter-spacing: 3px;">ADMINISTRATOR</small>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link active" href="index.php"><i class="bi bi-speedometer2 me-3"></i> Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="produk.php"><i class="bi bi-box-seam me-3"></i> Produk</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="pesanan.php"><i class="bi bi-cart-check me-3"></i> Pesanan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="pelanggan.php"><i class="bi bi-people me-3"></i> Pelanggan</a>
        </li>
        <li class="nav-item mt-5">
            <a class="btn btn-logout w-100" href="logout.php">Sign Out</a>
        </li>
    </ul>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="mb-1">Control Panel</h2>
            <p class="text-white-50 small">Selamat datang kembali, Master Administrator.</p>
        </div>
        <div class="text-end">
            <div class="small text-white-50">Sistem Status</div>
            <div class="small"><i class="bi bi-circle-fill text-success me-2" style="font-size: 0.5rem;"></i> Online</div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-box"><i class="bi bi-box-seam"></i></div>
                <div class="stat-label">Total Produk</div>
                <div class="stat-value"><?= $total_produk ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-box"><i class="bi bi-cart-check"></i></div>
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-value"><?= $total_pesanan ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-box"><i class="bi bi-people"></i></div>
                <div class="stat-label">Total Pelanggan</div>
                <div class="stat-value"><?= $total_user ?></div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="stat-card">
                <h5 class="mb-4">Aktivitas Terkini</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0" style="font-size: 0.85rem; border-color: rgba(255,255,255,0.05);">
                        <thead>
                            <tr class="text-white-50">
                                <th>Order ID</th>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY tanggal DESC LIMIT 5");
                            while($ord = mysqli_fetch_assoc($recent_orders)):
                            ?>
                            <tr>
                                <td>#ORD-<?= $ord['id'] ?></td>
                                <td><?= date('d M Y', strtotime($ord['tanggal'])) ?></td>
                                <td><span class="badge bg-primary rounded-0" style="font-size: 0.6rem;"><?= $ord['status'] ?></span></td>
                                <td class="text-end"><a href="pesanan.php?id=<?= $ord['id'] ?>" class="btn btn-sm btn-outline-info rounded-0 py-0" style="font-size: 0.7rem;">Detail</a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>