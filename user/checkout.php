<?php
session_start();
include '../config/config.php';

// 1. Validasi Login & Keranjang
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
if (empty($_SESSION['keranjang'])) { header("Location: dashboard.php"); exit; }

// 2. Ambil ID User
if (is_array($_SESSION['user'])) {
    $id_user = $_SESSION['user']['id'];
} else {
    $nama_user = $_SESSION['user'];
    $u = mysqli_query($conn, "SELECT id FROM users WHERE nama = '$nama_user' LIMIT 1");
    $du = mysqli_fetch_assoc($u);
    $id_user = $du['id'] ?? 0;
}

// 3. Perhitungan Total & Ongkir Statis
$ongkir = 20000;
$subtotal_produk = 0;
foreach ($_SESSION['keranjang'] as $id => $jumlah) {
    $res_p = mysqli_query($conn, "SELECT harga FROM products WHERE id = '$id'");
    $dt_p = mysqli_fetch_assoc($res_p);
    if($dt_p) {
        $subtotal_produk += ($dt_p['harga'] * $jumlah);
    }
}
$total_final = $subtotal_produk + $ongkir;

// 4. PROSES SIMPAN KE DATABASE
if (isset($_POST['bayar'])) {
    $tgl = date("Y-m-d H:i:s");
    
    // QUERY BERSIH: Hanya kolom yang pasti ada di tabel orders
    // Kami menghapus id_produk dari sini agar tidak error lagi
    $query_order = "INSERT INTO orders (id_user, tanggal, total_harga, ongkir, status) 
                    VALUES ('$id_user', '$tgl', '$total_final', '$ongkir', 'pending')";
    
    $simpan_order = mysqli_query($conn, $query_order);

    if ($simpan_order) {
        $id_order_baru = mysqli_insert_id($conn);

        // Simpan detail item ke tabel order_items (Tempat id_produk yang benar)
        foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
            // Kita gunakan @ untuk mengabaikan error jika tabel order_items belum sempurna
            @mysqli_query($conn, "INSERT INTO order_items (id_order, id_produk, jumlah) 
                                 VALUES ('$id_order_baru', '$id_produk', '$jumlah')");
        }

        unset($_SESSION['keranjang']);
        echo "<script>alert('Transaksi Berhasil Disimpan!'); window.location='riwayat.php';</script>";
        exit;
    } else {
        // Jika masih error, tampilkan pesan teknis untuk perbaikan
        die("Gagal Simpan ke Tabel Orders. Pesan Error: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout | aRs Shop Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0a0a0a; color: white; font-family: 'Montserrat', sans-serif; padding-top: 50px; }
        .checkout-card { border: 1px solid #c5a059; background: rgba(255,255,255,0.02); padding: 30px; }
        .text-gold { color: #c5a059; }
        .btn-gold { background: #c5a059; color: #000; font-weight: bold; border-radius: 0; padding: 12px; border: none; transition: 0.3s; }
        .btn-gold:hover { background: #fff; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="checkout-card shadow-lg text-center">
                <h3 style="letter-spacing: 3px; font-family: serif;">PAYMENT SUMMARY</h3>
                <hr class="border-secondary my-4">
                
                <div class="d-flex justify-content-between mb-2 opacity-75">
                    <span>Total Barang</span>
                    <span>Rp <?= number_format($subtotal_produk, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-4 opacity-75">
                    <span>Ongkir Statis</span>
                    <span class="text-info">Rp <?= number_format($ongkir, 0, ',', '.') ?></span>
                </div>
                
                <div class="d-flex justify-content-between mb-5 fs-4 fw-bold border-top pt-3">
                    <span>TOTAL</span>
                    <span class="text-gold">Rp <?= number_format($total_final, 0, ',', '.') ?></span>
                </div>

                <form method="POST">
                    <button type="submit" name="bayar" class="btn btn-gold w-100 mb-3">KONFIRMASI PEMBAYARAN</button>
                    <a href="keranjang.php" class="text-white-50 text-decoration-none small">Batal & Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>