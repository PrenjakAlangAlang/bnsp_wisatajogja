<?php
session_start();
require_once '../../app/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$db = new Database();
$total_articles = $db->conn->query("SELECT COUNT(*) as total FROM articles")->fetch_assoc()['total'];
$total_users = $db->conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Wisata Jogja</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Wisata Jogja - Admin</div>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="articles.php">Kelola Artikel</a></li>
                <li><a href="profil.php">Profil</a></li>
                <li><a href="contacts.php">Pesan Pengguna</a></li>
                <li><a href="../../app/auth.php?logout=1">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <?php echo $_SESSION['username']; ?>!</p>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_articles; ?></div>
                <div>Total Artikel</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_users; ?></div>
                <div>Total Pengguna</div>
            </div>
        </div>

        <div style="margin-top: 2rem;">
            <h2>Semua Artikel</h2>
            <div class="articles-grid">
                <?php
                // Tampilkan semua artikel di dashboard admin
                $articles = getArticles();
                if ($articles->num_rows > 0) {
                    while($article = $articles->fetch_assoc()) {
                        echo "
                        <div class='article-card'>
                            <div class='article-image'>
                                " . ($article['image'] ? "<img src='../../uploads/{$article['image']}' alt='{$article['title']}' style='width:100%;height:100%;object-fit:cover;'>" : 'Gambar Wisata') . "
                            </div>
                            <div class='article-content'>
                                <h3>{$article['title']}</h3>
                                <div class='article-meta'>
                                    <span>{$article['location']} • {$article['category']} • Oleh: {$article['author']}</span>
                                </div>
                                <p>" . substr($article['content'], 0, 100) . "...</p>
                                <a href='articles.php?action=edit&id={$article['id']}' class='read-more'>Edit Artikel</a>
                            </div>
                        </div>";
                    }
                } else {
                    echo "<p>Belum ada artikel wisata.</p>";
                }
                ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>