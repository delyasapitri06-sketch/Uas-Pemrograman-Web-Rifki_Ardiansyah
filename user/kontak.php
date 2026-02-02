<?php
session_start();
include '../config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concierge | aRs Shop Luxury</title>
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
            min-height: 100vh;
        }

        h1, h2, h5, .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 3px; }

        /* Animasi Latar Belakang */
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
            opacity: 0.1;
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(100%, 70%); }
        }

        /* Navbar */
        .navbar {
            background: rgba(10, 10, 10, 0.9) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
            padding: 1.2rem 0;
        }
        .navbar-brand { font-size: 1.8rem; color: #fff !important; }

        /* Contact Cards */
        .contact-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            padding: 40px 20px;
            transition: all 0.4s ease;
            height: 100%;
            text-align: center;
        }

        .contact-card:hover {
            border-color: var(--luxury-gold);
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(197, 160, 89, 0.1);
        }

        .icon-box {
            width: 70px; height: 70px;
            border: 1px solid var(--luxury-gold);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin: 0 auto 25px;
            color: var(--luxury-gold);
            transition: 0.4s;
            box-shadow: 0 0 15px rgba(197, 160, 89, 0.2);
        }

        .contact-card:hover .icon-box {
            background: var(--luxury-gold);
            color: #000;
            box-shadow: 0 0 25px var(--luxury-gold);
        }

        .btn-luxury-contact {
            border: 1px solid var(--luxury-gold);
            color: var(--luxury-gold);
            background: transparent;
            border-radius: 0;
            padding: 10px 25px;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-decoration: none;
            display: inline-block;
            transition: 0.4s;
            width: 100%;
            margin-top: 15px;
        }

        .btn-luxury-contact:hover {
            background: var(--luxury-gold);
            color: #000;
            box-shadow: 0 0 20px var(--luxury-gold);
        }

        .gold-line {
            width: 60px; height: 2px; background: var(--luxury-gold); margin: 20px auto;
        }
    </style>
</head>
<body>

<div class="bg-animate">
    <div class="light-blob"></div>
</div>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">ARS <span style="font-weight:300">SHOP</span></a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link text-white-50" href="dashboard.php"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
        </div>
    </div>
</nav>

<div class="container my-5 pt-5">
    <div class="text-center mb-5">
        <h5 style="color: var(--luxury-gold); letter-spacing: 5px; font-size: 0.7rem;" class="mb-3">LAYANAN PERSONAL</h5>
        <h1 class="display-4 fw-bold">Concierge Service</h1>
        <div class="gold-line"></div>
        <p class="text-white-50 mx-auto" style="max-width: 600px;">Kami siap memberikan bantuan personal untuk setiap kebutuhan belanja Anda. Silakan hubungi tim kami melalui media pilihan Anda.</p>
    </div>

    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="contact-card">
                <div class="icon-box"><i class="bi bi-whatsapp"></i></div>
                <h5 class="mb-2">WhatsApp</h5>
                <p class="small text-white-50 mb-4">+62 857 7082 5359</p>
                <a href="https://wa.me/6285770825359" target="_blank" class="btn-luxury-contact">Chat Sekarang</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="contact-card">
                <div class="icon-box"><i class="bi bi-instagram"></i></div>
                <h5 class="mb-2">Instagram</h5>
                <p class="small text-white-50 mb-4">@rfkiardnsyah_</p>
                <a href="https://instagram.com/rfkiardnsyah_" target="_blank" class="btn-luxury-contact">Kunjungi Profil</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="contact-card">
                <div class="icon-box"><i class="bi bi-envelope"></i></div>
                <h5 class="mb-2">Email Official</h5>
                <p class="small text-white-50 mb-4">ciciprifki@gmail.com</p>
                <a href="mailto:ciciprifki@gmail.com" class="btn-luxury-contact">Kirim Pesan</a>
            </div>
        </div>
    </div>
</div>

<footer class="py-5 mt-5 text-center border-top border-secondary opacity-50">
    <div class="container small">
        <p style="letter-spacing: 2px;">© 2026 ARS SHOP LUXURY RETAIL GROUP</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>