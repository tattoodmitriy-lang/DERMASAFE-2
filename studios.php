<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Для студій та салонів';
$page_description = 'Сертифікація для студій та салонів тату та перманентного макіяжу';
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
                <h1>Для студій та салонів</h1>
                <p>Сертифікація всієї команди та підвищення репутації вашого бізнесу</p>
            </div>
            
            <div class="studios-content">
                <section class="studio-benefits">
                    <h2>Чому студіям потрібна сертифікація?</h2>
                    <div class="studio-grid">
                        <div class="studio-card">
                            <div class="studio-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h3>Репутація студії</h3>
                            <p>Сертифікація всіх майстрів підвищує довіру клієнтів до студії в цілому</p>
                        </div>
                        <div class="studio-card">
                            <div class="studio-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3>Єдиний стандарт</h3>
                            <p>Усі майстри працюють за однаковими стандартами безпеки та якості</p>
                        </div>
                        <div class="studio-card">
                            <div class="studio-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3>Зменшення ризиків</h3>
                            <p>Сертифіковані майстри знають всі норми безпеки та санітарії</p>
                        </div>
                        <div class="studio-card">
                            <div class="studio-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3>Конкурентна перевага</h3>
                            <p>Сертифікована студія виділяється на ринку та залучає більше клієнтів</p>
                        </div>
                    </div>
                </section>
                
                <section class="studio-packages">
                    <h2>Пакети для студій</h2>
                    <div class="packages-grid">
                        <div class="package-card">
                            <div class="package-header">
                                <h3>Мала студія</h3>
                                <div class="package-price">5 000 ₴</div>
                                <p class="package-subtitle">до 3 майстрів</p>
                            </div>
                            <ul class="package-features">
                                <li><i class="fas fa-check"></i> Сертифікація 3 майстрів</li>
                                <li><i class="fas fa-check"></i> Сертифікат студії (електронний)</li>
                                <li><i class="fas fa-check"></i> Перелік в каталозі студій</li>
                                <li><i class="fas fa-check"></i> Підтримка 12 місяців</li>
                                <li><i class="fas fa-times"></i> Додаткові бонуси</li>
                            </ul>
                            <a href="/contacts.php" class="btn btn-outline">Детальніше</a>
                        </div>
                        
                        <div class="package-card popular">
                            <div class="popular-badge">Найпопулярніший</div>
                            <div class="package-header">
                                <h3>Середня студія</h3>
                                <div class="package-price">8 000 ₴</div>
                                <p class="package-subtitle">до 5 майстрів</p>
                            </div>
                            <ul class="package-features">
                                <li><i class="fas fa-check"></i> Сертифікація 5 майстрів</li>
                                <li><i class="fas fa-check"></i> Сертифікат студії (для друку)</li>
                                <li><i class="fas fa-check"></i> Реклама на головній сторінці</li>
                                <li><i class="fas fa-check"></i> Підтримка 24/7</li>
                                <li><i class="fas fa-check"></i> Навчальні матеріали</li>
                            </ul>
                            <a href="/contacts.php" class="btn btn-primary">Обрати</a>
                        </div>
                        
                        <div class="package-card">
                            <div class="package-header">
                                <h3>Велика студія</h3>
                                <div class="package-price">15 000 ₴</div>
                                <p class="package-subtitle">до 10 майстрів</p>
                            </div>
                            <ul class="package-features">
                                <li><i class="fas fa-check"></i> Сертифікація 10 майстрів</li>
                                <li><i class="fas fa-check"></i> Платинова підтримка</li>
                                <li><i class="fas fa-check"></i> Індивідуальний контракт</li>
                                <li><i class="fas fa-check"></i> Особистий менеджер</li>
                                <li><i class="fas fa-check"></i> Тренінги для команди</li>
                            </ul>
                            <a href="/contacts.php" class="btn btn-outline">Детальніше</a>
                        </div>
                    </div>
                </section>
                
                <section class="certification-process">
                    <h2>Процес сертифікації студії</h2>
                    <div class="process-container">
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h3>Консультація</h3>
                                <p>Обговорюємо потреби вашої студії та підбираємо оптимальний пакет</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h3>Реєстрація команди</h3>
                                <p>Створюємо акаунти для всіх майстрів вашої студії</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h3>Навчання</h3>
                                <p>Майстри вивчають матеріали та готуються до екзамену</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h3>Сертифікація</h3>
                                <p>Усі майстри складають екзамен та отримують сертифікати</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-number">5</div>
                            <div class="step-content">
                                <h3>Сертифікат студії</h3>
                                <p>Ви отримуєте офіційний сертифікат для вашої студії</p>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section class="studios-showcase">
                    <h2>Сертифіковані студії</h2>
                    <div class="studios-list">
                        <div class="studio-item">
                            <div class="studio-logo">
                                <div class="logo-placeholder">TD</div>
                            </div>
                            <div class="studio-info">
                                <h3>Tattoo Dream</h3>
                                <p class="studio-location">Київ, 5 майстрів</p>
                                <p class="studio-certified">Сертифікована з 2023</p>
                            </div>
                        </div>
                        <div class="studio-item">
                            <div class="studio-logo">
                                <div class="logo-placeholder">AP</div>
                            </div>
                            <div class="studio-info">
                                <h3>Art Permanent</h3>
                                <p class="studio-location">Львів, 3 майстри</p>
                                <p class="studio-certified">Сертифікована з 2024</p>
                            </div>
                        </div>
                        <div class="studio-item">
                            <div class="studio-logo">
                                <div class="logo-placeholder">SB</div>
                            </div>
                            <div class="studio-info">
                                <h3>Style Beauty</h3>
                                <p class="studio-location">Одеса, 7 майстрів</p>
                                <p class="studio-certified">Сертифікована з 2023</p>
                            </div>
                        </div>
                        <div class="studio-item">
                            <div class="studio-logo">
                                <div class="logo-placeholder">PM</div>
                            </div>
                            <div class="studio-info">
                                <h3>Perfect Makeup</h3>
                                <p class="studio-location">Харків, 4 майстри</p>
                                <p class="studio-certified">Сертифікована з 2024</p>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section class="studio-faq">
                    <h2>Питання від студій</h2>
                    <div class="faq-container">
                        <div class="faq-item">
                            <h3>Чи можна додати майстра пізніше?</h3>
                            <p>Так, ви можете докупити сертифікацію для додаткових майстрів зі знижкою 20% від стандартної ціни.</p>
                        </div>
                        <div class="faq-item">
                            <h3>Як довго діє сертифікат студії?</h3>
                            <p>Сертифікат студії діє 1 рік. Після закінчення терміну можна продовжити за спрощеною процедурою.</p>
                        </div>
                        <div class="faq-item">
                            <h3>Чи можна пройти сертифікацію віддалено?</h3>
                            <p>Так, весь процес відбувається онлайн. Наш менеджер проведе консультацію по відеозв'язку.</p>
                        </div>
                        <div class="faq-item">
                            <h3>Що входить у підтримку?</h3>
                            <p>Консультації з питань безпеки, оновлення матеріалів, допомога з верифікацією сертифікатів.</p>
                        </div>
                    </div>
                </section>
                
                <section class="contact-cta">
                    <div class="cta-content">
                        <h2>Зробіть вашу студію сертифікованою</h2>
                        <p>Заповніть форму і наш менеджер зв'яжеться з вами для консультації</p>
                        <form class="studio-form" id="studioContactForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <input type="text" placeholder="Назва студії" required>
                                </div>
                                <div class="form-group">
                                    <input type="text" placeholder="Місто" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <input type="text" placeholder="Кількість майстрів" required>
                                </div>
                                <div class="form-group">
                                    <input type="tel" placeholder="Телефон" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="email" placeholder="Email" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-large">
                                <i class="fas fa-paper-plane"></i> Надіслати заявку
                            </button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <style>
    .studios-content {
        margin-top: 40px;
    }
    
    .studio-benefits {
        margin-bottom: 60px;
    }
    
    .studio-benefits h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .studio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }
    
    .studio-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        transition: all 0.3s;
    }
    
    .studio-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        border-color: #42947b;
    }
    
    .studio-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #42947b, #2d6b5a);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 32px;
    }
    
    .studio-card h3 {
        color: #333;
        margin-bottom: 15px;
        font-size: 20px;
    }
    
    .studio-card p {
        color: #666;
        line-height: 1.6;
        margin: 0;
    }
    
    .studio-packages {
        margin-bottom: 60px;
        background: #f8f9fa;
        padding: 60px 30px;
        border-radius: 15px;
    }
    
    .studio-packages h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .package-card {
        background: white;
        border-radius: 15px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        border: 2px solid #eee;
        position: relative;
        transition: all 0.3s;
    }
    
    .package-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .package-card.popular {
        border-color: #42947b;
        transform: scale(1.05);
    }
    
    .package-card.popular:hover {
        transform: scale(1.05) translateY(-10px);
    }
    
    .popular-badge {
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
    
    .package-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    
    .package-header h3 {
        color: #333;
        margin-bottom: 15px;
        font-size: 24px;
    }
    
    .package-price {
        font-size: 48px;
        font-weight: 700;
        color: #42947b;
        margin-bottom: 5px;
    }
    
    .package-subtitle {
        color: #666;
        font-size: 16px;
    }
    
    .package-features {
        list-style: none;
        padding: 0;
        margin: 0 0 30px;
        text-align: left;
    }
    
    .package-features li {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #555;
    }
    
    .package-features i.fa-check {
        color: #42947b;
    }
    
    .package-features i.fa-times {
        color: #ccc;
    }
    
    .package-card .btn {
        width: 100%;
        padding: 15px;
        font-size: 18px;
    }
    
    .certification-process {
        margin-bottom: 60px;
    }
    
    .certification-process h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 50px;
        font-size: 32px;
    }
    
    .process-container {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
    }
    
    .process-container:before {
        content: '';
        position: absolute;
        top: 40px;
        left: 40px;
        bottom: 40px;
        width: 3px;
        background: #42947b;
        z-index: 1;
    }
    
    .process-step {
        display: flex;
        align-items: flex-start;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
    }
    
    .step-number {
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
        line-height: 1.6;
    }
    
    .studios-showcase {
        margin-bottom: 60px;
        background: #f8f9fa;
        padding: 60px 30px;
        border-radius: 15px;
    }
    
    .studios-showcase h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .studios-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .studio-item {
        background: white;
        padding: 25px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }
    
    .studio-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .studio-logo {
        width: 60px;
        height: 60px;
        flex-shrink: 0;
    }
    
    .logo-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #42947b, #2d6b5a);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 20px;
    }
    
    .studio-info h3 {
        color: #333;
        margin-bottom: 5px;
        font-size: 18px;
    }
    
    .studio-location {
        color: #666;
        font-size: 14px;
        margin-bottom: 5px;
    }
    
    .studio-certified {
        color: #42947b;
        font-size: 13px;
        font-weight: 600;
    }
    
    .studio-faq {
        margin-bottom: 60px;
    }
    
    .studio-faq h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .faq-container {
        max-width: 800px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
    }
    
    .faq-item {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-left: 4px solid #42947b;
    }
    
    .faq-item h3 {
        color: #333;
        margin-bottom: 15px;
        font-size: 18px;
    }
    
    .faq-item p {
        color: #666;
        margin: 0;
        line-height: 1.6;
    }
    
    .contact-cta {
        background: linear-gradient(135deg, #42947b, #2d6b5a);
        color: white;
        padding: 60px 30px;
        border-radius: 15px;
        text-align: center;
    }
    
    .cta-content h2 {
        margin-bottom: 20px;
        font-size: 32px;
    }
    
    .cta-content p {
        font-size: 18px;
        margin-bottom: 30px;
        opacity: 0.9;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .studio-form {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: left;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group input {
        width: 100%;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus {
        outline: none;
        border-color: #42947b;
        box-shadow: 0 0 0 3px rgba(66, 148, 123, 0.1);
    }
    
    .studio-form .btn {
        width: 100%;
        padding: 18px;
        font-size: 18px;
        margin-top: 10px;
    }
    
    @media (max-width: 992px) {
        .process-container:before {
            left: 40px;
        }
        
        .process-step {
            margin-bottom: 30px;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            font-size: 24px;
            margin-right: 20px;
        }
    }
    
    @media (max-width: 768px) {
        .packages-grid {
            grid-template-columns: 1fr;
        }
        
        .package-card.popular {
            transform: none;
        }
        
        .package-card.popular:hover {
            transform: translateY(-10px);
        }
        
        .studio-grid {
            grid-template-columns: 1fr;
        }
        
        .process-container:before {
            display: none;
        }
        
        .process-step {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .step-number {
            margin-right: 0;
            margin-bottom: 20px;
        }
        
        .step-content {
            width: 100%;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .studios-list {
            grid-template-columns: 1fr;
        }
        
        .faq-container {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 480px) {
        .package-card {
            padding: 30px 20px;
        }
        
        .package-price {
            font-size: 36px;
        }
        
        .studio-form {
            padding: 20px;
        }
        
        .cta-content h2 {
            font-size: 28px;
        }
    }
    </style>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Обробка форми зворотного зв'язку
        const contactForm = document.getElementById('studioContactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Тут буде відправка форми на сервер
                // Поки що показуємо повідомлення про успіх
                alert('Дякуємо за заявку! Наш менеджер зв\'яжеться з вами протягом 24 годин.');
                contactForm.reset();
            });
        }
        
        // Анімація кроків
        const steps = document.querySelectorAll('.process-step');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                }
            });
        }, { threshold: 0.1 });
        
        steps.forEach(step => {
            step.style.opacity = '0';
            step.style.transform = 'translateX(-20px)';
            step.style.transition = 'opacity 0.6s, transform 0.6s';
            observer.observe(step);
        });
        
        // Анімація карток студій
        const studioItems = document.querySelectorAll('.studio-item');
        const studioObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        studioItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'opacity 0.6s, transform 0.6s';
            studioObserver.observe(item);
        });
    });
    </script>
</body>
</html> 