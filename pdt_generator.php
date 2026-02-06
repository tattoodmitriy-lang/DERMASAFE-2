<?php
require_once 'config.php';

function generateCertificatePDF($certificate, $user, $exam) {
    // Перевірка наявності бібліотеки TCPDF
    if (!class_exists('TCPDF')) {
        // Спроба підключити TCPDF
        $tcpdf_path = $_SERVER['DOCUMENT_ROOT'] . '/includes/tcpdf/tcpdf.php';
        if (file_exists($tcpdf_path)) {
            require_once $tcpdf_path;
        } else {
            // Якщо TCPDF немає, створюємо простий PDF за допомогою FPDF або іншої бібліотеки
            return generateSimplePDF($certificate, $user, $exam);
        }
    }
    
    try {
        // Створення PDF за допомогою TCPDF
        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        
        // Встановлення метаданих документа
        $pdf->SetCreator('Dermasafe');
        $pdf->SetAuthor('Dermasafe Certification System');
        $pdf->SetTitle('Сертифікат ' . $certificate['certificate_number']);
        $pdf->SetSubject('Сертифікат тату-майстра/студії');
        
        // Видалення верхнього та нижнього колонтитулів
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        
        // Додавання сторінки
        $pdf->AddPage();
        
        // Основний колір Dermasafe
        $main_color = array(66, 148, 123); // #42947b
        
        // Фон сертифіката
        $pdf->SetFillColor(248, 252, 251);
        $pdf->Rect(0, 0, 297, 210, 'F');
        
        // Декоративні елементи
        $pdf->SetDrawColor(66, 148, 123);
        $pdf->SetLineWidth(2);
        $pdf->Rect(15, 15, 267, 180);
        
        // Водяний знак
        $pdf->SetTextColor(66, 148, 123, 10);
        $pdf->SetFont('dejavusans', 'B', 80);
        $pdf->Rotate(45, 150, 100);
        $pdf->Text(40, 100, 'DERMASAFE');
        $pdf->Rotate(0);
        
        // Логотип (якщо є файл)
        $logo_path = $_SERVER['DOCUMENT_ROOT'] . '/assets/images/logo.png';
        if (file_exists($logo_path)) {
            $pdf->Image($logo_path, 30, 25, 40, 0, 'PNG');
        }
        
        // Заголовок
        $pdf->SetTextColor(66, 148, 123);
        $pdf->SetFont('dejavusans', 'B', 36);
        $pdf->SetY(50);
        $pdf->Cell(0, 20, 'СЕРТИФІКАТ', 0, 1, 'C');
        
        // Підзаголовок
        $cert_type = $certificate['exam_type'] === 'master' ? 'тату-майстра' : 'тату-студії';
        $pdf->SetFont('dejavusans', '', 18);
        $pdf->Cell(0, 10, $cert_type, 0, 1, 'C');
        
        // Номер сертифіката
        $pdf->SetFont('dejavusans', 'B', 24);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetY(90);
        $pdf->Cell(0, 15, '№ ' . $certificate['certificate_number'], 0, 1, 'C');
        
        // Інформація про власника
        $pdf->SetFont('dejavusans', '', 16);
        $pdf->SetY(110);
        $pdf->Cell(0, 10, 'Надається:', 0, 1, 'C');
        
        $pdf->SetFont('dejavusans', 'B', 20);
        $pdf->Cell(0, 15, htmlspecialchars($user['full_name'] ?: $user['email']), 0, 1, 'C');
        
        // Деталі сертифікації
        $pdf->SetFont('dejavusans', '', 14);
        $pdf->SetY(140);
        
        $details = "Підтверджує успішне складання сертифікаційного екзамену \n";
        $details .= "з гігієни та безпеки в тату-індустрії";
        
        $pdf->MultiCell(0, 8, $details, 0, 'C');
        
        // Результати екзамену
        if ($exam) {
            $pdf->SetY(160);
            $pdf->SetFont('dejavusans', '', 12);
            $result_text = "Результат: " . $exam['score'] . " з " . $exam['max_score'] . " балів ";
            $result_text .= "(" . round(($exam['score']/$exam['max_score'])*100, 1) . "%)";
            $pdf->Cell(0, 10, $result_text, 0, 1, 'C');
        }
        
        // Дати
        $pdf->SetY(170);
        $pdf->SetFont('dejavusans', '', 12);
        $date_text = "Видано: " . date('d.m.Y', strtotime($certificate['issued_at'])) . " ";
        $date_text .= "Дійсний до: " . date('d.m.Y', strtotime($certificate['valid_until']));
        $pdf->Cell(0, 10, $date_text, 0, 1, 'C');
        
        // QR-код (якщо є)
        if ($certificate['qr_code_path'] && file_exists($_SERVER['DOCUMENT_ROOT'] . $certificate['qr_code_path'])) {
            $pdf->Image($_SERVER['DOCUMENT_ROOT'] . $certificate['qr_code_path'], 240, 25, 40, 40, 'PNG');
            $pdf->SetFont('dejavusans', '', 8);
            $pdf->SetXY(240, 65);
            $pdf->Cell(40, 5, 'Перевірити сертифікат', 0, 1, 'C');
            $pdf->SetX(240);
            $pdf->Cell(40, 5, SITE_URL . 'verify.php?code=' . $certificate['certificate_number'], 0, 1, 'C');
        }
        
        // Підпис
        $pdf->SetY(190);
        $pdf->SetFont('dejavusans', '', 10);
        $pdf->Cell(0, 5, 'Цей сертифікат видано системою Dermasafe', 0, 1, 'C');
        $pdf->Cell(0, 5, 'https://dermasafe.com.ua', 0, 1, 'C');
        
        // Збереження PDF
        $pdf_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/certificates/' . date('Y/m');
        if (!file_exists($pdf_dir)) {
            mkdir($pdf_dir, 0777, true);
        }
        
        $pdf_filename = 'certificate_' . $certificate['certificate_number'] . '.pdf';
        $pdf_path = '/uploads/certificates/' . date('Y/m') . '/' . $pdf_filename;
        $full_path = $_SERVER['DOCUMENT_ROOT'] . $pdf_path;
        
        $pdf->Output($full_path, 'F');
        
        return $pdf_path;
        
    } catch (Exception $e) {
        error_log('PDF generation error: ' . $e->getMessage());
        return generateSimplePDF($certificate, $user, $exam);
    }
}

function generateSimplePDF($certificate, $user, $exam) {
    // Проста генерація HTML, який можна конвертувати в PDF
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Сертифікат ' . $certificate['certificate_number'] . '</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 0; padding: 40px; background: #f8fcfb; }
            .certificate { border: 3px solid #42947b; padding: 30px; background: white; max-width: 800px; margin: 0 auto; position: relative; }
            .watermark { position: absolute; opacity: 0.1; font-size: 80px; color: #42947b; transform: rotate(-45deg); top: 200px; left: 100px; }
            .header { text-align: center; margin-bottom: 30px; }
            .title { color: #42947b; font-size: 36px; font-weight: bold; margin-bottom: 10px; }
            .subtitle { color: #666; font-size: 20px; }
            .number { text-align: center; font-size: 24px; font-weight: bold; margin: 20px 0; padding: 10px; background: #f0f0f0; }
            .info { margin: 30px 0; }
            .info-row { margin-bottom: 15px; }
            .label { font-weight: bold; color: #42947b; display: inline-block; width: 200px; }
            .dates { text-align: center; margin: 20px 0; }
            .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class="certificate">
            <div class="watermark">DERMASAFE</div>
            
            <div class="header">
                <div class="title">СЕРТИФІКАТ</div>
                <div class="subtitle">' . ($certificate['exam_type'] === 'master' ? 'тату-майстра' : 'тату-студії') . '</div>
            </div>
            
            <div class="number">№ ' . $certificate['certificate_number'] . '</div>
            
            <div class="info">
                <div class="info-row">
                    <span class="label">ПІБ / Назва:</span>
                    ' . htmlspecialchars($user['full_name'] ?: $user['email']) . '
                </div>
                <div class="info-row">
                    <span class="label">Email:</span>
                    ' . htmlspecialchars($user['email']) . '
                </div>
                <div class="info-row">
                    <span class="label">Тип сертифікації:</span>
                    ' . ($certificate['exam_type'] === 'master' ? 'Тату-майстер' : 'Тату-студія') . '
                </div>';
                
    if ($exam) {
        $html .= '
                <div class="info-row">
                    <span class="label">Результат екзамену:</span>
                    ' . $exam['score'] . ' з ' . $exam['max_score'] . ' балів (' . round(($exam['score']/$exam['max_score'])*100, 1) . '%)
                </div>';
    }
    
    $html .= '
            </div>
            
            <div class="dates">
                Видано: ' . date('d.m.Y', strtotime($certificate['issued_at'])) . '<br>
                Дійсний до: ' . date('d.m.Y', strtotime($certificate['valid_until'])) . '
            </div>
            
            <div class="footer">
                Сертифікат видано системою Dermasafe<br>
                https://dermasafe.com.ua<br>
                Перевірити сертифікат: ' . SITE_URL . 'verify.php?code=' . $certificate['certificate_number'] . '
            </div>
        </div>
    </body>
    </html>';
    
    // Збереження HTML
    $html_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/certificates/html/' . date('Y/m');
    if (!file_exists($html_dir)) {
        mkdir($html_dir, 0777, true);
    }
    
    $html_filename = 'certificate_' . $certificate['certificate_number'] . '.html';
    $html_path = '/uploads/certificates/html/' . date('Y/m') . '/' . $html_filename;
    $full_html_path = $_SERVER['DOCUMENT_ROOT'] . $html_path;
    
    file_put_contents($full_html_path, $html);
    
    return $html_path;
}
?> 