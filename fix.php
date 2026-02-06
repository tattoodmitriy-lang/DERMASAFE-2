<?php
// ВРЕМЕННЫЙ ФАЙЛ ДЛЯ ИСПРАВЛЕНИЯ САЙТА - УДАЛИТЬ ПОСЛЕ ИСПОЛЬЗОВАНИЯ

// 1. Включить ошибки
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Исправить конфиг
$config_content = '<?php
session_start();
define("DB_HOST", "localhost");
define("DB_NAME", "u9_derm");
define("DB_USER", "u9_derma");
define("DB_PASS", "dermaMyAdmin");
define("SITE_URL", "https://dermasafe.com.ua/");
?>';

file_put_contents('includes/config.php', $config_content);

// 3. Создать простой index.php
$index_content = '<!DOCTYPE html>
<html>
<head>
    <title>Dermasafe</title>
    <style>body{background:#42947b;color:white;padding:50px;text-align:center;}</style>
</head>
<body>
    <h1>DERMASAFE</h1>
    <p>Система сертификации</p>
    <a href="/login.php" style="color:white;">ВХОД</a>
</body>
</html>';

file_put_contents('index.php', $index_content);

echo "✅ Сайт исправлен. Откройте dermasafe.com.ua";
?> 