<?php
session_start();
include '../config/config.php';

// Cek Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Logic Tambah ke Keranjang
if (isset($_GET['beli'])) {
    $id_produk = $_GET['beli'];
    // Jika produk sudah ada, tambah jumlahnya; jika belum, set ke 1
    $_SESSION['keranjang'][$id_produk] = ($_SESSION['keranjang'][$id_produk] ?? 0) + 1;
    echo "<script>alert('Produk ditambahkan ke tas belanja'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | aRs Shop Luxury</title>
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
            overflow-x: hidden;
        }

        h1, h2, h5, .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 2px; }

        .bg-animate {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #0a0a0a 100%);
        }

        .light-blob {
            position: absolute;
            width: 450px; height: 450px;
            background: var(--luxury-gold);
            filter: blur(150px);
            border-radius: 50%;
            opacity: 0.1;
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(100%, 70%); }
        }

        .navbar {
            background: rgba(10, 10, 10, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.3);
            padding: 1.2rem 0;
        }
        
        .navbar-brand { color: #ffffff !important; font-size: 1.5rem; }

        .nav-link { 
            color: var(--nav-text) !important; 
            text-transform: uppercase; 
            font-size: 0.8rem; 
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            opacity: 0.85;
        }
        
        .nav-link:hover, .nav-link.active { color: var(--luxury-gold) !important; opacity: 1; }

        .product-card {
            background: var(--glass-bg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            transition: 0.4s;
            height: 100%;
            overflow: hidden;
        }
        .product-card:hover {
            border-color: var(--luxury-gold);
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(197, 160, 89, 0.1);
        }
        .card-img-container { position: relative; overflow: hidden; height: 300px; }
        .card-img-top { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
        .product-card:hover .card-img-top { transform: scale(1.1); }

        .btn-buy {
            background: var(--luxury-gold);
            color: #000;
            border: none;
            border-radius: 0;
            width: 100%;
            padding: 12px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-buy:hover { background: #fff; box-shadow: 0 0 15px var(--luxury-gold); }

        .price-tag { color: var(--luxury-gold); font-weight: 600; font-size: 1.1rem; }
        .rating-display { color: #f1c40f; font-size: 0.8rem; margin-bottom: 10px; }
        
        .hero-title { padding: 100px 0 50px; text-align: center; }
        .gold-line { width: 60px; height: 2px; background: var(--luxury-gold); margin: 20px auto; }
    </style>
</head>
<body>

<div class="bg-animate"><div class="light-blob"></div></div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">ARS <span style="font-weight:300">SHOP</span></a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list text-white" style="font-size: 1.5rem;"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3 active" href="dashboard.php">Koleksi</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="riwayat.php">Riwayat Pesanan</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="about.php">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="kontak.php">Kontak</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="nav-link position-relative" href="keranjang.php">
                        <i class="bi bi-bag fs-5"></i>
                        <?php if(!empty($_SESSION['keranjang'])): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1px solid #000;">
                                <?= array_sum($_SESSION['keranjang']) ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item ms-lg-4">
                    <a href="logout.php" class="btn btn-outline-light btn-sm rounded-0 px-4" style="font-size: 0.7rem; border-color: rgba(255,255,255,0.5); letter-spacing: 1px;">LOGOUT</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container hero-title">
    <h5 class="text-uppercase mb-3" style="letter-spacing: 5px; color: var(--luxury-gold); font-size: 0.7rem;">Curated Selection</h5>
    <h1 class="display-4 fw-bold">Eksklusif Koleksi</h1>
    <div class="gold-line"></div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM products");
        if (mysqli_num_rows($res) > 0):
            while ($p = mysqli_fetch_assoc($res)):
                // Hitung rating untuk tiap produk
                $id_p = $p['id'];
                $q_rate = mysqli_query($conn, "SELECT AVG(bintang) as rata FROM ratings WHERE id_produk = '$id_p'");
                $d_rate = mysqli_fetch_assoc($q_rate);
                $rata = round($d_rate['rata'], 1);
        ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card">
                <div class="card-img-container">
                    <a href="detail_produk.php?id=<?= $p['id'] ?>">
                        <img src="../assets/images/<?= $p['foto'] ?>" class="card-img-top" alt="<?= $p['nama_produk'] ?>">
                    </a>
                </div>
                <div class="card-body text-center">
                    <h6 class="card-title text-uppercase mb-2" style="font-size: 0.8rem; letter-spacing: 1px;"><?= $p['nama_produk'] ?></h6>
                    
                    <div class="rating-display">
                        <?= ($rata > 0) ? str_repeat('★', floor($rata)) . ($rata - floor($rata) >= 0.5 ? '½' : '') : '<span class="text-white-50" style="font-size:0.6rem">Belum ada ulasan</span>'; ?>
                    </div>

                    <p class="price-tag mb-3">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                    <a href="?beli=<?= $p['id'] ?>" class="btn btn-buy">Pesan Sekarang</a>
                </div>
            </div>
        </div>
        <?php 
            endwhile; 
        else:
        ?>
            <div class="col-12 text-center py-5">
                <p class="text-white-50">Belum ada produk yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="py-5 border-top border-secondary text-center mt-5">
    <p class="text-white-50" style="font-size: 0.7rem; letter-spacing: 2px;">© 2026 ARS SHOP LUXURY RETAIL GROUP</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>