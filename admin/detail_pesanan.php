<?php
session_start();
// Menghubungkan ke database
include dirname(__DIR__) . '/config/config.php';

// Proteksi Admin: Hanya yang sudah login bisa akses
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}

// 1. Inisialisasi Variabel Awal (Mencegah Warning Undefined)
$id_order = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
$detail = null;
$user = ['nama' => 'Guest', 'email' => '-', 'telepon' => '-'];
$items = [];

if (!empty($id_order)) {
    // 2. Logika Update Status Pesanan
    if (isset($_POST['update_status'])) {
        $status_baru = $_POST['status'];
        mysqli_query($conn, "UPDATE orders SET status='$status_baru' WHERE id='$id_order'");
        echo "<script>alert('Status Berhasil Diperbarui!'); window.location='detail_pesanan.php?id=$id_order';</script>";
    }

    // 3. Ambil Data Utama Pesanan
    $query_order = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id_order'");
    $detail = mysqli_fetch_assoc($query_order);

    if ($detail) {
        // 4. Ambil Data Pelanggan (Cari kolom ID user yang mungkin berbeda nama)
        $uid = $detail['id_user'] ?? $detail['user_id'] ?? $detail['id_pelanggan'] ?? 0;
        $query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$uid'");
        if ($query_user && mysqli_num_rows($query_user) > 0) {
            $user = mysqli_fetch_assoc($query_user);
        }

        // 5. Logika Cerdas Ambil Rincian Produk
        // Kita cek dulu kolom apa saja yang ada di tabel order_items
        $res_cols = mysqli_query($conn, "SHOW COLUMNS FROM order_items");
        $target_col = '';
        if ($res_cols) {
            $possible_cols = ['id_order', 'order_id', 'id_pesanan', 'id_checkout'];
            while($col = mysqli_fetch_assoc($res_cols)) {
                if (in_array($col['Field'], $possible_cols)) {
                    $target_col = $col['Field'];
                    break;
                }
            }
        }

        // Jika kolom ketemu, ambil datanya. Jika tidak, coba paksa ke 'id_order'
        $final_col = !empty($target_col) ? $target_col : 'id_order';
        $items = mysqli_query($conn, "SELECT * FROM order_items WHERE $final_col = '$id_order'");
    }
}

// Jika ID tidak ada atau pesanan tidak ketemu
if (!$detail) {
    die("<script>alert('Pesanan tidak ditemukan!'); window.location='pesanan.php';</script>");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Invoice #<?= $id_order ?> | ARS CORE</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root { --blue: #3498db; --dark: #050a14; --gold: #d4af37; --glass: rgba(255, 255, 255, 0.03); }
        body { 
            background: radial-gradient(circle at top right, #0a1e3d 0%, #050a14 100%);
            font-family: 'Montserrat', sans-serif; color: #fff; min-height: 100vh;
        }
        .navbar { background: rgba(0,0,0,0.8); border-bottom: 2px solid var(--blue); backdrop-filter: blur(10px); }
        .glass-card { 
            background: var(--glass); border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px; padding: 30px; margin-bottom: 20px;
        }
        
        /* Header Tabel Putih Teks Hitam Pekat */
        .table thead { background-color: #ffffff !important; }
        .table thead th { 
            color: #000 !important; font-weight: 900; text-transform: uppercase; 
            font-size: 0.75rem; letter-spacing: 1px; padding: 15px; border: none;
        }
        .table tbody td { color: #fff; border-bottom: 1px solid rgba(255,255,255,0.05); padding: 15px; vertical-align: middle; }
        
        .info-label { color: var(--blue); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; margin-bottom: 5px; }
        .info-value { font-weight: 600; font-size: 1.1rem; margin-bottom: 20px; color: #eee; }
        
        .btn-nav {
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff; font-size: 0.7rem; font-weight: 700; padding: 10px 20px;
            text-decoration: none; border-radius: 5px; transition: 0.3s;
        }
        .btn-nav:hover { background: var(--blue); border-color: var(--blue); color: #fff; }
        
        .status-badge {
            padding: 5px 12px; font-weight: 800; border-radius: 4px; text-transform: uppercase; font-size: 0.65rem; border: 1px solid;
        }
        .status-pending { color: #f1c40f; border-color: #f1c40f; }
        .status-proses { color: #3498db; border-color: #3498db; }
        .status-selesai { color: #2ecc71; border-color: #2ecc71; }
    </style>
</head>
<body>

<nav class="navbar sticky-top mb-5 py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold text-white m-0" href="index.php" style="font-family: 'Marcellus';">
            ARS <span style="color: var(--blue);">CORE</span>
        </a>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn-nav"><i class="bi bi-speedometer2"></i> DASHBOARD</a>
            <a href="pesanan.php" class="btn-nav"><i class="bi bi-cart"></i> LIST PESANAN</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row">
        <div class="col-md-4">
            <div class="glass-card shadow-lg">
                <h6 class="fw-bold mb-4" style="letter-spacing: 1px;">INFORMASI PESANAN</h6>
                
                <div class="info-label">ID Transaksi</div>
                <div class="info-value">#ORD-<?= $detail['id'] ?></div>

                <div class="info-label">Nama Pelanggan</div>
                <div class="info-value"><?= $user['nama'] ?? 'Pelanggan' ?></div>

                <div class="info-label">Kontak</div>
                <div class="info-value" style="font-size: 0.85rem;">
                    <?= $user['email'] ?? '-' ?> <br>
                    <?= $user['telepon'] ?? $user['hp'] ?? '-' ?>
                </div>

                <div class="info-label">Status Saat Ini</div>
                <div class="mb-4">
                    <span class="status-badge status-<?= strtolower($detail['status']) ?>">
                        <?= $detail['status'] ?>
                    </span>
                </div>

                <form method="POST" class="mt-4 pt-3 border-top border-secondary">
                    <label class="info-label">Update Status</label>
                    <select name="status" class="form-select bg-dark text-white border-primary mb-3">
                        <option value="Pending" <?= $detail['status'] == 'Pending' ? 'selected' : '' ?>>Dikemas</option>
                        <option value="Proses" <?= $detail['status'] == 'Proses' ? 'selected' : '' ?>>Proses Pengiriman</option>
                        <option value="Selesai" <?= $detail['status'] == 'Selesai' ? 'selected' : '' ?>>Sampai</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary w-100 fw-bold py-2">SIMPAN PERUBAHAN</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="glass-card p-0 overflow-hidden shadow-lg">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>ITEM PRODUK</th>
                            <th class="text-center">QTY</th>
                            <th class="text-end">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items && mysqli_num_rows($items) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($items)): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-white"><?= $row['nama_produk'] ?? 'Produk' ?></div>
                                    <div class="small opacity-50">Harga Satuan: IDR <?= number_format($row['harga'] ?? 0, 0, ',', '.') ?></div>
                                </td>
                                <td class="text-center fw-bold"><?= $row['jumlah'] ?? $row['qty'] ?? 1 ?></td>
                                <td class="text-end" style="color: var(--gold); font-weight: 700;">
                                    IDR <?= number_format(($row['harga'] ?? 0) * ($row['jumlah'] ?? $row['qty'] ?? 1), 0, ',', '.') ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <i class="bi bi-search d-block mb-3 opacity-20" style="font-size: 3rem;"></i>
                                    <div class="opacity-50">Rincian produk tidak ditemukan di tabel <b>order_items</b>.</div>
                                    <div class="small text-warning mt-2">Cek kembali apakah ID Pesanan sudah terinput di tabel rincian.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot style="background: rgba(0,0,0,0.3);">
                        <tr>
                            <td colspan="2" class="text-end fw-bold p-4">TOTAL YANG HARUS DIBAYAR</td>
                            <td class="text-end fw-bold p-4" style="color: var(--gold); font-size: 1.3rem;">
                                IDR <?= number_format($detail['total_harga'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mt-3 p-3 border border-info border-opacity-25 rounded d-flex align-items-center gap-3" style="background: rgba(0, 255, 255, 0.02);">
                <i class="bi bi-info-circle-fill text-info fs-4"></i>
                <small class="text-info opacity-75">Sistem secara otomatis mendeteksi kolom database Anda untuk menghindari error <i>Unknown Column</i>.</small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>