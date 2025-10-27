<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    
    if (register($username, $password, $email)) {
        header('Location: ../public/login.php?success=1');
        exit;
    } else {
        header('Location: ../public/register.php?error=1');
        exit;
    }
}
?>