<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$title = "Контакти | Dermasafe";
$description = "Зв'яжіться з нами для питань щодо сертифікації майстрів дермабезпеки.";
$current_page = 'contacts';

function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $subject = clean_input($_POST['subject']);
    $message = clean_input($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = "Будь ласка, заповніть обов'язкові поля.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Будь ласка, введіть коректний email.";
    } else {
        try {
            $conn = connectDB();
            $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
            
            if ($stmt->execute()) {
                $success_message = "Дякуємо! Ваше повідомлення відправлено. Ми зв'яжемося з вами протягом 24 годин.";
                $_POST = array();
            } else {
                $error_message = "Сталася помилка. Спробуйте ще раз.";
            }
            
            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            $error_message = "Помилка бази даних: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <meta name="description" content="<?php echo $description; ?>">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/mobile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .contact-section{padding:80px 0;background:linear-gradient(135deg,#f8f9fa 0%,#e9ecef 100%)}.contact-container{max-width:1200px;margin:0 auto;padding:0 20px}.contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:50px;margin-top:40px}@media (max-width:992px){.contact-grid{grid-template-columns:1fr}}.contact-info,.contact-form{background:white;padding:40px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.08)}.contact-item{display:flex;align-items:center;margin-bottom:30px;padding-bottom:30px;border-bottom:1px solid #eee}.contact-icon{width:60px;height:60px;background:#42947b;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-right:20px;flex-shrink:0}.contact-icon i{color:white;font-size:24px}.contact-details h4{color:#333;margin-bottom:5px;font-size:18px}.contact-details p{color:#666;margin:0;line-height:1.6}.contact-details a{color:#42947b;text-decoration:none;transition:color 0.3s}.contact-details a:hover{color:#367a65;text-decoration:underline}.form-group{margin-bottom:25px}.form-group label{display:block;margin-bottom:8px;color:#333;font-weight:500}.form-group input,.form-group textarea,.form-group select{width:100%;padding:12px 15px;border:1px solid #ddd;border-radius:8px;font-size:16px;transition:border-color 0.3s}.form-group input:focus,.form-group textarea:focus,.form-group select:focus{outline:none;border-color:#42947b;box-shadow:0 0 0 3px rgba(66,148,123,0.1)}.required{color:#e74c3c}.map-container{margin-top:50px;border-radius:15px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.08)}.social-links{display:flex;gap:15px;margin-top:30px}.social-link{width:45px;height:45px;background:#f8f9fa;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#42947b;font-size:18px;transition:all 0.3s;text-decoration:none}.social-link:hover{background:#42947b;color:white;transform:translateY(-3px)}.working-hours{background:#f8f9fa;padding:20px;border-radius:10px;margin-top:30px}.working-hours h4{color:#333;margin-bottom:15px}.working-hours p{margin:5px 0;color:#666}.alert{max-width:800px;margin:0 auto 30px;padding:15px;border-radius:8px}.alert-success{background:#d4edda;color:#155724;border:1px solid #c3e6cb}.alert-danger{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}.hero-section{background:#42947b;color:white;padding:100px 0 80px;text-align:center}.hero-section h1{font-size:48px;margin-bottom:20px}.hero-section p{font-size:20px;max-width:800px;margin:0 auto}.btn-primary{background:#42947b;color:white;border:none;padding:12px 30px;border-radius:8px;font-size:16px;cursor:pointer;transition:background 0.3s}.btn-primary:hover{background:#367a65}.error-message{color:#e74c3c;font-size:14px;margin-top:5px}
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main>
        <section class="hero-section">
            <div class="container">
                <h1>Контакти</h1>
                <p>Ми завжди раді допомогти та відповісти на ваші запитання</p>
            </div>
        </section>
        <section class="contact-section">
            <div class="contact-container">
                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                <?php if ($error_message): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                <div class="contact-grid">
                    <div class="contact-info">
                        <h2 style="color:#42947b;margin-bottom:30px;">Зв'яжіться з нами</h2>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="contact-details">
                                <h4>Адреса</h4>
                                <p>м. Київ, вул. Хрещатик, 22<br>БЦ "Український дім", офіс 305</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div class="contact-details">
                                <h4>Телефони</h4>
                                <p><a href="tel:+380441234567">+38 (044) 123-45-67</a><br><a href="tel:+380501234567">+38 (050) 123-45-67</a> (Viber, Telegram)</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div class="contact-details">
                                <h4>Email</h4>
                                <p><a href="mailto:info@dermasafe.com.ua">info@dermasafe.com.ua</a><br><a href="mailto:support@dermasafe.com.ua">support@dermasafe.com.ua</a></p>
                            </div>
                        </div>
                        <div class="working-hours">
                            <h4>Години роботи</h4>
                            <p><strong>Понеділок - П'ятниця:</strong> 9:00 - 18:00</p>
                            <p><strong>Субота:</strong> 10:00 - 15:00</p>
                            <p><strong>Неділя:</strong> вихідний</p>
                        </div>
                        <div class="social-links">
                            <a href="https://facebook.com/dermasafe" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://instagram.com/dermasafe" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://t.me/dermasafe" class="social-link" target="_blank"><i class="fab fa-telegram-plane"></i></a>
                            <a href="https://wa.me/380501234567" class="social-link" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                    <div class="contact-form">
                        <h2 style="color:#42947b;margin-bottom:30px;">Написати нам</h2>
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="name">Ім'я <span class="required">*</span></label>
                                <input type="text" id="name" name="name" value="<?php echo isset($_POST['name'])?htmlspecialchars($_POST['name']):''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email <span class="required">*</span></label>
                                <input type="email" id="email" name="email" value="<?php echo isset($_POST['email'])?htmlspecialchars($_POST['email']):''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Телефон</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone'])?htmlspecialchars($_POST['phone']):''; ?>" placeholder="+38 (0__) ___ __ __">
                            </div>
                            <div class="form-group">
                                <label for="subject">Тема <span class="required">*</span></label>
                                <select id="subject" name="subject" required>
                                    <option value="">Оберіть тему</option>
                                    <option value="certification" <?php echo (isset($_POST['subject'])&&$_POST['subject']=='certification')?'selected':''; ?>>Сертифікація</option>
                                    <option value="payment" <?php echo (isset($_POST['subject'])&&$_POST['subject']=='payment')?'selected':''; ?>>Оплата</option>
                                    <option value="technical" <?php echo (isset($_POST['subject'])&&$_POST['subject']=='technical')?'selected':''; ?>>Технічна підтримка</option>
                                    <option value="partnership" <?php echo (isset($_POST['subject'])&&$_POST['subject']=='partnership')?'selected':''; ?>>Співпраця</option>
                                    <option value="other" <?php echo (isset($_POST['subject'])&&$_POST['subject']=='other')?'selected':''; ?>>Інше</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="message">Повідомлення <span class="required">*</span></label>
                                <textarea id="message" name="message" rows="5" required><?php echo isset($_POST['message'])?htmlspecialchars($_POST['message']):''; ?></textarea>
                            </div>
                            <button type="submit" name="submit_contact" class="btn btn-primary" style="width:100%;padding:15px;"><i class="fas fa-paper-plane"></i> Надіслати повідомлення</button>
                        </form>
                    </div>
                </div>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2540.808630156185!2d30.523415315731134!3d50.44985627947498!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40d4ce560a9a5c1f%3A0x7c4e1f8f5b5b5b5b!2z0YPQuy4g0KXRgNC10YHRgtCw0YLQuNGPLCAyMiwg0JrQuNC10LIsIDAyMDAw!5e0!3m2!1sru!2sua!4v1645123456789!5m2!1sru!2sua" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </section>
    </main>
    <?php include 'includes/footer.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded',function(){
            const form=document.querySelector('form');const phoneInput=document.getElementById('phone');
            phoneInput.addEventListener('input',function(e){
                let value=e.target.value.replace(/\D/g,'');if(value.length>0){
                    value='+38 (0'+value.substring(2,5)+') '+value.substring(5,8)+' '+value.substring(8,10)+' '+value.substring(10,12);value=value.trim();
                }e.target.value=value;
            });
            form.addEventListener('submit',function(e){
                let valid=true;const requiredFields=form.querySelectorAll('[required]');
                requiredFields.forEach(function(field){
                    if(!field.value.trim()){
                        valid=false;field.style.borderColor='#e74c3c';
                        let errorDiv=field.nextElementSibling;if(!errorDiv||!errorDiv.classList.contains('error-message')){
                            errorDiv=document.createElement('div');errorDiv.className='error-message';errorDiv.style.color='#e74c3c';errorDiv.style.fontSize='14px';errorDiv.style.marginTop='5px';errorDiv.innerHTML='Це поле обов\'язкове для заповнення';field.parentNode.appendChild(errorDiv);
                        }
                    }else{
                        field.style.borderColor='#ddd';const errorDiv=field.nextElementSibling;if(errorDiv&&errorDiv.classList.contains('error-message')){
                            errorDiv.remove();
                        }
                    }
                });
                const emailField=document.getElementById('email');if(emailField.value&&!isValidEmail(emailField.value)){
                    valid=false;emailField.style.borderColor='#e74c3c';
                    let errorDiv=emailField.nextElementSibling;if(!errorDiv||!errorDiv.classList.contains('error-message')){
                        errorDiv=document.createElement('div');errorDiv.className='error-message';errorDiv.style.color='#e74c3c';errorDiv.style.fontSize='14px';errorDiv.style.marginTop='5px';errorDiv.innerHTML='Будь ласка, введіть коректний email';emailField.parentNode.appendChild(errorDiv);
                    }
                }
                if(!valid){e.preventDefault();const firstError=form.querySelector('[style*="border-color: #e74c3c"]');if(firstError){
                        firstError.scrollIntoView({behavior:'smooth',block:'center'});firstError.focus();
                    }
                }
            });
            function isValidEmail(email){const re=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;return re.test(email);}
        });
    </script>
</body>
</html> 