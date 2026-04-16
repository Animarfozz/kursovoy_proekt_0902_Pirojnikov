<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты и техподдержка VPS | IT-Услуги</title>
    <meta name="description" content="Свяжитесь с нами: телефон, email, форма обратной связи.
     Круглосуточная техническая поддержка VPS серверов и хостинга">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">  
    <script src="https://unpkg.com/imask"></script>
    <style>
        
        .contact-section {
            padding: 60px 0;
            min-height: calc(100vh - 300px);
        }
        
        .contact-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .contact-title {
            color: var(--dark-blue);
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--dark-blue);
            margin-bottom: 5px;
        }
        
        .form-control, .form-select {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.2rem rgba(45, 90, 160, 0.25);
        }
        
        .form-check-input:checked {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
        }
        
        .contact-submit {
            background-color: var(--accent-blue);
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
            border-radius: 4px;
            width: 100%;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .contact-submit:hover {
            background-color: #1e3c6f;
            transform: translateY(-2px);
        }
        
        .char-counter {
            text-align: right;
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .char-counter.warning {
            color: #dc3545;
        }
        
        .company-fields {
            transition: all 0.3s;
            opacity: 1;
        }
        
        .company-fields.disabled {
            opacity: 0.5;
            pointer-events: none;
        }
        
        .company-fields.disabled input {
            background-color: #e9ecef;
        }

    </style>
</head>
<body>
    <header class="shapka sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg py-3">
                <div class="container-fluid">
                    <a class="navbar-brand logo" href="index.php">
                        IT-Услуги
                    </a>
                    
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigaciya">
                        <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                    </button>
                    
                    <div class="collapse navbar-collapse navigaciya" id="navigaciya">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="services.php">Услуги</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="calculator.php">Калькулятор цен</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="reviews.php">Отзывы</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contacts.php">Обратная связь</a>
                            </li>
                        </ul>
                        
                        <?php require "handlers/authstatus_handler.php"; ?>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <h1 class="page-title">Контакты и поддержка</h1>

    <section class="contact-section">
        <div class="container">
            <div class="contact-card">
                <h2 class="contact-title">Связаться с нашим специалистом</h2>
                
                <?php
                $errors = $_SESSION['ticket_errors'] ?? [];
                $old_data = $_SESSION['ticket_data'] ?? [];
                unset($_SESSION['ticket_errors']);
                unset($_SESSION['ticket_data']);
                ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['ticket_success']) && $_SESSION['ticket_success']): ?>
                    <div class="alert alert-primary">
                        <ul class="mb-0">
                                <li>Успешно отправлено!</li>
                        </ul>
                    </div>
                <?php endif; unset($_SESSION['ticket_success']) ?>

                <form method="POST" action="handlers/ticket_handler.php" id="contactForm">
                    <div class="mb-3">
                        <label class="form-label">Имя <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($old_data['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Электронная почта <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Телефон</label>
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="+7 (___) ___-__-__" value="<?php echo htmlspecialchars($old_data['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Telegram (username)</label>
                        <input type="text" name="telegram" class="form-control" placeholder="@username" value="<?php echo htmlspecialchars($old_data['telegram'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_individual" id="isIndividual" <?php echo (isset($old_data['is_individual']) && $old_data['is_individual'] == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="isIndividual">
                                Я физическое лицо
                            </label>
                        </div>
                    </div>
                    
                    <div id="companyFields" class="company-fields <?php echo isset($old_data['is_individual']) ? 'disabled' : ''; ?>">
                        <div class="mb-3">
                            <label class="form-label">Название компании <span class="text-danger">*</span></label>
                            <input type="text" name="company" class="form-control" value="<?php echo htmlspecialchars($old_data['company'] ?? ''); ?>" <?php echo isset($old_data['is_individual']) ? '' : 'required'; ?>>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">ИНН</label>
                            <input type="text" name="inn" class="form-control" value="<?php echo htmlspecialchars($old_data['inn'] ?? ''); ?>" maxlength="12">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Должность <span class="text-danger">*</span></label>
                            <input type="text" name="role" class="form-control" value="<?php echo htmlspecialchars($old_data['role'] ?? ''); ?>" <?php echo isset($old_data['is_individual']) ? '' : 'required'; ?>>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Комментарий</label>
                        <textarea name="comment" class="form-control" id="comment" rows="4" maxlength="300" required><?php echo htmlspecialchars($old_data['comment'] ?? ''); ?></textarea>
                        <div id="charCounter" class="char-counter">0/300</div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="agree" id="privacyAgree" required>
                            <label class="form-check-label" for="privacyAgree">
                                Я даю согласие на обработку моих персональных данных в соответствии с 
                                <a href="#" class="auth-link">политикой обработки персональных данных</a> и 
                                <a href="#" class="auth-link">политикой конфиденциальности</a>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="contact-submit">Отправить</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="futer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="futer-nazvanie">IT-Услуги</div>
                    <ul class="futer-svyaz">
                        <li>Адрес: г. Ярославль, ул. Свободы, д. 26</li>
                        <li>Телефон: +7 (905) 133-50-50</li>
                        <li>Email: info@it-services.ru</li>
                        <li>График работы: Пн-Пт 9:00-18:00</li>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="futer-nazvanie">Навигация</div>
                    <div class="futer-navigaciya">
                        <a href="index.php">Главная</a>
                        <a href="services.php">Услуги</a>
                        <a href="calculator.php">Калькулятор цен</a>
                        <a href="reviews.php">Отзывы</a>
                        <a href="contacts.php">Обратная связь</a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="futer-nazvanie">Мы в соцсетях</div>
                    <div class="sots-seti">
                        <a href="#"><i class="fab fa-vk"></i></a>
                        <a href="#"><i class="fab fa-telegram-plane"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                    <div class="mt-4">
                        <a href="#" class="text-decoration-underline" style="color: rgba(255,255,255,0.8);">Политика конфиденциальности</a>
                    </div>
                </div>
            </div>
            
            <div class="avtorskie-prava">
                2026 IT-Услуги. Все права защищены.
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                IMask(phoneInput, {
                    mask: '+{7} (000) 000-00-00',
                    lazy: false,
                    placeholderChar: '_'
                });
            }
            
            const comment = document.getElementById('comment');
            const counter = document.getElementById('charCounter');
            
            if (comment && counter) {
                function updateCounter() {
                    const length = comment.value.length;
                    counter.textContent = length + '/300';
                    
                    if (length >= 280) {
                        counter.classList.add('warning');
                    } else {
                        counter.classList.remove('warning');
                    }
                }
                
                comment.addEventListener('input', updateCounter);
                updateCounter();
            }
            
            const isIndividual = document.getElementById('isIndividual');
            const companyFields = document.getElementById('companyFields');
            
            if (isIndividual && companyFields) {
                function toggleCompanyFields() {
                    if (!isIndividual.checked) {
                        companyFields.classList.add('disabled');
                        companyFields.querySelectorAll('input[required]').forEach(input => {
                            input.required = false;
                        });
                    } else {
                        companyFields.classList.remove('disabled');
                        companyFields.querySelectorAll('input[required]').forEach(input => {
                            input.required = true;
                        });
                    }
                }
                
                isIndividual.addEventListener('change', toggleCompanyFields);
                toggleCompanyFields();
            }
        });
    </script>
</body>
</html>