<?php session_start(); 

require "handlers/configDB.php";

if (!isset($_SESSION['user_id'])) 
    {
        header('Location: index.php');
        exit;
    }

$query = "select user_name, user_surname, user_email, user_tel, user_date from users where user_id = ?";

$stmt = $pdo->prepare($query);

$stmt -> execute([$_SESSION['user_id']]);

$user = $stmt -> fetch();

$phone = $user['user_tel'];
$formatted = '+7 (' . substr($phone, 0, 3) . ') ' . 
             substr($phone, 3, 3) . '-' . 
             substr($phone, 6, 2) . '-' . 
             substr($phone, 8, 2);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT-Услуги | Редактирование профиля</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">  
    <style>
        
        .edit-section {
            padding: 60px 0;
            min-height: calc(100vh - 300px);
        }
        
        .edit-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .edit-title {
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
        
        .edit-submit {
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
        
        .edit-submit:hover {
            background-color: #1e3c6f;
            transform: translateY(-2px);
        }
        
        .section-divider {
            margin: 40px 0 20px;
            border-top: 2px solid #eaeaea;
            position: relative;
        }
        
        .section-divider span {
            background-color: white;
            padding: 0 15px;
            color: var(--dark-blue);
            font-weight: 600;
            position: absolute;
            top: -12px;
            left: 20px;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--accent-blue);
            text-decoration: none;
        }
        
        .back-link:hover {
            text-decoration: underline;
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

    <section class="edit-section">
        <div class="container">
            <div class="edit-card">
                <a href="cabinet.php" class="back-link"><i class="fas fa-arrow-left me-2"></i>Вернуться в личный кабинет</a>

                <h2 class="edit-title">Редактирование профиля</h2>
                
                <?php
                $errors = $_SESSION['edit_errors'] ?? [];
                $old_data = $_SESSION['edit_data'] ?? [];
                unset($_SESSION['edit_errors']);
                unset($_SESSION['edit_data']);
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

                <?php if (isset($_SESSION['profile_success']) && $_SESSION['profile_success']): ?>
                    <div class="alert alert-primary">
                        <ul class="mb-0">
                                <li>Данные успешно сохранены</li>
                        </ul>
                    </div>
                <?php endif; unset($_SESSION['profile_success']) ?>

                <?php if (isset($_SESSION['password_success']) && $_SESSION['password_success']): ?>
                    <div class="alert alert-primary">
                        <ul class="mb-0">
                                <li>Новый пароль успешно сохранен</li>
                        </ul>
                    </div>
                <?php endif; unset($_SESSION['password_success']) ?>

                <form method="POST" action="handlers/profile_edit_handler.php">
                    <h4 class="mb-3">Основная информация</h4>
                    
                    <div class="mb-3">
                        <label class="form-label">Имя</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['user_name']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Фамилия</label>
                        <input type="text" name="surname" class="form-control" value="<?php echo htmlspecialchars($user['user_surname']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['user_email']) ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Телефон</label>
                        <input id="phone-input" type="text" name="tel" class="form-control" placeholder="+7 (___) ___-__-__" value="<?php echo htmlspecialchars($formatted) ?>">
                    </div>
                    
                    <button type="submit" name="update_profile" class="edit-submit">Сохранить изменения</button>
                </form>
                
                <div class="section-divider">
                    <span>Смена пароля</span>
                </div>
                
                <form method="POST" action="handlers/password_change_handler.php">
                    <div class="mb-3">
                        <label class="form-label">Текущий пароль</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Новый пароль</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Подтверждение нового пароля</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    
                    <button type="submit" name="change_password" class="edit-submit">Изменить пароль</button>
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

    <script src="https://unpkg.com/imask"></script>
    <script>

    const phoneInput = document.getElementById('phone-input');
    const maskOptions = {
        mask: '+{7} (000) 000-00-00',
        lazy: false,
        placeholderChar: '_'
    };
    const mask = IMask(phoneInput, maskOptions);

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>