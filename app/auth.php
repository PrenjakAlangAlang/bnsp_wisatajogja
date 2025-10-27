<?php
session_start();
require_once __DIR__ . '/db.php';

function login($username, $password) {
    $db = new Database();
    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        return true;
    }
    return false;
}

function logout() {
    session_destroy();
    header('Location: ../public/login.php');
    exit;
}

function register($username, $password, $email) {
    $db = new Database();
    $sql = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("sss", $username, $password, $email);
    return $stmt->execute();
}
if (isset($_GET['logout'])) {
    logout();
}
?>