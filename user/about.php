<?php
session_start();
include '../config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Story | aRs Shop Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --luxury-gold: #c5a059;
            --luxury-dark: #0a0a0a;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glow: rgba(197, 160, 89, 0.4);
        }

        body { 
            background-color: var(--luxury-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #fff;
            overflow-x: hidden;
            line-height: 1.8;
        }

        h1, h2, h3, .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 3px; }

        /* Animasi Latar Belakang */
        .bg-animate {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #0a0a0a 100%);
        }

        .light-blob {
            position: absolute;
            width: 500px; height: 500px;
            background: var(--luxury-gold);
            filter: blur(150px);
            border-radius: 50%;
            opacity: 0.1;
            animation: move 25s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(100%, 80%); }
        }

        /* Navbar Glassmorphism */
        .navbar {
            background: rgba(10, 10, 10, 0.85) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
            padding: 1.2rem 0;
        }
        .navbar-brand { color: #fff !important; font-size: 1.8rem; }
        .nav-link { color: rgba(255,255,255,0.7) !important; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .nav-link:hover, .nav-link.active { color: var(--luxury-gold) !important; }

        /* Hero Section */
        .about-hero {
            background: linear-gradient(rgba(10, 10, 10, 0.6), rgba(10, 10, 10, 0.9)), 
                        url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=1500');
            background-size: cover;
            background-position: center;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-bottom: 1px solid rgba(197, 160, 89, 0.3);
        }

        .gold-divider {
            width: 80px; height: 2px;
            background: var(--luxury-gold);
            margin: 25px auto;
            box-shadow: 0 0 10px var(--luxury-gold);
        }

        /* Content Styling */
        .content-section { padding: 80px 0; }
        
        .feature-box {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: 100%;
            transition: 0.4s;
            text-align: center;
        }
        
        .feature-box:hover {
            border-color: var(--luxury-gold);
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(197, 160, 89, 0.1);
        }

        .icon-gold { 
            color: var(--luxury-gold); 
            font-size: 2.5rem; 
            margin-bottom: 20px;
            display: inline-block;
            text-shadow: 0 0 15px var(--glow);
        }

        .img-luxury {
            border: 1px solid rgba(197, 160, 89, 0.3);
            padding: 10px;
            background: rgba(255,255,255,0.02);
            transition: 0.5s;
        }
        
        .img-luxury:hover {
            border-color: var(--luxury-gold);
            box-shadow: 0 0 30px var(--glow);
        }

        .btn-luxury-back {
            background: var(--luxury-gold);
            color: #000;
            border-radius: 0;
            padding: 12px 35px;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 700;
            transition: 0.4s;
            border: none;
        }

        .btn-luxury-back:hover {
            background: #fff;
            box-shadow: 0 0 20px var(--luxury-gold);
        }
    </style>
</head>
<body>

    <div class="bg-animate">
        <div class="light-blob"></div>
    </div>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">ARS <span style="font-weight:300">SHOP</span></a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link px-3" href="dashboard.php">Koleksi</a>
                <a class="nav-link px-3 active" href="about.php">Cerita Kami</a>
                <a class="nav-link px-3" href="kontak.php">Kontak</a>
            </div>
        </div>
    </nav>

    <header class="about-hero">
        <div class="container">
            <h5 class="text-uppercase mb-3" style="letter-spacing: 5px; color: var(--luxury-gold); font-size: 0.8rem;">EST. 2026</h5>
            <h1 class="display-3">Cerita Kami</h1>
            <div class="gold-divider"></div>
            <p class="lead max-width-600 mx-auto opacity-75" style="letter-spacing: 1px;">Mendefinisikan Ulang Pengalaman Belanja Digital Anda.</p>
        </div>
    </header>

    <div class="container content-section">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2 class="mb-4" style="color: var(--luxury-gold);">Mewujudkan Standar Baru</h2>
                <p class="text-white-50">Berdiri pada Januari 2026, <strong>aRs Shop</strong> adalah destinasi <em>e-commerce</em> premium yang mengusung konsep <em>Luxury Minimalist</em>. Kami hadir untuk mendefinisikan ulang pengalaman belanja digital dengan mengombinasikan kurasi produk berkualitas tinggi, teknologi transaksi yang aman, dan pelayanan pelanggan yang personal.</p>
                <p class="text-white-50">Kami percaya bahwa setiap transaksi adalah awal dari sebuah hubungan. Oleh karena itu, kami mengintegrasikan sistem pintar untuk memastikan perjalanan belanja Anda mulus dari awal hingga paket tiba di depan pintu dengan sempurna.</p>
            </div>
            <div class="col-lg-5 offset-lg-1 text-center">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1000" class="img-fluid img-luxury shadow-lg" alt="Kantor aRs Shop">
            </div>
        </div>

        <div class="row g-4 mt-5">
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-patch-check icon-gold"></i>
                    <h5 class="fw-bold mb-3 text-uppercase">Autentisitas</h5>
                    <p class="small text-white-50">Kami menjamin keaslian 100% dari setiap produk yang terpajang melalui proses kurasi yang sangat ketat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-headset icon-gold"></i>
                    <h5 class="fw-bold mb-3 text-uppercase">Layanan Concierge</h5>
                    <p class="small text-white-50">Bantuan responsif melalui tim ahli kami yang siap membantu setiap kebutuhan gaya hidup Anda.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-box-seam icon-gold"></i>
                    <h5 class="fw-bold mb-3 text-uppercase">Logistik Pintar</h5>
                    <p class="small text-white-50">Sistem pengiriman otomatis yang memastikan paket sampai dengan cepat, aman, dan terlacak secara akurat.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-5 mt-5 border-top border-secondary">
        <div class="container text-center">
            <h4 class="mb-4" style="letter-spacing: 5px; color: var(--luxury-gold);">ARS SHOP</h4>
            <p class="text-white-50 small mb-4 mx-auto" style="max-width: 600px;">Kami bukan sekadar toko; kami adalah mitra gaya hidup Anda. Setiap detail dilakukan dengan dedikasi penuh untuk pengalaman mewah yang tak terlupakan.</p>
            <div class="mb-4">
                <a href="dashboard.php" class="btn btn-luxury-back">Kembali Belanja</a>
            </div>
            <p class="text-white-50" style="font-size: 0.7rem; letter-spacing: 2px;">© 2026 ARS SHOP LUXURY RETAIL GROUP</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>