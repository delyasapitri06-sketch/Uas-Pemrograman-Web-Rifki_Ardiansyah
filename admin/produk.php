<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

// Proteksi Admin
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}

// Logika Tambah Produk
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = $_POST['harga'];
    $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $nama_file = $_FILES['foto']['name'];
    $source = $_FILES['foto']['tmp_name'];
    $folder = '../assets/images/';
    
    // Pastikan folder ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if (move_uploaded_file($source, $folder . $nama_file)) {
        mysqli_query($conn, "INSERT INTO products (nama_produk, harga, foto, deskripsi) 
                             VALUES ('$nama', '$harga', '$nama_file', '$desc')");
        echo "<script>alert('Produk berhasil ditambah!'); window.location='produk.php';</script>";
    }
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | ARS CORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --admin-blue: #3498db;
            --admin-dark: #050505;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --header-blue: #255eb3;
        }

        body { 
            background-color: var(--admin-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #fff;
            background: radial-gradient(circle at top right, #0a1e3d 0%, #050505 100%);
            min-height: 100vh;
        }

        h1, h2, h5, .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 2px; }

        .navbar {
            background: rgba(10, 10, 10, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(52, 152, 219, 0.3);
            padding: 1rem 0;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 25px;
        }

        /* Form Styling */
        .form-control {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            color: #fff;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--admin-blue);
            box-shadow: 0 0 10px rgba(52, 152, 219, 0.3);
            color: #fff;
        }

        /* Table Styling */
        .table-container {
            background: var(--glass-bg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }
        .table { color: #fff; margin-bottom: 0; vertical-align: middle; }
        .table thead { background: var(--header-blue); }
        .table thead th { 
            border: none; 
            color: #fff; 
            text-transform: uppercase; 
            font-size: 0.8rem; 
            letter-spacing: 2px;
            padding: 15px;
        }
        .table td { border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding: 15px; background: transparent !important; }

        /* Action Buttons */
        .btn-edit-luxury {
            border: 1px solid var(--admin-blue);
            color: var(--admin-blue);
            background: rgba(52, 152, 219, 0.1);
            font-size: 0.7rem;
            letter-spacing: 1px;
            transition: 0.3s;
            padding: 6px 14px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-edit-luxury:hover {
            background: var(--admin-blue);
            color: #fff;
            box-shadow: 0 0 10px rgba(52, 152, 219, 0.5);
        }

        .btn-delete-luxury {
            border: 1px solid #e74c3c;
            color: #e74c3c;
            background: rgba(231, 76, 60, 0.1);
            font-size: 0.7rem;
            letter-spacing: 1px;
            transition: 0.3s;
            padding: 6px 14px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-delete-luxury:hover {
            background: #e74c3c;
            color: #fff;
            box-shadow: 0 0 10px rgba(231, 76, 60, 0.5);
        }

        .img-prod {
            width: 65px; height: 65px;
            object-fit: cover;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .btn-publish {
            background: var(--admin-blue);
            color: #fff; border: none; border-radius: 0;
            font-weight: 600; text-transform: uppercase; letter-spacing: 1px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">ARS <span style="color: var(--admin-blue); font-weight: 300;">CORE</span></a>
        <div class="ms-auto">
            <a href="index.php" class="text-white-50 text-decoration-none small me-4">DASHBOARD</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-0">LOGOUT</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="glass-card">
                <h5 class="mb-4 text-uppercase">Tambah Produk</h5>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="small text-white-50">Nama Koleksi</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-white-50">Harga (IDR)</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-white-50">Foto</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-4">
                        <label class="small text-white-50">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-publish w-100 py-2">Publish Product</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <h5 class="mb-4 text-uppercase">Daftar Inventaris</h5>
            <div class="table-container shadow-lg">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Info Produk</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($p = mysqli_fetch_assoc($products)): ?>
                            <tr>
                                <td style="width: 100px;">
                                    <img src="../assets/images/<?= $p['foto'] ?>" class="img-prod">
                                </td>
                                <td>
                                    <div class="fw-bold text-uppercase mb-1"><?= $p['nama_produk'] ?></div>
                                    <div class="small" style="color: var(--admin-blue)">IDR <?= number_format($p['harga'], 0, ',', '.') ?></div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="edit_produk.php?id=<?= $p['id'] ?>" class="btn-edit-luxury">
                                            <i class="bi bi-pencil-square me-1"></i> EDIT
                                        </a>
                                        <a href="hapus_produk.php?id=<?= $p['id'] ?>" class="btn-delete-luxury" onclick="return confirm('Hapus produk?')">
                                            <i class="bi bi-trash me-1"></i> HAPUS
                                        </a>
                                    </div>
                                </td>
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