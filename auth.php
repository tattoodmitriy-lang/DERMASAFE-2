<?php
require_once 'database.php';

function isLoggedIn() {
    return isset($_SESSION[SESSION_USER]);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION[SESSION_ROLE] !== 'admin') {
        header('Location: /cabinet/');
        exit();
    }
}

function getUser() {
    global $pdo;
    if (!isset($_SESSION[SESSION_USER])) return null;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION[SESSION_USER]]);
    return $stmt->fetch();
}
?> 