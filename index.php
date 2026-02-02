<?php
// Di bagian atas file index.php user
include 'config/config.php';
$query_info = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id = 1");
$info = mysqli_fetch_assoc($query_info);
?>

<section id="about">
    <h3>Tentang Kami</h3>
    <p><?= nl2br($info['konten']) ?></p>
</section>

<section id="contact">
    <h3>Hubungi Kami</h3>
    <p><?= nl2br($info['kontak_info']) ?></p>
</section>