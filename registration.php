<?php session_start(); ?>
<!DOCTYPE php>
<php lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT-Услуги | Регистрация</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://unpkg.com/imask"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="styles/style.css">  
    <style>
        
        .reg-section {
            padding: 60px 0;
            min-height: calc(100vh - 300px);
        }
        
        .reg-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .reg-title {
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
        
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.2rem rgba(45, 90, 160, 0.25);
        }
        
        .reg-submit {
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
        
        .reg-submit:hover {
            background-color: #1e3c6f;
            transform: translateY(-2px);
        }
        
        .auth-link {
            color: var(--accent-blue);
            text-decoration: none;
            font-size: 14px;
        }
        
        .auth-link:hover {
            text-decoration: underline;
        }
        
        .reg-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eaeaea;
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #6c757d;
            margin: 20px 0;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #eaeaea;
        }
        
        .divider::before {
            margin-right: 10px;
        }
        
        .divider::after {
            margin-left: 10px;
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

    <section class="reg-section">
        <div class="container">
            <div class="reg-card">
                <h2 class="reg-title">Регистрация</h2>
                
                <?php
                $errors = $_SESSION['register_errors'] ?? [];
                $old_data = $_SESSION['register_data'] ?? [];
                unset($_SESSION['register_errors']);
                unset($_SESSION['register_data']);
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

                <form method="POST" action="handlers/reg_handler.php">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Фамилия</label>
                            <input name="surname" type="text" class="form-control" placeholder="Введите фамилию" value="<?php echo htmlspecialchars($old_data['surname'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Имя</label>
                            <input name="name" type="text" class="form-control" placeholder="Введите имя" value="<?php echo htmlspecialchars($old_data['name'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" placeholder="Введите email" value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Номер телефона</label>
                        <input type="text" id="phone-input" name="tel" class="form-control" placeholder="+7 (___) ___-__-__" value="<?php echo htmlspecialchars($old_data['tel'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input name="password" type="password" class="form-control" placeholder="Создайте пароль" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Подтверждение пароля</label>
                        <input name="password2" type="password" class="form-control" placeholder="Повторите пароль" required>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input name="agree" type="checkbox" class="form-check-input" id="agree" required>
                            <label class="form-check-label" for="agree">
                                Я согласен с <a href="#" class="auth-link">политикой конфиденциальности</a>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="reg-submit">Зарегистрироваться</button>
                    
                    <div class="reg-footer">
                        <span class="text-muted">Уже есть аккаунт? </span>
                        <a href="auth.php" class="auth-link">Войти</a>
                    </div>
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

    <script>

    // получение элемента ввода
    const phoneInput = document.getElementById('phone-input');
    // настройки маски
    const maskOptions = {
        mask: '+{7} (000) 000-00-00',
        lazy: false,
        placeholderChar: '_'
    };
    const mask = IMask(phoneInput, maskOptions);

    </script>

</body>
</php>