<?php
require_once 'includes/config.php';
require_once 'includes/database.php';

$error = '';
$success = '';
$form_data = [
    'email' => '',
    'full_name' => '',
    'phone' => '',
    'studio_name' => '',
    'city' => '',
    'user_type' => 'master'
];

// Якщо вже авторизований - редірект
if (isset($_SESSION[SESSION_USER])) {
    header('Location: /cabinet/');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Отримання даних з форми
    $form_data['email'] = trim($_POST['email'] ?? '');
    $form_data['full_name'] = trim($_POST['full_name'] ?? '');
    $form_data['phone'] = trim($_POST['phone'] ?? '');
    $form_data['studio_name'] = trim($_POST['studio_name'] ?? '');
    $form_data['city'] = trim($_POST['city'] ?? '');
    $form_data['user_type'] = $_POST['user_type'] ?? 'master';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    // Валідація
    if (empty($form_data['email']) || empty($password) || empty($password_confirm)) {
        $error = 'Будь ласка, заповніть обов\'язкові поля';
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Будь ласка, введіть коректний email';
    } elseif ($password !== $password_confirm) {
        $error = 'Паролі не співпадають';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль повинен містити принаймні 6 символів';
    } else {
        try {
            // Перевірка чи email вже існує
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$form_data['email']]);
            
            if ($stmt->fetch()) {
                $error = 'Користувач з таким email вже зареєстрований';
            } else {
                // Хешування пароля
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Створення користувача
                $stmt = $pdo->prepare("INSERT INTO users 
                    (email, password_hash, full_name, phone, studio_name, city, user_type, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                
                $stmt->execute([
                    $form_data['email'],
                    $password_hash,
                    $form_data['full_name'],
                    $form_data['phone'],
                    $form_data['studio_name'],
                    $form_data['city'],
                    $form_data['user_type']
                ]);
                
                $user_id = $pdo->lastInsertId();
                
                // Автоматичний вхід після реєстрації
                $_SESSION[SESSION_USER] = $user_id;
                $_SESSION[SESSION_ROLE] = $form_data['user_type'];
                $_SESSION['user_name'] = $form_data['full_name'] ?: $form_data['email'];
                
                // Запис в лог
                $log_stmt = $pdo->prepare("INSERT INTO registration_logs (user_id, ip_address) VALUES (?, ?)");
                $log_stmt->execute([$user_id, $_SERVER['REMOTE_ADDR']]);
                
                $success = 'Реєстрація успішна! Ви автоматично ввійшли в систему.';
                
                // Редірект через 2 секунди
                header("Refresh: 2; URL=/cabinet/");
            }
        } catch (Exception $e) {
            $error = 'Технічна помилка реєстрації. Спробуйте пізніше.';
            error_log("Registration error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реєстрація - Dermasafe</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/mobile.css">
    <style>
        .register-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .register-header h1 {
            color: #42947b;
            margin-bottom: 10px;
        }
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-row .form-group {
            flex: 1;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-group label.required::after {
            content: " *";
            color: #f00;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #42947b;
            box-shadow: 0 0 0 2px rgba(66,148,123,0.2);
        }
        .user-type-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .user-type-option {
            flex: 1;
            text-align: center;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .user-type-option:hover {
            border-color: #42947b;
            background: #f9f9f9;
        }
        .user-type-option.selected {
            border-color: #42947b;
            background: #e8f4f1;
        }
        .user-type-option input {
            display: none;
        }
        .btn-register {
            width: 100%;
            padding: 14px;
            background: #42947b;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-register:hover {
            background: #367a67;
        }
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-error {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
        }
        .alert-success {
            background: #efe;
            color: #090;
            border: 1px solid #cfc;
        }
        .register-links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .register-links a {
            color: #42947b;
            text-decoration: none;
            margin: 0 10px;
        }
        .register-links a:hover {
            text-decoration: underline;
        }
        .password-strength {
            margin-top: 5px;
            font-size: 14px;
            display: none;
        }
        .password-strength.weak {
            color: #f00;
        }
        .password-strength.medium {
            color: #fa0;
        }
        .password-strength.strong {
            color: #0a0;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1>Реєстрація в Dermasafe</h1>
            <p>Створіть обліковий запис для сертифікації</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
                <p>Перенаправлення в кабінет...</p>
            </div>
        <?php endif; ?>
        
        <?php if (!$success): ?>
        <form method="POST" action="" id="registerForm">
            <div class="form-row">
                <div class="form-group">
                    <label for="email" class="required">Email адреса</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($form_data['email']); ?>"
                           placeholder="your@email.com">
                </div>
                
                <div class="form-group">
                    <label for="full_name" class="required">ПІБ або назва студії</label>
                    <input type="text" id="full_name" name="full_name" required
                           value="<?php echo htmlspecialchars($form_data['full_name']); ?>"
                           placeholder="Іван Іванов">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password" class="required">Пароль</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Мінімум 6 символів">
                    <div id="passwordStrength" class="password-strength"></div>
                </div>
                
                <div class="form-group">
                    <label for="password_confirm" class="required">Підтвердження пароля</label>
                    <input type="password" id="password_confirm" name="password_confirm" required
                           placeholder="Повторіть пароль">
                    <div id="passwordMatch" style="font-size:14px; margin-top:5px;"></div>
                </div>
            </div>
            
            <div class="user-type-selector">
                <label class="user-type-option <?php echo $form_data['user_type'] === 'master' ? 'selected' : ''; ?>">
                    <input type="radio" name="user_type" value="master" 
                           <?php echo $form_data['user_type'] === 'master' ? 'checked' : ''; ?>>
                    <div>
                        <strong>Тату-майстер</strong>
                        <p style="font-size:14px; margin:5px 0 0 0; color:#666;">Індивідуальна сертифікація</p>
                    </div>
                </label>
                
                <label class="user-type-option <?php echo $form_data['user_type'] === 'studio' ? 'selected' : ''; ?>">
                    <input type="radio" name="user_type" value="studio"
                           <?php echo $form_data['user_type'] === 'studio' ? 'checked' : ''; ?>>
                    <div>
                        <strong>Тату-студія</strong>
                        <p style="font-size:14px; margin:5px 0 0 0; color:#666;">Сертифікація студії</p>
                    </div>
                </label>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="tel" id="phone" name="phone"
                           value="<?php echo htmlspecialchars($form_data['phone']); ?>"
                           placeholder="+380 (XX) XXX-XX-XX">
                </div>
                
                <div class="form-group">
                    <label for="city">Місто</label>
                    <input type="text" id="city" name="city"
                           value="<?php echo htmlspecialchars($form_data['city']); ?>"
                           placeholder="Київ">
                </div>
            </div>
            
            <div class="form-group">
                <label for="studio_name">Назва студії (якщо є)</label>
                <input type="text" id="studio_name" name="studio_name"
                       value="<?php echo htmlspecialchars($form_data['studio_name']); ?>"
                       placeholder="Art Tattoo Studio">
            </div>
            
            <button type="submit" class="btn-register" id="submitBtn">Зареєструватися</button>
        </form>
        <?php endif; ?>
        
        <div class="register-links">
            <p>Вже маєте обліковий запис? <a href="/login.php">Увійти</a></p>
            <a href="/">← Повернутися на головну</a>
        </div>
    </div>
    
    <script src="/assets/js/main.js"></script>
    <script>
        // Обробка вибору типу користувача
        document.querySelectorAll('.user-type-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.user-type-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                this.classList.add('selected');
                this.querySelector('input').checked = true;
            });
        });
        
        // Перевірка сили пароля
        const passwordInput = document.getElementById('password');
        const strengthDiv = document.getElementById('passwordStrength');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let text = '';
            let className = '';
            
            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }
            
            strengthDiv.style.display = 'block';
            
            if (password.length >= 6) strength++;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            switch(strength) {
                case 0:
                case 1:
                    text = 'Слабкий пароль';
                    className = 'weak';
                    break;
                case 2:
                case 3:
                    text = 'Середній пароль';
                    className = 'medium';
                    break;
                case 4:
                case 5:
                    text = 'Сильний пароль';
                    className = 'strong';
                    break;
            }
            
            strengthDiv.textContent = text;
            strengthDiv.className = 'password-strength ' + className;
        });
        
        // Перевірка співпадіння паролів
        const confirmInput = document.getElementById('password_confirm');
        const matchDiv = document.getElementById('passwordMatch');
        
        confirmInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirm = this.value;
            
            if (confirm.length === 0) {
                matchDiv.textContent = '';
                return;
            }
            
            if (password === confirm) {
                matchDiv.textContent = '✅ Паролі співпадають';
                matchDiv.style.color = '#0a0';
            } else {
                matchDiv.textContent = '❌ Паролі не співпадають';
                matchDiv.style.color = '#f00';
            }
        });
        
        // Валідація форми
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            const fullName = document.getElementById('full_name').value.trim();
            
            let errors = [];
            
            if (!email || !email.includes('@')) {
                errors.push('Введіть коректний email');
            }
            
            if (password.length < 6) {
                errors.push('Пароль повинен містити принаймні 6 символів');
            }
            
            if (password !== confirm) {
                errors.push('Паролі не співпадають');
            }
            
            if (!fullName) {
                errors.push('Введіть ПІБ або назву студії');
            }
            
            if (errors.length > 0) {
                e.preventDefault();
                alert('Виправте наступні помилки:\n\n' + errors.join('\n'));
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html> 