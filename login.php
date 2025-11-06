<?php
// Mulai session di paling atas 
session_start();

// (Poin 6) - Jika sudah login, lempar ke dashboard
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}

// (Poin 5) - Siapkan pesan error
$error_message = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == 1) {
        $error_message = "Password yang dimasukkan salah";
    } elseif ($_GET['error'] == 2) {
        $error_message = "Username tidak terdaftar";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        HEADER
    </header>

    <div class="content">
        <div class="login-container">
            <h2>Login</h2>
            
            <?php if (!empty($error_message)): ?>
                <p style="color: red; text-align: center;"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <form action="ceklogin.php" method="POST">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
                
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                
                <input type="submit" value="Login">
            </form>
        </div>
    </div>

    <footer class="footer">
        FOOTER
    </footer>
</body>
</html>