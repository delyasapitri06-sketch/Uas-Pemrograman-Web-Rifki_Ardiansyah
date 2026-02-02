<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

// 1. Proteksi Login
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

// 2. Ambil ID dari URL secara aman
$id_order = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// 3. Query Ambil Data Order + Data User (Gunakan LEFT JOIN agar lebih aman)
$query_order = "SELECT orders.*, users.nama, users.email 
                FROM orders 
                LEFT JOIN users ON orders.id_user = users.id 
                WHERE orders.id = '$id_order'";
$res_order = mysqli_query($conn, $query_order);
$order = mysqli_fetch_assoc($res_order);

// 4. CEK: Jika data tidak ditemukan, jangan teruskan (agar tidak error 1970)
if (!$order) {
    die("<div style='color:white; background:#0a0a0a; height:100vh; display:flex; justify-content:center; align-items:center; font-family:sans-serif;'>
            <div style='text-align:center;'>
                <h2>Nota Tidak Ditemukan</h2>
                <p>ID Pesanan #$id_order tidak terdaftar di database.</p>
                <a href='riwayat.php' style='color:#c5a059;'>Kembali ke Riwayat</a>
            </div>
         </div>");
}

// 5. Ambil Rincian Barang
$query_items = "SELECT order_items.*, products.nama_produk, products.harga 
                FROM order_items 
                JOIN products ON order_items.id_produk = products.id 
                WHERE order_items.id_order = '$id_order'";
$items = mysqli_query($conn, $query_items);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $id_order ?> | aRs Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root { --gold: #c5a059; --dark: #0a0a0a; }
        body { background: #f4f4f4; font-family: 'Montserrat', sans-serif; }
        .receipt-box { background: white; max-width: 800px; margin: 40px auto; padding: 40px; border-top: 5px solid var(--gold); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .brand { font-family: 'Marcellus', serif; letter-spacing: 4px; color: var(--dark); }
        .text-gold { color: var(--gold); }
        .table thead { background: #fafafa; }
        @media print { .no-print { display: none; } .receipt-box { box-shadow: none; margin: 0; } }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-dark btn-sm me-2">Cetak Nota</button>
        <a href="riwayat.php" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    <div class="receipt-box">
        <div class="row mb-4">
            <div class="col-6">
                <h2 class="brand mb-0">ARS SHOP</h2>
                <p class="text-muted small text-uppercase">Luxury E-Commerce</p>
            </div>
            <div class="col-6 text-end">
                <h4 class="mb-0">INVOICE</h4>
                <p class="text-gold mb-0">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></p>
            </div>
        </div>

        <hr>

        <div class="row my-4">
            <div class="col-6">
                <p class="text-muted small mb-1">DITAGIHKAN KEPADA:</p>
                <h6 class="fw-bold mb-0"><?= htmlspecialchars($order['nama'] ?? 'Pelanggan') ?></h6>
                <p class="small text-muted"><?= htmlspecialchars($order['email'] ?? '-') ?></p>
            </div>
            <div class="col-6 text-end">
                <p class="text-muted small mb-1">TANGGAL TRANSAKSI:</p>
                <h6 class="fw-bold"><?= date('d F Y', strtotime($order['tanggal'])) ?></h6>
                <span class="badge bg-dark text-uppercase" style="font-size: 10px;"><?= $order['status'] ?></span>
            </div>
        </div>

        <table class="table mt-4">
            <thead>
                <tr class="small text-muted">
                    <th>PRODUK</th>
                    <th class="text-center">QTY</th>
                    <th class="text-end">HARGA</th>
                    <th class="text-end">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $subtotal_all = 0;
                while($item = mysqli_fetch_assoc($items)): 
                    $sub = $item['harga'] * $item['jumlah'];
                    $subtotal_all += $sub;
                ?>
                <tr class="align-middle">
                    <td><span class="fw-bold small text-uppercase"><?= $item['nama_produk'] ?></span></td>
                    <td class="text-center"><?= $item['jumlah'] ?></td>
                    <td class="text-end">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td class="text-end">Rp <?= number_format($sub, 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end text-muted small border-0">Total Harga Produk</td>
                    <td class="text-end fw-bold border-0">Rp <?= number_format($subtotal_all, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end text-muted small border-0">Ongkos Kirim</td>
                    <td class="text-end fw-bold border-0">Rp <?= number_format($order['ongkir'], 0, ',', '.') ?></td>
                </tr>
                <tr class="border-top">
                    <td colspan="3" class="text-end fw-bold py-3">TOTAL BAYAR</td>
                    <td class="text-end fw-bold py-3 text-gold fs-5">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="text-center mt-5 pt-5 opacity-50">
            <p class="small">Terima kasih telah berbelanja produk Luxury kami.</p>
        </div>
    </div>
</div>

</body>
</html>