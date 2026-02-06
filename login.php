<?php
require_once 'includes/config.php';
require_once 'includes/database.php';

// Якщо вже авторизований
if (isset($_SESSION[SESSION_USER])) {
    $user = getUser();
    if ($user['user_type'] === 'admin') {
        header('Location: /admin/');
    } else {
        header('Location: /cabinet/');
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Будь ласка, заповніть всі поля';
    } else {
        // Перевірка користувача
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Успішний вхід
            $_SESSION[SESSION_USER] = $user['id'];
            $_SESSION[SESSION_ROLE] = $user['user_type'];
            
            if ($user['user_type'] === 'admin') {
                header('Location: /admin/index.php');
            } else {
                header('Location: /cabinet/index.php');
            }
            exit();
        } else {
            $error = 'Невірний email або пароль';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід - Dermasafe</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Вхід до системи</h1>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required class="form-control">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Увійти</button>
            </form>
            
            <div class="login-links">
                <a href="/register.php">Реєстрація</a> |
                <a href="/reset-password.php">Забули пароль?</a> |
                <a href="/">На головну</a>
            </div>
            
            <div class="test-accounts">
                <h4>Тестові облікові записи:</h4>
                <p>admin@dermasafe.com.ua / admin2026derma</p>
                <p>master@example.com / Master123</p>
                <p>studio@example.com / Studio123</p>
            </div>
        </div>
    </div>
</body>
</html> 