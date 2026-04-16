<?php
session_start();
require "handlers/configDB.php";

// Получаем slug из URL
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if (empty($slug)) {
    header('HTTP/1.0 404 Not Found');
    echo '<h1>404 - Услуга не указана</h1>';
    exit;
}

// Запрос данных услуги по slug
$query = "SELECT * FROM services WHERE service_slug = :slug AND service_status = 'active'";
$stmt = $pdo->prepare($query);
$stmt->execute(['slug' => $slug]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    header('HTTP/1.0 404 Not Found');
    echo '<h1>404 - Услуга не найдена</h1>';
    exit;
}

// Функция форматирования цены
function formatPrice($price) {
    return number_format($price, 0, '', ' ') . ' ₽';
}

// Вычисляем цену со скидкой
$hasDiscount = ($service['service_discount'] > 0 && $service['service_discount_months'] > 0);
$discountedPrice = $hasDiscount ? $service['service_price'] * (1 - $service['service_discount'] / 100) : $service['service_price'];

// Период оплаты
$periodText = '';
switch ($service['service_price_period']) {
    case 'month': $periodText = 'в месяц'; break;
    case 'year': $periodText = 'в год'; break;
    case 'one_time': $periodText = 'разово'; break;
    default: $periodText = 'в месяц';
}

// Разбираем service_features в массив
$features = [];
if (!empty($service['service_features'])) {
    $features = explode(';', $service['service_features']);
    $features = array_map('trim', $features);
    $features = array_filter($features);
}

// Получаем похожие услуги (до 4-х, исключая текущую)
$similarQuery = "SELECT * FROM services 
                 WHERE service_status = 'active' 
                 AND service_slug != :slug 
                 ORDER BY service_price ASC 
                 LIMIT 4";
$similarStmt = $pdo->prepare($similarQuery);
$similarStmt->execute(['slug' => $slug]);
$similarServices = $similarStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['service_name']); ?> | IT-Услуги</title>
    <?php
    if ($service['service_name'] == 'Резервное копирование') {
        $seo_description = 'Услуги резервного копирования: автоматическое создание бэкапов серверов, восстановление данных, хранение копий. Защита информации.';
    } else {
        $seo_description = mb_substr(strip_tags($service['service_description']), 0, 155) . ' | IT-Услуги';
    }
    ?>
    <meta name="description" content="<?php echo htmlspecialchars($seo_description); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">  
    <style>
        /* все стили остаются без изменений */
        .breadcrumb-section {
            background-color: #f5f5f5;
            padding: 15px 0;
            border-bottom: 1px solid #eaeaea;
        }
        .breadcrumb-custom {
            background: transparent;
            margin-bottom: 0;
            padding: 0;
        }
        .breadcrumb-custom a {
            color: var(--accent-blue);
            text-decoration: none;
        }
        .breadcrumb-custom a:hover {
            text-decoration: underline;
        }
        .breadcrumb-custom .active {
            color: #6c757d;
        }
        .usluga-detali {
            padding: 60px 0;
            background-color: white;
        }
        .usluga-zagolovok {
            color: var(--dark-blue);
            font-weight: 700;
            margin-bottom: 20px;
        }
        .usluga-opisanie {
            font-size: 16px;
            line-height: 1.7;
            color: #555;
            margin-bottom: 30px;
        }
        .usluga-harakteristiki {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 5px solid var(--accent-blue);
        }
        .harakteristika-item {
            margin-bottom: 15px;
            display: flex;
            align-items: baseline;
        }
        .harakteristika-icon {
            color: var(--accent-blue);
            width: 25px;
            font-size: 18px;
            margin-right: 10px;
        }
        .harakteristika-text {
            font-size: 16px;
        }
        .harakteristika-zagolovok {
            font-weight: 600;
            color: var(--dark-blue);
        }
        .cena-blok {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border: 1px solid #eaeaea;
            margin-top: 20px;
        }
        .cena-osnovnaya {
            font-size: 48px;
            font-weight: 700;
            color: var(--dark-blue);
            line-height: 1;
            margin-bottom: 5px;
        }
        .cena-period {
            font-size: 18px;
            color: #6c757d;
            font-weight: 400;
        }
        .cena-old-price {
            font-size: 20px;
            color: #999;
            text-decoration: line-through;
            margin-top: 10px;
        }
        .skidka-blok {
            background-color: #e8f0fe;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            border: 1px dashed var(--accent-blue);
        }
        .skidka-procent {
            background-color: var(--accent-blue);
            color: white;
            padding: 5px 15px;
            border-radius: 30px;
            font-weight: 600;
            display: inline-block;
            margin-right: 10px;
        }
        .skidka-text {
            font-size: 16px;
            color: var(--dark-blue);
        }
        .btn-kalkulyator {
            background-color: var(--accent-blue);
            color: white;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 5px;
            transition: all 0.3s;
            margin-right: 15px;
            display: inline-block;
            text-decoration: none;
        }
        .btn-kalkulyator:hover {
            background-color: #1e3c6f;
            transform: translateY(-2px);
            color: white;
        }
        .btn-podrobnee {
            background-color: transparent;
            color: var(--accent-blue);
            border: 2px solid var(--accent-blue);
            padding: 10px 28px;
            font-weight: 600;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .btn-podrobnee:hover {
            background-color: var(--accent-blue);
            color: white;
        }
        .btn-nazad {
            background-color: transparent;
            color: #6c757d;
            border: 1px solid #ced4da;
            padding: 8px 20px;
            border-radius: 5px;
            transition: all 0.3s;
            margin-bottom: 20px;
            display: inline-block;
            text-decoration: none;
        }
        .btn-nazad:hover {
            background-color: #e9ecef;
            color: #495057;
        }
        .btn-nazad i {
            margin-right: 8px;
        }
        .dop-info {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eaeaea;
        }
        .dop-info-zagolovok {
            color: var(--dark-blue);
            font-weight: 600;
            margin-bottom: 25px;
        }
        .dop-info-text {
            color: #555;
            line-height: 1.8;
        }
        .service-image {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .pohozhie-services {
            padding: 60px 0;
            background-color: white;
            border-top: 1px solid #eaeaea;
        }
        .kartochka-usluga {
            background-color: white;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            padding: 25px;
            text-align: left;
            transition: all 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .kartochka-usluga:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            border-color: var(--accent-blue);
        }
        .kartochka-zagolovok {
            color: var(--dark-blue);
            font-weight: 600;
            margin-bottom: 15px;
        }
        .kartochka-cena {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent-blue);
            margin-bottom: 15px;
        }
        .kartochka-btn {
            background-color: transparent;
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
            padding: 8px 20px;
            border-radius: 4px;
            transition: all 0.3s;
            width: 100%;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            margin-top: auto;
        }
        .kartochka-btn:hover {
            background-color: var(--accent-blue);
            color: white;
        }
        @media (max-width: 768px) {
            .cena-osnovnaya {
                font-size: 36px;
            }
            .btn-kalkulyator, .btn-podrobnee {
                width: 100%;
                margin-right: 0;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <header class="shapka sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg py-3">
                <div class="container-fluid">
                    <a class="navbar-brand logo" href="index.php">IT-Услуги</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigaciya">
                        <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                    </button>
                    <div class="collapse navbar-collapse navigaciya" id="navigaciya">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link" href="services.php">Услуги</a></li>
                            <li class="nav-item"><a class="nav-link" href="calculator.php">Калькулятор цен</a></li>
                            <li class="nav-item"><a class="nav-link" href="reviews.php">Отзывы</a></li>
                            <li class="nav-item"><a class="nav-link" href="contacts.php">Обратная связь</a></li>
                        </ul>
                        <?php require "handlers/authstatus_handler.php"; ?>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-custom">
                            <li class="breadcrumb-item"><a href="index.php">Главная</a></li>
                            <li class="breadcrumb-item"><a href="services.php">Услуги</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($service['service_name']); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="usluga-detali">
        <div class="container">
            <div class="row">
                <!-- Левая колонка: описание, характеристики, что входит -->
                <div class="col-lg-8">
                    <a href="services.php" class="btn-nazad">
                        <i class="fas fa-arrow-left"></i> Назад ко всем услугам
                    </a>
                    
                    <h1 class="usluga-zagolovok mt-3"><?php echo htmlspecialchars($service['service_name']); ?></h1>
                    
                    <div class="usluga-opisanie">
                        <?php 
                        $desc = nl2br(htmlspecialchars($service['service_description']));
                        echo $desc;
                        ?>
                    </div>
                    
                    <!-- Характеристики -->
                    <?php if (!empty($service['service_cpu']) || !empty($service['service_ram']) || !empty($service['service_disk']) || !empty($service['service_traffic'])): ?>
                    <div class="usluga-harakteristiki">
                        <?php if (!empty($service['service_cpu'])): ?>
                        <div class="harakteristika-item">
                            <div class="harakteristika-icon"><i class="fas fa-microchip"></i></div>
                            <div class="harakteristika-text">
                                <span class="harakteristika-zagolovok">Процессор:</span> <?php echo htmlspecialchars($service['service_cpu']); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($service['service_ram'])): ?>
                        <div class="harakteristika-item">
                            <div class="harakteristika-icon"><i class="fas fa-memory"></i></div>
                            <div class="harakteristika-text">
                                <span class="harakteristika-zagolovok">Оперативная память:</span> <?php echo htmlspecialchars($service['service_ram']); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($service['service_disk'])): ?>
                        <div class="harakteristika-item">
                            <div class="harakteristika-icon"><i class="fas fa-hdd"></i></div>
                            <div class="harakteristika-text">
                                <span class="harakteristika-zagolovok">Дисковое пространство:</span> <?php echo htmlspecialchars($service['service_disk']); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($service['service_traffic'])): ?>
                        <div class="harakteristika-item">
                            <div class="harakteristika-icon"><i class="fas fa-globe"></i></div>
                            <div class="harakteristika-text">
                                <span class="harakteristika-zagolovok">Трафик:</span> <?php echo htmlspecialchars($service['service_traffic']); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Кнопки -->
                    <div class="mt-4 mb-4">
                        <!-- ИЗМЕНЁННАЯ ССЫЛКА: передаём slug услуги -->
                        <a href="calculator.php?add_service=<?php echo $service['service_slug']; ?>" class="btn-kalkulyator">
                            <i class="fas fa-calculator me-2"></i>Перейти в калькулятор
                        </a>
                    </div>
                    
                    <!-- Блок "Что входит в услугу" -->
                    <?php if (!empty($features)): ?>
                    <div class="dop-info">
                        <h3 class="dop-info-zagolovok">Что входит в услугу</h3>
                        <div class="row">
                            <?php 
                            $half = ceil(count($features) / 2);
                            $firstHalf = array_slice($features, 0, $half);
                            $secondHalf = array_slice($features, $half);
                            ?>
                            <div class="col-md-6">
                                <div class="dop-info-text">
                                    <?php foreach ($firstHalf as $feature): ?>
                                        <p><i class="fas fa-check-circle text-success me-2"></i> <?php echo htmlspecialchars($feature); ?></p>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php if (!empty($secondHalf)): ?>
                            <div class="col-md-6">
                                <div class="dop-info-text">
                                    <?php foreach ($secondHalf as $feature): ?>
                                        <p><i class="fas fa-check-circle text-success me-2"></i> <?php echo htmlspecialchars($feature); ?></p>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Правая колонка: изображение и блок с ценой -->
                <div class="col-lg-4">
                    <?php if (!empty($service['service_image'])): ?>
                        <img src="<?php echo htmlspecialchars($service['service_image']); ?>" alt="<?php echo htmlspecialchars($service['service_name']); ?>" class="service-image">
                    <?php endif; ?>
                    
                    <div class="cena-blok">
                        <div class="text-center">
                            <div class="cena-osnovnaya">
                                <?php echo formatPrice($hasDiscount ? $discountedPrice : $service['service_price']); ?>
                            </div>
                            <div class="cena-period"><?php echo $periodText; ?></div>
                            
                            <?php if ($hasDiscount): ?>
                                <div class="cena-old-price">
                                    <?php echo formatPrice($service['service_price']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <hr>
                            
                            <?php if ($hasDiscount): ?>
                                <div class="skidka-blok">
                                    <div>
                                        <span class="skidka-procent">-<?php echo $service['service_discount']; ?>%</span>
                                        <span class="skidka-text">при оплате от <?php echo $service['service_discount_months']; ?> месяцев</span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="skidka-blok">
                                    <span class="skidka-text">Актуальные скидки уточняйте у менеджера</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="mt-4">
                                <p class="text-muted mb-0"><i class="fas fa-check-circle text-success me-1"></i> Бесплатная настройка</p>
                                <p class="text-muted"><i class="fas fa-check-circle text-success me-1"></i> Поддержка 24/7</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Похожие услуги -->
    <?php if (!empty($similarServices)): ?>
    <section class="pohozhie-services">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--dark-blue);">Похожие услуги</h2>
            <div class="row">
                <?php foreach ($similarServices as $similar): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="kartochka-usluga">
                        <h4 class="kartochka-zagolovok"><?php echo htmlspecialchars($similar['service_name']); ?></h4>
                        <p class="text-muted small">
                            <?php 
                            $shortDesc = mb_substr($similar['service_description'], 0, 80);
                            echo htmlspecialchars($shortDesc) . '...';
                            ?>
                        </p>
                        <div class="kartochka-cena">
                            <?php 
                            $similarPrice = $similar['service_price'];
                            if ($similar['service_discount'] > 0 && $similar['service_discount_months'] > 0) {
                                $similarPrice = $similar['service_price'] * (1 - $similar['service_discount'] / 100);
                            }
                            echo formatPrice($similarPrice);
                            ?>
                        </div>
                        <a href="service.php?slug=<?php echo $similar['service_slug']; ?>" class="kartochka-btn">Подробнее</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <footer class="futer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="futer-nazvanie">IT-Сервис</div>
                    <ul class="futer-svyaz">
                        <li>Адрес: г. Яросавль, ул. Свободы, д.26</li>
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
                &copy; 2026 IT-Услуги. Все права защищены.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>