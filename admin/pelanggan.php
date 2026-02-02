<?php
session_start();
include dirname(__DIR__) . '/config/config.php';

if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}

$query = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Pelanggan | ARS CORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --admin-blue: #3498db;
            --admin-dark: #050a14;
            --danger: #e74c3c;
        }

        body { 
            background-color: var(--admin-dark); 
            font-family: 'Montserrat', sans-serif;
            color: #ffffff;
            background: radial-gradient(circle at top right, #0a1e3d 0%, #050a14 100%);
            min-height: 100vh;
        }

        .navbar {
            background: rgba(0, 0, 0, 0.9) !important;
            backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--admin-blue);
            padding: 1rem 0;
        }

        .navbar-brand { font-family: 'Marcellus', serif; letter-spacing: 2px; }

        /* Container & Table Styling */
        .table-container {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            margin-top: 30px;
        }

        .table { margin-bottom: 0; vertical-align: middle; border-collapse: separate; border-spacing: 0; }

        /* Header Putih Tulisan Hitam Pekat */
        .table thead { background-color: #ffffff !important; }
        .table thead th { 
            color: #000000 !important; 
            font-weight: 900; 
            text-transform: uppercase; 
            font-size: 0.8rem; 
            letter-spacing: 2px; 
            padding: 22px 20px;
            border: none;
        }

        /* Body Tabel */
        .table tbody td { 
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background: transparent !important;
            color: #ffffff;
        }

        .user-info .name { font-weight: 700; font-size: 1.05rem; display: block; margin-bottom: 4px; }
        .user-info .id-tag { font-size: 0.7rem; color: var(--admin-blue); font-weight: 600; letter-spacing: 1px; }

        .email-text { color: rgba(255,255,255,0.7); font-size: 0.9rem; }
        .telp-text { color: rgba(255,255,255,0.6); font-size: 0.9rem; }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid var(--admin-blue);
            color: var(--admin-blue);
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(52, 152, 219, 0.05);
        }

        /* Tombol Hapus Modern */
        .btn-hapus {
            color: var(--danger);
            text-decoration: none;
            font-weight: 800;
            font-size: 0.7rem;
            letter-spacing: 1px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }
        .btn-hapus:hover { color: #ff5e4d; transform: translateX(-3px); }
        .btn-hapus i { font-size: 1rem; }

    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">ARS <span style="color: var(--admin-blue); font-weight: 300;">CORE</span></a>
        <div class="ms-auto">
            <a href="index.php" class="text-white text-decoration-none small me-4 fw-bold">DASHBOARD</a>
            <a href="pesanan.php" class="text-white text-decoration-none small me-4 fw-bold">PESANAN</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-0 px-3 fw-bold">LOGOUT</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="mb-4">
        <h4 style="font-family: 'Marcellus', serif; letter-spacing: 2px;">DATABASE PELANGGAN</h4>
        <p class="text-white-50 small">Manajemen data profil dan informasi kontak pelanggan terdaftar.</p>
    </div>

    <div class="table-container shadow-lg">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 25%;">Nama Lengkap</th>
                        <th style="width: 25%;">Email</th>
                        <th style="width: 20%;">Telepon</th>
                        <th style="width: 15%;">Status</th>
                        <th style="width: 15%;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <div class="user-info">
                                    <span class="name"><?= htmlspecialchars($user['nama'] ?? $user['username'] ?? 'No Name') ?></span>
                                    <span class="id-tag">ID: #USR-<?= $user['id'] ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="email-text">
                                    <?= isset($user['email']) ? htmlspecialchars($user['email']) : '<i class="text-white-50 opacity-50">- No Email -</i>' ?>
                                </span>
                            </td>
                            <td>
                                <span class="telp-text"><?= $user['telepon'] ?? '-' ?></span>
                            </td>
                            <td>
                                <span class="status-badge">Active Member</span>
                            </td>
                            <td class="text-end">
                                <a href="hapus_pelanggan.php?id=<?= $user['id'] ?>" class="btn-hapus" onclick="return confirm('Hapus data pelanggan ini secara permanen?')">
                                    HAPUS <i class="bi bi-trash3-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-white-50">Belum ada pelanggan terdaftar dalam database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>