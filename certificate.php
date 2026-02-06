<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
requireLogin();

$user = getUser();
$error = '';
$success = '';
$certificate = null;
$exam = null;

// Отримання ID сертифіката з GET-параметра або останнього активного
$certificate_id = $_GET['id'] ?? null;

if ($certificate_id) {
    // Отримання конкретного сертифіката
    $stmt = $pdo->prepare("
        SELECT c.*, e.exam_type, e.score, e.max_score, e.finished_at 
        FROM certificates c
        LEFT JOIN exams e ON c.exam_id = e.id
        WHERE c.id = ? AND c.user_id = ? AND c.is_active = 1
    ");
    $stmt->execute([$certificate_id, $user['id']]);
    $certificate = $stmt->fetch();
} else {
    // Отримання останнього активного сертифіката
    $stmt = $pdo->prepare("
        SELECT c.*, e.exam_type, e.score, e.max_score, e.finished_at 
        FROM certificates c
        LEFT JOIN exams e ON c.exam_id = e.id
        WHERE c.user_id = ? AND c.is_active = 1
        ORDER BY c.issued_at DESC 
        LIMIT 1
    ");
    $stmt->execute([$user['id']]);
    $certificate = $stmt->fetch();
}

if (!$certificate) {
    $error = 'Сертифікат не знайдено або він не активний.';
}

// Отримання даних екзамену
if ($certificate && $certificate['exam_id']) {
    $stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
    $stmt->execute([$certificate['exam_id']]);
    $exam = $stmt->fetch();
}

// Генерація PDF сертифіката
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_pdf']) && $certificate) {
    require_once '../includes/pdf_generator.php';
    
    $pdf_path = generateCertificatePDF($certificate, $user, $exam);
    
    if ($pdf_path) {
        // Оновлення шляху до PDF в базі даних
        $stmt = $pdo->prepare("UPDATE certificates SET pdf_path = ? WHERE id = ?");
        $stmt->execute([$pdf_path, $certificate['id']]);
        
        $certificate['pdf_path'] = $pdf_path;
        $success = 'PDF сертифіката успішно згенеровано!';
    } else {
        $error = 'Помилка генерації PDF сертифіката.';
    }
}

// Генерація QR-коду
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_qr']) && $certificate) {
    require_once '../includes/functions.php';
    
    $verification_url = SITE_URL . 'verify.php?code=' . $certificate['certificate_number'];
    $qr_path = generateQRCode($verification_url, $certificate['certificate_number']);
    
    if ($qr_path) {
        // Оновлення шляху до QR-коду в базі даних
        $stmt = $pdo->prepare("UPDATE certificates SET qr_code_path = ? WHERE id = ?");
        $stmt->execute([$qr_path, $certificate['id']]);
        
        $certificate['qr_code_path'] = $qr_path;
        $success = 'QR-код успішно згенеровано!';
    } else {
        $error = 'Помилка генерації QR-коду.';
    }
}

// Перевірка дійсності сертифіката
$is_valid = false;
if ($certificate && $certificate['valid_until']) {
    $current_date = new DateTime();
    $valid_until = new DateTime($certificate['valid_until']);
    $is_valid = ($current_date <= $valid_until);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мій сертифікат - Dermasafe</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/mobile.css">
    <style>
        .certificate-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        .certificate-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #42947b;
        }
        .certificate-header h1 {
            color: #42947b;
            margin-bottom: 10px;
        }
        .certificate-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        .certificate-preview {
            border: 2px solid #42947b;
            border-radius: 10px;
            padding: 40px;
            background: #f8fcfb;
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .certificate-title {
            font-size: 36px;
            color: #42947b;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .certificate-subtitle {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }
        .certificate-info {
            margin: 30px 0;
            text-align: left;
            display: inline-block;
        }
        .info-row {
            margin-bottom: 15px;
            font-size: 16px;
        }
        .info-label {
            font-weight: bold;
            color: #42947b;
            min-width: 200px;
            display: inline-block;
        }
        .certificate-number {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin: 20px 0;
            padding: 10px 20px;
            background: #f0f0f0;
            border-radius: 5px;
            display: inline-block;
        }
        .validity-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
        }
        .valid {
            background: #d4edda;
            color: #155724;
        }
        .expired {
            background: #f8d7da;
            color: #721c24;
        }
        .qr-container {
            margin: 30px 0;
        }
        .qr-code {
            display: inline-block;
            padding: 20px;
            background: white;
            border-radius: 10px;
            border: 1px solid #ddd;
        }
        .qr-code img {
            max-width: 200px;
            height: auto;
        }
        .actions-container {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 30px;
            justify-content: center;
        }
        .btn {
            padding: 12px 30px;
            border-radius: 5px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary {
            background: #42947b;
            color: white;
        }
        .btn-primary:hover {
            background: #367a67;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-icon {
            margin-right: 8px;
        }
        .verification-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        .verification-link {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            word-break: break-all;
            margin: 15px 0;
            font-family: monospace;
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
        .certificate-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .detail-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }
        .detail-card h3 {
            color: #42947b;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .watermark {
            position: absolute;
            opacity: 0.1;
            font-size: 120px;
            color: #42947b;
            transform: rotate(-45deg);
            z-index: 0;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="cabinet-content">
        <div class="certificate-container">
            <div class="certificate-header">
                <h1>Сертифікат сертифікації</h1>
                <p>Офіційний документ, що підтверджує вашу кваліфікацію</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <div style="text-align: center; margin-top: 30px;">
                    <a href="/cabinet/" class="btn btn-primary">← Повернутися в кабінет</a>
                </div>
            <?php elseif ($certificate): ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <div class="certificate-card">
                    <div class="certificate-preview">
                        <div class="watermark">DERMASAFE</div>
                        
                        <div class="validity-badge <?php echo $is_valid ? 'valid' : 'expired'; ?>">
                            <?php echo $is_valid ? 'ДІЙСНИЙ' : 'НЕДІЙСНИЙ'; ?>
                        </div>
                        
                        <div class="certificate-title">СЕРТИФІКАТ</div>
                        <div class="certificate-subtitle">
                            <?php echo $certificate['exam_type'] === 'master' ? 'тату-майстра' : 'тату-студії'; ?>
                        </div>
                        
                        <div class="certificate-number">
                            № <?php echo $certificate['certificate_number']; ?>
                        </div>
                        
                        <div class="certificate-info">
                            <div class="info-row">
                                <span class="info-label">ПІБ / Назва:</span>
                                <span><?php echo htmlspecialchars($user['full_name'] ?: $user['email']); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Email:</span>
                                <span><?php echo htmlspecialchars($user['email']); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Тип сертифікації:</span>
                                <span>
                                    <?php echo $certificate['exam_type'] === 'master' ? 'Тату-майстер' : 'Тату-студія'; ?>
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Дата видачі:</span>
                                <span><?php echo date('d.m.Y', strtotime($certificate['issued_at'])); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Дійсний до:</span>
                                <span><?php echo date('d.m.Y', strtotime($certificate['valid_until'])); ?></span>
                            </div>
                            <?php if ($exam): ?>
                            <div class="info-row">
                                <span class="info-label">Результат екзамену:</span>
                                <span><?php echo $exam['score']; ?> / <?php echo $exam['max_score']; ?> балів</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($certificate['qr_code_path']): ?>
                        <div class="qr-container">
                            <div class="qr-code">
                                <img src="<?php echo $certificate['qr_code_path']; ?>" alt="QR-код сертифіката">
                            </div>
                            <p style="font-size: 14px; color: #666; margin-top: 10px;">
                                QR-код для перевірки дійсності
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="actions-container">
                        <form method="POST" style="display: inline;">
                            <button type="submit" name="generate_pdf" class="btn btn-primary">
                                <span class="btn-icon">📄</span> Генерувати PDF
                            </button>
                        </form>
                        
                        <?php if ($certificate['pdf_path'] && file_exists($_SERVER['DOCUMENT_ROOT'] . $certificate['pdf_path'])): ?>
                        <a href="<?php echo $certificate['pdf_path']; ?>" target="_blank" class="btn btn-success">
                            <span class="btn-icon">⬇️</span> Завантажити PDF
                        </a>
                        <?php endif; ?>
                        
                        <form method="POST" style="display: inline;">
                            <button type="submit" name="generate_qr" class="btn btn-secondary">
                                <span class="btn-icon">🔳</span> Генерувати QR-код
                            </button>
                        </form>
                        
                        <button onclick="window.print()" class="btn btn-secondary">
                            <span class="btn-icon">🖨️</span> Друк
                        </button>
                        
                        <a href="/cabinet/" class="btn btn-secondary">
                            <span class="btn-icon">←</span> В кабінет
                        </a>
                    </div>
                </div>
                
                <div class="certificate-details">
                    <div class="detail-card">
                        <h3>Інформація про сертифікат</h3>
                        <div class="info-row">
                            <span class="info-label">ID сертифіката:</span>
                            <span><?php echo $certificate['id']; ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Статус:</span>
                            <span><?php echo $certificate['is_active'] ? 'Активний' : 'Неактивний'; ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Дата створення:</span>
                            <span><?php echo date('d.m.Y H:i:s', strtotime($certificate['issued_at'])); ?></span>
                        </div>
                        <?php if ($certificate['exam_id']): ?>
                        <div class="info-row">
                            <span class="info-label">ID екзамену:</span>
                            <span><?php echo $certificate['exam_id']; ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="detail-card">
                        <h3>Додаткова інформація</h3>
                        <?php if ($user['studio_name']): ?>
                        <div class="info-row">
                            <span class="info-label">Студія:</span>
                            <span><?php echo htmlspecialchars($user['studio_name']); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($user['city']): ?>
                        <div class="info-row">
                            <span class="info-label">Місто:</span>
                            <span><?php echo htmlspecialchars($user['city']); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($user['phone']): ?>
                        <div class="info-row">
                            <span class="info-label">Телефон:</span>
                            <span><?php echo htmlspecialchars($user['phone']); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="info-row">
                            <span class="info-label">Тип користувача:</span>
                            <span>
                                <?php 
                                switch($user['user_type']) {
                                    case 'master': echo 'Тату-майстер'; break;
                                    case 'studio': echo 'Тату-студія'; break;
                                    case 'admin': echo 'Адміністратор'; break;
                                }
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="verification-section">
                    <h3>Перевірка дійсності сертифіката</h3>
                    <p>Надайте це посилання для перевірки дійсності вашого сертифіката:</p>
                    
                    <div class="verification-link">
                        <?php echo SITE_URL; ?>verify.php?code=<?php echo $certificate['certificate_number']; ?>
                    </div>
                    
                    <p style="font-size: 14px; color: #666;">
                        Сторона перевірки покаже інформацію про сертифікат без персональних даних.
                    </p>
                    
                    <div style="margin-top: 15px;">
                        <button onclick="copyVerificationLink()" class="btn btn-primary">
                            <span class="btn-icon">📋</span> Копіювати посилання
                        </button>
                    </div>
                </div>
                
                <script>
                    function copyVerificationLink() {
                        const link = '<?php echo SITE_URL; ?>verify.php?code=<?php echo $certificate['certificate_number']; ?>';
                        navigator.clipboard.writeText(link).then(() => {
                            alert('Посилання скопійовано в буфер обміну!');
                        }).catch(err => {
                            alert('Не вдалося скопіювати посилання');
                        });
                    }
                    
                    // Друкована версія
                    const style = document.createElement('style');
                    style.textContent = `
                        @media print {
                            body * {
                                visibility: hidden;
                            }
                            .certificate-preview, .certificate-preview * {
                                visibility: visible;
                            }
                            .certificate-preview {
                                position: absolute;
                                left: 0;
                                top: 0;
                                width: 100%;
                                box-shadow: none;
                                border: 2px solid #000;
                            }
                            .btn, .actions-container, .verification-section, 
                            .certificate-details, .alert, .certificate-header,
                            .sidebar {
                                display: none !important;
                            }
                        }
                    `;
                    document.head.appendChild(style);
                </script>
                
            <?php else: ?>
                <div class="certificate-card" style="text-align: center; padding: 50px 20px;">
                    <h2 style="color: #666; margin-bottom: 20px;">Сертифікат не знайдено</h2>
                    <p style="margin-bottom: 30px; color: #666;">
                        У вас ще немає активного сертифіката.<br>
                        Для отримання сертифікату необхідно скласти екзамен.
                    </p>
                    
                    <?php 
                    // Перевірка, чи користувач має успішний екзамен без сертифіката
                    $stmt = $pdo->prepare("
                        SELECT * FROM exams 
                        WHERE user_id = ? AND passed = 1 
                        AND NOT EXISTS (
                            SELECT 1 FROM certificates 
                            WHERE certificates.exam_id = exams.id
                        )
                        ORDER BY finished_at DESC 
                        LIMIT 1
                    ");
                    $stmt->execute([$user['id']]);
                    $passed_exam = $stmt->fetch();
                    
                    if ($passed_exam):
                    ?>
                        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                            <h3 style="color: #42947b;">У вас є успішний екзамен!</h3>
                            <p>Результат: <?php echo $passed_exam['score']; ?> / <?php echo $passed_exam['max_score']; ?> балів</p>
                            <p>Дата: <?php echo date('d.m.Y', strtotime($passed_exam['finished_at'])); ?></p>
                            
                            <form method="POST" action="/cabinet/certificate.php">
                                <input type="hidden" name="exam_id" value="<?php echo $passed_exam['id']; ?>">
                                <button type="submit" name="create_certificate" class="btn btn-primary" style="margin-top: 15px;">
                                    Створити сертифікат
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
                        <a href="/cabinet/exam.php" class="btn btn-primary">
                            Перейти до екзамену
                        </a>
                        <a href="/cabinet/" class="btn btn-secondary">
                            В кабінет
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html> 