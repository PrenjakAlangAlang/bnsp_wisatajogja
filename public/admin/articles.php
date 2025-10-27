<?php
session_start();
require_once '../../app/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_id'])) {
        deleteArticle($_POST['delete_id']);
        header('Location: articles.php?success=deleted');
        exit;
    } else {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $location = $_POST['location'];
        $category = $_POST['category'];
        $image = null;

        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $upload_dir = '../../uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $image_name = time() . '_' . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
            $image = $image_name;
        }

        if (isset($_POST['article_id'])) {
            // Update existing article
            updateArticle($_POST['article_id'], $title, $content, $location, $category, $image);
            header('Location: articles.php?success=updated');
        } else {
            // Add new article: set author_id from session
            $author_id = $_SESSION['user_id'];
            addArticle($title, $content, $location, $category, $author_id, $image);
            header('Location: articles.php?success=added');
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Artikel - Wisata Jogja</title>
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
        <?php if ($action == 'list'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Kelola Artikel</h1>
                <a href="articles.php?action=add" class="btn btn-success">Tambah Artikel Baru</a>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php
                    switch($_GET['success']) {
                        case 'added': echo "Artikel berhasil ditambahkan!"; break;
                        case 'updated': echo "Artikel berhasil diperbarui!"; break;
                        case 'deleted': echo "Artikel berhasil dihapus!"; break;
                    }
                    ?>
                </div>
            <?php endif; ?>

            <div class="table">
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Author</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $articles = getArticles();
                        if ($articles->num_rows > 0) {
                            while($article = $articles->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?php echo $article['title']; ?></td>
                                    <td><?php echo $article['location']; ?></td>
                                    <td><?php echo $article['category']; ?></td>
                                    <td><?php echo $article['author'] ?? '-'; ?></td>
                                    <td><?php echo date('d M Y', strtotime($article['created_at'])); ?></td>
                                    <td>
                                        <a href="articles.php?action=edit&id=<?php echo $article['id']; ?>" class="btn">Edit</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                                            <input type="hidden" name="delete_id" value="<?php echo $article['id']; ?>">
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align: center;'>Belum ada artikel.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($action == 'add' || $action == 'edit'): ?>
            <h1><?php echo $action == 'add' ? 'Tambah Artikel' : 'Edit Artikel'; ?></h1>
            
            <?php
            $article = null;
            if ($action == 'edit' && $id) {
                $article = getArticleById($id);
                if (!$article) {
                    echo "<p>Artikel tidak ditemukan.</p>";
                    exit;
                }
            }
            ?>

            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <?php if ($action == 'edit'): ?>
                        <input type="hidden" name="article_id" value="<?php echo $article['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="title">Judul Artikel:</label>
                        <input type="text" id="title" name="title" value="<?php echo $article['title'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Konten:</label>
                        <textarea id="content" name="content" required><?php echo $article['content'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Lokasi:</label>
                        <input type="text" id="location" name="location" value="<?php echo $article['location'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Kategori:</label>
                        <input type="text" id="category" name="category" value="<?php echo $article['category'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Gambar:</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <?php if (isset($article['image']) && $article['image']): ?>
                            <p>Gambar saat ini: <?php echo $article['image']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn"><?php echo $action == 'add' ? 'Tambah Artikel' : 'Update Artikel'; ?></button>
                    <a href="articles.php" class="btn" style="background: #6c757d;">Batal</a>
                </form>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>