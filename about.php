<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Про систему Dermasafe';
$page_description = 'Дізнайтесь про систему сертифікації тату-індустрії України';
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
                <h1>Про систему Dermasafe</h1>
                <p>Інноваційна система сертифікації для тату-індустрії України</p>
            </div>
            
            <div class="about-content">
                <section class="about-section">
                    <div class="about-image">
                        <div class="image-placeholder" style="background: linear-gradient(135deg, #42947b, #2d6b5a); height: 300px; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="fas fa-shield-alt" style="font-size: 80px;"></i>
                        </div>
                    </div>
                    <div class="about-text">
                        <h2>Наша місія</h2>
                        <p>Dermasafe — це перша в Україні система професійної сертифікації фахівців тату-індустрії. Ми прагнемо підвищити стандарти безпеки, гігієни та професіоналізму в галузі перманентного макіяжу та татуювань.</p>
                        <p>Наша система забезпечує якісну підготовку, об'єктивне оцінювання та офіційне підтвердження кваліфікації кожного спеціаліста.</p>
                    </div>
                </section>
                
                <section class="features-section">
                    <h2>Чому обирають Dermasafe?</h2>
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3>Професійна підготовка</h3>
                            <p>160 питань у 4 модулях, що охоплюють всі аспекти безпечної роботи</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <h3>Офіційний сертифікат</h3>
                            <p>Документ, визнаний в Україні та за кордоном, з можливістю перевірки онлайн</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3>Безпека клієнтів</h3>
                            <p>Сертифікація підтверджує дотримання найвищих стандартів гігієни та безпеки</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3>Кар'єрне зростання</h3>
                            <p>Сертифікат підвищує довіру клієнтів та відкриває нові можливості</p>
                        </div>
                    </div>
                </section>
                
                <section class="process-section">
                    <h2>Як працює наша система</h2>
                    <div class="process-steps">
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <h3>Реєстрація</h3>
                            <p>Створіть особистий кабінет на нашому сайті</p>
                        </div>
                        <div class="process-step">
                            <div class="step-number">2</div>
                            <h3>Навчання</h3>
                            <p>Вивчіть матеріали та підготуйтесь до екзамену</p>
                        </div>
                        <div class="process-step">
                            <div class="step-number">3</div>
                            <h3>Екзамен</h3>
                            <p>Складіть онлайн-тест з 160 питань</p>
                        </div>
                        <div class="process-step">
                            <div class="step-number">4</div>
                            <h3>Сертифікація</h3>
                            <p>Отримайте офіційний сертифікат після оплати</p>
                        </div>
                    </div>
                </section>
                
                <section class="statistics-section">
                    <h2>Dermasafe в цифрах</h2>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <h3>500+</h3>
                            <p>Сертифікованих спеціалістів</p>
                        </div>
                        <div class="stat-item">
                            <h3>98%</h3>
                            <p>Задоволених клієнтів</p>
                        </div>
                        <div class="stat-item">
                            <h3>24/7</h3>
                            <p>Підтримка та перевірка</p>
                        </div>
                        <div class="stat-item">
                            <h3>10+</h3>
                            <p>Країн визнання сертифікатів</p>
                        </div>
                    </div>
                </section>
                
                <section class="cta-section">
                    <h2>Готові стати сертифікованим спеціалістом?</h2>
                    <p>Приєднуйтесь до спільноти професіоналів, які дбають про безпеку та якість</p>
                    <div class="cta-buttons">
                        <a href="/register.php" class="btn btn-primary">Зареєструватися</a>
                        <a href="/login.php" class="btn btn-outline">Увійти в кабінет</a>
                    </div>
                </section>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <style>
    .about-content {
        margin-top: 40px;
    }
    
    .about-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        margin-bottom: 60px;
    }
    
    .about-text h2 {
        color: #42947b;
        margin-bottom: 20px;
        font-size: 32px;
    }
    
    .about-text p {
        margin-bottom: 15px;
        line-height: 1.6;
        color: #555;
    }
    
    .features-section {
        margin-bottom: 60px;
    }
    
    .features-section h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }
    
    .feature-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        transition: transform 0.3s;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .feature-icon {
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
    
    .feature-card h3 {
        color: #333;
        margin-bottom: 15px;
        font-size: 20px;
    }
    
    .process-section {
        margin-bottom: 60px;
    }
    
    .process-section h2 {
        text-align: center;
        color: #42947b;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .process-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
    }
    
    .process-step {
        text-align: center;
        padding: 25px;
        position: relative;
    }
    
    .step-number {
        width: 60px;
        height: 60px;
        background: #42947b;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: bold;
        margin: 0 auto 20px;
        border: 5px solid white;
        box-shadow: 0 5px 15px rgba(66, 148, 123, 0.3);
    }
    
    .process-step h3 {
        color: #333;
        margin-bottom: 10px;
        font-size: 18px;
    }
    
    .statistics-section {
        margin-bottom: 60px;
        background: linear-gradient(135deg, #42947b, #2d6b5a);
        padding: 60px 30px;
        border-radius: 15px;
        color: white;
    }
    
    .statistics-section h2 {
        text-align: center;
        margin-bottom: 40px;
        font-size: 32px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-item h3 {
        font-size: 48px;
        margin-bottom: 10px;
        font-weight: bold;
    }
    
    .stat-item p {
        font-size: 16px;
        opacity: 0.9;
    }
    
    .cta-section {
        text-align: center;
        padding: 60px 30px;
        background: #f8f9fa;
        border-radius: 15px;
        margin-top: 40px;
    }
    
    .cta-section h2 {
        color: #42947b;
        margin-bottom: 20px;
        font-size: 32px;
    }
    
    .cta-section p {
        color: #666;
        margin-bottom: 30px;
        font-size: 18px;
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
    
    @media (max-width: 768px) {
        .about-section {
            grid-template-columns: 1fr;
            gap: 30px;
        }
        
        .about-image {
            order: -1;
        }
        
        .features-grid {
            grid-template-columns: 1fr;
        }
        
        .process-steps {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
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
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-item h3 {
            font-size: 36px;
        }
    }
    </style>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Анімація статистики
        const statNumbers = document.querySelectorAll('.stat-item h3');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const stat = entry.target;
                    const targetValue = parseInt(stat.textContent);
                    animateNumber(stat, targetValue, 2000);
                    observer.unobserve(stat);
                }
            });
        }, { threshold: 0.5 });
        
        statNumbers.forEach(stat => observer.observe(stat));
        
        function animateNumber(element, target, duration) {
            let start = 0;
            const increment = target / (duration / 16);
            let current = start;
            
            function step() {
                current += increment;
                if (current >= target) {
                    element.textContent = target + (element.textContent.includes('+') ? '+' : '');
                    return;
                }
                
                element.textContent = Math.floor(current) + (element.textContent.includes('+') ? '+' : '');
                requestAnimationFrame(step);
            }
            
            step();
        }
    });
    </script>
</body>
</html> 