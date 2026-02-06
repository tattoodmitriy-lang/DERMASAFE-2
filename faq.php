<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Часті питання (FAQ)';
$page_description = 'Відповіді на часті питання про сертифікацію Dermasafe';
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
                <h1>Часті питання (FAQ)</h1>
                <p>Знайдіть відповіді на найпоширеніші питання про сертифікацію</p>
            </div>
            
            <div class="faq-content">
                <div class="faq-search">
                    <div class="search-container">
                        <i class="fas fa-search"></i>
                        <input type="text" id="faqSearch" placeholder="Пошук серед питань...">
                    </div>
                </div>
                
                <div class="faq-categories">
                    <div class="category-tabs">
                        <button class="category-tab active" data-category="all">Всі питання</button>
                        <button class="category-tab" data-category="general">Загальні</button>
                        <button class="category-tab" data-category="exam">Екзамен</button>
                        <button class="category-tab" data-category="certificate">Сертифікат</button>
                        <button class="category-tab" data-category="payment">Оплата</button>
                        <button class="category-tab" data-category="technical">Технічні</button>
                    </div>
                </div>
                
                <div class="faq-sections">
                    <section class="faq-section" data-category="general">
                        <h2><i class="fas fa-question-circle"></i> Загальні питання</h2>
                        <div class="faq-items">
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Що таке Dermasafe?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Dermasafe — це система професійної сертифікації фахівців тату-індустрії України. Ми забезпечуємо підготовку, тестування та видачу офіційних сертифікатів, що підтверджують кваліфікацію та знання стандартів безпеки та гігієни.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Для кого призначена сертифікація?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Сертифікація призначена для майстрів тату та перманентного макіяжу, студій та салонів краси. Вона підходить як для початківців, так і для досвідчених фахівців, які хочуть офіційно підтвердити свою кваліфікацію.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи є сертифікат обов'язковим?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>На даний момент сертифікат Dermasafe не є обов'язковим за законодавством, але він є важливим інструментом для підвищення довіри клієнтів, збільшення доходу та забезпечення конкурентної переваги на ринку.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Скільки коштує сертифікація?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Вартість базової сертифікації становить 1 500 ₴. Для студій доступні спеціальні пакети від 5 000 ₴. Детальну інформацію про вартість дивіться на сторінці "Для майстрів" та "Для студій".</p>
                                </div>
                            </div>
                        </div>
                    </section>
                    
                    <section class="faq-section" data-category="exam">
                        <h2><i class="fas fa-graduation-cap"></i> Питання про екзамен</h2>
                        <div class="faq-items">
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>З чого складається екзамен?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Екзамен складається з 160 питань, розділених на 4 модулі: Основи догляду за шкірою (40 питань), Спеціальні процедури (40 питань), Безпека та санітарія (40 питань), Юридичні аспекти (40 питань).</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Який мінімальний бал для успіху?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Для успішного складання екзамену необхідно набрати мінімум 75% правильних відповідей (120 з 160 питань).</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Скільки часу триває екзамен?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Екзамен не обмежений за часом. Ви можете проходити його в комфортному для вас темпі. Середній час проходження — 2-3 години.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи можна перескладати екзамен?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Так, у разі невдачі ви можете безкоштовно перескласти екзамен через 7 днів. Кількість спроб не обмежена.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи можна перервати екзамен?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Так, ви можете перервати екзамен на будь-якому етапі. Прогрес зберігається, і ви можете продовжити з того місця, де зупинилися.</p>
                                </div>
                            </div>
                        </div>
                    </section>
                    
                    <section class="faq-section" data-category="certificate">
                        <h2><i class="fas fa-award"></i> Питання про сертифікат</h2>
                        <div class="faq-items">
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Який вигляд має сертифікат?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Сертифікат має офіційний дизайн з вашим ім'ям, номером сертифіката, датою видачі та підписами. Він доступний у електронному форматі (PDF) та має QR-код для онлайн-перевірки.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Як довго діє сертифікат?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Сертифікат Dermasafe діє безстроково. Однак ми рекомендуємо проходити оновлення знань кожні 2-3 роки через швидкі тестування.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи можна перевірити сертифікат онлайн?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Так, кожен сертифікат має унікальний номер та QR-код. Будь-хто може перевірити його дійсність на нашому сайті через сторінку перевірки.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи визнається сертифікат за кордоном?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Наш сертифікат визнається партнерами в країнах ЄС та США. Ми активно працюємо над міжнародним визнанням та акредитацією.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Що робити, якщо втратив сертифікат?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Ви можете завантажити копію сертифіката в особистому кабінеті в будь-який час. Якщо ви втратили доступ до кабінету, зверніться до технічної підтримки.</p>
                                </div>
                            </div>
                        </div>
                    </section>
                    
                    <section class="faq-section" data-category="payment">
                        <h2><i class="fas fa-credit-card"></i> Питання про оплату</h2>
                        <div class="faq-items">
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Які способи оплати доступні?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Ми приймаємо оплату банківськими картами (Visa, Mastercard), через Приват24, Apple Pay, Google Pay. Для студій доступна оплата за реквізитами.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи є гарантія повернення коштів?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Так, ми надаємо 14-денну гарантію повернення коштів, якщо ви не склали екзамен. Кошти повертаються на карту, з якої була здійснена оплата.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи можна оплатити після екзамену?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Так, ви можете спочатку скласти екзамен, а потім оплатити сертифікацію. Сертифікат буде доступний одразу після оплати.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи надаєте ви рахунок-фактуру?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Так, для юридичних осіб та ФОП ми надаємо офіційні рахунки-фактури з ПДВ. Замовте його через особистий кабінет або зверніться до підтримки.</p>
                                </div>
                            </div>
                        </div>
                    </section>
                    
                    <section class="faq-section" data-category="technical">
                        <h2><i class="fas fa-laptop"></i> Технічні питання</h2>
                        <div class="faq-items">
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Які вимоги до пристрою?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Наша система працює на будь-якому сучасному пристрої з доступом до інтернету: комп'ютери, ноутбуки, планшети, смартфони. Рекомендується використовувати останні версії браузерів.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Що робити, якщо забув пароль?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Натисніть "Забули пароль?" на сторінці входу. Вам на email прийде посилання для відновлення пароля.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи можна змінити email в акаунті?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Так, ви можете змінити email у налаштуваннях профілю в особистому кабінеті. Для підтвердження ми надішлемо лист на нову адресу.</p>
                                </div>
                            </div>
                            
                            <div class="faq-item">
                                <button class="faq-question">
                                    <span>Чи зберігаються мої дані безпечно?</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Так, всі дані шифруються та зберігаються на захищених серверах. Ми дотримуємось вимог GDPR та українського законодавства про захист персональних даних.</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                
                <div class="faq-contact">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="contact-content">
                            <h3>Не знайшли відповідь?</h3>
                            <p>Наша команда підтримки завжди готова допомогти вам</p>
                            <div class="contact-actions">
                                <a href="mailto:support@dermasafe.com.ua" class="btn btn-outline">
                                    <i class="fas fa-envelope"></i> Написати на email
                                </a>
                                <a href="/contacts.php" class="btn btn-primary">
                                    <i class="fas fa-phone"></i> Зв'язатися з нами
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <style>
    .faq-content {
        margin-top: 40px;
    }
    
    .faq-search {
        margin-bottom: 40px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .search-container {
        position: relative;
    }
    
    .search-container i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #666;
        font-size: 18px;
    }
    
    #faqSearch {
        width: 100%;
        padding: 18px 20px 18px 50px;
        border: 2px solid #42947b;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s;
        background: white;
    }
    
    #faqSearch:focus {
        outline: none;
        box-shadow: 0 0 0 4px rgba(66, 148, 123, 0.2);
    }
    
    .faq-categories {
        margin-bottom: 40px;
    }
    
    .category-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
    }
    
    .category-tab {
        padding: 12px 24px;
        background: white;
        border: 2px solid #eee;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 600;
        color: #666;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .category-tab:hover {
        border-color: #42947b;
        color: #42947b;
    }
    
    .category-tab.active {
        background: #42947b;
        border-color: #42947b;
        color: white;
    }
    
    .faq-sections {
        margin-bottom: 60px;
    }
    
    .faq-section {
        margin-bottom: 50px;
        padding-bottom: 40px;
        border-bottom: 1px solid #eee;
    }
    
    .faq-section:last-child {
        border-bottom: none;
    }
    
    .faq-section h2 {
        color: #42947b;
        margin-bottom: 30px;
        font-size: 28px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .faq-section h2 i {
        font-size: 24px;
    }
    
    .faq-items {
        display: grid;
        gap: 15px;
    }
    
    .faq-item {
        border: 1px solid #eee;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s;
    }
    
    .faq-item:hover {
        border-color: #42947b;
        box-shadow: 0 5px 15px rgba(66, 148, 123, 0.1);
    }
    
    .faq-item.highlight {
        border-color: #42947b;
        background: rgba(66, 148, 123, 0.05);
        animation: highlight 2s ease;
    }
    
    @keyframes highlight {
        0% { background: white; }
        50% { background: rgba(66, 148, 123, 0.1); }
        100% { background: rgba(66, 148, 123, 0.05); }
    }
    
    .faq-question {
        width: 100%;
        padding: 25px;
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
    
    .faq-question i {
        color: #42947b;
        transition: transform 0.3s;
        font-size: 14px;
    }
    
    .faq-question.active i {
        transform: rotate(180deg);
    }
    
    .faq-answer {
        padding: 0 25px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s, padding 0.3s;
        background: white;
    }
    
    .faq-answer.active {
        padding: 0 25px 25px;
        max-height: 500px;
    }
    
    .faq-answer p {
        margin: 0;
        color: #555;
        line-height: 1.6;
        font-size: 16px;
    }
    
    .faq-contact {
        margin-top: 60px;
        background: linear-gradient(135deg, #42947b, #2d6b5a);
        border-radius: 20px;
        padding: 50px;
        color: white;
    }
    
    .contact-card {
        display: flex;
        align-items: center;
        gap: 40px;
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .contact-icon {
        width: 100px;
        height: 100px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #42947b;
        font-size: 48px;
    }
    
    .contact-content h3 {
        font-size: 32px;
        margin-bottom: 15px;
    }
    
    .contact-content p {
        font-size: 18px;
        opacity: 0.9;
        margin-bottom: 25px;
    }
    
    .contact-actions {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    
    .contact-actions .btn {
        padding: 15px 30px;
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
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
    
    /* Стилі для пошуку */
    .faq-item.hidden {
        display: none;
    }
    
    .faq-section.hidden {
        display: none;
    }
    
    .no-results {
        text-align: center;
        padding: 60px 30px;
        color: #666;
        font-size: 18px;
        display: none;
    }
    
    .no-results i {
        font-size: 48px;
        color: #42947b;
        margin-bottom: 20px;
        display: block;
    }
    
    .no-results.show {
        display: block;
    }
    
    @media (max-width: 992px) {
        .contact-card {
            flex-direction: column;
            text-align: center;
            gap: 30px;
        }
        
        .contact-actions {
            justify-content: center;
        }
        
        .faq-section h2 {
            font-size: 24px;
        }
    }
    
    @media (max-width: 768px) {
        .category-tabs {
            gap: 8px;
        }
        
        .category-tab {
            padding: 10px 20px;
            font-size: 13px;
        }
        
        .faq-question {
            padding: 20px;
            font-size: 16px;
        }
        
        .faq-answer.active {
            padding: 0 20px 20px;
        }
        
        .faq-contact {
            padding: 40px 25px;
        }
        
        .contact-icon {
            width: 80px;
            height: 80px;
            font-size: 36px;
        }
        
        .contact-content h3 {
            font-size: 28px;
        }
        
        .contact-actions {
            flex-direction: column;
        }
        
        .contact-actions .btn {
            width: 100%;
            justify-content: center;
        }
    }
    
    @media (max-width: 480px) {
        .faq-search {
            margin-bottom: 30px;
        }
        
        #faqSearch {
            padding: 15px 20px 15px 45px;
        }
        
        .category-tabs {
            justify-content: flex-start;
            overflow-x: auto;
            padding-bottom: 10px;
        }
        
        .category-tab {
            white-space: nowrap;
        }
        
        .faq-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
        }
        
        .faq-section h2 {
            font-size: 22px;
            margin-bottom: 20px;
        }
        
        .faq-contact {
            padding: 30px 20px;
        }
        
        .contact-content h3 {
            font-size: 24px;
        }
    }
    </style>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Акордеон FAQ
        const faqQuestions = document.querySelectorAll('.faq-question');
        const noResults = document.createElement('div');
        noResults.className = 'no-results';
        noResults.innerHTML = '<i class="fas fa-search"></i><p>За вашим запитом нічого не знайдено. Спробуйте інші ключові слова.</p>';
        document.querySelector('.faq-sections').appendChild(noResults);
        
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
        
        // Пошук у FAQ
        const searchInput = document.getElementById('faqSearch');
        const faqItems = document.querySelectorAll('.faq-item');
        const faqSections = document.querySelectorAll('.faq-section');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            let hasResults = false;
            let visibleSections = 0;
            
            if (searchTerm === '') {
                // Показати всі елементи
                faqItems.forEach(item => {
                    item.classList.remove('hidden', 'highlight');
                    item.style.display = 'block';
                });
                
                faqSections.forEach(section => {
                    section.classList.remove('hidden');
                });
                
                noResults.classList.remove('show');
                return;
            }
            
            // Шукати серед питань та відповідей
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question span').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer p').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.classList.remove('hidden');
                    item.style.display = 'block';
                    item.classList.add('highlight');
                    hasResults = true;
                    
                    // Відкрити відповідь
                    const questionBtn = item.querySelector('.faq-question');
                    const answerDiv = item.querySelector('.faq-answer');
                    questionBtn.classList.add('active');
                    answerDiv.classList.add('active');
                } else {
                    item.classList.remove('highlight');
                    item.classList.add('hidden');
                    item.style.display = 'none';
                }
            });
            
            // Показати/приховати секції
            faqSections.forEach(section => {
                const visibleItems = section.querySelectorAll('.faq-item:not(.hidden)');
                
                if (visibleItems.length > 0) {
                    section.classList.remove('hidden');
                    visibleSections++;
                } else {
                    section.classList.add('hidden');
                }
            });
            
            // Показати повідомлення, якщо нічого не знайдено
            if (!hasResults) {
                noResults.classList.add('show');
            } else {
                noResults.classList.remove('show');
            }
            
            // Прибрати підсвічування через 2 секунди
            setTimeout(() => {
                document.querySelectorAll('.faq-item.highlight').forEach(item => {
                    item.classList.remove('highlight');
                });
            }, 2000);
        });
        
        // Фільтрація за категоріями
        const categoryTabs = document.querySelectorAll('.category-tab');
        
        categoryTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const category = this.getAttribute('data-category');
                
                // Оновити активну вкладку
                categoryTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                // Очистити пошук
                searchInput.value = '';
                
                if (category === 'all') {
                    // Показати всі елементи
                    faqItems.forEach(item => {
                        item.classList.remove('hidden');
                        item.style.display = 'block';
                    });
                    
                    faqSections.forEach(section => {
                        section.classList.remove('hidden');
                    });
                    
                    noResults.classList.remove('show');
                } else {
                    // Показати тільки вибрану категорію
                    faqSections.forEach(section => {
                        const sectionCategory = section.getAttribute('data-category');
                        
                        if (sectionCategory === category) {
                            section.classList.remove('hidden');
                            
                            // Показати всі елементи в цій секції
                            section.querySelectorAll('.faq-item').forEach(item => {
                                item.classList.remove('hidden');
                                item.style.display = 'block';
                            });
                        } else {
                            section.classList.add('hidden');
                        }
                    });
                    
                    // Перевірити, чи є результати
                    const visibleSections = document.querySelectorAll('.faq-section:not(.hidden)');
                    if (visibleSections.length === 0) {
                        noResults.classList.add('show');
                    } else {
                        noResults.classList.remove('show');
                    }
                }
            });
        });
        
        // Автоматично відкрити перше питання кожної секції
        setTimeout(() => {
            document.querySelectorAll('.faq-section').forEach(section => {
                const firstQuestion = section.querySelector('.faq-question');
                if (firstQuestion) {
                    firstQuestion.click();
                }
            });
        }, 1000);
    });
    </script>
</body>
</html> 