<?php
require_once '../app/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Wisata - Wisata Jogja</title>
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
        <?php
        if (isset($_GET['id'])) {
            // Tampilkan artikel detail
            $article = getArticleById($_GET['id']);
            if ($article) {
                echo "
                <article>
                    <h1>{$article['title']}</h1>
                    <div class='article-meta'>
                        <span>Lokasi: {$article['location']} • Kategori: {$article['category']} • 
                        Ditulis pada: " . date('d M Y', strtotime($article['created_at'])) . " • Oleh: {$article['author']}</span>
                    </div>
                    " . ($article['image'] ? "<div style='margin: 2rem 0;'><img src='../uploads/{$article['image']}' alt='{$article['title']}' style='width:100%;max-height:400px;object-fit:cover;border-radius:10px;'></div>" : "") . "
                    <div style='line-height: 1.8; font-size: 1.1rem;'>
                        {$article['content']}
                    </div>
                </article>
                <div style='margin-top: 2rem;'>
                    <a href='articles.php' class='btn'>Kembali ke Daftar Artikel</a>
                    <a href='contact.php?article_id={$article['id']}' class='btn' style='background:#6c757d;margin-left:0.5rem;'>Hubungi tentang artikel ini</a>
                </div>";
            } else {
                echo "<p>Artikel tidak ditemukan.</p>";
            }
        } else {
            // Tampilkan daftar artikel
            echo "<h1>Semua Artikel Wisata</h1>";
            echo "<div class='articles-grid'>";
            
            $articles = getArticles();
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
                            <p>" . substr($article['content'], 0, 150) . "...</p>
                            <a href='articles.php?id={$article['id']}' class='read-more'>Baca Selengkapnya</a>
                        </div>
                    </div>";
                }
            } else {
                echo "<p>Belum ada artikel wisata.</p>";
            }
            echo "</div>";
        }
        ?>
    </main>

    <footer>
        <p>&copy; 2024 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>