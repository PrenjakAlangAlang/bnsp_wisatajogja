<?php
require_once '../app/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Jogja - Beranda</title>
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

    <section class="hero">
        <div class="hero-content">
            <h1>Selamat Datang di Wisata Jogja</h1>
            <p>Temukan keindahan dan pesona Yogyakarta melalui artikel wisata kami</p>
        </div>
    </section>

    <main class="container">
        <h2>Artikel Wisata Terbaru</h2>
        <div class="articles-grid">
            <?php
            $articles = getArticles(3);
            if ($articles->num_rows > 0) {
                while($article = $articles->fetch_assoc()) {
                    echo "
                    <div class='article-card'>
                        <div class='article-image'>
                            " . ($article['image'] ? "<img src='../uploads/{$article['image']}' alt='{$article['title']}' style='width:100%;height:100%;object-fit:cover;'>" : 'Gambar Wisata') . "
                        </div>
                        <div class='article-content'>
                            <h3>{$article['title']}</h3>
                            <div class='article-meta'>
                                <span>{$article['location']} • {$article['category']} • Oleh: {$article['author']}</span>
                            </div>
                            <p>" . substr($article['content'], 0, 100) . "...</p>
                            <a href='articles.php?id={$article['id']}' class='read-more'>Baca Selengkapnya</a>
                        </div>
                    </div>";
                }
            } else {
                echo "<p>Belum ada artikel wisata.</p>";
            }
            ?>
            
        </div>
        <a href='articles.php' class='read-more2'>Baca Artikel Lainnya</a>
    </main>

    <footer>
        <p>&copy; 2025 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>