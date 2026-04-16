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

function formatDate($date) {
    $months = ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
               'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
    
    $time = strtotime($date);
    return date('j', $time) . ' ' . $months[date('n', $time)-1] . ' ' . date('Y', $time);
}

$date = formatDate($user['user_date']);

// --- НОВЫЙ КОД: Получаем услуги пользователя из БД ---
// Запрос на получение подключенных услуг пользователя с информацией о самой услуге
$services_query = "SELECT us.*, s.service_name, s.service_price as base_price, s.service_price_period 
                   FROM user_services us 
                   JOIN services s ON us.service_id = s.service_id 
                   WHERE us.user_id = ? AND us.status = 'active' 
                   ORDER BY us.created_at DESC 
                   LIMIT 3"; // Берем только первые 3 активные услуги

$services_stmt = $pdo->prepare($services_query);
$services_stmt->execute([$_SESSION['user_id']]);
$user_services = $services_stmt->fetchAll();

// Подсчитываем количество услуг, чтобы понять, есть ли они вообще
$has_services = count($user_services) > 0;
// --- КОНЕЦ НОВОГО КОДА ---

?>
<!DOCTYPE php>
<php lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT-Услуги | Личный кабинет</title>
    <meta name="description" content="">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">
    <style>
        /* ... все ваши стили остаются без изменений ... */
        .cabinet-section {
            padding: 40px 0 60px;
            min-height: calc(100vh - 300px);
        }
        
        .cabinet-header {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .cabinet-title {
            color: var(--dark-blue);
            font-weight: 700;
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            background-color: var(--light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-blue);
            font-size: 30px;
            font-weight: 600;
        }
        
        .user-details h4 {
            margin: 0;
            color: var(--dark-blue);
        }
        
        .user-details p {
            margin: 5px 0 0;
            color: #6c757d;
        }
        
        .logout-btn {
            background-color: transparent;
            border: 1px solid #ced4da;
            color: #6c757d;
            padding: 8px 20px;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background-color: #f8f9fa;
            border-color: var(--accent-blue);
            color: var(--accent-blue);
        }
        
        .cabinet-menu {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 30px;
            display: flex;
            flex-wrap: wrap;
        }
        
        .menu-item {
            flex: 1;
            min-width: 120px;
            text-align: center;
            padding: 15px;
            color: #6c757d;
            text-decoration: none;
            transition: all 0.3s;
            border-bottom: 2px solid transparent;
        }
        
        .menu-item:hover {
            color: var(--accent-blue);
            background-color: #f8f9fa;
        }
        
        .menu-item.active {
            color: var(--accent-blue);
            border-bottom-color: var(--accent-blue);
            font-weight: 500;
        }
        
        .menu-item i {
            display: block;
            font-size: 24px;
            margin-bottom: 8px;
        }
        
        .cabinet-content {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
        }
        
        .section-title {
            color: var(--dark-blue);
            font-weight: 600;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eaeaea;
        }
        
        .info-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eaeaea;
        }
        
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .info-label {
            width: 150px;
            font-weight: 500;
            color: #6c757d;
        }
        
        .info-value {
            flex: 1;
            color: var(--dark-blue);
        }
        
        .edit-btn {
            background-color: transparent;
            border: 1px solid var(--accent-blue);
            color: var(--accent-blue);
            padding: 5px 15px;
            border-radius: 4px;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .edit-btn:hover {
            background-color: var(--accent-blue);
            color: white;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .service-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        
        .service-name {
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 10px;
        }
        
        .service-price {
            font-size: 20px;
            font-weight: 700;
            color: var(--accent-blue);
            margin-bottom: 10px;
        }
        
        .service-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            background-color: #d4edda;
            color: #155724;
            margin-bottom: 15px;
        }
        
        .service-link {
            color: var(--accent-blue);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        
        .service-link:hover {
            text-decoration: underline;
        }
        
        .all-services-link {
            text-align: right;
            margin-top: 20px;
        }
        
        .all-services-link a {
            color: var(--accent-blue);
            text-decoration: none;
            font-weight: 500;
        }
        
        .all-services-link a:hover {
            text-decoration: underline;
        }
        
        .no-services {
            text-align: center;
            padding: 40px 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            color: #6c757d;
        }
        
        .no-services i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        @media (max-width: 768px) {
            .cabinet-header {
                flex-direction: column;
                text-align: center;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
            
            .menu-item {
                min-width: 100px;
            }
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

    <section class="cabinet-section">
        <div class="container">
            <div class="cabinet-header">
                <h1 class="cabinet-title">Личный кабинет</h1>
                
                <div class="user-info">
                    <div class="user-avatar">
                        <?php $firstLetter = mb_substr($user['user_name'], 0, 1, 'UTF-8');
                            $secondLetter = mb_substr($user['user_surname'], 0, 1, 'UTF-8');
                            echo htmlspecialchars($firstLetter . $secondLetter); 
                        ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user['user_name']." ".$user['user_surname']) ?></h4>
                        <p>На сайте с <?php echo htmlspecialchars($date) ?></p>
                    </div>
                </div>
            </div>
            
            <div class="cabinet-content">
                <h2 class="section-title">Информация о профиле</h2>
                
                <div class="info-card">
                    <div class="info-row">
                        <div class="info-label">Фамилия:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['user_surname']) ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Имя:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['user_name']) ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Email:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['user_email']) ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Телефон:</div>
                        <div class="info-value"><?php echo htmlspecialchars($formatted) ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Дата регистрации:</div>
                        <div class="info-value"><?php echo htmlspecialchars($date) ?></div>
                    </div>
                    <div class="text-end">
                        <a href="profile_edit.php" class="edit-btn">
                            <i class="fas fa-edit me-1"></i>Редактировать
                        </a>
                    </div>
                </div>
                
                <h2 class="section-title mt-5">Мои услуги</h2>
                
                <!-- НОВЫЙ КОД: Блок с динамическими услугами -->
                <?php if ($has_services): ?>
                    <div class="services-grid">
                        <?php foreach ($user_services as $service): 
                            // Форматируем цену с пробелами для удобства чтения
                            $formatted_price = number_format($service['price_per_month'], 0, '', ' ') . ' ₽/мес';
                            // Рассчитываем дату окончания (создание + количество месяцев)
                            $end_date = date('d.m.Y', strtotime($service['created_at'] . ' + ' . $service['months'] . ' months'));
                        ?>
                            <div class="service-card">
                                <div class="service-name"><?php echo htmlspecialchars($service['service_name']) ?></div>
                                <div class="service-price"><?php echo $formatted_price ?></div>
                                <div class="service-status">
                                    <?php 
                                        switch($service['status']) {
                                            case 'active': echo 'Активен'; break;
                                            case 'pending': echo 'В обработке'; break;
                                            case 'completed': echo 'Завершён'; break;
                                            case 'cancelled': echo 'Отменён'; break;
                                            default: echo 'Активен';
                                        }
                                    ?>
                                </div>
                                <?php if ($service['status'] == 'active'): ?>
                                    <p class="small text-muted">До окончания: <?php echo $end_date ?></p>
                                <?php endif; ?>
                                <?php if ($service['discount_applied'] > 0): ?>
                                    <p class="small text-success">Скидка: <?php echo $service['discount_applied'] ?>%</p>
                                <?php endif; ?>
                                <a href="clientservices.php" class="service-link">Подробнее →</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-services">
                        <i class="fas fa-box-open"></i>
                        <p>У вас пока нет подключенных услуг</p>
                        <a href="services.php" class="btn btn-primary mt-2">Перейти к каталогу услуг</a>
                    </div>
                <?php endif; ?>
                <!-- КОНЕЦ НОВОГО КОДА -->
                
                <div class="all-services-link">
                    <a href="clientservices.php">
                        Все подключенные услуги <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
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
</body>
</php>