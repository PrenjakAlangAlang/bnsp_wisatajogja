<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Basic validation
    if ($name === '' || $email === '' || $message === '') {
        header('Location: ../public/contact.php?error=1');
        exit;
    }

    // Optional relations
    $article_id = isset($_POST['article_id']) ? (int)$_POST['article_id'] : null;
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : null;

    if ($article_id || $user_id) {
        $ok = addContactWithRelation($name, $email, $message, $article_id, $user_id);
    } else {
        $ok = addContact($name, $email, $message);
    }

    if ($ok) {
        header('Location: ../public/contact.php?success=1');
        exit;
    } else {
        header('Location: ../public/contact.php?error=1');
        exit;
    }
}

// For non-POST requests, redirect to contact page
header('Location: ../public/contact.php');
exit;
