<?php
session_start();
require_once '../../app/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$db = new Database();
$user_id = $_SESSION['user_id'];
$user = $db->conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - Wisata Jogja</title>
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
        <h1>Profil Admin</h1>
        
        <div class="form-container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 100px; height: 100px; background: #3498db; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <strong>Username:</strong> <?php echo $user['username']; ?>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <strong>Email:</strong> <?php echo $user['email']; ?>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <strong>Bergabung sejak:</strong> <?php echo date('d M Y', strtotime($user['created_at'])); ?>
            </div>
            
            <a href="edit_profil.php" class="btn">Edit Profil</a>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>