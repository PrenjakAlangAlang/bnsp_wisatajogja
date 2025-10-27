<?php
require_once '../app/functions.php';
// Ensure session is started early so we can check logged-in user
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Wisata Jogja</title>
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
        <h1>Kontak Kami</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Pesan Anda telah dikirim. Terima kasih!</div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">Terjadi kesalahan. Pastikan semua kolom diisi.</div>
        <?php endif; ?>

        <div class="form-container">
                    <form action="../app/process_contact.php" method="POST">
                <div class="form-group">
                    <label for="name">Nama:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message">Pesan:</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                        <?php if (isset($_GET['article_id'])): ?>
                            <input type="hidden" name="article_id" value="<?php echo intval($_GET['article_id']); ?>">
                        <?php endif; ?>
                        <?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <input type="hidden" name="user_id" value="<?php echo intval($_SESSION['user_id']); ?>">
                        <?php endif; ?>
                <button type="submit" class="btn">Kirim Pesan</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>
