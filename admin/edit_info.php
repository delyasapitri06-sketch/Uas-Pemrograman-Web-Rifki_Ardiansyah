<?php
session_start();
include '../config/config.php';

if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

// 1. Ambil data saat ini
$query = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id = 1");
$data = mysqli_fetch_assoc($query);

// 2. Proses Update
if (isset($_POST['update'])) {
    $tentang = mysqli_real_escape_string($conn, $_POST['tentang']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);

    $save = mysqli_query($conn, "UPDATE pengaturan SET konten = '$tentang', kontak_info = '$kontak' WHERE id = 1");

    if ($save) {
        echo "<script>alert('Informasi diperbarui!'); window.location='edit_info.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tentang & Kontak | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #050a14; color: #fff; font-family: 'Montserrat', sans-serif; }
        .glass-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; }
        .form-control { background: #000; color: #fff; border: 1px solid #3498db; }
        .form-control:focus { background: #111; color: #fff; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4" style="color: #3498db;">PENGATURAN TOKO</h2>
            <div class="glass-card">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tentang Kami</label>
                        <textarea name="tentang" class="form-control" rows="6"><?= $data['konten'] ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Kontak & Alamat</label>
                        <textarea name="kontak" class="form-control" rows="3"><?= $data['kontak_info'] ?></textarea>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary px-5 fw-bold">SIMPAN PERUBAHAN</button>
                    <a href="index.php" class="btn btn-outline-light ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>