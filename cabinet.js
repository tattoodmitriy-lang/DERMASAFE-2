// JavaScript для особистого кабінету Dermasafe
document.addEventListener('DOMContentLoaded', function() {
    // Ініціалізація всіх компонентів кабінету
    
    // 1. Бургер-меню для мобільної версії
    initMobileMenu();
    
    // 2. Підтвердження виходу
    initLogoutConfirm();
    
    // 3. Оновлення часу в реальному часі
    initLiveTime();
    
    // 4. Плавна прокрутка
    initSmoothScroll();
    
    // 5. Валідація форм
    initFormValidation();
    
    // 6. Завантаження файлів
    initFileUploads();
    
    // 7. Сповіщення та тости
    initNotifications();
    
    // 8. Анімації статистики
    initStatsAnimation();
});

/**
 * Мобільне меню
 */
function initMobileMenu() {
    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');
    const navOverlay = document.querySelector('.nav-overlay');
    
    if (!navToggle || !mainNav) return;
    
    navToggle.addEventListener('click', function() {
        mainNav.classList.toggle('active');
        if (navOverlay) {
            navOverlay.classList.toggle('active');
        }
        document.body.style.overflow = mainNav.classList.contains('active') ? 'hidden' : '';
    });
    
    if (navOverlay) {
        navOverlay.addEventListener('click', function() {
            mainNav.classList.remove('active');
            navOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    }
    
    // Закривати меню при кліку на посилання
    const navLinks = mainNav.querySelectorAll('a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            mainNav.classList.remove('active');
            if (navOverlay) {
                navOverlay.classList.remove('active');
            }
            document.body.style.overflow = '';
        });
    });
}

/**
 * Підтвердження виходу з акаунту
 */
function initLogoutConfirm() {
    const logoutLinks = document.querySelectorAll('a[href*="logout"]');
    
    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Ви впевнені, що хочете вийти з акаунту?')) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Оновлення часу в реальному часі
 */
function initLiveTime() {
    const timeElements = document.querySelectorAll('.live-time');
    
    if (timeElements.length === 0) return;
    
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('uk-UA', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        
        const dateString = now.toLocaleDateString('uk-UA', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        timeElements.forEach(el => {
            if (el.classList.contains('time-only')) {
                el.textContent = timeString;
            } else if (el.classList.contains('date-only')) {
                el.textContent = dateString;
            } else {
                el.textContent = `${dateString} • ${timeString}`;
            }
        });
    }
    
    updateTime();
    setInterval(updateTime, 1000);
}

/**
 * Плавна прокрутка
 */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Валідація форм
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                showFormErrors(this);
            }
        });
        
        // Реальна валідація при втраті фокусу
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearFieldError(this);
            });
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

function validateField(field) {
    let isValid = true;
    const value = field.value.trim();
    const fieldName = field.getAttribute('name') || field.getAttribute('id');
    
    // Очистити попередні помилки
    clearFieldError(field);
    
    // Перевірка на обов'язковість
    if (field.hasAttribute('required') && !value) {
        showFieldError(field, 'Це поле є обов\'язковим');
        isValid = false;
    }
    
    // Перевірка email
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showFieldError(field, 'Введіть коректний email');
            isValid = false;
        }
    }
    
    // Перевірка телефону
    if (field.name === 'phone' && value) {
        const phoneRegex = /^\+380\d{9}$/;
        if (!phoneRegex.test(value)) {
            showFieldError(field, 'Формат: +380XXXXXXXXX');
            isValid = false;
        }
    }
    
    // Перевірка пароля
    if (field.type === 'password' && value) {
        if (value.length < 6) {
            showFieldError(field, 'Мінімум 6 символів');
            isValid = false;
        }
    }
    
    // Перевірка підтвердження пароля
    if (field.name === 'confirm_password' && value) {
        const passwordField = field.form.querySelector('input[name="new_password"]');
        if (passwordField && passwordField.value !== value) {
            showFieldError(field, 'Паролі не співпадають');
            isValid = false;
        }
    }
    
    return isValid;
}

function showFieldError(field, message) {
    // Створити елемент помилки
    const errorElement = document.createElement('div');
    errorElement.className = 'field-error';
    errorElement.textContent = message;
    errorElement.style.color = '#dc3545';
    errorElement.style.fontSize = '13px';
    errorElement.style.marginTop = '5px';
    
    // Додати клас помилки до поля
    field.classList.add('has-error');
    field.style.borderColor = '#dc3545';
    
    // Додати повідомлення після поля
    field.parentNode.appendChild(errorElement);
}

function clearFieldError(field) {
    field.classList.remove('has-error');
    field.style.borderColor = '';
    
    // Видалити повідомлення про помилку
    const errorElement = field.parentNode.querySelector('.field-error');
    if (errorElement) {
        errorElement.remove();
    }
}

function showFormErrors(form) {
    // Прокрутити до першої помилки
    const firstError = form.querySelector('.has-error');
    if (firstError) {
        firstError.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        firstError.focus();
    }
}

/**
 * Завантаження файлів
 */
function initFileUploads() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        const container = input.closest('.file-upload');
        if (!container) return;
        
        const preview = container.querySelector('.file-preview');
        const label = container.querySelector('.file-label');
        const clearBtn = container.querySelector('.file-clear');
        
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;
            
            // Оновити текст мітки
            if (label) {
                label.textContent = file.name;
                label.style.color = '#42947b';
            }
            
            // Показати прев'ю для зображень
            if (preview && file.type.startsWith('image/')) {
                preview.innerHTML = '';
                
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.maxWidth = '100%';
                img.style.maxHeight = '150px';
                img.style.borderRadius = '8px';
                
                preview.appendChild(img);
                preview.style.display = 'block';
            }
            
            // Показати кнопку очищення
            if (clearBtn) {
                clearBtn.style.display = 'block';
            }
        });
        
        // Очищення файлу
        if (clearBtn) {
            clearBtn.addEventListener('click', function(e) {
                e.preventDefault();
                input.value = '';
                
                if (label) {
                    label.textContent = 'Обрати файл';
                    label.style.color = '';
                }
                
                if (preview) {
                    preview.innerHTML = '';
                    preview.style.display = 'none';
                }
                
                clearBtn.style.display = 'none';
            });
        }
    });
}

/**
 * Сповіщення та тости
 */
function initNotifications() {
    // Автоматично приховувати сповіщення через 5 секунд
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        }, 5000);
    });
    
    // Кнопка закриття сповіщень
    document.querySelectorAll('.alert-close').forEach(btn => {
        btn.addEventListener('click', function() {
            const alert = this.closest('.alert');
            if (alert) {
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 500);
            }
        });
    });
}

/**
 * Анімації статистики
 */
function initStatsAnimation() {
    const statCards = document.querySelectorAll('.stat-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const card = entry.target;
                card.style.transform = 'translateY(0)';
                card.style.opacity = '1';
                
                // Анімація чисел (якщо є)
                const numberElement = card.querySelector('.stat-number');
                if (numberElement && numberElement.dataset.target) {
                    animateNumber(numberElement, parseInt(numberElement.dataset.target), 1000);
                }
            }
        });
    }, {
        threshold: 0.1
    });
    
    statCards.forEach(card => {
        card.style.transform = 'translateY(20px)';
        card.style.opacity = '0';
        card.style.transition = 'transform 0.6s ease, opacity 0.6s ease';
        
        observer.observe(card);
    });
}

function animateNumber(element, target, duration) {
    const start = 0;
    const increment = target / (duration / 16); // 60fps
    let current = start;
    
    function step() {
        current += increment;
        if (current >= target) {
            element.textContent = target.toLocaleString();
            return;
        }
        
        element.textContent = Math.floor(current).toLocaleString();
        requestAnimationFrame(step);
    }
    
    step();
}

/**
 * Копіювання тексту в буфер обміну
 */
function initCopyToClipboard() {
    document.querySelectorAll('[data-copy]').forEach(button => {
        button.addEventListener('click', function() {
            const text = this.getAttribute('data-copy');
            const targetId = this.getAttribute('data-copy-target');
            let textToCopy = text;
            
            if (targetId) {
                const targetElement = document.getElementById(targetId);
                if (targetElement) {
                    textToCopy = targetElement.textContent || targetElement.value;
                }
            }
            
            navigator.clipboard.writeText(textToCopy).then(() => {
                // Показати повідомлення про успіх
                showToast('Текст скопійовано в буфер обміну', 'success');
            }).catch(err => {
                console.error('Помилка копіювання:', err);
                showToast('Помилка копіювання', 'error');
            });
        });
    });
}

/**
 * Показати тост-повідомлення
 */
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    
    // Стилі тосту
    toast.style.position = 'fixed';
    toast.style.bottom = '20px';
    toast.style.right = '20px';
    toast.style.padding = '12px 20px';
    toast.style.background = type === 'success' ? '#28a745' : 
                            type === 'error' ? '#dc3545' : 
                            type === 'warning' ? '#ffc107' : '#42947b';
    toast.style.color = 'white';
    toast.style.borderRadius = '8px';
    toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    toast.style.zIndex = '9999';
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(20px)';
    toast.style.transition = 'opacity 0.3s, transform 0.3s';
    
    document.body.appendChild(toast);
    
    // Анімація появи
    setTimeout(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    }, 10);
    
    // Автоматичне приховування
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 3000);
}

/**
 * Відстеження активності користувача
 */
function initActivityTracker() {
    let lastActivity = Date.now();
    const timeout = 30 * 60 * 1000; // 30 хвилин
    
    function updateActivity() {
        lastActivity = Date.now();
    }
    
    function checkInactivity() {
        const now = Date.now();
        const inactiveTime = now - lastActivity;
        
        if (inactiveTime > timeout) {
            // Показати попередження про неактивність
            if (confirm('Ви неактивні вже 30 хвилин. Бажаєте продовжити сесію?')) {
                updateActivity();
            } else {
                window.location.href = '/logout.php';
            }
        }
    }
    
    // Відстежувати події активності
    ['mousemove', 'keypress', 'click', 'scroll'].forEach(event => {
        document.addEventListener(event, updateActivity);
    });
    
    // Перевіряти кожну хвилину
    setInterval(checkInactivity, 60000);
}

/**
 * Ініціалізація графіків (якщо потрібно)
 */
function initCharts() {
    const chartContainers = document.querySelectorAll('[data-chart]');
    
    if (chartContainers.length === 0) return;
    
    // Завантажити бібліотеку графіків динамічно
    if (typeof Chart === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        script.onload = renderCharts;
        document.head.appendChild(script);
    } else {
        renderCharts();
    }
    
    function renderCharts() {
        chartContainers.forEach(container => {
            const chartType = container.getAttribute('data-chart') || 'line';
            const data = JSON.parse(container.getAttribute('data-chart-data') || '{}');
            const options = JSON.parse(container.getAttribute('data-chart-options') || '{}');
            
            new Chart(container, {
                type: chartType,
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    ...options
                }
            });
        });
    }
}

// Глобальні утиліти
window.Dermasafe = window.Dermasafe || {};

Dermasafe.utils = {
    formatDate: function(date) {
        return new Date(date).toLocaleDateString('uk-UA', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    },
    
    formatCurrency: function(amount) {
        return new Intl.NumberFormat('uk-UA', {
            style: 'currency',
            currency: 'UAH'
        }).format(amount);
    },
    
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    throttle: function(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
}; 