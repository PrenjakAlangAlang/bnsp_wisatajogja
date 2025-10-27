<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if (login($username, $password)) {
        header('Location: ../public/admin/dashboard.php');
        exit;
    } else {
        header('Location: ../public/login.php?error=1');
        exit;
    }
}
?>