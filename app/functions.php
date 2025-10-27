<?php
require_once __DIR__ . '/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get articles with author username (left join users).
 * If $limit provided, limit the number of rows.
 */
function getArticles($limit = null) {
    $db = new Database();
    $sql = "SELECT articles.*, users.username AS author FROM articles LEFT JOIN users ON articles.author_id = users.id ORDER BY articles.created_at DESC";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    $result = $db->conn->query($sql);
    return $result;
}

function getArticleById($id) {
    $db = new Database();
    $sql = "SELECT articles.*, users.username AS author FROM articles LEFT JOIN users ON articles.author_id = users.id WHERE articles.id = ?";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

/**
 * Add article. $author_id should be the id of the user creating the article.
 */
function addArticle($title, $content, $location, $category, $author_id, $image = null) {
    $db = new Database();
    $sql = "INSERT INTO articles (title, content, location, category, author_id, image) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("ssssis", $title, $content, $location, $category, $author_id, $image);
    return $stmt->execute();
}

function updateArticle($id, $title, $content, $location, $category, $image = null) {
    $db = new Database();
    if ($image) {
        $sql = "UPDATE articles SET title=?, content=?, location=?, category=?, image=? WHERE id=?";
        $stmt = $db->conn->prepare($sql);
        $stmt->bind_param("sssssi", $title, $content, $location, $category, $image, $id);
    } else {
        $sql = "UPDATE articles SET title=?, content=?, location=?, category=? WHERE id=?";
        $stmt = $db->conn->prepare($sql);
        $stmt->bind_param("ssssi", $title, $content, $location, $category, $id);
    }
    return $stmt->execute();
}

function deleteArticle($id) {
    $db = new Database();
    $sql = "DELETE FROM articles WHERE id = ?";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

/* ------------------ Contact (public messages) ------------------ */
/**
 * Insert a contact message from public user
 */
function addContact($name, $email, $message) {
    $db = new Database();
    $sql = "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $message);
    return $stmt->execute();
}

/**
 * Get all contact messages (latest first)
 */
// NOTE: getContacts implemented later with related joins to avoid duplication.

/**
 * Delete contact message by id
 */
function deleteContact($id) {
    $db = new Database();
    $sql = "DELETE FROM contacts WHERE id = ?";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

/**
 * Add contact message with optional relations to article and user.
 * article_id and user_id can be null.
 */
function addContactWithRelation($name, $email, $message, $article_id = null, $user_id = null) {
    $db = new Database();
    $sql = "INSERT INTO contacts (name, email, message, article_id, user_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $db->conn->prepare($sql);
    // bind ints for article_id/user_id; if null, they will be stored as NULL
    $stmt->bind_param("sssii", $name, $email, $message, $article_id, $user_id);
    return $stmt->execute();
}

/**
 * Get all contact messages including optional related article title and user info.
 */
function getContacts() {
    $db = new Database();
    $sql = "SELECT contacts.*, articles.title AS article_title, users.username AS user_name FROM contacts LEFT JOIN articles ON contacts.article_id = articles.id LEFT JOIN users ON contacts.user_id = users.id ORDER BY contacts.created_at DESC";
    $result = $db->conn->query($sql);
    return $result;
}
?>