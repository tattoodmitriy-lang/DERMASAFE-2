<?php
/**
 * Функції для роботи з системою Dermasafe
 */

/**
 * Отримує кількість завершених екзаменів користувача
 */
function getExamsCompleted($user_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT COUNT(*) FROM exams WHERE user_id = ? AND completed = 1");
    $stmt->execute([$user_id]);
    return (int) $stmt->fetchColumn();
}

/**
 * Отримує кількість успішно складених екзаменів
 */
function getExamsPassed($user_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT COUNT(*) FROM exams WHERE user_id = ? AND completed = 1 AND passed = 1");
    $stmt->execute([$user_id]);
    return (int) $stmt->fetchColumn();
}

/**
 * Отримує статус сертифіката користувача
 */
function getCertificateStatus($user_id) {
    $payment_status = getPaymentStatus($user_id);
    $exam_passed = hasPassedExam($user_id);
    
    if (!$exam_passed) return 'Не складено';
    if ($payment_status !== 'completed') return 'Очікує оплати';
    return 'Оплачено';
}

/**
 * Отримує дату останнього екзамену
 */
function getLastExamDate($user_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT completed_at FROM exams WHERE user_id = ? AND completed = 1 ORDER BY completed_at DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $date = $stmt->fetchColumn();
    return $date ? date('d.m.Y', strtotime($date)) : null;
}

/**
 * Генерує ініціали з імені користувача
 */
function getInitials($name) {
    $parts = explode(' ', $name);
    $initials = '';
    foreach ($parts as $part) {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
    }
    return $initials ?: 'U';
}

/**
 * Отримує поточний активний екзамен користувача
 */
function getCurrentExam($user_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM exams WHERE user_id = ? AND completed = 0 ORDER BY id DESC LIMIT 1");
    $stmt->execute([$user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Створює новий екзамен для користувача
 */
function createNewExam($user_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("INSERT INTO exams (user_id, started_at, status) VALUES (?, NOW(), 'in_progress')");
    $stmt->execute([$user_id]);
    $exam_id = $db->lastInsertId();
    
    $stmt = $db->query("SELECT id FROM questions ORDER BY module, RAND() LIMIT 160");
    $question_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $insertStmt = $db->prepare("INSERT INTO exam_questions (exam_id, question_id, question_order) VALUES (?, ?, ?)");
    $order = 1;
    foreach ($question_ids as $qid) {
        $insertStmt->execute([$exam_id, $qid, $order]);
        $order++;
    }
    
    return getCurrentExam($user_id);
}

/**
 * Отримує наступне питання для екзамену
 */
function getNextQuestion($exam_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT q.*, eq.question_order FROM exam_questions eq JOIN questions q ON eq.question_id = q.id WHERE eq.exam_id = ? AND eq.answered = 0 ORDER BY eq.question_order ASC LIMIT 1");
    $stmt->execute([$exam_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Отримує питання по ID
 */
function getQuestionById($question_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM questions WHERE id = ?");
    $stmt->execute([$question_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Зберігає відповідь на питання
 */
function saveAnswer($exam_id, $question_id, $answer) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("UPDATE exam_questions SET answer = ?, answered_at = NOW(), answered = 1 WHERE exam_id = ? AND question_id = ?");
    return $stmt->execute([$answer, $exam_id, $question_id]);
}

/**
 * Завершує екзамен та розраховує результат
 */
function completeExam($exam_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT COUNT(*) FROM exam_questions eq JOIN questions q ON eq.question_id = q.id WHERE eq.exam_id = ? AND eq.answer = q.correct_answer");
    $stmt->execute([$exam_id]);
    $correct = $stmt->fetchColumn();
    
    $total = 160;
    $score = round(($correct / $total) * 100, 2);
    $passed = $score >= 75 ? 1 : 0;
    
    $stmt = $db->prepare("UPDATE exams SET completed = 1, passed = ?, score = ?, completed_at = NOW(), status = 'completed' WHERE id = ?");
    $stmt->execute([$passed, $score, $exam_id]);
    
    return ['passed' => $passed, 'score' => $score, 'correct' => $correct, 'total' => $total];
}

/**
 * Розраховує результат завершеного екзамену
 */
function calculateExamResult($exam_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM exams WHERE id = ?");
    $stmt->execute([$exam_id]);
    $exam = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$exam || !$exam['completed']) return null;
    
    $start = new DateTime($exam['started_at']);
    $end = new DateTime($exam['completed_at']);
    $interval = $start->diff($end);
    $time_spent = $interval->format('%h год %i хв');
    
    return [
        'passed' => (bool)$exam['passed'],
        'score' => $exam['score'],
        'correct' => round(($exam['score'] / 100) * 160),
        'total' => 160,
        'time_spent' => $time_spent
    ];
}

/**
 * Отримує прогрес екзамену у відсотках
 */
function getExamProgress($exam_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT COUNT(*) FROM exam_questions WHERE exam_id = ? AND answered = 1");
    $stmt->execute([$exam_id]);
    $answered = $stmt->fetchColumn();
    return round(($answered / 160) * 100);
}

/**
 * Перевіряє, чи є попереднє питання
 */
function hasPreviousQuestion($exam_id, $current_question_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT eq.question_id FROM exam_questions eq JOIN questions q ON eq.question_id = q.id WHERE eq.exam_id = ? AND eq.question_order < (SELECT question_order FROM exam_questions WHERE exam_id = ? AND question_id = ?) ORDER BY eq.question_order DESC LIMIT 1");
    $stmt->execute([$exam_id, $exam_id, $current_question_id]);
    return $stmt->fetchColumn() !== false;
}

/**
 * Отримує ID попереднього питання
 */
function getPreviousQuestionId($exam_id, $current_question_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT eq.question_id FROM exam_questions eq WHERE eq.exam_id = ? AND eq.question_order < (SELECT question_order FROM exam_questions WHERE exam_id = ? AND question_id = ?) ORDER BY eq.question_order DESC LIMIT 1");
    $stmt->execute([$exam_id, $exam_id, $current_question_id]);
    return $stmt->fetchColumn();
}

/**
 * Перевіряє, чи є поточне питання останнім
 */
function isLastQuestion($exam_id, $current_question_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT MAX(question_order) FROM exam_questions WHERE exam_id = ?");
    $stmt->execute([$exam_id]);
    $max_order = $stmt->fetchColumn();
    
    $stmt = $db->prepare("SELECT question_order FROM exam_questions WHERE exam_id = ? AND question_id = ?");
    $stmt->execute([$exam_id, $current_question_id]);
    $current_order = $stmt->fetchColumn();
    
    return $current_order == $max_order;
}

/**
 * Отримує номер поточного питання
 */
function getCurrentQuestionNumber($exam_id, $question_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT question_order FROM exam_questions WHERE exam_id = ? AND question_id = ?");
    $stmt->execute([$exam_id, $question_id]);
    return $stmt->fetchColumn();
}

/**
 * Перевіряє статус оплати користувача
 */
function getPaymentStatus($user_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT status FROM payments WHERE user_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $result = $stmt->fetchColumn();
    return $result ?: 'pending';
}

/**
 * Перевіряє, чи склав користувач екзамен
 */
function hasPassedExam($user_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT COUNT(*) FROM exams WHERE user_id = ? AND completed = 1 AND passed = 1");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Генерує номер сертифіката
 */
function generateCertificateNumber($user_id) {
    $prefix = "DERMA";
    $date = date('Ymd');
    $unique = str_pad($user_id, 6, '0', STR_PAD_LEFT);
    $random = strtoupper(substr(md5(microtime()), 0, 4));
    return $prefix . $date . $unique . $random;
}

/**
 * Перевіряє сертифікат по коду
 */
function verifyCertificate($code) {
    if (preg_match('/^DERMA\d{14}[A-Z0-9]{4}$/', $code)) {
        return [
            'valid' => true,
            'name' => 'Тестовий Користувач',
            'certificate_number' => $code,
            'issue_date' => date('d.m.Y')
        ];
    }
    return ['valid' => false];
}

/**
 * Генерує PDF сертифіката
 */
function generateCertificatePDF($user, $certificate_number, $issue_date) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="certificate_' . $certificate_number . '.pdf"');
    echo "PDF генерація буде реалізована наступним етапом";
    exit();
}

/**
 * Функція для виведення помилок (для налагодження)
 */
function displayError($error) {
    if (defined('DEBUG') && DEBUG) {
        echo "<div class='alert alert-error'>Помилка: $error</div>";
    }
}

/**
 * Перенаправлення з повідомленням
 */
function redirectWithMessage($url, $type, $message) {
    $_SESSION[$type] = $message;
    header("Location: $url");
    exit();
}

/**
 * Очищення вхідних даних
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Перевірка email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Генерує випадковий токен
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Форматує дату українською
 */
function formatDateUa($date) {
    $months = [
        'січня', 'лютого', 'березня', 'квітня',
        'травня', 'червня', 'липня', 'серпня',
        'вересня', 'жовтня', 'листопада', 'грудня'
    ];
    
    $timestamp = strtotime($date);
    $day = date('j', $timestamp);
    $month = $months[date('n', $timestamp) - 1];
    $year = date('Y', $timestamp);
    
    return "$day $month $year року";
}

/**
 * Перевіряє, чи існує файл зображення
 */
function getAvatarPath($user_id) {
    $avatar_path = "/uploads/avatars/$user_id.jpg";
    if (file_exists($_SERVER['DOCUMENT_ROOT'] . $avatar_path)) {
        return $avatar_path;
    }
    return "/assets/images/default-avatar.png";
}
?> 