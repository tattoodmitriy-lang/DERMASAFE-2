<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
requireLogin();

$user = getUser();
$exam_type = ($user['user_type'] === 'studio') ? 'studio' : 'master';
$error = '';
$success = '';

// Перевірка доступу до екзамену
$stmt = $pdo->prepare("SELECT * FROM payments WHERE user_id = ? AND status = 'completed' AND exam_type = ?");
$stmt->execute([$user['id'], $exam_type]);
$payment = $stmt->fetch();

if (!$payment) {
    header('Location: /cabinet/payment.php');
    exit();
}

// Перевірка активного екзамену
$stmt = $pdo->prepare("SELECT * FROM exams WHERE user_id = ? AND finished_at IS NULL");
$stmt->execute([$user['id']]);
$active_exam = $stmt->fetch();

// Початок нового екзамену
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !$active_exam) {
    try {
        // Отримання випадкових запитань
        $question_count = $exam_type === 'master' ? 30 : 25;
        $stmt = $pdo->prepare("SELECT * FROM questions WHERE exam_type = ? ORDER BY RAND() LIMIT ?");
        $stmt->execute([$exam_type, $question_count]);
        $questions = $stmt->fetchAll();
        
        if (count($questions) === 0) {
            $error = 'Питання для екзамену ще не додані в систему';
        } else {
            // Створення нового екзамену
            $stmt = $pdo->prepare("INSERT INTO exams (user_id, exam_type, max_score, started_at) VALUES (?, ?, ?, NOW())");
            $max_score = count($questions);
            $stmt->execute([$user['id'], $exam_type, $max_score]);
            $exam_id = $pdo->lastInsertId();
            
            // Збереження запитань до екзамену
            foreach ($questions as $question) {
                $stmt = $pdo->prepare("INSERT INTO exam_questions (exam_id, question_id) VALUES (?, ?)");
                $stmt->execute([$exam_id, $question['id']]);
            }
            
            $active_exam = ['id' => $exam_id, 'questions' => $questions];
            $_SESSION['current_exam_id'] = $exam_id;
        }
    } catch (Exception $e) {
        $error = 'Помилка запуску екзамену: ' . $e->getMessage();
    }
}

// Обробка відповідей
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['current_exam_id'])) {
    $exam_id = $_SESSION['current_exam_id'];
    $user_answers = $_POST['answers'] ?? [];
    $score = 0;
    $total_questions = 0;
    
    try {
        // Отримання запитань екзамену з правильними відповідями
        $stmt = $pdo->prepare("
            SELECT q.* FROM questions q
            INNER JOIN exam_questions eq ON q.id = eq.question_id
            WHERE eq.exam_id = ?
        ");
        $stmt->execute([$exam_id]);
        $questions = $stmt->fetchAll();
        $total_questions = count($questions);
        
        // Перевірка відповідей
        $answers_data = [];
        foreach ($questions as $question) {
            $user_answer = $user_answers[$question['id']] ?? null;
            $is_correct = ($user_answer === $question['correct_answer']);
            
            if ($is_correct) {
                $score += $question['points'];
            }
            
            $answers_data[] = [
                'question_id' => $question['id'],
                'user_answer' => $user_answer,
                'correct_answer' => $question['correct_answer'],
                'is_correct' => $is_correct,
                'points' => $is_correct ? $question['points'] : 0
            ];
        }
        
        $percentage = ($score / $total_questions) * 100;
        $passed = $percentage >= 80; // 80% для успішного складання
        
        // Оновлення результату екзамену
        $stmt = $pdo->prepare("
            UPDATE exams 
            SET score = ?, passed = ?, finished_at = NOW(), answers_data = ?
            WHERE id = ?
        ");
        $stmt->execute([$score, $passed ? 1 : 0, json_encode($answers_data), $exam_id]);
        
        if ($passed) {
            // Генерація номера сертифіката
            $cert_number = 'DS-' . strtoupper($exam_type) . '-' . date('Ymd') . '-' . sprintf('%06d', $exam_id);
            
            // Створення запису сертифіката
            $stmt = $pdo->prepare("
                INSERT INTO certificates (user_id, exam_id, certificate_number, issued_at, valid_until)
                VALUES (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 1 YEAR))
            ");
            $stmt->execute([$user['id'], $exam_id, $cert_number]);
            
            $success = "Вітаємо! Ви успішно склали екзамен з результатом {$percentage}%";
        } else {
            $error = "На жаль, ви не склали екзамен. Ваш результат: {$percentage}%. Мінімальний бал: 80%";
        }
        
        unset($_SESSION['current_exam_id']);
        
    } catch (Exception $e) {
        $error = 'Помилка обробки результатів: ' . $e->getMessage();
    }
}

// Отримання поточних запитань
if (isset($_SESSION['current_exam_id']) && !isset($questions)) {
    $exam_id = $_SESSION['current_exam_id'];
    $stmt = $pdo->prepare("
        SELECT q.* FROM questions q
        INNER JOIN exam_questions eq ON q.id = eq.question_id
        WHERE eq.exam_id = ?
        ORDER BY q.id
    ");
    $stmt->execute([$exam_id]);
    $questions = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сертифікаційний екзамен - Dermasafe</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/mobile.css">
    <style>
        .exam-container {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .exam-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #42947b;
        }
        .exam-header h1 {
            color: #42947b;
            margin-bottom: 10px;
        }
        .exam-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .timer {
            font-size: 24px;
            font-weight: bold;
            color: #42947b;
            padding: 10px 20px;
            background: white;
            border-radius: 5px;
            border: 2px solid #42947b;
        }
        .question-container {
            margin-bottom: 30px;
        }
        .question-box {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
            background: #fdfdfd;
        }
        .question-number {
            display: inline-block;
            background: #42947b;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .question-text {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .options-container {
            display: grid;
            gap: 10px;
        }
        .option-label {
            display: flex;
            align-items: flex-start;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .option-label:hover {
            background: #f5f5f5;
            border-color: #42947b;
        }
        .option-label input {
            margin-right: 10px;
            margin-top: 3px;
        }
        .option-text {
            flex: 1;
        }
        .exam-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        .btn {
            padding: 12px 30px;
            border-radius: 5px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-submit {
            background: #42947b;
            color: white;
        }
        .btn-submit:hover {
            background: #367a67;
        }
        .btn-cancel {
            background: #f8f9fa;
            color: #666;
            border: 1px solid #ddd;
        }
        .btn-cancel:hover {
            background: #e9ecef;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .exam-complete {
            text-align: center;
            padding: 40px 20px;
        }
        .exam-complete h2 {
            color: #42947b;
            margin-bottom: 20px;
        }
        .result-badge {
            display: inline-block;
            padding: 10px 30px;
            border-radius: 30px;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .result-pass {
            background: #d4edda;
            color: #155724;
        }
        .result-fail {
            background: #f8d7da;
            color: #721c24;
        }
        .progress-bar {
            height: 20px;
            background: #f0f0f0;
            border-radius: 10px;
            margin: 20px 0;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: #42947b;
            transition: width 0.5s;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="cabinet-content">
        <div class="exam-container">
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="exam-complete">
                    <h2>Екзамен завершено!</h2>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    
                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
                    $stmt->execute([$exam_id]);
                    $exam_result = $stmt->fetch();
                    
                    if ($exam_result['passed']):
                    ?>
                        <div class="result-badge result-pass">УСПІШНО</div>
                        <p>Ви успішно склали сертифікаційний екзамен!</p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo ($exam_result['score']/$exam_result['max_score'])*100; ?>%"></div>
                        </div>
                        <p><strong>Результат:</strong> <?php echo $exam_result['score']; ?> з <?php echo $exam_result['max_score']; ?> балів</p>
                        
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM certificates WHERE exam_id = ?");
                        $stmt->execute([$exam_id]);
                        $certificate = $stmt->fetch();
                        ?>
                        
                        <div style="margin: 30px 0;">
                            <h3>Ваш сертифікат готовий</h3>
                            <p>Номер сертифіката: <strong><?php echo $certificate['certificate_number']; ?></strong></p>
                            <p>Дійсний до: <?php echo date('d.m.Y', strtotime($certificate['valid_until'])); ?></p>
                            
                            <div style="margin-top: 20px;">
                                <a href="/cabinet/certificate.php?id=<?php echo $certificate['id']; ?>" class="btn btn-submit">Переглянути сертифікат</a>
                                <a href="/cabinet/" class="btn btn-cancel">В кабінет</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="result-badge result-fail">НЕ СКЛАДЕНО</div>
                        <p>На жаль, ви не досягли мінімального порогу у 80%.</p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo ($exam_result['score']/$exam_result['max_score'])*100; ?>%"></div>
                        </div>
                        <p><strong>Ваш результат:</strong> <?php echo $exam_result['score']; ?> з <?php echo $exam_result['max_score']; ?> балів</p>
                        
                        <div style="margin-top: 30px;">
                            <p>Ви можете спробувати ще раз через 24 години.</p>
                            <a href="/cabinet/" class="btn btn-submit">Повернутися в кабінет</a>
                        </div>
                    <?php endif; ?>
                </div>
                
            <?php elseif (isset($questions) && is_array($questions) && count($questions) > 0): ?>
                <div class="exam-header">
                    <h1>Сертифікаційний екзамен</h1>
                    <p>Тип: <?php echo $exam_type === 'master' ? 'Для тату-майстрів' : 'Для тату-студій'; ?></p>
                    <p>Кількість запитань: <?php echo count($questions); ?></p>
                </div>
                
                <div class="exam-info">
                    <div>
                        <strong>Час:</strong> Необмежено<br>
                        <strong>Мінімальний бал:</strong> 80%
                    </div>
                    <div class="timer" id="examTimer">--:--</div>
                </div>
                
                <form method="POST" action="" id="examForm">
                    <input type="hidden" name="exam_id" value="<?php echo $_SESSION['current_exam_id']; ?>">
                    
                    <?php foreach ($questions as $index => $question): ?>
                    <div class="question-container">
                        <div class="question-box">
                            <div class="question-number">Питання <?php echo $index + 1; ?></div>
                            <div class="question-text"><?php echo htmlspecialchars($question['question_text']); ?></div>
                            
                            <div class="options-container">
                                <?php if ($question['option_a']): ?>
                                <label class="option-label">
                                    <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="a" required>
                                    <div class="option-text">
                                        <strong>A:</strong> <?php echo htmlspecialchars($question['option_a']); ?>
                                    </div>
                                </label>
                                <?php endif; ?>
                                
                                <?php if ($question['option_b']): ?>
                                <label class="option-label">
                                    <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="b">
                                    <div class="option-text">
                                        <strong>B:</strong> <?php echo htmlspecialchars($question['option_b']); ?>
                                    </div>
                                </label>
                                <?php endif; ?>
                                
                                <?php if ($question['option_c']): ?>
                                <label class="option-label">
                                    <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="c">
                                    <div class="option-text">
                                        <strong>C:</strong> <?php echo htmlspecialchars($question['option_c']); ?>
                                    </div>
                                </label>
                                <?php endif; ?>
                                
                                <?php if ($question['option_d']): ?>
                                <label class="option-label">
                                    <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="d">
                                    <div class="option-text">
                                        <strong>D:</strong> <?php echo htmlspecialchars($question['option_d']); ?>
                                    </div>
                                </label>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="exam-actions">
                        <a href="/cabinet/" class="btn btn-cancel" onclick="return confirm('Ви впевнені? Прогрес буде втрачено.');">Відмінити екзамен</a>
                        <button type="submit" class="btn btn-submit">Завершити екзамен та перевірити відповіді</button>
                    </div>
                </form>
                
                <script>
                    // Таймер (для показу, реальний час не обмежений)
                    let seconds = 0;
                    const timerElement = document.getElementById('examTimer');
                    
                    function updateTimer() {
                        seconds++;
                        const hours = Math.floor(seconds / 3600);
                        const minutes = Math.floor((seconds % 3600) / 60);
                        const secs = seconds % 60;
                        
                        timerElement.textContent = 
                            (hours > 0 ? hours.toString().padStart(2, '0') + ':' : '') +
                            minutes.toString().padStart(2, '0') + ':' +
                            secs.toString().padStart(2, '0');
                    }
                    
                    setInterval(updateTimer, 1000);
                    
                    // Перевірка заповнення всіх відповідей
                    document.getElementById('examForm').addEventListener('submit', function(e) {
                        const unanswered = [];
                        const radioGroups = document.querySelectorAll('input[type="radio"]');
                        const groups = {};
                        
                        radioGroups.forEach(radio => {
                            const name = radio.name;
                            if (!groups[name]) groups[name] = [];
                            groups[name].push(radio);
                        });
                        
                        for (const name in groups) {
                            const checked = groups[name].some(radio => radio.checked);
                            if (!checked) {
                                const questionNum = name.match(/answers\[(\d+)\]/)[1];
                                unanswered.push(questionNum);
                            }
                        }
                        
                        if (unanswered.length > 0) {
                            e.preventDefault();
                            alert('Будь ласка, дайте відповідь на всі запитання.\nНе відповідені питання: ' + unanswered.join(', '));
                            return false;
                        }
                        
                        if (!confirm('Ви впевнені, що хочете завершити екзамен? Після цього ви не зможете змінити відповіді.')) {
                            e.preventDefault();
                            return false;
                        }
                        
                        return true;
                    });
                    
                    // Автозбереження відповідей
                    function saveAnswers() {
                        const answers = {};
                        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
                            answers[radio.name] = radio.value;
                        });
                        localStorage.setItem('exam_answers', JSON.stringify(answers));
                    }
                    
                    function loadAnswers() {
                        const saved = localStorage.getItem('exam_answers');
                        if (saved) {
                            const answers = JSON.parse(saved);
                            for (const name in answers) {
                                const radio = document.querySelector(`input[name="${name}"][value="${answers[name]}"]`);
                                if (radio) radio.checked = true;
                            }
                        }
                    }
                    
                    document.querySelectorAll('input[type="radio"]').forEach(radio => {
                        radio.addEventListener('change', saveAnswers);
                    });
                    
                    window.addEventListener('load', loadAnswers);
                </script>
                
            <?php elseif ($error): ?>
                <div class="exam-complete">
                    <h2>Помилка</h2>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <a href="/cabinet/" class="btn btn-submit">Повернутися в кабінет</a>
                </div>
            <?php else: ?>
                <div class="exam-complete">
                    <h2>Підготовка до екзамену</h2>
                    <p>Для початку екзамену натисніть кнопку нижче.</p>
                    
                    <div style="margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                        <h3>Інформація про екзамен:</h3>
                        <ul style="text-align: left; display: inline-block;">
                            <li>Тип: <strong><?php echo $exam_type === 'master' ? 'Для тату-майстрів' : 'Для тату-студій'; ?></strong></li>
                            <li>Кількість запитань: <strong><?php echo $exam_type === 'master' ? '30' : '25'; ?></strong></li>
                            <li>Час: <strong>Необмежений</strong></li>
                            <li>Мінімальний бал: <strong>80%</strong></li>
                            <li>Результат: <strong>Миттєвий</strong></li>
                        </ul>
                    </div>
                    
                    <form method="GET" action="">
                        <button type="submit" class="btn btn-submit" style="padding: 15px 50px; font-size: 18px;">
                            РОЗПОЧАТИ ЕКЗАМЕН
                        </button>
                    </form>
                    
                    <div style="margin-top: 20px;">
                        <a href="/cabinet/" class="btn btn-cancel">Відмінити</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html> 