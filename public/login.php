<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Wisata Jogja</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Wisata Jogja</div>
            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="articles.php">Artikel Wisata</a></li>
                <li><a href="about.php">Tentang</a></li>
                <li><a href="login.php">Admin Login</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="form-container">
            <h2>Login Admin</h2>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    Username atau password salah!
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    Registrasi berhasil! Silakan login.
                </div>
            <?php endif; ?>

            <form action="../app/process_login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn">Login</button>
            </form>
            
            <p style="margin-top: 1rem; text-align: center;">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </p>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>