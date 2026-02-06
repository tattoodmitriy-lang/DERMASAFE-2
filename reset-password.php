<?php
// reset-password.php
require_once 'includes/config.php';

// Якщо користувач вже авторизований, перенаправляємо в кабінет
if ($auth->isLoggedIn()) {
    header('Location: cabinet/index.php');
    exit;
}

$error = '';
$success = '';
$step = isset($_GET['step']) ? intval($_GET['step']) : 1;
$email = '';
$token = isset($_GET['token']) ? $_GET['token'] : '';

// Обробка запиту на скидання пароля
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 1) {
        // Крок 1: Запит на скидання пароля
        $email = $_POST['email'] ?? '';
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Будь ласка, введіть коректний email';
        } else {
            // Перевірка чи існує користувач з таким email
            $sql = "SELECT id FROM users WHERE email = ? AND is_active = 1";
            $stmt = $db->query($sql, [$email]);
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Генерація токена
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Збереження токена в тимчасову таблицю або поле користувача
                // Тут спрощено - у реальному проекті треба створити таблицю password_resets
                $sql = "UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE email = ?";
                $stmt = $db->query($sql, [$token, $expires, $email]);
                
                // Відправка email (в реальному проекті)
                // $reset_link = SITE_URL . "/reset-password.php?step=2&token=" . $token;
                // mail($email, "Скидання пароля Dermasafe", "Перейдіть за посиланням: " . $reset_link);
                
                $success = 'Посилання для скидання пароля відправлено на ваш email.';
                // У реальному проекті тут буде редирект з токеном
                // Тимчасово показуємо посилання
                $success .= ' <br>Перейдіть за посиланням: <a href="reset-password.php?step=2&token=' . $token . '">Скинути пароль</a>';
            } else {
                $error = 'Користувача з таким email не знайдено';
            }
        }
    } elseif ($step === 2) {
        // Крок 2: Встановлення нового пароля
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($token) || empty($password) || empty($confirm_password)) {
            $error = 'Будь ласка, заповніть всі поля';
        } elseif ($password !== $confirm_password) {
            $error = 'Паролі не співпадають';
        } elseif (strlen($password) < 6) {
            $error = 'Пароль повинен містити щонайменше 6 символів';
        } else {
            // Перевірка токена
            $sql = "SELECT id FROM users WHERE reset_token = ? AND reset_token_expires > NOW() AND is_active = 1";
            $stmt = $db->query($sql, [$token]);
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Оновлення пароля
                $sql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?";
                $stmt = $db->query($sql, [$hashed_password, $user['id']]);
                
                $success = 'Пароль успішно змінено. <a href="login.php">Увійти</a>';
                $step = 3; // Показати повідомлення про успіх
            } else {
                $error = 'Недійсне або прострочене посилання';
            }
        }
    }
}

// Якщо є токен у GET, переходимо до кроку 2
if (!empty($token) && empty($_POST) && $step === 1) {
    $step = 2;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Відновлення пароля - Dermasafe</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/mobile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        .reset-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .reset-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo img {
            max-width: 200px;
            height: auto;
        }
        
        h2 {
            text-align: center;
            color: #42947b;
            margin-bottom: 30px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .step-indicator:before {
            content: '';
            position: absolute;
            top: 15px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: #ddd;
            z-index: 1;
        }
        
        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            background: #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            color: #666;
        }
        
        .step.active .step-number {
            background: #42947b;
            color: white;
        }
        
        .step-label {
            font-size: 12px;
            color: #666;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #42947b;
            outline: none;
        }
        
        .btn-reset {
            width: 100%;
            padding: 14px;
            background-color: #42947b;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-reset:hover {
            background-color: #367a63;
        }
        
        .form-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .form-footer a {
            color: #42947b;
            text-decoration: none;
        }
        
        .form-footer a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background-color: #fee;
            border: 1px solid #fcc;
            color: #c00;
        }
        
        .alert-success {
            background-color: #dfd;
            border: 1px solid #cfc;
            color: #080;
        }
        
        .success-message {
            text-align: center;
            padding: 30px 0;
        }
        
        .success-icon {
            font-size: 60px;
            color: #42947b;
            margin-bottom: 20px;
        }
        
        @media (max-width: 480px) {
            .reset-box {
                padding: 25px;
            }
            
            .step-indicator:before {
                left: 5%;
                right: 5%;
            }
            
            .step-label {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-box">
            <div class="logo">
                <h1 style="color: #42947b; margin: 0;">Dermasafe</h1>
                <p style="color: #666; font-size: 14px;">Відновлення пароля</p>
            </div>
            
            <?php if ($step === 3): ?>
                <!-- Крок 3: Успішне скидання пароля -->
                <div class="success-message">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Пароль успішно змінено!</h2>
                    <p>Ваш пароль було успішно оновлено.</p>
                    <p>Тепер ви можете увійти в систему з новим паролем.</p>
                    <a href="login.php" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background-color: #42947b; color: white; text-decoration: none; border-radius: 5px;">
                        <i class="fas fa-sign-in-alt"></i> Увійти
                    </a>
                </div>
                
            <?php else: ?>
                <!-- Індикатор кроків -->
                <div class="step-indicator">
                    <div class="step <?php echo $step === 1 ? 'active' : ''; ?>">
                        <div class="step-number">1</div>
                        <div class="step-label">Введіть email</div>
                    </div>
                    <div class="step <?php echo $step === 2 ? 'active' : ''; ?>">
                        <div class="step-number">2</div>
                        <div class="step-label">Новий пароль</div>
                    </div>
                </div>
                
                <h2><?php echo $step === 1 ? 'Відновлення пароля' : 'Встановіть новий пароль'; ?></h2>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($step === 1): ?>
                    <!-- Крок 1: Введення email -->
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="email">Електронна пошта</label>
                            <input type="email" id="email" name="email" required 
                                   placeholder="Введіть email вашего акаунта" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <button type="submit" class="btn-reset">
                            <i class="fas fa-paper-plane"></i> Надіслати посилання
                        </button>
                    </form>
                    
                <?php elseif ($step === 2): ?>
                    <!-- Крок 2: Новий пароль -->
                    <form method="POST" action="">
                        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                        
                        <div class="form-group">
                            <label for="password">Новий пароль</label>
                            <input type="password" id="password" name="password" required 
                                   placeholder="Введіть новий пароль">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Підтвердження пароля</label>
                            <input type="password" id="confirm_password" name="confirm_password" required 
                                   placeholder="Повторіть новий пароль">
                        </div>
                        
                        <button type="submit" class="btn-reset">
                            <i class="fas fa-key"></i> Змінити пароль
                        </button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="form-footer">
                <p><a href="login.php"><i class="fas fa-arrow-left"></i> Повернутися до входу</a></p>
                <p><a href="index.php"><i class="fas fa-home"></i> На головну</a></p>
            </div>
        </div>
    </div>
</body>
</html> 