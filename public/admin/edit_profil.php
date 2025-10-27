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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if ($password) {
        $sql = "UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?";
        $stmt = $db->conn->prepare($sql);
        $stmt->bind_param("sssi", $username, $email, $password, $user_id);
    } else {
        $sql = "UPDATE users SET username = ?, email = ? WHERE id = ?";
        $stmt = $db->conn->prepare($sql);
        $stmt->bind_param("ssi", $username, $email, $user_id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['username'] = $username;
        header('Location: profil.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Wisata Jogja</title>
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
        <h1>Edit Profil</h1>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?php echo $user['username']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password Baru (kosongkan jika tidak ingin mengubah):</label>
                    <input type="password" id="password" name="password">
                </div>
                
                <button type="submit" class="btn">Update Profil</button>
                <a href="profil.php" class="btn" style="background: #6c757d;">Batal</a>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Wisata Jogja. All rights reserved.</p>
    </footer>
</body>
</html>