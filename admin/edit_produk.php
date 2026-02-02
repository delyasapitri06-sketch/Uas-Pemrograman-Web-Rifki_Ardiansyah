<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

// Proteksi Admin
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}

// 1. Ambil ID dari URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

// 2. Ambil data dari database
$ambil = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$data = mysqli_fetch_assoc($ambil);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='produk.php';</script>";
    exit;
}

// 3. Logika Update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = $_POST['harga'];
    $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $foto_nama = $_FILES['foto']['name'];
    $source = $_FILES['foto']['tmp_name'];
    $folder = '../assets/images/';

    if (!empty($foto_nama)) {
        // Hapus foto lama jika ada
        if (!empty($data['foto']) && file_exists($folder . $data['foto'])) {
            unlink($folder . $data['foto']);
        }
        move_uploaded_file($source, $folder . $foto_nama);
        $query = "UPDATE products SET nama_produk='$nama', harga='$harga', foto='$foto_nama', deskripsi='$desc' WHERE id='$id'";
    } else {
        $query = "UPDATE products SET nama_produk='$nama', harga='$harga', deskripsi='$desc' WHERE id='$id'";
    }

    mysqli_query($conn, $query);
    echo "<script>alert('Data berhasil diperbarui!'); window.location='produk.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item #<?= $id ?> | ARS CORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --admin-blue: #3498db;
            --admin-dark: #050505;
            --glass-bg: rgba(255, 255, 255, 0.03);
        }

        body { 
            background-color: var(--admin-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #fff;
            background: radial-gradient(circle at top right, #0a1e3d 0%, #050505 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        h5 { font-family: 'Marcellus', serif; letter-spacing: 2px; }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 35px;
            width: 100%;
            max-width: 650px;
            margin: auto;
        }

        /* Form Styling */
        .form-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.6);
            margin-bottom: 8px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            color: #fff;
            padding: 12px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--admin-blue);
            box-shadow: 0 0 10px rgba(52, 152, 219, 0.3);
            color: #fff;
        }

        .img-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 1px solid var(--admin-blue);
            padding: 3px;
            background: rgba(255,255,255,0.05);
        }

        .btn-update {
            background: var(--admin-blue);
            color: #fff;
            border: none;
            border-radius: 0;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 30px;
            transition: 0.3s;
        }

        .btn-update:hover {
            background: #2980b9;
            box-shadow: 0 0 15px rgba(52, 152, 219, 0.4);
            color: #fff;
        }

        .btn-back {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 0.8rem;
            transition: 0.3s;
        }

        .btn-back:hover { color: #fff; }

        hr { border-color: rgba(255,255,255,0.1); margin: 25px 0; }
    </style>
</head>
<body>

<div class="container">
    <div class="glass-card shadow-lg">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 text-uppercase">Edit Item <span style="color: var(--admin-blue);">#<?= $data['id']; ?></span></h5>
            <a href="produk.php" class="btn-back"><i class="bi bi-x-lg"></i></a>
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Nama Koleksi</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_produk']; ?>" required>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label class="form-label">Harga (IDR)</label>
                    <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Deskripsi Material</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?= $data['deskripsi']; ?></textarea>
                </div>

                <div class="col-md-12 mb-4">
                    <label class="form-label d-block">Media Saat Ini</label>
                    <div class="d-flex align-items-start gap-3">
                        <?php if(!empty($data['foto'])): ?>
                            <img src="../assets/images/<?= $data['foto']; ?>" class="img-preview mb-2">
                        <?php endif; ?>
                        
                        <div class="flex-grow-1">
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-white-50 mt-2 d-block" style="font-size: 0.65rem;">
                                * Biarkan kosong jika tidak ingin memperbarui gambar.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
                <a href="produk.php" class="btn-back text-uppercase" style="letter-spacing: 1px;">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
                <button type="submit" name="update" class="btn btn-update">
                    Update Collection
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>