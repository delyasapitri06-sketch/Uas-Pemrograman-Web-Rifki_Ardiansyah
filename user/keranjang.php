<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

if (isset($_GET['hapus'])) {
    unset($_SESSION['keranjang'][$_GET['hapus']]);
    header("Location: keranjang.php");
    exit;
}

// DEFINISI ONGKIR STATIS
$ongkir_statis = 20000;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Bag | aRs Shop Luxury</title>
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

        h1, h2, h3, h5, .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 2px; }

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
            from { transform: translate(-10%, -10%); }
            to { transform: translate(120%, 80%); }
        }

        .navbar {
            background: rgba(10, 10, 10, 0.9) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
            padding: 1.2rem 0;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            padding: 30px;
            margin-bottom: 30px;
        }

        .table { color: #fff; border-color: rgba(255,255,255,0.1); }
        .table thead th { 
            border-bottom: 2px solid var(--luxury-gold); 
            color: var(--luxury-gold);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 2px;
        }

        .product-img {
            width: 80px; height: 80px;
            object-fit: cover;
            border: 1px solid rgba(197, 160, 89, 0.3);
        }

        .btn-gold {
            background: var(--luxury-gold);
            color: #000;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 0;
            border: none;
            padding: 15px;
            transition: 0.4s;
        }

        .btn-gold:hover:not(:disabled) {
            background: #fff;
            box-shadow: 0 0 20px var(--luxury-gold);
        }

        .btn-remove { color: #ff4d4d; transition: 0.3s; }
        .btn-remove:hover { color: #fff; }

        .summary-label { color: rgba(255,255,255,0.6); font-size: 0.9rem; }
        .summary-value { color: var(--luxury-gold); font-weight: 600; }
        .ongkir-badge { font-size: 0.7rem; background: rgba(197,160,89,0.2); color: var(--luxury-gold); padding: 2px 8px; border: 1px solid var(--luxury-gold); }
    </style>
</head>
<body>

<div class="bg-animate"><div class="light-blob"></div></div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand text-white" href="dashboard.php">ARS <span style="font-weight:300">SHOP</span></a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link text-white-50" href="dashboard.php"><i class="bi bi-arrow-left me-2"></i>Kembali Belanja</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="glass-card shadow-lg">
                <h3 class="mb-4 text-uppercase">Shopping Bag</h3>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_belanja = 0;
                            if (!empty($_SESSION['keranjang'])):
                                foreach ($_SESSION['keranjang'] as $id => $jumlah):
                                    $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
                                    $p = mysqli_fetch_assoc($res);
                                    $subtotal = $p['harga'] * $jumlah;
                                    $total_belanja += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="../assets/images/<?= $p['foto'] ?>" class="product-img me-3">
                                        <span class="small fw-bold text-uppercase"><?= $p['nama_produk'] ?></span>
                                    </div>
                                </td>
                                <td class="small">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                                <td class="small"><?= $jumlah ?></td>
                                <td class="small fw-bold text-gold">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td>
                                    <a href="?hapus=<?= $id ?>" class="btn-remove" onclick="return confirm('Hapus produk ini?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-white-50 italic">Tas belanja Anda saat ini kosong.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="glass-card border-0" style="background: rgba(197, 160, 89, 0.05);">
                <div class="d-flex align-items-center">
                    <i class="bi bi-truck fs-3 text-gold me-3"></i>
                    <div>
                        <h6 class="mb-1 text-gold">Standard Luxury Delivery</h6>
                        <p class="small text-white-50 mb-0">Nikmati pengiriman eksklusif ke seluruh Indonesia dengan biaya tetap (Flat Rate) tanpa minimum pembelian.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card shadow-lg" style="border-top: 3px solid var(--luxury-gold);">
                <h5 class="mb-4 text-uppercase">Ringkasan Pesanan</h5>
                
                <div class="d-flex justify-content-between mb-3">
                    <span class="summary-label">Subtotal Produk</span>
                    <span class="summary-value text-white">Rp <?= number_format($total_belanja, 0, ',', '.') ?></span>
                </div>
                
                <div class="d-flex justify-content-between mb-3">
                    <span class="summary-label">Biaya Pengiriman <span class="ongkir-badge ms-1">FLAT</span></span>
                    <span class="summary-value">Rp <?= number_format($ongkir_statis, 0, ',', '.') ?></span>
                </div>
                
                <hr style="border-color: rgba(255,255,255,0.1)">
                
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5 text-uppercase">Total Bayar</span>
                    <span class="fw-bold fs-5 text-gold">
                        Rp <?= number_format($total_belanja > 0 ? ($total_belanja + $ongkir_statis) : 0, 0, ',', '.') ?>
                    </span>
                </div>

                <form action="checkout.php" method="POST">
                    <input type="hidden" name="total" value="<?= $total_belanja + $ongkir_statis ?>">
                    <input type="hidden" name="ongkir" value="<?= $ongkir_statis ?>">
                    
                    <button type="submit" class="btn btn-gold w-100 <?= empty($_SESSION['keranjang']) ? 'disabled' : '' ?>">
                        Checkout Now
                    </button>
                </form>
                
                <div class="text-center mt-3">
                    <p style="font-size: 0.65rem;" class="text-white-50">Secure SSL Encrypted Transaction</p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="py-4 text-center border-top border-secondary opacity-50">
    <p style="font-size: 0.7rem; letter-spacing: 2px;">© 2026 ARS SHOP LUXURY RETAIL GROUP</p>
</footer>

</body>
</html>