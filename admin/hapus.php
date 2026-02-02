<?php
session_start();
include dirname(__DIR__) . '/config/config.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];
$ambil = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$data = mysqli_fetch_assoc($ambil);

// Hapus file foto dari folder assets
if (file_exists("../assets/images/" . $data['foto'])) {
    unlink("../assets/images/" . $data['foto']);
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM products WHERE id='$id'");

echo "<script>alert('Produk berhasil dihapus!'); window.location='produk.php';</script>";
?>