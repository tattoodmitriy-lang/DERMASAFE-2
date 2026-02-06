<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
requireLogin();

$user = getUser();
$exam_type = ($user['user_type'] === 'studio') ? 'studio' : 'master';
$error = '';
$success = '';

// Ціни згідно ТЗ
$prices = [
    'master' => 500, // 500 грн для майстра
    'studio' => 1000 // 1000 грн для студії
];

// Перевірка наявності активної оплати
$stmt = $pdo->prepare("SELECT * FROM payments WHERE user_id = ? AND exam_type = ? AND status IN ('pending', 'completed')");
$stmt->execute([$user['id'], $exam_type]);
$existing_payment = $stmt->fetch();

if ($existing_payment) {
    if ($existing_payment['status'] === 'completed') {
        header('Location: /cabinet/exam.php');
        exit();
    } else {
        $error = 'У вас вже є незавершена оплата. Будь ласка, завершіть її.';
    }
}

// Обробка створення оплати
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existing_payment) {
    try {
        // Генерація унікального номера рахунку
        $invoice_number = 'DS-INV-' . date('Ymd') . '-' . $user['id'] . '-' . rand(1000, 9999);
        
        // Створення запису про оплату
        $stmt = $pdo->prepare("
            INSERT INTO payments (user_id, exam_type, amount, invoice_number, status, created_at)
            VALUES (?, ?, ?, ?, 'pending', NOW())
        ");
        $stmt->execute([
            $user['id'],
            $exam_type,
            $prices[$exam_type],
            $invoice_number
        ]);
        
        $payment_id = $pdo->lastInsertId();
        $success = 'Рахунок успішно створено. Перейдіть до оплати.';
        
    } catch (Exception $e) {
        $error = 'Помилка створення рахунку: ' . $e->getMessage();
    }
}

// Отримання активних оплат користувача
$stmt = $pdo->prepare("
    SELECT * FROM payments 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$stmt->execute([$user['id']]);
$payments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оплата сертифікації - Dermasafe</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/mobile.css">
    <style>
        .payment-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .payment-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #42947b;
        }
        .payment-header h1 {
            color: #42947b;
            margin-bottom: 10px;
        }
        .payment-plans {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .plan-card {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            position: relative;
        }
        .plan-card:hover {
            border-color: #42947b;
            box-shadow: 0 5px 15px rgba(66,148,123,0.1);
        }
        .plan-card.selected {
            border-color: #42947b;
            background: #f8fcfb;
        }
        .plan-badge {
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: #42947b;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .plan-title {
            font-size: 24px;
            font-weight: bold;
            color: #42947b;
            margin-bottom: 15px;
        }
        .plan-price {
            font-size: 36px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
        }
        .plan-price span {
            font-size: 18px;
            color: #666;
        }
        .plan-features {
            list-style: none;
            padding: 0;
            margin: 0 0 25px 0;
            text-align: left;
        }
        .plan-features li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .plan-features li:before {
            content: "✓";
            color: #42947b;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn-pay {
            display: block;
            width: 100%;
            padding: 15px;
            background: #42947b;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-pay:hover {
            background: #367a67;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .payment-history {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .payment-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
            color: #42947b;
        }
        .payment-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        .payment-table tr:hover {
            background: #f8f9fa;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }
        .payment-instructions {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .payment-instructions h3 {
            color: #42947b;
            margin-top: 0;
        }
        .payment-methods {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .payment-method {
            flex: 1;
            min-width: 150px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .payment-method:hover {
            border-color: #42947b;
            background: white;
        }
        .payment-method.selected {
            border-color: #42947b;
            background: #f8fcfb;
        }
        .method-icon {
            font-size: 30px;
            margin-bottom: 10px;
        }
        .method-name {
            font-weight: bold;
            color: #333;
        }
        .mock-payment {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-top: 20px;
        }
        .mock-payment h3 {
            color: #42947b;
            margin-bottom: 20px;
        }
        .btn-mock {
            padding: 12px 30px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="cabinet-content">
        <div class="payment-container">
            <div class="payment-header">
                <h1>Оплата сертифікації</h1>
                <p>Оберіть тариф та сплатіть за сертифікаційний екзамен</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <div class="payment-plans">
                <div class="plan-card <?php echo $exam_type === 'master' ? 'selected' : ''; ?>">
                    <?php if ($exam_type === 'master'): ?>
                        <div class="plan-badge">ВИБРАНО</div>
                    <?php endif; ?>
                    <div class="plan-title">Для тату-майстрів</div>
                    <div class="plan-price">500 <span>грн</span></div>
                    <ul class="plan-features">
                        <li>Індивідуальна сертифікація</li>
                        <li>30 питань з гігієни та безпеки</li>
                        <li>Особистий сертифікат майстра</li>
                        <li>QR-код для перевірки</li>
                        <li>Термін дії: 1 рік</li>
                    </ul>
                    <?php if ($exam_type === 'master'): ?>
                        <form method="POST">
                            <button type="submit" class="btn-pay">ОПЛАТИТИ 500 ГРН</button>
                        </form>
                    <?php else: ?>
                        <button class="btn-pay" style="background: #6c757d;" disabled>ДОСТУПНО ДЛЯ МАЙСТРІВ</button>
                    <?php endif; ?>
                </div>
                
                <div class="plan-card <?php echo $exam_type === 'studio' ? 'selected' : ''; ?>">
                    <?php if ($exam_type === 'studio'): ?>
                        <div class="plan-badge">ВИБРАНО</div>
                    <?php endif; ?>
                    <div class="plan-title">Для тату-студій</div>
                    <div class="plan-price">1000 <span>грн</span></div>
                    <ul class="plan-features">
                        <li>Сертифікація всієї студії</li>
                        <li>25 питань з гігієни та стандартів</li>
                        <li>Сертифікат студії на ім'я власника</li>
                        <li>QR-код для перевірки</li>
                        <li>Термін дії: 1 рік</li>
                        <li>Право на 3 майстрів у студії</li>
                    </ul>
                    <?php if ($exam_type === 'studio'): ?>
                        <form method="POST">
                            <button type="submit" class="btn-pay">ОПЛАТИТИ 1000 ГРН</button>
                        </form>
                    <?php else: ?>
                        <button class="btn-pay" style="background: #6c757d;" disabled>ДОСТУПНО ДЛЯ СТУДІЙ</button>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="payment-instructions">
                <h3>Як працює оплата:</h3>
                <ol>
                    <li>Натисніть кнопку "Оплатити" для обраного тарифу</li>
                    <li>Вас буде перенаправлено на сторінку платежної системи</li>
                    <li>Після успішної оплати ви автоматично повернетесь в систему</li>
                    <li>Статус оплати оновиться в особистому кабінеті</li>
                    <li>Після підтвердження оплати стане доступний екзамен</li>
                </ol>
                
                <div class="payment-methods">
                    <div class="payment-method selected">
                        <div class="method-icon">💳</div>
                        <div class="method-name">Банківська карта</div>
                        <div style="font-size: 12px; color: #666;">Visa/Mastercard</div>
                    </div>
                    <div class="payment-method">
                        <div class="method-icon">🏦</div>
                        <div class="method-name">Приват24</div>
                        <div style="font-size: 12px; color: #666;">Онлайн банкінг</div>
                    </div>
                    <div class="payment-method">
                        <div class="method-icon">📱</div>
                        <div class="method-name">Google Pay</div>
                        <div style="font-size: 12px; color: #666;">Мобільний платіж</div>
                    </div>
                </div>
            </div>
            
            <?php if (isset($payment_id) && $payment_id): ?>
            <div class="mock-payment">
                <h3>Тестовий платіж (DEMO)</h3>
                <p>Для тестування ви можете симулювати успішну або неуспішну оплату.</p>
                <p><strong>Рахунок №:</strong> <?php echo $invoice_number; ?></p>
                <p><strong>Сума:</strong> <?php echo $prices[$exam_type]; ?> грн</p>
                
                <div style="margin-top: 20px;">
                    <button class="btn-mock btn-success" onclick="simulatePayment('success')">Симулювати успішну оплату</button>
                    <button class="btn-mock btn-danger" onclick="simulatePayment('failed')">Симулювати помилку оплати</button>
                </div>
            </div>
            
            <script>
                function simulatePayment(result) {
                    if (result === 'success') {
                        if (confirm('Симулювати успішну оплату? Після цього ви будете перенаправлені на сторінку екзамену.')) {
                            // В реальній системі тут буде запит до платежного шлюзу
                            window.location.href = '/cabinet/payment-complete.php?payment_id=<?php echo $payment_id; ?>&result=success';
                        }
                    } else {
                        if (confirm('Симулювати помилку оплати?')) {
                            alert('Оплату відхилено банком. Спробуйте ще раз або зверніться до банку.');
                        }
                    }
                }
            </script>
            <?php endif; ?>
            
            <?php if (!empty($payments)): ?>
            <div class="payment-history">
                <h3>Історія оплат</h3>
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Рахунок №</th>
                            <th>Тип</th>
                            <th>Сума</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?php echo date('d.m.Y H:i', strtotime($payment['created_at'])); ?></td>
                            <td><?php echo $payment['invoice_number']; ?></td>
                            <td><?php echo $payment['exam_type'] === 'master' ? 'Майстер' : 'Студія'; ?></td>
                            <td><?php echo $payment['amount']; ?> грн</td>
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
                                        $status_class = 'status-failed'; 
                                        $status_text = 'Помилка';
                                        break;
                                }
                                ?>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html> 