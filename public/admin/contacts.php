<?php
session_start();
require_once '../../app/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    deleteContact((int)$_POST['delete_id']);
    header('Location: contacts.php?deleted=1');
    exit;
}

$contacts = getContacts();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin - Wisata Jogja</title>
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
        <h1>Daftar Pesan Kontak</h1>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">Pesan berhasil dihapus.</div>
        <?php endif; ?>

        <div class="table">
            <table style="width:100%;">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Artikel</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($contacts && $contacts->num_rows > 0): ?>
                        <?php while($c = $contacts->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($c['name']); ?></td>
                                <td><?php echo htmlspecialchars($c['email']); ?></td>
                                <td><?php if (!empty($c['article_id']) && !empty($c['article_title'])): ?>
                                    <a href="../articles.php?id=<?php echo intval($c['article_id']); ?>"><?php echo htmlspecialchars($c['article_title']); ?></a>
                                    <?php else: ?>-
                                    <?php endif; ?></td>
                                <td><?php echo nl2br(htmlspecialchars($c['message'])); ?></td>
                                <td><?php echo $c['created_at']; ?></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Hapus pesan ini?');">
                                        <input type="hidden" name="delete_id" value="<?php echo $c['id']; ?>">
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">Belum ada pesan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>
