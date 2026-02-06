<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
if (!$auth->isLogged()) {
    header('Location: /login.php');
    exit();
}

$user = $auth->getCurrentUser();
$message = '';
$error = '';

// Обробка форми редагування
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Валідація
    if (empty($name) || empty($email)) {
        $error = "Ім'я та email є обов'язковими полями";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введіть коректний email";
    } else {
        try {
            $db = Database::getInstance()->getConnection();
            
            // Оновлення базової інформації
            $stmt = $db->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->execute([$name, $email, $phone, $user['id']]);
            
            // Оновлення паролю (якщо введено)
            if (!empty($current_password) && !empty($new_password)) {
                if (!password_verify($current_password, $user['password'])) {
                    $error = "Поточний пароль невірний";
                } elseif ($new_password !== $confirm_password) {
                    $error = "Нові паролі не співпадають";
                } elseif (strlen($new_password) < 6) {
                    $error = "Пароль має бути не менше 6 символів";
                } else {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $user['id']]);
                    $message = "Пароль успішно змінено";
                }
            }
            
            if (empty($error)) {
                $message = "Профіль успішно оновлено";
                // Оновлюємо дані в сесії
                $_SESSION['user_name'] = $name;
                $user['name'] = $name;
                $user['email'] = $email;
                $user['phone'] = $phone;
            }
            
        } catch (PDOException $e) {
            $error = "Помилка бази даних: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редагування профілю - Dermasafe</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/mobile.css">
    <link rel="stylesheet" href="/assets/css/cabinet.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container cabinet-container">
        <?php include 'sidebar.php'; ?>
        
        <div class="cabinet-content">
            <div class="page-header">
                <h1>Редагування профілю</h1>
                <p>Оновіть свою особисту інформацію</p>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="profile-form">
                <div class="form-section">
                    <h3>Основна інформація</h3>
                    
                    <div class="form-group">
                        <label for="name">Ім'я та прізвище *</label>
                        <input type="text" id="name" name="name" 
                               value="<?php echo htmlspecialchars($user['name']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                               placeholder="+380XXXXXXXXX">
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Зміна паролю</h3>
                    <p class="form-hint">Заповніть лише якщо хочете змінити пароль</p>
                    
                    <div class="form-group">
                        <label for="current_password">Поточний пароль</label>
                        <input type="password" id="current_password" name="current_password">
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">Новий пароль</label>
                        <input type="password" id="new_password" name="new_password">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Підтвердіть новий пароль</label>
                        <input type="password" id="confirm_password" name="confirm_password">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Зберегти зміни</button>
                    <a href="index.php" class="btn btn-outline">Скасувати</a>
                </div>
            </form>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="/assets/js/profile.js"></script>
</body>
</html> 