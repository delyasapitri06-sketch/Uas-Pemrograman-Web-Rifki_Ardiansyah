<?php
session_start();
// Jika Anda sudah membuat navbar.php, gunakan include 'navbar.php';
// Jika belum, saya sertakan navbar di bawah ini agar halaman ini bisa langsung dicoba.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Order - E-Shop Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .step-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            background: white;
        }
        .step-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
        .step-number {
            width: 50px;
            height: 50px;
            line-height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(118, 75, 162, 0.3);
        }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">🚀 E-SHOP PRO</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="dashboard.php">Kembali ke Toko</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-gradient">Panduan Belanja Mudah</h1>
            <p class="text-muted">Ikuti 4 langkah sederhana berikut untuk mendapatkan produk impian Anda.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card step-card h-100 p-4 text-center shadow-sm">
                    <div class="step-number">1</div>
                    <i class="bi bi-search h1 text-primary mb-3"></i>
                    <h5 class="fw-bold">Pilih Produk</h5>
                    <p class="small text-muted">Jelajahi etalase kami dan pilih produk yang Anda sukai. Klik <strong>"Lihat Detail"</strong> untuk info lengkap.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card step-card h-100 p-4 text-center shadow-sm">
                    <div class="step-number">2</div>
                    <i class="bi bi-cart-plus h1 text-warning mb-3"></i>
                    <h5 class="fw-bold">Tambah Keranjang</h5>
                    <p class="small text-muted">Klik tombol <strong>"Tambah ke Keranjang"</strong>. Anda bisa menambah banyak produk sekaligus.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card step-card h-100 p-4 text-center shadow-sm">
                    <div class="step-number">3</div>
                    <i class="bi bi-geo-alt h1 text-danger mb-3"></i>
                    <h5 class="fw-bold">Pilih Alamat</h5>
                    <p class="small text-muted">Di halaman keranjang, pilih <strong>Provinsi & Kota</strong> Anda. Ongkir akan otomatis terhitung via RajaOngkir.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card step-card h-100 p-4 text-center shadow-sm">
                    <div class="step-number">4</div>
                    <i class="bi bi-check-circle h1 text-success mb-3"></i>
                    <h5 class="fw-bold">Checkout & Bayar</h5>
                    <p class="small text-muted">Klik <strong>"Checkout"</strong>. Lakukan pembayaran sesuai total yang muncul, dan barang siap dikirim!</p>
                </div>
            </div>
        </div>

        <div class="mt-5 p-4 bg-white rounded-4 shadow-sm text-center">
            <h5 class="fw-bold">Butuh bantuan lebih lanjut?</h5>
            <p class="text-muted mb-3">Hubungi tim dukungan kami yang siap membantu Anda 24/7.</p>
            <a href="kontak.php" class="btn btn-primary rounded-pill px-4 py-2">Hubungi Kami</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>