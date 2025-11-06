<?php
// (Poin 6) - Ini adalah bagian terpenting untuk proteksi halaman
session_start();

// Cek apakah session 'username' ada [cite: 173]
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    // Jika tidak ada, paksa kembali ke login.php [cite: 175]
    echo "<script>alert('Anda harus login terlebih dahulu')</script>";
    echo "<meta http-equiv='refresh' content='0;url=login.php'>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <span>Dashboard</span>
        <span style="float: right;">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </header>

    <div class="container">
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="makanan_khas.php">Makanan Khas</a></li>
                    <li><a href="logout.php">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <main class="content-main">
            <h3>Anda telah berhasil login</h3>
            <p>Selamat datang di halaman dashboard, <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>
        </main>
    </div>

    <footer class="footer">
        FOOTER
    </footer>
</body>
</html>