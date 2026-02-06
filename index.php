<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
requireAdmin();

$current_page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

// Загальна статистика
$stats = [];

// Користувачі
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN user_type = 'master' THEN 1 ELSE 0 END) as masters,
        SUM(CASE WHEN user_type = 'studio' THEN 1 ELSE 0 END) as studios,
        SUM(CASE WHEN user_type = 'admin' THEN 1 ELSE 0 END) as admins,
        SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_users
    FROM users
");
$stats['users'] = $stmt->fetch();

// Екзамени
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN passed = 1 THEN 1 ELSE 0 END) as passed,
        SUM(CASE WHEN passed = 0 THEN 1 ELSE 0 END) as failed,
        AVG(score) as avg_score
    FROM exams
");
$stats['exams'] = $stmt->fetch();

// Сертифікати
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN valid_until >= CURDATE() THEN 1 ELSE 0 END) as valid,
        SUM(CASE WHEN valid_until < CURDATE() THEN 1 ELSE 0 END) as expired
    FROM certificates
    WHERE is_active = 1
");
$stats['certificates'] = $stmt->fetch();

// Оплати
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(amount) as total_amount,
        SUM(CASE WHEN status = 'completed' THEN amount ELSE 0 END) as completed_amount,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count
    FROM payments
");
$stats['payments'] = $stmt->fetch();

// Останні 10 користувачів
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 10");
$recent_users = $stmt->fetchAll();

// Останні 10 екзаменів
$stmt = $pdo->query("
    SELECT e.*, u.email, u.full_name 
    FROM exams e
    LEFT JOIN users u ON e.user_id = u.id
    ORDER BY e.finished_at DESC 
    LIMIT 10
");
$recent_exams = $stmt->fetchAll();

// Останні 5 оплат
$stmt = $pdo->query("
    SELECT p.*, u.email 
    FROM payments p
    LEFT JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC 
    LIMIT 5
");
$recent_payments = $stmt->fetchAll();

// Обробка дій
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_post = $_POST['action'] ?? '';
    
    switch($action_post) {
        case 'toggle_user_status':
            $user_id = $_POST['user_id'];
            $stmt = $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$user_id]);
            break;
            
        case 'delete_user':
            $user_id = $_POST['user_id'];
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND user_type != 'admin'");
            $stmt->execute([$user_id]);
            break;
            
        case 'add_question':
            $question_data = [
                'exam_type' => $_POST['exam_type'],
                'question_text' => $_POST['question_text'],
                'option_a' => $_POST['option_a'],
                'option_b' => $_POST['option_b'],
                'option_c' => $_POST['option_c'],
                'option_d' => $_POST['option_d'],
                'correct_answer' => $_POST['correct_answer'],
                'points' => $_POST['points'] ?? 1
            ];
            
            $stmt = $pdo->prepare("
                INSERT INTO questions 
                (exam_type, question_text, option_a, option_b, option_c, option_d, correct_answer, points)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute(array_values($question_data));
            break;
            
        case 'update_settings':
            foreach ($_POST['settings'] as $key => $value) {
                // Оновлення налаштувань у базі даних
                $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                                      ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$key, $value, $value]);
            }
            break;
    }
    
    header("Location: /admin/?page=" . $current_page);
    exit();
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адмін-панель - Dermasafe</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/mobile.css">
    <style>
        .admin-container {
            display: flex;
            min-height: 100vh;
            background: #f5f5f5;
        }
        .admin-sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
        }
        .admin-logo {
            padding: 0 20px 20px 20px;
            border-bottom: 1px solid #34495e;
            text-align: center;
        }
        .admin-logo h2 {
            color: #42947b;
            margin: 0;
        }
        .admin-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        .admin-menu li {
            margin-bottom: 5px;
        }
        .admin-menu a {
            display: block;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        .admin-menu a:hover {
            background: #34495e;
            color: white;
        }
        .admin-menu a.active {
            background: #34495e;
            border-left-color: #42947b;
            color: #42947b;
        }
        .admin-menu a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .admin-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .admin-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-header h1 {
            color: #2c3e50;
            margin: 0;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: #7f8c8d;
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
        }
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .stat-change {
            font-size: 14px;
            color: #95a5a6;
        }
        .stat-change.positive {
            color: #27ae60;
        }
        .stat-change.negative {
            color: #e74c3c;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card h2 {
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 2px solid #dee2e6;
        }
        .data-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        .data-table tr:hover {
            background: #f8f9fa;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-completed {
            background: #cce5ff;
            color: #004085;
        }
        .btn-admin {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-edit {
            background: #3498db;
            color: white;
        }
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        .btn-view {
            background: #2ecc71;
            color: white;
        }
        .btn-toggle {
            background: #f39c12;
            color: white;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2c3e50;
        }
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn-submit {
            background: #42947b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .tab-container {
            margin-bottom: 20px;
        }
        .tabs {
            display: flex;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 20px;
        }
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
        }
        .tab.active {
            border-bottom-color: #42947b;
            color: #42947b;
            font-weight: bold;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .quick-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .quick-action-btn {
            background: white;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            flex: 1;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: #2c3e50;
        }
        .quick-action-btn:hover {
            border-color: #42947b;
            box-shadow: 0 2px 5px rgba(66,148,123,0.2);
        }
        .quick-action-icon {
            font-size: 24px;
            margin-bottom: 10px;
            color: #42947b;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <div class="admin-logo">
                <h2>Dermasafe Admin</h2>
                <p style="font-size: 12px; color: #bdc3c7;">Панель управління</p>
            </div>
            
            <ul class="admin-menu">
                <li><a href="?page=dashboard" class="<?php echo $current_page === 'dashboard' ? 'active' : ''; ?>">
                    📊 Дашборд
                </a></li>
                <li><a href="?page=users" class="<?php echo $current_page === 'users' ? 'active' : ''; ?>">
                    👥 Користувачі
                </a></li>
                <li><a href="?page=exams" class="<?php echo $current_page === 'exams' ? 'active' : ''; ?>">
                    📝 Екзамени
                </a></li>
                <li><a href="?page=certificates" class="<?php echo $current_page === 'certificates' ? 'active' : ''; ?>">
                    🏆 Сертифікати
                </a></li>
                <li><a href="?page=payments" class="<?php echo $current_page === 'payments' ? 'active' : ''; ?>">
                    💰 Оплати
                </a></li>
                <li><a href="?page=questions" class="<?php echo $current_page === 'questions' ? 'active' : ''; ?>">
                    ❓ Питання
                </a></li>
                <li><a href="?page=settings" class="<?php echo $current_page === 'settings' ? 'active' : ''; ?>">
                    ⚙️ Налаштування
                </a></li>
                <li><a href="?page=reports" class="<?php echo $current_page === 'reports' ? 'active' : ''; ?>">
                    📈 Звіти
                </a></li>
            </ul>
            
            <div style="padding: 20px; border-top: 1px solid #34495e;">
                <p style="font-size: 12px; color: #bdc3c7; margin-bottom: 10px;">Користувач:</p>
                <p style="color: white; font-weight: bold;"><?php echo $_SESSION['user_name']; ?></p>
                <a href="/logout.php" class="logout-btn" style="display: inline-block; margin-top: 10px; width: 100%; text-align: center;">
                    Вийти
                </a>
            </div>
        </div>
        
        <div class="admin-content">
            <div class="admin-header">
                <h1>
                    <?php 
                    $titles = [
                        'dashboard' => 'Дашборд',
                        'users' => 'Управління користувачами',
                        'exams' => 'Екзамени',
                        'certificates' => 'Сертифікати',
                        'payments' => 'Оплати',
                        'questions' => 'Питання для екзаменів',
                        'settings' => 'Налаштування системи',
                        'reports' => 'Звіти та статистика'
                    ];
                    echo $titles[$current_page] ?? 'Дашборд';
                    ?>
                </h1>
                
                <div class="user-info">
                    <span style="color: #666;">Останній вхід: сьогодні</span>
                </div>
            </div>
            
            <?php if ($current_page === 'dashboard'): ?>
                <!-- ДАШБОРД -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Користувачі</h3>
                        <div class="stat-number"><?php echo $stats['users']['total']; ?></div>
                        <div class="stat-details">
                            <div>Майстри: <?php echo $stats['users']['masters']; ?></div>
                            <div>Студії: <?php echo $stats['users']['studios']; ?></div>
                            <div>Активні: <?php echo $stats['users']['active_users']; ?></div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Екзамени</h3>
                        <div class="stat-number"><?php echo $stats['exams']['total']; ?></div>
                        <div class="stat-details">
                            <div>Склали: <?php echo $stats['exams']['passed']; ?></div>
                            <div>Не склали: <?php echo $stats['exams']['failed']; ?></div>
                            <div>Середній бал: <?php echo round($stats['exams']['avg_score'], 1); ?></div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Сертифікати</h3>
                        <div class="stat-number"><?php echo $stats['certificates']['total']; ?></div>
                        <div class="stat-details">
                            <div>Дійсні: <?php echo $stats['certificates']['valid']; ?></div>
                            <div>Протерміновані: <?php echo $stats['certificates']['expired']; ?></div>
                            <div style="color: <?php echo ($stats['certificates']['valid']/$stats['certificates']['total']*100 > 50) ? '#27ae60' : '#e74c3c'; ?>">
                                Активність: <?php echo round(($stats['certificates']['valid']/$stats['certificates']['total'])*100, 1); ?>%
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Оплати</h3>
                        <div class="stat-number"><?php echo $stats['payments']['total_amount']; ?> грн</div>
                        <div class="stat-details">
                            <div>Успішних: <?php echo $stats['payments']['completed_count']; ?></div>
                            <div>Сума: <?php echo $stats['payments']['completed_amount']; ?> грн</div>
                            <div class="stat-change positive">
                                Загальний оборот
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="quick-actions">
                    <a href="?page=users&action=add" class="quick-action-btn">
                        <div class="quick-action-icon">➕</div>
                        <div>Додати користувача</div>
                    </a>
                    <a href="?page=questions&action=add" class="quick-action-btn">
                        <div class="quick-action-icon">❓</div>
                        <div>Додати питання</div>
                    </a>
                    <a href="?page=reports" class="quick-action-btn">
                        <div class="quick-action-icon">📈</div>
                        <div>Згенерувати звіт</div>
                    </a>
                    <a href="/" target="_blank" class="quick-action-btn">
                        <div class="quick-action-icon">🌐</div>
                        <div>Перейти на сайт</div>
                    </a>
                </div>
                
                <div class="card">
                    <h2>Останні користувачі</h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>ПІБ</th>
                                    <th>Тип</th>
                                    <th>Дата реєстрації</th>
                                    <th>Статус</th>
                                    <th>Дії</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['full_name'] ?: '-'); ?></td>
                                    <td>
                                        <?php 
                                        switch($user['user_type']) {
                                            case 'master': echo 'Майстер'; break;
                                            case 'studio': echo 'Студія'; break;
                                            case 'admin': echo 'Адмін'; break;
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $user['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $user['is_active'] ? 'Активний' : 'Неактивний'; ?>
                                        </span>
                                    </td>
                                    <td class="action-buttons">
                                        <a href="?page=users&action=edit&id=<?php echo $user['id']; ?>" class="btn-admin btn-edit">✏️</a>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" name="action" value="toggle_user_status" class="btn-admin btn-toggle">🔄</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card">
                    <h2>Останні екзамени</h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Користувач</th>
                                    <th>Тип</th>
                                    <th>Результат</th>
                                    <th>Бали</th>
                                    <th>Статус</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_exams as $exam): ?>
                                <tr>
                                    <td><?php echo $exam['id']; ?></td>
                                    <td><?php echo htmlspecialchars($exam['email']); ?></td>
                                    <td><?php echo $exam['exam_type'] === 'master' ? 'Майстер' : 'Студія'; ?></td>
                                    <td><?php echo $exam['score']; ?>/<?php echo $exam['max_score']; ?></td>
                                    <td><?php echo round(($exam['score']/$exam['max_score'])*100, 1); ?>%</td>
                                    <td>
                                        <span class="status-badge <?php echo $exam['passed'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $exam['passed'] ? 'Складено' : 'Не складено'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($exam['finished_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            <?php elseif ($current_page === 'users'): ?>
                <!-- КОРИСТУВАЧІ -->
                <div class="card">
                    <h2>Управління користувачами</h2>
                    
                    <?php if ($action === 'add' || $action === 'edit'): ?>
                        <!-- ФОРМА ДОДАВАННЯ/РЕДАГУВАННЯ -->
                        <?php 
                        $user_data = ['id' => 0, 'email' => '', 'full_name' => '', 'user_type' => 'master', 'phone' => '', 'city' => '', 'studio_name' => '', 'is_active' => 1];
                        if ($action === 'edit' && $id) {
                            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                            $stmt->execute([$id]);
                            $user_data = $stmt->fetch();
                        }
                        ?>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="<?php echo $action === 'add' ? 'add_user' : 'update_user'; ?>">
                            <input type="hidden" name="user_id" value="<?php echo $user_data['id']; ?>">
                            
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>ПІБ або назва студії</label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user_data['full_name']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Тип користувача</label>
                                <select name="user_type" class="form-control">
                                    <option value="master" <?php echo $user_data['user_type'] === 'master' ? 'selected' : ''; ?>>Тату-майстер</option>
                                    <option value="studio" <?php echo $user_data['user_type'] === 'studio' ? 'selected' : ''; ?>>Тату-студія</option>
                                    <option value="admin" <?php echo $user_data['user_type'] === 'admin' ? 'selected' : ''; ?>>Адміністратор</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Телефон</label>
                                <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user_data['phone']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Місто</label>
                                <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user_data['city']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Назва студії</label>
                                <input type="text" name="studio_name" class="form-control" value="<?php echo htmlspecialchars($user_data['studio_name']); ?>">
                            </div>
                            
                            <?php if ($action === 'add'): ?>
                            <div class="form-group">
                                <label>Пароль</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Підтвердження пароля</label>
                                <input type="password" name="password_confirm" class="form-control" required>
                            </div>
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="is_active" value="1" <?php echo $user_data['is_active'] ? 'checked' : ''; ?>>
                                    Активний користувач
                                </label>
                            </div>
                            
                            <button type="submit" class="btn-submit">
                                <?php echo $action === 'add' ? 'Додати користувача' : 'Оновити дані'; ?>
                            </button>
                            <a href="?page=users" class="btn-admin" style="background: #95a5a6;">Скасувати</a>
                        </form>
                        
                    <?php else: ?>
                        <!-- СПИСОК КОРИСТУВАЧІВ -->
                        <div style="margin-bottom: 20px;">
                            <a href="?page=users&action=add" class="btn-submit">➕ Додати користувача</a>
                        </div>
                        
                        <?php 
                        $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
                        $all_users = $stmt->fetchAll();
                        ?>
                        
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Email</th>
                                        <th>ПІБ</th>
                                        <th>Тип</th>
                                        <th>Телефон</th>
                                        <th>Місто</th>
                                        <th>Дата реєстрації</th>
                                        <th>Статус</th>
                                        <th>Дії</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['full_name'] ?: '-'); ?></td>
                                        <td>
                                            <?php 
                                            switch($user['user_type']) {
                                                case 'master': echo 'Майстер'; break;
                                                case 'studio': echo 'Студія'; break;
                                                case 'admin': echo 'Адмін'; break;
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['phone'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($user['city'] ?: '-'); ?></td>
                                        <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $user['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                                <?php echo $user['is_active'] ? 'Активний' : 'Неактивний'; ?>
                                            </span>
                                        </td>
                                        <td class="action-buttons">
                                            <a href="?page=users&action=edit&id=<?php echo $user['id']; ?>" class="btn-admin btn-edit">✏️</a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="action" value="toggle_user_status" class="btn-admin btn-toggle">🔄</button>
                                            </form>
                                            <?php if ($user['user_type'] !== 'admin'): ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Видалити користувача?');">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="action" value="delete_user" class="btn-admin btn-delete">🗑️</button>
                                            </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                
            <?php elseif ($current_page === 'exams'): ?>
                <!-- ЕКЗАМЕНИ -->
                <div class="card">
                    <h2>Екзамени</h2>
                    
                    <?php 
                    $stmt = $pdo->query("
                        SELECT e.*, u.email, u.full_name 
                        FROM exams e
                        LEFT JOIN users u ON e.user_id = u.id
                        ORDER BY e.finished_at DESC
                    ");
                    $all_exams = $stmt->fetchAll();
                    ?>
                    
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Користувач</th>
                                    <th>Тип</th>
                                    <th>Результат</th>
                                    <th>Бали</th>
                                    <th>Статус</th>
                                    <th>Початок</th>
                                    <th>Завершення</th>
                                    <th>Дії</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_exams as $exam): ?>
                                <tr>
                                    <td><?php echo $exam['id']; ?></td>
                                    <td><?php echo htmlspecialchars($exam['email']); ?></td>
                                    <td><?php echo $exam['exam_type'] === 'master' ? 'Майстер' : 'Студія'; ?></td>
                                    <td><?php echo $exam['score']; ?>/<?php echo $exam['max_score']; ?></td>
                                    <td><?php echo round(($exam['score']/$exam['max_score'])*100, 1); ?>%</td>
                                    <td>
                                        <span class="status-badge <?php echo $exam['passed'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $exam['passed'] ? 'Складено' : 'Не складено'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($exam['started_at'])); ?></td>
                                    <td><?php echo $exam['finished_at'] ? date('d.m.Y H:i', strtotime($exam['finished_at'])) : 'Не завершено'; ?></td>
                                    <td class="action-buttons">
                                        <a href="?page=exams&action=view&id=<?php echo $exam['id']; ?>" class="btn-admin btn-view">👁️</a>
                                        <a href="#" class="btn-admin btn-edit" onclick="alert('Детальна інформація про відповіді');">📋</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            <?php elseif ($current_page === 'certificates'): ?>
                <!-- СЕРТИФІКАТИ -->
                <div class="card">
                    <h2>Сертифікати</h2>
                    
                    <?php 
                    $stmt = $pdo->query("
                        SELECT c.*, u.email, u.full_name, e.score, e.max_score
                        FROM certificates c
                        LEFT JOIN users u ON c.user_id = u.id
                        LEFT JOIN exams e ON c.exam_id = e.id
                        WHERE c.is_active = 1
                        ORDER BY c.issued_at DESC
                    ");
                    $all_certificates = $stmt->fetchAll();
                    ?>
                    
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Номер</th>
                                    <th>Власник</th>
                                    <th>Тип</th>
                                    <th>Результат</th>
                                    <th>Видано</th>
                                    <th>Дійсний до</th>
                                    <th>Статус</th>
                                    <th>Дії</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_certificates as $cert): 
                                    $is_valid = strtotime($cert['valid_until']) >= time();
                                ?>
                                <tr>
                                    <td><?php echo $cert['certificate_number']; ?></td>
                                    <td><?php echo htmlspecialchars($cert['full_name'] ?: $cert['email']); ?></td>
                                    <td><?php echo $cert['exam_type'] === 'master' ? 'Майстер' : 'Студія'; ?></td>
                                    <td><?php echo $cert['score']; ?>/<?php echo $cert['max_score']; ?></td>
                                    <td><?php echo date('d.m.Y', strtotime($cert['issued_at'])); ?></td>
                                    <td><?php echo date('d.m.Y', strtotime($cert['valid_until'])); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $is_valid ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $is_valid ? 'Дійсний' : 'Протермінований'; ?>
                                        </span>
                                    </td>
                                    <td class="action-buttons">
                                        <a href="/cabinet/certificate.php?id=<?php echo $cert['id']; ?>" target="_blank" class="btn-admin btn-view">👁️</a>
                                        <?php if ($cert['pdf_path']): ?>
                                        <a href="<?php echo $cert['pdf_path']; ?>" target="_blank" class="btn-admin btn-edit">📄</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            <?php elseif ($current_page === 'payments'): ?>
                <!-- ОПЛАТИ -->
                <div class="card">
                    <h2>Історія оплат</h2>
                    
                    <?php 
                    $stmt = $pdo->query("
                        SELECT p.*, u.email, u.full_name
                        FROM payments p
                        LEFT JOIN users u ON p.user_id = u.id
                        ORDER BY p.created_at DESC
                    ");
                    $all_payments = $stmt->fetchAll();
                    ?>
                    
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Рахунок</th>
                                    <th>Користувач</th>
                                    <th>Тип</th>
                                    <th>Сума</th>
                                    <th>Дата</th>
                                    <th>Статус</th>
                                    <th>Дії</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_payments as $payment): ?>
                                <tr>
                                    <td><?php echo $payment['id']; ?></td>
                                    <td><?php echo $payment['invoice_number']; ?></td>
                                    <td><?php echo htmlspecialchars($payment['email']); ?></td>
                                    <td><?php echo $payment['exam_type'] === 'master' ? 'Майстер' : 'Студія'; ?></td>
                                    <td><?php echo $payment['amount']; ?> грн</td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($payment['created_at'])); ?></td>
                                    <td>
                                        <?php 
                                        $status_class = '';
                                        $status_text = '';
                                        switch ($payment['status']) {
                                            case 'pending': 
                                                $status_class = 'status-pending'; 
                                                $status_text = 'Очікує';
                                                break;
                                            case 'completed': 
                                                $status_class = 'status-completed'; 
                                                $status_text = 'Оплачено';
                                                break;
                                            case 'failed': 
                                                $status_class = 'status-inactive'; 
                                                $status_text = 'Помилка';
                                                break;
                                        }
                                        ?>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td class="action-buttons">
                                        <?php if ($payment['status'] === 'pending'): ?>
                                        <button class="btn-admin btn-success" onclick="markAsPaid(<?php echo $payment['id']; ?>)">✅ Оплачено</button>
                                        <?php endif; ?>
                                        <button class="btn-admin btn-edit" onclick="viewPaymentDetails(<?php echo $payment['id']; ?>)">📋</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <script>
                    function markAsPaid(paymentId) {
                        if (confirm('Позначити оплату як завершену?')) {
                            fetch('admin-ajax.php', {
                                method: 'POST',
                                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                                body: 'action=mark_paid&payment_id=' + paymentId
                            }).then(() => location.reload());
                        }
                    }
                    
                    function viewPaymentDetails(paymentId) {
                        alert('Деталі оплати ID: ' + paymentId);
                    }
                </script>
                
            <?php elseif ($current_page === 'questions'): ?>
                <!-- ПИТАННЯ -->
                <div class="tab-container">
                    <div class="tabs">
                        <div class="tab active" onclick="switchTab('all')">Всі питання</div>
                        <div class="tab" onclick="switchTab('master')">Для майстрів</div>
                        <div class="tab" onclick="switchTab('studio')">Для студій</div>
                        <div class="tab" onclick="switchTab('add')">Додати питання</div>
                    </div>
                    
                    <div id="tab-all" class="tab-content active">
                        <?php 
                        $stmt = $pdo->query("SELECT * FROM questions ORDER BY exam_type, id");
                        $all_questions = $stmt->fetchAll();
                        ?>
                        
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Тип</th>
                                        <th>Питання</th>
                                        <th>Варіанти</th>
                                        <th>Правильна відповідь</th>
                                        <th>Бали</th>
                                        <th>Дії</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_questions as $question): ?>
                                    <tr>
                                        <td><?php echo $question['id']; ?></td>
                                        <td><?php echo $question['exam_type'] === 'master' ? 'Майстер' : 'Студія'; ?></td>
                                        <td style="max-width: 300px;"><?php echo htmlspecialchars(substr($question['question_text'], 0, 100)) . '...'; ?></td>
                                        <td>
                                            A: <?php echo substr($question['option_a'] ?? '', 0, 30); ?>...<br>
                                            B: <?php echo substr($question['option_b'] ?? '', 0, 30); ?>...<br>
                                            C: <?php echo substr($question['option_c'] ?? '', 0, 30); ?>...<br>
                                            D: <?php echo substr($question['option_d'] ?? '', 0, 30); ?>...
                                        </td>
                                        <td><?php echo strtoupper($question['correct_answer']); ?></td>
                                        <td><?php echo $question['points']; ?></td>
                                        <td class="action-buttons">
                                            <button class="btn-admin btn-edit" onclick="editQuestion(<?php echo $question['id']; ?>)">✏️</button>
                                            <button class="btn-admin btn-delete" onclick="deleteQuestion(<?php echo $question['id']; ?>)">🗑️</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div id="tab-master" class="tab-content">
                        <?php 
                        $stmt = $pdo->prepare("SELECT * FROM questions WHERE exam_type = 'master' ORDER BY id");
                        $stmt->execute();
                        $master_questions = $stmt->fetchAll();
                        ?>
                        
                        <p>Кількість питань для майстрів: <?php echo count($master_questions); ?> (потрібно 30)</p>
                        
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Питання</th>
                                        <th>Правильна відповідь</th>
                                        <th>Дії</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($master_questions as $question): ?>
                                    <tr>
                                        <td><?php echo $question['id']; ?></td>
                                        <td><?php echo htmlspecialchars(substr($question['question_text'], 0, 150)); ?>...</td>
                                        <td><?php echo strtoupper($question['correct_answer']); ?></td>
                                        <td class="action-buttons">
                                            <button class="btn-admin btn-edit">✏️</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div id="tab-studio" class="tab-content">
                        <?php 
                        $stmt = $pdo->prepare("SELECT * FROM questions WHERE exam_type = 'studio' ORDER BY id");
                        $stmt->execute();
                        $studio_questions = $stmt->fetchAll();
                        ?>
                        
                        <p>Кількість питань для студій: <?php echo count($studio_questions); ?> (потрібно 25)</p>
                        
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Питання</th>
                                        <th>Правильна відповідь</th>
                                        <th>Дії</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($studio_questions as $question): ?>
                                    <tr>
                                        <td><?php echo $question['id']; ?></td>
                                        <td><?php echo htmlspecialchars(substr($question['question_text'], 0, 150)); ?>...</td>
                                        <td><?php echo strtoupper($question['correct_answer']); ?></td>
                                        <td class="action-buttons">
                                            <button class="btn-admin btn-edit">✏️</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div id="tab-add" class="tab-content">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="add_question">
                            
                            <div class="form-group">
                                <label>Тип екзамену</label>
                                <select name="exam_type" class="form-control" required>
                                    <option value="master">Для майстрів</option>
                                    <option value="studio">Для студій</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Текст питання</label>
                                <textarea name="question_text" class="form-control" rows="3" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Варіант A</label>
                                <textarea name="option_a" class="form-control" rows="2" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Варіант B</label>
                                <textarea name="option_b" class="form-control" rows="2" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Варіант C</label>
                                <textarea name="option_c" class="form-control" rows="2"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Варіант D</label>
                                <textarea name="option_d" class="form-control" rows="2"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Правильна відповідь</label>
                                <select name="correct_answer" class="form-control" required>
                                    <option value="a">A</option>
                                    <option value="b">B</option>
                                    <option value="c">C</option>
                                    <option value="d">D</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Бали за питання</label>
                                <input type="number" name="points" class="form-control" value="1" min="1" max="10">
                            </div>
                            
                            <button type="submit" class="btn-submit">Додати питання</button>
                        </form>
                    </div>
                </div>
                
                <script>
                    function switchTab(tabName) {
                        // Приховуємо всі вкладки
                        document.querySelectorAll('.tab-content').forEach(tab => {
                            tab.classList.remove('active');
                        });
                        document.querySelectorAll('.tab').forEach(tab => {
                            tab.classList.remove('active');
                        });
                        
                        // Показуємо вибрану вкладку
                        document.getElementById('tab-' + tabName).classList.add('active');
                        event.target.classList.add('active');
                    }
                    
                    function editQuestion(questionId) {
                        alert('Редагування питання ID: ' + questionId);
                        // Тут буде AJAX-запит для завантаження даних питання
                    }
                    
                    function deleteQuestion(questionId) {
                        if (confirm('Видалити це питання?')) {
                            fetch('admin-ajax.php', {
                                method: 'POST',
                                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                                body: 'action=delete_question&question_id=' + questionId
                            }).then(() => location.reload());
                        }
                    }
                </script>
                
            <?php elseif ($current_page === 'settings'): ?>
                <!-- НАЛАШТУВАННЯ -->
                <div class="card">
                    <h2>Налаштування системи</h2>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_settings">
                        
                        <h3>Загальні налаштування</h3>
                        
                        <div class="form-group">
                            <label>Назва сайту</label>
                            <input type="text" name="settings[site_name]" class="form-control" value="Dermasafe">
                        </div>
                        
                        <div class="form-group">
                            <label>Email адміністратора</label>
                            <input type="email" name="settings[admin_email]" class="form-control" value="admin@dermasafe.com.ua">
                        </div>
                        
                        <div class="form-group">
                            <label>Валюта</label>
                            <input type="text" name="settings[currency]" class="form-control" value="грн">
                        </div>
                        
                        <h3>Налаштування екзаменів</h3>
                        
                        <div class="form-group">
                            <label>Кількість питань для майстра</label>
                            <input type="number" name="settings[master_questions]" class="form-control" value="30" min="10" max="100">
                        </div>
                        
                        <div class="form-group">
                            <label>Кількість питань для студії</label>
                            <input type="number" name="settings[studio_questions]" class="form-control" value="25" min="10" max="100">
                        </div>
                        
                        <div class="form-group">
                            <label>Мінімальний бал для складання (%)</label>
                            <input type="number" name="settings[passing_score]" class="form-control" value="80" min="50" max="100">
                        </div>
                        
                        <div class="form-group">
                            <label>Час на екзамен (хвилин)</label>
                            <input type="number" name="settings[exam_time]" class="form-control" value="60" min="15" max="180">
                        </div>
                        
                        <h3>Налаштування оплати</h3>
                        
                        <div class="form-group">
                            <label>Ціна для майстра (грн)</label>
                            <input type="number" name="settings[master_price]" class="form-control" value="500" min="100" max="5000">
                        </div>
                        
                        <div class="form-group">
                            <label>Ціна для студії (грн)</label>
                            <input type="number" name="settings[studio_price]" class="form-control" value="1000" min="100" max="10000">
                        </div>
                        
                        <div class="form-group">
                            <label>Термін дії сертифіката (місяців)</label>
                            <input type="number" name="settings[certificate_validity]" class="form-control" value="12" min="1" max="36">
                        </div>
                        
                        <h3>Налаштування безпеки</h3>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="settings[require_email_verification]" value="1">
                                Вимагати підтвердження email
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="settings[allow_registration]" value="1" checked>
                                Дозволити реєстрацію нових користувачів
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="settings[maintenance_mode]" value="1">
                                Режим технічного обслуговування
                            </label>
                        </div>
                        
                        <button type="submit" class="btn-submit">Зберегти налаштування</button>
                    </form>
                </div>
                
            <?php elseif ($current_page === 'reports'): ?>
                <!-- ЗВІТИ -->
                <div class="card">
                    <h2>Звіти та статистика</h2>
                    
                    <div class="quick-actions">
                        <button class="quick-action-btn" onclick="generateReport('users')">
                            <div class="quick-action-icon">👥</div>
                            <div>Звіт по користувачам</div>
                        </button>
                        <button class="quick-action-btn" onclick="generateReport('exams')">
                            <div class="quick-action-icon">📝</div>
                            <div>Звіт по екзаменам</div>
                        </button>
                        <button class="quick-action-btn" onclick="generateReport('payments')">
                            <div class="quick-action-icon">💰</div>
                            <div>Фінансовий звіт</div>
                        </button>
                        <button class="quick-action-btn" onclick="generateReport('certificates')">
                            <div class="quick-action-icon">🏆</div>
                            <div>Звіт по сертифікатам</div>
                        </button>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <h3>Генерація звіту</h3>
                        
                        <form method="POST" action="generate-report.php" target="_blank">
                            <div class="form-group">
                                <label>Тип звіту</label>
                                <select name="report_type" class="form-control">
                                    <option value="users">Користувачі</option>
                                    <option value="exams">Екзамени</option>
                                    <option value="payments">Оплати</option>
                                    <option value="certificates">Сертифікати</option>
                                    <option value="full">Повний звіт</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Період з</label>
                                <input type="date" name="date_from" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label>Період до</label>
                                <input type="date" name="date_to" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label>Формат</label>
                                <select name="format" class="form-control">
                                    <option value="html">HTML</option>
                                    <option value="pdf">PDF</option>
                                    <option value="excel">Excel</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn-submit">Згенерувати звіт</button>
                        </form>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <h3>Статистика за останні 30 днів</h3>
                        <canvas id="statsChart" width="400" height="200"></canvas>
                    </div>
                </div>
                
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    function generateReport(type) {
                        alert('Генерація звіту: ' + type);
                        // Тут буде запит для генерації звіту
                    }
                    
                    // Приклад графіка
                    const ctx = document.getElementById('statsChart').getContext('2d');
                    const statsChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: ['1', '5', '10', '15', '20', '25', '30'],
                            datasets: [{
                                label: 'Реєстрації',
                                data: [12, 19, 8, 15, 10, 7, 14],
                                borderColor: '#42947b',
                                backgroundColor: 'rgba(66,148,123,0.1)',
                                fill: true
                            }, {
                                label: 'Екзамени',
                                data: [8, 12, 6, 10, 15, 9, 11],
                                borderColor: '#3498db',
                                backgroundColor: 'rgba(52,152,219,0.1)',
                                fill: true
                            }, {
                                label: 'Оплати',
                                data: [5000, 8000, 4500, 12000, 9000, 7000, 11000],
                                borderColor: '#2ecc71',
                                backgroundColor: 'rgba(46,204,113,0.1)',
                                fill: true,
                                yAxisID: 'y1'
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Кількість'
                                    }
                                },
                                y1: {
                                    position: 'right',
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Сума (грн)'
                                    },
                                    grid: {
                                        drawOnChartArea: false
                                    }
                                }
                            }
                        }
                    });
                </script>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Підтвердження виходу
        document.querySelector('.logout-btn').addEventListener('click', function(e) {
            if (!confirm('Вийти з адмін-панелі?')) {
                e.preventDefault();
            }
        });
        
        // Автозбереження вкладки
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = '<?php echo $current_page; ?>';
            const savedTab = localStorage.getItem('admin_tab_' + currentPage);
            
            if (savedTab && document.getElementById('tab-' + savedTab)) {
                switchTab(savedTab);
            }
        });
        
        function switchTab(tabName) {
            // Приховуємо всі вкладки
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Показуємо вибрану вкладку
            const tabElement = document.getElementById('tab-' + tabName);
            if (tabElement) {
                tabElement.classList.add('active');
                event.target.classList.add('active');
                
                // Зберігаємо в localStorage
                const currentPage = '<?php echo $current_page; ?>';
                localStorage.setItem('admin_tab_' + currentPage, tabName);
            }
        }
    </script>
</body>
</html> 