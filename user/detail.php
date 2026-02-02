<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$p = mysqli_fetch_assoc($query);

// Proses Simpan Review
if (isset($_POST['submit_review'])) {
    $user = $_SESSION['user'];
    $rating = $_POST['rating'];
    $komentar = $_POST['komentar'];
    mysqli_query($conn, "INSERT INTO reviews (product_id, username, rating, komentar) VALUES ('$id', '$user', '$rating', '$komentar')");
    echo "<script>location='detail.php?id=$id';</script>";
}

// Ambil Review
$reviews = mysqli_query($conn, "SELECT * FROM reviews WHERE product_id='$id' ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail - <?= $p['nama_produk'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <a href="dashboard.php" class="btn btn-secondary mb-3">← Kembali</a>
        <div class="row bg-white p-4 rounded shadow-sm">
            <div class="col-md-5">
                <img src="../assets/images/<?= $p['foto'] ?>" class="img-fluid rounded">
            </div>
            <div class="col-md-7">
                <h1><?= $p['nama_produk'] ?></h1>
                <h3 class="text-success">Rp <?= number_format($p['harga']) ?></h3>
                <hr>
                <h5>Deskripsi:</h5>
                <p><?= $p['deskripsi'] ?></p>
                <a href="dashboard.php?beli=<?= $p['id'] ?>" class="btn btn-primary btn-lg">Tambah ke Keranjang</a>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6">
                <h4>Berikan Review</h4>
                <form method="POST" class="card p-3">
                    <div class="mb-3">
                        <label>Rating Bintang</label>
                        <select name="rating" class="form-select">
                            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                            <option value="2">⭐⭐ (2)</option>
                            <option value="1">⭐ (1)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Komentar</label>
                        <textarea name="komentar" class="form-control" required></textarea>
                    </div>
                    <button name="submit_review" class="btn btn-dark">Kirim Review</button>
                </form>
            </div>
            <div class="col-md-6">
                <h4>Ulasan Pembeli</h4>
                <?php while($rev = mysqli_fetch_assoc($reviews)): ?>
                    <div class="border-bottom mb-3 pb-2">
                        <strong><?= $rev['username'] ?></strong> 
                        <span class="text-warning"><?= str_repeat('⭐', $rev['rating']) ?></span>
                        <p class="mb-0 text-muted small"><?= $rev['tanggal'] ?></p>
                        <p><?= $rev['komentar'] ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>