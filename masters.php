<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Для майстрів тату та перманенту';
$page_description = 'Сертифікація для майстрів тату та перманентного макіяжу';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Dermasafe</title>
    <meta name="description" content="<?php echo $page_description; ?>">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/mobile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="page-container">
        <div class="container">
            <div class="page-header">
                <h1>Для майстрів тату та перманенту</h1>
                <p>Отримайте офіційну сертифікацію та підвищіть довіру клієнтів</p>
            </div>
            
            <div class="masters-content">
                <section class="benefits-section">
                    <h2>Переваги сертифікації для майстрів</h2>
                    <div class="benefits-grid">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <h3>Довіра клієнтів</h3>
                            <p>Сертифікат підтверджує вашу кваліфікацію та дбайливе ставлення до безпеки</p>
                        </div>
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3>Збільшення доходу</h3>
                            <p>Сертифіковані майстри можуть встановлювати вищі ціни на послуги</p>
                        </div>
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3>Юридичний захист</h3>
                            <p>Офіційний документ захищає вас у разі претензій від клієнтів</p>
                        </div>
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <i class="fas fa-globe"></i>
                            </div>
                            <h3>Міжнародне визнання</h3>
                            <p>Можливість працювати за кордоном та з іноземними клієнтами</p>
                        </div>
                    </div>
                </section>
                
                <section class="pricing-section">
                    <h2>Вартість сертифікації</h2>
                    <div class="pricing-cards">
                        <div class="pricing-card">
                            <div class="pricing-header">
                                <h3>Базовий пакет</h3>
                                <div class="price">1 500 ₴</div>
                                <p>одноразова оплата</p>
                            </div>
                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Доступ до системи тестування</li>
                                <li><i class="fas fa-check"></i> Онлайн-екзамен (160 питань)</li>
                                <li><i class="fas fa-check"></i> Електронний сертифікат</li>
                                <li><i class="fas fa-check"></i> Перевірка онлайн</li>
                                <li><i class="fas fa-check"></i> Безстрокова дія</li>
                            </ul>
                            <a href="/register.php" class="btn btn-primary">Почати</a>
                        </div>
                        
                        <div class="pricing-card featured">
                            <div class="pricing-badge">Популярний</div>
                            <div class="pricing-header">
                                <h3>Професійний пакет</h3>
                                <div class="price">2 500 ₴</div>
                                <p>одноразова оплата</p>
                            </div>
                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Все з Базового пакету</li>
                                <li><i class="fas fa-check"></i> Сертифікат для друку (A4)</li>
                                <li><i class="fas fa-check"></i> Пластикова картка</li>
                                <li><i class="fas fa-check"></i> Внесення до реєстру</li>
                                <li><i class="fas fa-check"></i> Реклама в каталозі</li>
                            </ul>
                            <a href="/register.php" class="btn btn-primary">Обрати</a>
                        </div>
                        
                        <div class="pricing-card">
                            <div class="pricing-header">
                                <h3>Пакет для студії</h3>
                                <div class="price">8 000 ₴</div>
                                <p>за 5 майстрів</p>
                            </div>
                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Сертифікація 5 майстрів</li>
                                <li><i class="fas fa-check"></i> Сертифікат студії</li>
                                <li><i class="fas fa-check"></i> Реклама на головній</li>
                                <li><i class="fas fa-check"></i> Підтримка 24/7</li>
                                <li><i class="fas fa-check"></i> Навчальні матеріали</li>
                            </ul>
                            <a href="/contacts.php" class="btn btn-outline">Зв'язатися</a>
                        </div>
                    </div>
                </section>
                
                <section class="how-it-works-section">
                    <h2>Як отримати сертифікат</h2>
                    <div class="steps-timeline">
                        <div class="step">
                            <div class="step-circle">1</div>
                            <div class="step-content">
                                <h3>Реєстрація</h3>
                                <p>Створіть особистий кабінет на сайті Dermasafe</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-circle">2</div>
                            <div class="step-content">
                                <h3>Підготовка</h3>
                                <p>Вивчіть матеріали з безпеки, гігієни та законодавства</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-circle">3</div>
                            <div class="step-content">
                                <h3>Екзамен</h3>
                                <p>Складіть тест з 160 питань (75% для успіху)</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-circle">4</div>
                            <div class="step-content">
                                <h3>Оплата</h3>
                                <p>Оплатіть сертифікацію зручним способом</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-circle">5</div>
                            <div class="step-content">
                                <h3>Сертифікат</h3>
                                <p>Отримайте сертифікат та додайте його в портфоліо</p>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section class="faq-section">
                    <h2>Поширені питання</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <button class="faq-question">Скільки часу займає сертифікація?</button>
                            <div class="faq-answer">
                                <p>Весь процес займає від 2 до 7 днів. Екзамен можна скласти в будь-який зручний час, а сертифікат видається миттєво після оплати.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <button class="faq-question">Які теми охоплює екзамен?</button>
                            <div class="faq-answer">
                                <p>Екзамен складається з 4 модулів: основи догляду за шкірою, спеціальні процедури, безпека та санітарія, юридичні аспекти.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <button class="faq-question">Чи можна перескладати екзамен?</button>
                            <div class="faq-answer">
                                <p>Так, у разі невдачі ви можете безкоштовно перескласти екзамен через 7 днів.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <button class="faq-question">Як перевірити сертифікат?</button>
                            <div class="faq-answer">
                                <p>Кожен сертифікат має унікальний номер та QR-код для онлайн-перевірки на нашому сайті.</p>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section class="cta-section">
                    <div class="cta-content">
                        <h2>Готові до сертифікації?</h2>
                        <p>Приєднуйтесь до 500+ майстрів, які вже отримали сертифікат Dermasafe</p>
                        <div class="cta-buttons">
                            <a href="/register.php" class="btn btn-primary btn-large">
                                <i class="fas fa-user-plus"></i> Зареєструватися
                            </a>
                            <a href="/login.php" class="btn btn-outline btn-large">
                                <i class="fas fa-sign-in-alt"></i> Увійти в кабінет
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <style>
    .masters-content {
        margin-top: 40px;
    }
    
    .benefits-section {
        margin-bottom: 60px;
    }
    
    .benefits-section h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }
    
    .benefit-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        transition: all 0.3s;
    }
    
    .benefit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        border-color: #42947b;
    }
    
    .benefit-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #42947b, #2d6b5a);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 28px;
    }
    
    .benefit-card h3 {
        color: #333;
        margin-bottom: 15px;
        font-size: 20px;
    }
    
    .benefit-card p {
        color: #666;
        line-height: 1.6;
    }
    
    .pricing-section {
        margin-bottom: 60px;
    }
    
    .pricing-section h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .pricing-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .pricing-card {
        background: white;
        border-radius: 15px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        border: 2px solid #eee;
        position: relative;
        transition: all 0.3s;
    }
    
    .pricing-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .pricing-card.featured {
        border-color: #42947b;
        transform: scale(1.05);
    }
    
    .pricing-card.featured:hover {
        transform: scale(1.05) translateY(-10px);
    }
    
    .pricing-badge {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        background: #42947b;
        color: white;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
    }
    
    .pricing-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    
    .pricing-header h3 {
        color: #333;
        margin-bottom: 15px;
        font-size: 24px;
    }
    
    .price {
        font-size: 48px;
        font-weight: 700;
        color: #42947b;
        margin-bottom: 5px;
    }
    
    .pricing-header p {
        color: #666;
        font-size: 14px;
    }
    
    .pricing-features {
        list-style: none;
        padding: 0;
        margin: 0 0 30px;
        text-align: left;
    }
    
    .pricing-features li {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #555;
    }
    
    .pricing-features i {
        color: #42947b;
    }
    
    .pricing-card .btn {
        width: 100%;
        padding: 15px;
        font-size: 18px;
    }
    
    .how-it-works-section {
        margin-bottom: 60px;
        background: #f8f9fa;
        padding: 60px 30px;
        border-radius: 15px;
    }
    
    .how-it-works-section h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 50px;
        font-size: 32px;
    }
    
    .steps-timeline {
        position: relative;
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .steps-timeline:before {
        content: '';
        position: absolute;
        top: 40px;
        left: 50px;
        right: 50px;
        height: 3px;
        background: #42947b;
        z-index: 1;
    }
    
    .step {
        display: flex;
        align-items: center;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
    }
    
    .step-circle {
        width: 80px;
        height: 80px;
        background: white;
        border: 3px solid #42947b;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: bold;
        color: #42947b;
        flex-shrink: 0;
        margin-right: 30px;
        position: relative;
        z-index: 2;
    }
    
    .step-content {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        flex: 1;
    }
    
    .step-content h3 {
        color: #333;
        margin-bottom: 10px;
        font-size: 20px;
    }
    
    .step-content p {
        color: #666;
        margin: 0;
    }
    
    .faq-section {
        margin-bottom: 60px;
    }
    
    .faq-section h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .faq-list {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .faq-item {
        margin-bottom: 15px;
        border: 1px solid #eee;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .faq-question {
        width: 100%;
        padding: 20px;
        text-align: left;
        background: white;
        border: none;
        font-size: 18px;
        font-weight: 600;
        color: #333;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background 0.3s;
    }
    
    .faq-question:hover {
        background: #f8f9fa;
    }
    
    .faq-question:after {
        content: '+';
        font-size: 24px;
        color: #42947b;
    }
    
    .faq-question.active:after {
        content: '-';
    }
    
    .faq-answer {
        padding: 0 20px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s, padding 0.3s;
        background: #f8f9fa;
    }
    
    .faq-answer.active {
        padding: 20px;
        max-height: 500px;
    }
    
    .faq-answer p {
        margin: 0;
        color: #555;
        line-height: 1.6;
    }
    
    .cta-section {
        background: linear-gradient(135deg, #42947b, #2d6b5a);
        color: white;
        padding: 80px 30px;
        border-radius: 15px;
        text-align: center;
    }
    
    .cta-content h2 {
        margin-bottom: 20px;
        font-size: 36px;
    }
    
    .cta-content p {
        font-size: 18px;
        margin-bottom: 30px;
        opacity: 0.9;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .cta-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .cta-buttons .btn-large {
        padding: 18px 40px;
        font-size: 18px;
        min-width: 200px;
    }
    
    .btn-outline {
        background: transparent;
        border: 2px solid white;
        color: white;
    }
    
    .btn-outline:hover {
        background: white;
        color: #42947b;
    }
    
    @media (max-width: 992px) {
        .steps-timeline:before {
            left: 40px;
            right: 40px;
        }
        
        .step {
            flex-direction: column;
            text-align: center;
            margin-bottom: 50px;
        }
        
        .step-circle {
            margin-right: 0;
            margin-bottom: 20px;
        }
        
        .step-content {
            width: 100%;
        }
    }
    
    @media (max-width: 768px) {
        .pricing-cards {
            grid-template-columns: 1fr;
        }
        
        .pricing-card.featured {
            transform: none;
        }
        
        .pricing-card.featured:hover {
            transform: translateY(-10px);
        }
        
        .benefits-grid {
            grid-template-columns: 1fr;
        }
        
        .steps-timeline:before {
            display: none;
        }
        
        .cta-buttons {
            flex-direction: column;
        }
        
        .cta-buttons .btn {
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }
    }
    
    @media (max-width: 480px) {
        .pricing-card {
            padding: 30px 20px;
        }
        
        .price {
            font-size: 36px;
        }
        
        .cta-content h2 {
            font-size: 28px;
        }
    }
    </style>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // FAQ акордеон
        const faqQuestions = document.querySelectorAll('.faq-question');
        
        faqQuestions.forEach(question => {
            question.addEventListener('click', function() {
                const answer = this.nextElementSibling;
                const isActive = answer.classList.contains('active');
                
                // Закрити всі відповіді
                document.querySelectorAll('.faq-answer').forEach(item => {
                    item.classList.remove('active');
                });
                
                document.querySelectorAll('.faq-question').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Відкрити поточну, якщо вона була закрита
                if (!isActive) {
                    this.classList.add('active');
                    answer.classList.add('active');
                }
            });
        });
        
        // Анімація кроків
        const steps = document.querySelectorAll('.step');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        steps.forEach(step => {
            step.style.opacity = '0';
            step.style.transform = 'translateY(20px)';
            step.style.transition = 'opacity 0.6s, transform 0.6s';
            observer.observe(step);
        });
    });
    </script>
</body>
</html> 