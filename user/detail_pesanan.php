<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

// Proteksi akses
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID Pesanan dari URL
$id_order = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;
$user = $_SESSION['user'];

// Query ambil data utama pesanan (pastikan kolom sesuai dengan database Anda)
$query_order = mysqli_query($conn, "SELECT * FROM orders WHERE id='$id_order' AND username='$user'");
$order = mysqli_fetch_assoc($query_order);

// Jika pesanan tidak ditemukan atau bukan milik user tersebut
if (!$order) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order #<?= $id_order ?> | aRs Shop Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --luxury-gold: #c5a059;
            --luxury-dark: #0a0a0a;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --nav-text: #ffffff;
        }

        body { 
            background-color: var(--luxury-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #fff;
            min-height: 100vh;
        }

        h1, h2, h3, h5, .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 2px; }

        /* Background Animation */
        .bg-animate {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #0a0a0a 100%);
        }

        /* Navbar Terang & Elegan */
        .navbar {
            background: rgba(10, 10, 10, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.3);
            padding: 1.2rem 0;
        }
        .navbar-brand { color: #fff !important; }
        .nav-link { 
            color: var(--nav-text) !important; 
            text-transform: uppercase; 
            font-size: 0.8rem; 
            letter-spacing: 1.5px;
            opacity: 0.9;
        }
        .nav-link:hover { color: var(--luxury-gold) !important; opacity: 1; }

        /* Glass Card */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .info-label { color: rgba(255,255,255,0.5); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .info-value { font-weight: 600; color: var(--luxury-gold); }

        .table { color: #fff; border-color: rgba(255,255,255,0.1); }
        .table thead th { color: var(--luxury-gold); font-size: 0.8rem; text-transform: uppercase; border-bottom: 2px solid var(--luxury-gold); }

        .status-pill {
            display: inline-block;
            padding: 5px 15px;
            border: 1px solid var(--luxury-gold);
            color: var(--luxury-gold);
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .btn-back {
            background: transparent;
            border: 1px solid var(--luxury-gold);
            color: var(--luxury-gold);
            padding: 10px 25px;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-back:hover { background: var(--luxury-gold); color: #000; }
    </style>
</head>
<body>

<div class="bg-animate"></div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">ARS <span style="font-weight:300">SHOP</span></a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="riwayat.php"><i class="bi bi-arrow-left me-2"></i>Kembali ke Riwayat</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-4">
            <div class="glass-card shadow-lg">
                <h5 class="mb-4">Order Summary</h5>
                <div class="mb-3">
                    <div class="info-label">Order ID</div>
                    <div class="info-value">#ORD-<?= $order['id'] ?></div>
                </div>
                <div class="mb-3">
                    <div class="info-label">Tanggal Transaksi</div>
                    <div class="info-value"><?= date('d F Y', strtotime($order['tanggal'])) ?></div>
                </div>
                <div class="mb-3">
                    <div class="info-label">Status Pembayaran</div>
                    <div><span class="status-pill mt-1"><?= $order['status'] ?></span></div>
                </div>
                <hr style="border-color: rgba(255,255,255,0.1)">
                <div class="mb-3">
                    <div class="info-label">Total yang Dibayar</div>
                    <h4 class="text-white mt-1">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="glass-card shadow-lg">
                <h5 class="mb-4">Items Ordered</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Query ini mengambil detail item (asumsi Anda punya tabel order_items atau detail_orders)
                            // Jika data produk Anda langsung disimpan di tabel order (JSON), silakan sesuaikan
                            $res_items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id='$id_order'");
                            
                            // Jika Anda belum punya tabel order_items, ini adalah simulasi tampilan:
                            if(mysqli_num_rows($res_items) > 0) {
                                while($item = mysqli_fetch_assoc($res_items)) {
                                    echo "<tr>
                                            <td>{$item['nama_produk']}</td>
                                            <td class='text-center'>{$item['jumlah']}</td>
                                            <td class='text-end'>Rp " . number_format($item['subtotal'], 0, ',', '.') . "</td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center text-white-50 py-4'>Rincian produk tidak tersedia.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 p-3" style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--luxury-gold);">
                    <div class="info-label mb-1">Catatan Pengiriman</div>
                    <p class="small mb-0 text-white-50">Pesanan Anda sedang diproses oleh tim logistik kami. Terima kasih telah memilih aRs Shop Luxury.</p>
                </div>
            </div>
            
            <div class="text-end">
                <a href="riwayat.php" class="btn-back">Tutup Detail</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>