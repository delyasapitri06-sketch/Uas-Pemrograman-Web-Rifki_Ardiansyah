<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-bottom: 3px solid #ffc107; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🚀 E-SHOP PRO</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cara_order.php">Cara Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kontak.php">Kontak</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-warning btn-sm text-dark fw-bold rounded-pill px-3" href="keranjang.php">
                        🛒 Keranjang (<?= isset($_SESSION['keranjang']) ? count($_SESSION['keranjang']) : 0 ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger fw-bold ms-lg-2" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>