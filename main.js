/**
 * MAIN.JS - ОСНОВНОЙ JAVASCRIPT ДЛЯ DERMASAFE.COM.UA
 * Версія: 2.0 | Автор: Dermasafe Team
 * Дата: 04.02.2026
 */

// Конфігурація
const CONFIG = {
    apiUrl: '/api/',
    siteUrl: 'https://dermasafe.com.ua',
    currency: 'UAH',
    cryptoEnabled: true,
    debug: false
};

// Глобальні змінні
let currentUser = null;
let cartItems = [];
let notifications = [];

// Утиліти
const Utils = {
    log: function(...args) {
        if (CONFIG.debug) {
            console.log('[Dermasafe]', ...args);
        }
    },

    error: function(...args) {
        console.error('[Dermasafe Error]', ...args);
    },

    formatCurrency: function(amount) {
        return new Intl.NumberFormat('uk-UA', {
            style: 'currency',
            currency: CONFIG.currency,
            minimumFractionDigits: 2
        }).format(amount);
    },

    formatDate: function(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('uk-UA', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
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
    },

    generateId: function() {
        return Date.now().toString(36) + Math.random().toString(36).substr(2);
    },

    validateEmail: function(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },

    validatePhone: function(phone) {
        const re = /^\+?[0-9\s\-\(\)]{10,}$/;
        return re.test(phone);
    },

    sanitizeInput: function(input) {
        const div = document.createElement('div');
        div.textContent = input;
        return div.innerHTML;
    }
};

// Менеджер сесії
const SessionManager = {
    init: function() {
        this.loadUser();
        this.loadCart();
        this.checkSession();
    },

    loadUser: function() {
        try {
            const userData = localStorage.getItem('dermasafe_user');
            if (userData) {
                currentUser = JSON.parse(userData);
                this.updateUI();
            }
        } catch (error) {
            Utils.error('Помилка завантаження користувача:', error);
        }
    },

    saveUser: function(user) {
        try {
            currentUser = user;
            localStorage.setItem('dermasafe_user', JSON.stringify(user));
            this.updateUI();
        } catch (error) {
            Utils.error('Помилка збереження користувача:', error);
        }
    },

    clearUser: function() {
        currentUser = null;
        localStorage.removeItem('dermasafe_user');
        this.updateUI();
    },

    loadCart: function() {
        try {
            const cartData = localStorage.getItem('dermasafe_cart');
            cartItems = cartData ? JSON.parse(cartData) : [];
        } catch (error) {
            Utils.error('Помилка завантаження кошика:', error);
            cartItems = [];
        }
    },

    saveCart: function() {
        try {
            localStorage.setItem('dermasafe_cart', JSON.stringify(cartItems));
        } catch (error) {
            Utils.error('Помилка збереження кошика:', error);
        }
    },

    updateUI: function() {
        // Оновлення відображення користувача
        const userElements = document.querySelectorAll('[data-user]');
        userElements.forEach(element => {
            if (currentUser) {
                element.classList.remove('d-none');
                const field = element.getAttribute('data-user');
                if (field === 'name' && currentUser.name) {
                    element.textContent = currentUser.name;
                } else if (field === 'email' && currentUser.email) {
                    element.textContent = currentUser.email;
                } else if (field === 'avatar' && currentUser.avatar) {
                    element.src = currentUser.avatar;
                }
            } else {
                element.classList.add('d-none');
            }
        });

        // Оновлення кнопок авторизації
        const authButtons = document.querySelectorAll('[data-auth]');
        authButtons.forEach(button => {
            const authType = button.getAttribute('data-auth');
            if (currentUser) {
                if (authType === 'logged-out') button.classList.add('d-none');
                if (authType === 'logged-in') button.classList.remove('d-none');
            } else {
                if (authType === 'logged-out') button.classList.remove('d-none');
                if (authType === 'logged-in') button.classList.add('d-none');
            }
        });

        // Оновлення кошика
        this.updateCartCount();
    },

    updateCartCount: function() {
        const cartCountElements = document.querySelectorAll('.cart-count');
        const count = cartItems.length;
        cartCountElements.forEach(element => {
            element.textContent = count;
            if (count > 0) {
                element.classList.remove('d-none');
            } else {
                element.classList.add('d-none');
            }
        });
    },

    addToCart: function(item) {
        cartItems.push({
            id: Utils.generateId(),
            ...item,
            addedAt: new Date().toISOString()
        });
        this.saveCart();
        this.updateCartCount();
        this.showToast('Товар додано до кошика', 'success');
    },

    removeFromCart: function(itemId) {
        cartItems = cartItems.filter(item => item.id !== itemId);
        this.saveCart();
        this.updateCartCount();
    },

    clearCart: function() {
        cartItems = [];
        this.saveCart();
        this.updateCartCount();
    },

    checkSession: function() {
        if (currentUser && currentUser.expires) {
            const now = new Date();
            const expires = new Date(currentUser.expires);
            if (now > expires) {
                this.clearUser();
                this.showToast('Сесія закінчилася. Будь ласка, увійдіть знову.', 'warning');
            }
        }
    }
};

// Менеджер модальних вікон
const ModalManager = {
    modals: {},

    init: function() {
        this.registerModals();
        this.bindEvents();
    },

    registerModals: function() {
        document.querySelectorAll('[data-modal]').forEach(modal => {
            const modalId = modal.getAttribute('data-modal');
            this.modals[modalId] = modal;
        });
    },

    bindEvents: function() {
        // Відкриття модальних вікон
        document.querySelectorAll('[data-modal-open]').forEach(trigger => {
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                const modalId = trigger.getAttribute('data-modal-open');
                this.open(modalId);
            });
        });

        // Закриття модальних вікон
        document.querySelectorAll('[data-modal-close]').forEach(closeBtn => {
            closeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const modalId = closeBtn.getAttribute('data-modal-close') || 
                               closeBtn.closest('[data-modal]').getAttribute('data-modal');
                this.close(modalId);
            });
        });

        // Закриття при кліку на оверлей
        document.querySelectorAll('[data-modal]').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    const modalId = modal.getAttribute('data-modal');
                    this.close(modalId);
                }
            });
        });

        // Закриття при натисканні Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                Object.keys(this.modals).forEach(modalId => {
                    if (this.modals[modalId].classList.contains('active')) {
                        this.close(modalId);
                    }
                });
            }
        });
    },

    open: function(modalId) {
        const modal = this.modals[modalId];
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Фокус на першому інпуті
            const firstInput = modal.querySelector('input, select, textarea, button');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 100);
            }

            // Подія відкриття
            modal.dispatchEvent(new CustomEvent('modal:open', { detail: { modalId } }));
        }
    },

    close: function(modalId) {
        const modal = this.modals[modalId];
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
            
            // Подія закриття
            modal.dispatchEvent(new CustomEvent('modal:close', { detail: { modalId } }));
        }
    }
};

// Менеджер сповіщень
const NotificationManager = {
    init: function() {
        this.container = document.createElement('div');
        this.container.className = 'notifications-container';
        this.container.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        `;
        document.body.appendChild(this.container);
    },

    show: function(message, type = 'info', duration = 5000) {
        const id = Utils.generateId();
        const notification = document.createElement('div');
        notification.id = `notification-${id}`;
        notification.className = `notification notification-${type}`;
        notification.style.cssText = `
            background: white;
            border-left: 4px solid ${this.getColor(type)};
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            animation: slideInRight 0.3s ease;
            max-width: 400px;
        `;

        const icon = this.getIcon(type);
        notification.innerHTML = `
            <div style="margin-right: 15px; font-size: 20px; color: ${this.getColor(type)}">
                ${icon}
            </div>
            <div style="flex: 1;">
                <div style="font-weight: 600; margin-bottom: 5px;">${this.getTitle(type)}</div>
                <div>${message}</div>
            </div>
            <button class="notification-close" style="background: none; border: none; font-size: 18px; cursor: pointer; color: #999; margin-left: 10px; padding: 5px;">
                &times;
            </button>
        `;

        this.container.appendChild(notification);

        // Закриття при кліку
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => this.remove(id));

        // Автоматичне закриття
        if (duration > 0) {
            setTimeout(() => this.remove(id), duration);
        }

        return id;
    },

    remove: function(id) {
        const notification = document.getElementById(`notification-${id}`);
        if (notification) {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }
    },

    getColor: function(type) {
        const colors = {
            success: '#28a745',
            error: '#dc3545',
            warning: '#ffc107',
            info: '#17a2b8'
        };
        return colors[type] || colors.info;
    },

    getIcon: function(type) {
        const icons = {
            success: '✓',
            error: '✗',
            warning: '⚠',
            info: 'ⓘ'
        };
        return icons[type] || icons.info;
    },

    getTitle: function(type) {
        const titles = {
            success: 'Успіх',
            error: 'Помилка',
            warning: 'Увага',
            info: 'Інформація'
        };
        return titles[type] || titles.info;
    }
};

// Менеджер форм
const FormManager = {
    init: function() {
        this.bindFormEvents();
        this.setupValidation();
    },

    bindFormEvents: function() {
        document.querySelectorAll('form[data-ajax]').forEach(form => {
            form.addEventListener('submit', this.handleAjaxSubmit.bind(this));
        });

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', this.handleSubmit.bind(this));
        });
    },

    setupValidation: function() {
        // Валідація email
        document.querySelectorAll('input[type="email"]').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value && !Utils.validateEmail(this.value)) {
                    this.setCustomValidity('Будь ласка, введіть коректний email');
                } else {
                    this.setCustomValidity('');
                }
            });
        });

        // Валідація телефону
        document.querySelectorAll('input[type="tel"]').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value && !Utils.validatePhone(this.value)) {
                    this.setCustomValidity('Будь ласка, введіть коректний номер телефону');
                } else {
                    this.setCustomValidity('');
                }
            });
        });

        // Маска для телефону
        document.querySelectorAll('input[type="tel"]').forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 0) {
                    value = '+38 (0' + value.substring(2, 5) + ') ' + 
                           value.substring(5, 8) + ' ' + 
                           value.substring(8, 10) + ' ' + 
                           value.substring(10, 12);
                    value = value.trim();
                }
                e.target.value = value;
            });
        });
    },

    handleSubmit: function(e) {
        const form = e.target;
        if (!form.checkValidity()) {
            e.preventDefault();
            this.showFormErrors(form);
            return false;
        }
        return true;
    },

    handleAjaxSubmit: async function(e) {
        e.preventDefault();
        const form = e.target;
        
        if (!form.checkValidity()) {
            this.showFormErrors(form);
            return;
        }

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.innerHTML : '';
        
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner" style="width: 20px; height: 20px; border-width: 2px;"></span> Обробка...';
        }

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: form.method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (result.success) {
                NotificationManager.show(result.message || 'Успішно виконано', 'success');
                
                if (result.redirect) {
                    setTimeout(() => {
                        window.location.href = result.redirect;
                    }, 1500);
                } else if (result.reload) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                }
                
                form.reset();
            } else {
                NotificationManager.show(result.message || 'Сталася помилка', 'error');
                
                if (result.errors) {
                    this.showFormErrors(form, result.errors);
                }
            }
        } catch (error) {
            Utils.error('Помилка відправки форми:', error);
            NotificationManager.show('Помилка з\'єднання. Спробуйте ще раз.', 'error');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }
    },

    showFormErrors: function(form, errors = {}) {
        // Очищення попередніх помилок
        form.querySelectorAll('.error-message').forEach(el => el.remove());
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

        // Додавання нових помилок
        Object.keys(errors).forEach(fieldName => {
            const input = form.querySelector(`[name="${fieldName}"]`);
            if (input) {
                input.classList.add('is-invalid');
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.style.cssText = 'color: #dc3545; font-size: 14px; margin-top: 5px;';
                errorDiv.textContent = errors[fieldName];
                
                input.parentNode.appendChild(errorDiv);
            }
        });

        // Фокус на перше поле з помилкою
        const firstError = form.querySelector('.is-invalid');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
    }
};

// Менеджер меню
const MenuManager = {
    init: function() {
        this.setupMobileMenu();
        this.setupDropdowns();
        this.highlightCurrentPage();
    },

    setupMobileMenu: function() {
        const toggle = document.querySelector('.mobile-menu-toggle');
        const menu = document.querySelector('.nav-list');
        
        if (!toggle || !menu) return;

        toggle.addEventListener('click', () => {
            menu.classList.toggle('active');
            toggle.classList.toggle('active');
            document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
        });

        // Закриття при кліку на посилання
        menu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                menu.classList.remove('active');
                toggle.classList.remove('active');
                document.body.style.overflow = '';
            });
        });

        // Закриття при кліку поза меню
        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !toggle.contains(e.target)) {
                menu.classList.remove('active');
                toggle.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    },

    setupDropdowns: function() {
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const dropdown = toggle.closest('.dropdown');
                dropdown.classList.toggle('active');
            });
        });

        // Закриття при кліку поза дропдауна
        document.addEventListener('click', (e) => {
            document.querySelectorAll('.dropdown.active').forEach(dropdown => {
                if (!dropdown.contains(e.target)) {
                    dropdown.classList.remove('active');
                }
            });
        });
    },

    highlightCurrentPage: function() {
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-link').forEach(link => {
            const linkPath = link.getAttribute('href');
            if (linkPath === currentPath || 
                (linkPath !== '/' && currentPath.startsWith(linkPath))) {
                link.classList.add('active');
            }
        });
    }
};

// Менеджер платіжних систем
const PaymentManager = {
    init: function() {
        if (CONFIG.cryptoEnabled) {
            this.setupCryptoPayments();
        }
    },

    setupCryptoPayments: function() {
        const cryptoSection = document.getElementById('crypto-payment-section');
        if (!cryptoSection) return;

        cryptoSection.innerHTML = `
            <div class="crypto-payment">
                <h4>Оплата криптовалютою</h4>
                <div class="crypto-wallets">
                    <div class="crypto-wallet" data-wallet="bitcoin">
                        <i class="fab fa-bitcoin"></i>
                        <span>Bitcoin (BTC)</span>
                    </div>
                    <div class="crypto-wallet" data-wallet="ethereum">
                        <i class="fab fa-ethereum"></i>
                        <span>Ethereum (ETH)</span>
                    </div>
                    <div class="crypto-wallet" data-wallet="usdt">
                        <i class="fas fa-coins"></i>
                        <span>USDT (TRC20)</span>
                    </div>
                </div>
                <div class="crypto-details" id="crypto-details"></div>
            </div>
        `;

        document.querySelectorAll('.crypto-wallet').forEach(wallet => {
            wallet.addEventListener('click', () => {
                const walletType = wallet.getAttribute('data-wallet');
                this.showCryptoDetails(walletType);
            });
        });
    },

    showCryptoDetails: function(walletType) {
        const details = {
            bitcoin: {
                address: 'bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh',
                network: 'Bitcoin Mainnet',
                qrCode: 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh'
            },
            ethereum: {
                address: '0x742d35Cc6634C0532925a3b844Bc9e90F1f9eB9e',
                network: 'Ethereum Mainnet',
                qrCode: 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=0x742d35Cc6634C0532925a3b844Bc9e90F1f9eB9e'
            },
            usdt: {
                address: 'TNDHZEhUgP8Vv9UKmHpLnR6pFh6r8L4JXk',
                network: 'TRON (TRC20)',
                qrCode: 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=TNDHZEhUgP8Vv9UKmHpLnR6pFh6r8L4JXk'
            }
        };

        const walletInfo = details[walletType];
        if (!walletInfo) return;

        const detailsDiv = document.getElementById('crypto-details');
        detailsDiv.innerHTML = `
            <div class="crypto-info">
                <h5>${this.getWalletName(walletType)}</h5>
                <div class="qr-code">
                    <img src="${walletInfo.qrCode}" alt="QR Code для ${walletType}" style="width: 150px; height: 150px;">
                </div>
                <div class="address">
                    <label>Адреса гаманця:</label>
                    <div class="address-container">
                        <code>${walletInfo.address}</code>
                        <button class="btn-copy" data-address="${walletInfo.address}">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
                <p><small>Мережа: ${walletInfo.network}</small></p>
                <p class="warning"><i class="fas fa-exclamation-triangle"></i> Надсилайте кошти тільки на цю адресу</p>
                <div class="payment-steps">
                    <h6>Інструкція:</h6>
                    <ol>
                        <li>Скопіюйте адресу гаманця</li>
                        <li>Перейдіть у свій крипто-гаманець</li>
                        <li>Введіть суму та вставте скопійовану адресу</li>
                        <li>Підтвердіть транзакцію</li>
                        <li>Після підтвердження мережею статус оплати оновиться автоматично</li>
                    </ol>
                </div>
            </div>
        `;

        // Копіювання адреси
        detailsDiv.querySelector('.btn-copy').addEventListener('click', function() {
            const address = this.getAttribute('data-address');
            navigator.clipboard.writeText(address).then(() => {
                NotificationManager.show('Адресу скопійовано в буфер обміну', 'success');
            }).catch(err => {
                NotificationManager.show('Помилка копіювання', 'error');
            });
        });
    },

    getWalletName: function(walletType) {
        const names = {
            bitcoin: 'Bitcoin',
            ethereum: 'Ethereum',
            usdt: 'USDT (TRC20)'
        };
        return names[walletType] || walletType;
    }
};

// Головна ініціалізація
document.addEventListener('DOMContentLoaded', function() {
    Utils.log('Ініціалізація Dermasafe...');
    
    // Ініціалізація менеджерів
    SessionManager.init();
    ModalManager.init();
    NotificationManager.init();
    FormManager.init();
    MenuManager.init();
    PaymentManager.init();
    
    // Додавання CSS анімацій
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        .notification { animation: slideInRight 0.3s ease; }
        .notification.slide-out { animation: slideOutRight 0.3s ease; }
        .is-invalid { border-color: #dc3545 !important; }
        .dropdown.active .dropdown-menu { display: block; }
        .nav-list.active { display: flex !important; }
    `;
    document.head.appendChild(style);
    
    // Логування завантаження
    Utils.log('Dermasafe успішно ініціалізовано');
    
    // Перевірка онлайн статусу
    window.addEventListener('online', () => {
        NotificationManager.show('З\'єднання відновлено', 'success');
    });
    
    window.addEventListener('offline', () => {
        NotificationManager.show('Втрачено з\'єднання з інтернетом', 'warning');
    });
    
    // Обробка помилок
    window.addEventListener('error', (e) => {
        Utils.error('Глобальна помилка:', e.error);
    });
});

// Глобальні функції
window.Dermasafe = {
    Utils,
    SessionManager,
    ModalManager,
    NotificationManager,
    FormManager,
    MenuManager,
    PaymentManager,
    
    showToast: function(message, type = 'info') {
        return NotificationManager.show(message, type);
    },
    
    formatPrice: function(price) {
        return Utils.formatCurrency(price);
    },
    
    getCurrentUser: function() {
        return currentUser;
    },
    
    logout: function() {
        SessionManager.clearUser();
        NotificationManager.show('Ви вийшли з системи', 'info');
        window.location.href = '/';
    },
    
    // API запити
    api: {
        async request(endpoint, options = {}) {
            const url = CONFIG.apiUrl + endpoint;
            const defaultOptions = {
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                credentials: 'include'
            };
            
            const mergedOptions = { ...defaultOptions, ...options };
            
            try {
                const response = await fetch(url, mergedOptions);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                
                return await response.json();
            } catch (error) {
                Utils.error('API помилка:', error);
                throw error;
            }
        },
        
        async get(endpoint) {
            return this.request(endpoint, { method: 'GET' });
        },
        
        async post(endpoint, data) {
            return this.request(endpoint, {
                method: 'POST',
                body: JSON.stringify(data)
            });
        },
        
        async put(endpoint, data) {
            return this.request(endpoint, {
                method: 'PUT',
                body: JSON.stringify(data)
            });
        },
        
        async delete(endpoint) {
            return this.request(endpoint, { method: 'DELETE' });
        }
    }
}; 