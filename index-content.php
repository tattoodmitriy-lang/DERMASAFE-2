<?php
// Цей файл включається в index.php для головної сторінки
?>
<!-- Hero секція -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title animate-on-scroll">
                    Професійна сертифікація в дерматології та косметології
                </h1>
                <p class="hero-subtitle animate-on-scroll">
                    Офіційне визнання кваліфікації, підвищення довіри клієнтів, розвиток кар'єри
                </p>
                <div class="hero-buttons animate-on-scroll">
                    <?php if (!$is_logged_in): ?>
                        <a href="/register" class="btn btn-primary btn-large">
                            <i class="fas fa-user-plus"></i> Почати навчання
                        </a>
                        <a href="/masters" class="btn btn-outline btn-large">
                            <i class="fas fa-info-circle"></i> Дізнатись більше
                        </a>
                    <?php else: ?>
                        <a href="/cabinet" class="btn btn-primary btn-large">
                            <i class="fas fa-tachometer-alt"></i> Перейти в кабінет
                        </a>
                        <a href="/exam" class="btn btn-outline btn-large">
                            <i class="fas fa-file-alt"></i> Скласти екзамен
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="hero-image animate-on-scroll">
                <img src="/assets/images/hero-image.png" alt="Сертифікація дерматологів" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Статистика -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item animate-on-scroll">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['total_users']; ?>">0</h3>
                    <p class="stat-label">Зареєстрованих користувачів</p>
                </div>
            </div>
            <div class="stat-item animate-on-scroll">
                <div class="stat-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['certified_masters']; ?>">0</h3>
                    <p class="stat-label">Сертифікованих майстрів</p>
                </div>
            </div>
            <div class="stat-item animate-on-scroll">
                <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['partner_studios']; ?>">0</h3>
                    <p class="stat-label">Партнерських студій</p>
                </div>
            </div>
            <div class="stat-item animate-on-scroll">
                <div class="stat-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['issued_certificates']; ?>">0</h3>
                    <p class="stat-label">Виданих сертифікатів</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Для кого -->
<section class="for-whom-section">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Для кого наша система</h2>
            <p>Ми пропонуємо рішення для всіх учасників індустрії краси та здоров'я</p>
        </div>
        
        <div class="for-whom-grid">
            <div class="for-whom-card animate-on-scroll">
                <div class="card-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <h3>Для майстрів</h3>
                <ul class="benefits-list">
                    <li><i class="fas fa-check"></i> Офіційне підтвердження кваліфікації</li>
                    <li><i class="fas fa-check"></i> Підвищення довіри клієнтів</li>
                    <li><i class="fas fa-check"></i> Доступ до актуальних знань</li>
                    <li><i class="fas fa-check"></i> Можливість кар'єрного росту</li>
                    <li><i class="fas fa-check"></i> Конкурентна перевага на ринку</li>
                </ul>
                <a href="/masters" class="btn btn-outline btn-block">Детальніше для майстрів</a>
            </div>
            
            <div class="for-whom-card animate-on-scroll">
                <div class="card-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h3>Для студій</h3>
                <ul class="benefits-list">
                    <li><i class="fas fa-check"></i> Сертифікація всіх співробітників</li>
                    <li><i class="fas fa-check"></i> Підвищення репутації закладу</li>
                    <li><i class="fas fa-check"></i> Стандартизація процедур</li>
                    <li><i class="fas fa-check"></i> Зменшення ризиків</li>
                    <li><i class="fas fa-check"></i> Привернення нових клієнтів</li>
                </ul>
                <a href="/studios" class="btn btn-outline btn-block">Детальніше для студій</a>
            </div>
            
            <div class="for-whom-card animate-on-scroll">
                <div class="card-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Для навчальних центрів</h3>
                <ul class="benefits-list">
                    <li><i class="fas fa-check"></i> Система сертифікації випускників</li>
                    <li><i class="fas fa-check"></i> Автоматизація процесів</li>
                    <li><i class="fas fa-check"></i> Електронні сертифікати</li>
                    <li><i class="fas fa-check"></i> Статистика успішності</li>
                    <li><i class="fas fa-check"></i> Інтеграція з навчальним процесом</li>
                </ul>
                <a href="/contacts" class="btn btn-outline btn-block">Стати партнером</a>
            </div>
        </div>
    </div>
</section>

<!-- Як це працює -->
<section class="how-it-works-section">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Як це працює</h2>
            <p>4 прості кроки до отримання сертифіката</p>
        </div>
        
        <div class="steps-timeline">
            <div class="step-item animate-on-scroll">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Реєстрація</h3>
                    <p>Створіть обліковий запис на нашому сайті. Це займе менше 2 хвилин.</p>
                </div>
            </div>
            
            <div class="step-item animate-on-scroll">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Навчання</h3>
                    <p>Пройти онлайн-курс або підготуватись самостійно до екзамену.</p>
                </div>
            </div>
            
            <div class="step-item animate-on-scroll">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Екзамен</h3>
                    <p>Складіть сертифікаційний екзамен онлайн в зручний для вас час.</p>
                </div>
            </div>
            
            <div class="step-item animate-on-scroll">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>Сертифікат</h3>
                    <p>Отримайте електронний сертифікат після успішного складання екзамену.</p>
                </div>
            </div>
        </div>
        
        <div class="text-center animate-on-scroll">
            <a href="/register" class="btn btn-primary btn-large">
                <i class="fas fa-play-circle"></i> Почати зараз
            </a>
        </div>
    </div>
</section>

<!-- Переваги сертифікації -->
<section class="benefits-section">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Переваги сертифікації Dermasafe</h2>
            <p>Чому обирають саме нас</p>
        </div>
        
        <div class="benefits-grid">
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Безпека та якість</h3>
                <p>Всі процедури відповідають міжнародним стандартам безпеки та якості.</p>
            </div>
            
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Онлайн формат</h3>
                <p>Весь процес від реєстрації до отримання сертифіката проходить онлайн.</p>
            </div>
            
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-file-certificate"></i>
                </div>
                <h3>Офіційний документ</h3>
                <p>Сертифікат має юридичну силу та визнається роботодавцями.</p>
            </div>
            
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Мобільний доступ</h3>
                <p>Доступ до особистого кабінету з будь-якого пристрою в будь-який час.</p>
            </div>
            
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Підтримка 24/7</h3>
                <p>Наша служба підтримки допоможе вирішити будь-які питання.</p>
            </div>
            
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Розвиток кар'єри</h3>
                <p>Сертифікація відкриває нові можливості для професійного зростання.</p>
            </div>
        </div>
    </div>
</section>

<!-- Відгуки -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Відгуки наших клієнтів</h2>
            <p>Що кажуть майстри та студії, які вже отримали сертифікати</p>
        </div>
        
        <div class="testimonials-slider">
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-content">
                    <p>"Завдяки сертифікату Dermasafe збільшилася кількість клієнтів на 40%. Клієнти довіряють сертифікованим спеціалістам більше."</p>
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="/assets/images/avatars/user1.jpg" alt="Анна Коваленко" loading="lazy">
                    </div>
                    <div class="author-info">
                        <h4>Анна Коваленко</h4>
                        <span>Дерматолог-косметолог, м. Київ</span>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-content">
                    <p>"Як власниця студії, сертифікую всіх своїх майстрів через Dermasafe. Це підвищує престиж закладу та дає конкурентну перевагу."</p>
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="/assets/images/avatars/user2.jpg" alt="Ольга Петренко" loading="lazy">
                    </div>
                    <div class="author-info">
                        <h4>Ольга Петренко</h4>
                        <span>Власниця студії "Beauty Lux", м. Львів</span>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-content">
                    <p>"Екзамен був чітко структурований, охопив всі необхідні теми. Сертифікат отримав вже через годину після складання."</p>
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="/assets/images/avatars/user3.jpg" alt="Максим Шевченко" loading="lazy">
                    </div>
                    <div class="author-info">
                        <h4>Максим Шевченко</h4>
                        <span>Косметолог, м. Одеса</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Часті питання (превью) -->
<section class="faq-preview-section">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Часті питання</h2>
            <p>Відповіді на найпопулярніші запитання</p>
        </div>
        
        <div class="faq-grid">
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">
                    <h3>Скільки коштує сертифікація?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Вартість залежить від типу сертифікації та обсягу матеріалів. Базовий пакет стартує від 1500 грн. Детальні ціни дивіться в розділі "Оплата".</p>
                </div>
            </div>
            
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">
                    <h3>Скільки часу займає процес?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Навчання займає від 2 тижнів до 1 місяця. Екзамен триває 60-90 хвилин. Сертифікат видається протягом 24 годин після успішного складання.</p>
                </div>
            </div>
            
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">
                    <h3>Чи дійсний сертифікат по всій Україні?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Так, сертифікат Dermasafe визнається по всій території України та має юридичну силу. Ми також плануємо міжнародне визнання.</p>
                </div>
            </div>
            
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">
                    <h3>Чи можна перескласти екзамен?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Так, у разі невдалого складання ви можете перескласти екзамен через 7 днів. Кількість спроб обмежена трьома.</p>
                </div>
            </div>
        </div>
        
        <div class="text-center animate-on-scroll">
            <a href="/faq" class="btn btn-outline">
                <i class="fas fa-question-circle"></i> Дивитись всі питання
            </a>
        </div>
    </div>
</section>

<!-- CTA секція -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content animate-on-scroll">
            <h2>Готові розпочати?</h2>
            <p>Приєднуйтесь до тисяч сертифікованих спеціалістів вже сьогодні</p>
            
            <div class="cta-buttons">
                <?php if (!$is_logged_in): ?>
                    <a href="/register" class="btn btn-primary btn-large">
                        <i class="fas fa-rocket"></i> Зареєструватись безкоштовно
                    </a>
                    <a href="/contacts" class="btn btn-outline btn-large" data-open-contact>
                        <i class="fas fa-envelope"></i> Задати питання
                    </a>
                <?php else: ?>
                    <a href="/exam" class="btn btn-primary btn-large">
                        <i class="fas fa-play"></i> Розпочати екзамен
                    </a>
                    <a href="/cabinet" class="btn btn-outline btn-large">
                        <i class="fas fa-tachometer-alt"></i> Перейти в кабінет
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="cta-features">
                <div class="feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Безкоштовна реєстрація</span>
                </div>
                <div class="feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Тестові екзамени</span>
                </div>
                <div class="feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Підтримка 24/7</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Додаткові скрипти для анімацій -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Анімація чисел статистики
    const statNumbers = document.querySelectorAll('.stat-number');
    
    const animateNumbers = () => {
        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-count'));
            const suffix = stat.textContent.replace(/\d+/g, '');
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                stat.textContent = Math.floor(current) + suffix;
            }, 20);
        });
    };
    
    // Спостерігач для запуску анімації при скролі
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateNumbers();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(statsSection);
    }
    
    // Аккордеон для FAQ
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', () => {
            const item = question.parentElement;
            const isActive = item.classList.contains('active');
            
            // Закрити всі інші
            document.querySelectorAll('.faq-item').forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });
            
            // Перемкнути поточний
            item.classList.toggle('active', !isActive);
        });
    });
    
    // Слайдер відгуків
    const testimonialsSlider = document.querySelector('.testimonials-slider');
    if (testimonialsSlider && testimonialsSlider.children.length > 1) {
        let currentSlide = 0;
        const slides = testimonialsSlider.children;
        const totalSlides = slides.length;
        
        function showSlide(index) {
            // Приховуємо всі слайди
            Array.from(slides).forEach(slide => {
                slide.style.display = 'none';
            });
            
            // Показуємо поточний
            slides[index].style.display = 'block';
            
            // Оновлюємо індикатори
            updateIndicators(index);
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }
        
        function updateIndicators(index) {
            const indicators = document.querySelector('.testimonial-indicators');
            if (!indicators) return;
            
            indicators.querySelectorAll('.indicator').forEach((indicator, i) => {
                indicator.classList.toggle('active', i === index);
            });
        }
        
        // Автоматична зміна слайдів
        setInterval(nextSlide, 5000);
        
        // Показуємо перший слайд
        showSlide(0);
        
        // Додаємо індикатори
        const indicatorsContainer = document.createElement('div');
        indicatorsContainer.className = 'testimonial-indicators';
        
        for (let i = 0; i < totalSlides; i++) {
            const indicator = document.createElement('button');
            indicator.className = `indicator ${i === 0 ? 'active' : ''}`;
            indicator.setAttribute('aria-label', `Перейти до слайду ${i + 1}`);
            indicator.addEventListener('click', () => {
                currentSlide = i;
                showSlide(i);
            });
            indicatorsContainer.appendChild(indicator);
        }
        
        testimonialsSlider.parentElement.appendChild(indicatorsContainer);
    }
});
</script>

<!-- Стилі для головної сторінки -->
<style>
/* Hero секція */
.hero-section {
    background: linear-gradient(135deg, #42947b 0%, #2d6a57 100%);
    color: white;
    padding: 80px 0;
    overflow: hidden;
}

.hero-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
}

.hero-text {
    flex: 1;
    max-width: 600px;
}

.hero-title {
    font-size: 3rem;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 20px;
}

.hero-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 30px;
    line-height: 1.6;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.hero-image {
    flex: 1;
    max-width: 500px;
}

.hero-image img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

/* Статистика */
.stats-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.stat-item {
    text-align: center;
    padding: 30px 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s;
}

.stat-item:hover {
    transform: translateY(-5px);
}

.stat-icon {
    width: 70px;
    height: 70px;
    background: #42947b;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 24px;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #42947b;
    margin-bottom: 10px;
}

.stat-label {
    color: #666;
    font-size: 0.9rem;
}

/* Для кого */
.for-whom-section {
    padding: 80px 0;
}

.section-header {
    text-align: center;
    margin-bottom: 50px;
}

.section-header h2 {
    font-size: 2.5rem;
    color: #333;
    margin-bottom: 15px;
}

.section-header p {
    font-size: 1.1rem;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
}

.for-whom-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.for-whom-card {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    border: 1px solid #eee;
    transition: transform 0.3s;
}

.for-whom-card:hover {
    transform: translateY(-10px);
}

.card-icon {
    width: 60px;
    height: 60px;
    background: #42947b;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    font-size: 24px;
}

.for-whom-card h3 {
    font-size: 1.5rem;
    margin-bottom: 20px;
    color: #333;
}

.benefits-list {
    list-style: none;
    padding: 0;
    margin-bottom: 25px;
}

.benefits-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 10px;
    color: #555;
}

.benefits-list li i {
    color: #42947b;
    margin-top: 3px;
}

/* Як це працює */
.how-it-works-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.steps-timeline {
    max-width: 800px;
    margin: 0 auto 50px;
    position: relative;
}

.steps-timeline::before {
    content: '';
    position: absolute;
    top: 40px;
    left: 50px;
    width: calc(100% - 100px);
    height: 2px;
    background: #42947b;
    z-index: 1;
}

.step-item {
    display: flex;
    align-items: flex-start;
    gap: 30px;
    margin-bottom: 50px;
    position: relative;
    z-index: 2;
}

.step-number {
    width: 80px;
    height: 80px;
    background: #42947b;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 700;
    flex-shrink: 0;
    position: relative;
}

.step-content {
    flex: 1;
    padding-top: 10px;
}

.step-content h3 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: #333;
}

.step-content p {
    color: #666;
    line-height: 1.6;
}

/* Переваги */
.benefits-section {
    padding: 80px 0;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.benefit-card {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: all 0.3s;
}

.benefit-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.benefit-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #42947b, #2d6a57);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 24px;
}

.benefit-card h3 {
    font-size: 1.3rem;
    margin-bottom: 15px;
    color: #333;
}

.benefit-card p {
    color: #666;
    line-height: 1.6;
}

/* Відгуки */
.testimonials-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.testimonials-slider {
    max-width: 800px;
    margin: 0 auto;
}

.testimonial-card {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.testimonial-content {
    font-size: 1.1rem;
    line-height: 1.6;
    color: #555;
    margin-bottom: 20px;
    font-style: italic;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 15px;
}

.author-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
}

.author-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.author-info h4 {
    margin: 0 0 5px;
    color: #333;
}

.author-info span {
    color: #666;
    font-size: 0.9rem;
}

/* FAQ */
.faq-preview-section {
    padding: 80px 0;
}

.faq-grid {
    max-width: 800px;
    margin: 0 auto 40px;
}

.faq-item {
    border: 1px solid #eee;
    border-radius: 8px;
    margin-bottom: 15px;
    overflow: hidden;
}

.faq-question {
    padding: 20px;
    background: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    transition: background 0.3s;
}

.faq-question:hover {
    background: #f8f9fa;
}

.faq-question h3 {
    margin: 0;
    font-size: 1.1rem;
    color: #333;
}

.faq-question i {
    color: #42947b;
    transition: transform 0.3s;
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s;
}

.faq-item.active .faq-answer {
    padding: 0 20px 20px;
    max-height: 500px;
}

.faq-answer p {
    margin: 0;
    color: #666;
    line-height: 1.6;
}

/* CTA секція */
.cta-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #42947b 0%, #2d6a57 100%);
    color: white;
    text-align: center;
}

.cta-content h2 {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.cta-content p {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 30px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.cta-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

.cta-features {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

.feature {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1rem;
}

.feature i {
    color: #4bc0c0;
}

/* Кнопки */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    border: 2px solid transparent;
    cursor: pointer;
}

.btn-primary {
    background: #42947b;
    color: white;
    border-color: #42947b;
}

.btn-primary:hover {
    background: #2d6a57;
    border-color: #2d6a57;
    transform: translateY(-2px);
}

.btn-outline {
    background: transparent;
    color: #42947b;
    border-color: #42947b;
}

.btn-outline:hover {
    background: #42947b;
    color: white;
    transform: translateY(-2px);
}

.btn-large {
    padding: 15px 30px;
    font-size: 1.1rem;
}

.btn-block {
    display: block;
    width: 100%;
}

.text-center {
    text-align: center;
}

/* Анімації */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.animate-on-scroll.animated {
    opacity: 1;
    transform: translateY(0);
}

/* Адаптивність */
@media (max-width: 992px) {
    .hero-content {
        flex-direction: column;
        text-align: center;
    }
    
    .hero-text {
        max-width: 100%;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-buttons {
        justify-content: center;
    }
    
    .steps-timeline::before {
        display: none;
    }
    
    .step-item {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 15px;
    }
}

@media (max-width: 768px) {
    .hero-section {
        padding: 60px 0;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .section-header h2 {
        font-size: 2rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .for-whom-grid {
        grid-template-columns: 1fr;
    }
    
    .benefits-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-large {
        width: 100%;
        max-width: 300px;
    }
}

@media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .hero-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        max-width: 300px;
    }
    
    .cta-features {
        flex-direction: column;
        gap: 15px;
    }
}

/* Індикатори слайдера */
.testimonial-indicators {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}

.testimonial-indicators .indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #ddd;
    border: none;
    padding: 0;
    cursor: pointer;
    transition: background 0.3s;
}

.testimonial-indicators .indicator.active {
    background: #42947b;
}

/* Модальне вікно */
.modal {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.9);
    background: white;
    border-radius: 10px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    z-index: 1001;
    max-width: 500px;
    width: 90%;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
}

.modal.active {
    opacity: 1;
    visibility: visible;
    transform: translate(-50%, -50%) scale(1);
}

.modal-header {
    padding: 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: #333;
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.2rem;
    color: #666;
    cursor: pointer;
    padding: 5px;
}

.modal-close:hover {
    color: #333;
}

.modal-body {
    padding: 20px;
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
}

.modal-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Форми */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: 500;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border 0.3s;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #42947b;
}
</style> 