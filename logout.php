<?php
require_once 'includes/config.php';

// Очищення всіх даних сесії
$_SESSION = [];

// Якщо існує кука сесії, видалимо її
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Знищення сесії
session_destroy();

// Редірект на головну сторінку
header('Location: /login.php');
exit();
?> 