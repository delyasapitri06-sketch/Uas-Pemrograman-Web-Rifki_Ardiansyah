<?php
session_start();
include '../config/config.php';

if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$id_produk = $_GET['id'];
$ambil = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id_produk'");
$p = mysqli_fetch_assoc($ambil);

if (!$p) { echo "<script>location='dashboard.php';</script>"; exit; }

// Proses Simpan Rating
if (isset($_POST['submit_rating'])) {
    $id_user = is_array($_SESSION['user']) ? $_SESSION['user']['id'] : 1; // Sesuaikan session user Anda
    $star = $_POST['rating'];
    $msg = $_POST['komentar'];
    $tgl = date("Y-m-d H:i:s");

    mysqli_query($conn, "INSERT INTO ratings (id_produk, id_user, bintang, komentar, tanggal) 
                         VALUES ('$id_produk', '$id_user', '$star', '$msg', '$tgl')");
    echo "<script>alert('Terima kasih atas ulasan Anda!'); location='detail_produk.php?id=$id_produk';</script>";
}

// Hitung Rata-rata Rating
$q_avg = mysqli_query($conn, "SELECT AVG(bintang) as rata FROM ratings WHERE id_produk = '$id_produk'");
$res_avg = mysqli_fetch_assoc($q_avg);
$rata_rata = round($res_avg['rata'], 1);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $p['nama_produk'] ?> | aRs Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --luxury-gold: #c5a059; --luxury-dark: #0a0a0a; }
        body { background: var(--luxury-dark); color: white; font-family: 'Montserrat', sans-serif; }
        .product-img { border: 1px solid rgba(197, 160, 89, 0.3); width: 100%; object-fit: cover; }
        .text-gold { color: var(--luxury-gold); }
        .btn-buy { background: var(--luxury-gold); color: black; border-radius: 0; font-weight: bold; }
        .rating-star { color: #555; cursor: pointer; font-size: 1.5rem; transition: 0.2s; }
        .rating-star.active { color: var(--luxury-gold); }
        .review-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); padding: 15px; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container py-5">
    <a href="dashboard.php" class="btn btn-outline-light btn-sm mb-4 rounded-0">← Kembali ke Koleksi</a>
    
    <div class="row g-5">
        <div class="col-md-6">
            <img src="../assets/images/<?= $p['foto'] ?>" class="product-img" alt="">
        </div>
        <div class="col-md-6">
            <h5 class="text-uppercase text-gold mb-1" style="letter-spacing: 3px;">Luxury Item</h5>
            <h1 class="display-5 mb-3" style="font-family: 'Marcellus';"><?= $p['nama_produk'] ?></h1>
            
            <div class="d-flex align-items-center mb-4">
                <div class="text-gold me-2">
                    <?php for($i=1; $i<=5; $i++) echo ($i <= $rata_rata) ? '★' : '☆'; ?>
                </div>
                <span class="small text-white-50">(<?= $rata_rata ?> / 5.0 Rating)</span>
            </div>

            <h3 class="price-tag mb-4 text-gold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></h3>
            <p class="text-white-50 mb-5"><?= $p['deskripsi'] ?? 'Produk eksklusif dengan kualitas terbaik dari aRs Shop Luxury Retail Group.' ?></p>
            
            <a href="dashboard.php?beli=<?= $p['id'] ?>" class="btn btn-buy px-5 py-3 w-100">TAMBAHKAN KE TAS BELANJA</a>
        </div>
    </div>

    <hr class="my-5 border-secondary">

    <div class="row">
        <div class="col-md-6">
            <h4 class="mb-4" style="font-family: 'Marcellus';">Berikan Ulasan</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="d-block mb-2 small">Rating Anda:</label>
                    <div id="star-input">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <i class="bi bi-star-fill rating-star" data-value="<?= $i ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="rating" id="rating_value" value="5">
                </div>
                <div class="mb-3">
                    <textarea name="komentar" class="form-control bg-transparent text-white border-secondary rounded-0" rows="3" placeholder="Tulis pendapat Anda..." required></textarea>
                </div>
                <button type="submit" name="submit_rating" class="btn btn-outline-gold text-gold border-gold rounded-0">Kirim Ulasan</button>
            </form>
        </div>
        <div class="col-md-6 mt-5 mt-md-0">
            <h4 class="mb-4" style="font-family: 'Marcellus';">Ulasan Pelanggan</h4>
            <?php
            $q_review = mysqli_query($conn, "SELECT ratings.*, users.nama FROM ratings JOIN users ON ratings.id_user = users.id WHERE id_produk = '$id_produk' ORDER BY tanggal DESC");
            if(mysqli_num_rows($q_review) > 0):
                while($rev = mysqli_fetch_assoc($q_review)):
            ?>
                <div class="review-card">
                    <div class="d-flex justify-content-between">
                        <strong><?= $rev['nama'] ?></strong>
                        <span class="text-gold"><?= str_repeat('★', $rev['bintang']) ?></span>
                    </div>
                    <p class="small text-white-50 mt-2 mb-0"><?= $rev['komentar'] ?></p>
                    <small style="font-size: 10px;" class="text-muted"><?= date('d M Y', strtotime($rev['tanggal'])) ?></small>
                </div>
            <?php endwhile; else: ?>
                <p class="text-white-50 small">Belum ada ulasan untuk produk ini.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    const stars = document.querySelectorAll('.rating-star');
    const input = document.getElementById('rating_value');

    stars.forEach(star => {
        star.addEventListener('click', () => {
            const val = star.getAttribute('data-value');
            input.value = val;
            stars.forEach(s => {
                s.classList.toggle('active', s.getAttribute('data-value') <= val);
            });
        });
    });
</script>
</body>
</html>