<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги VPS хостинга и серверов | IT-Услуги</title>
    <meta name="description" content="Полный спектр услуг: аренда VPS и выделенных серверов, 
    облачные решения, резервное копирование, техническая поддержка 24/7. Индивидуальные тарифы и скидки при долгосрочной оплате">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">
    <style>
        .services-section {
            padding: 60px 0;
            background-color: #f8f9fa;
            min-height: calc(100vh - 300px);
        }
        
        .service-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 25px;
            height: 100%;
            transition: all 0.3s;
            border: 1px solid #eaeaea;
            text-align: center;
            position: relative;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            border-color: var(--accent-blue);
        }
        
        .service-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--accent-blue);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .service-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .service-title {
            color: var(--dark-blue);
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        
        .service-description {
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .service-price {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent-blue);
            margin-bottom: 10px;
        }
        
        .service-price small {
            font-size: 14px;
            font-weight: 400;
            color: #6c757d;
        }
        
        .service-old-price {
            font-size: 14px;
            color: #999;
            text-decoration: line-through;
            margin-bottom: 15px;
        }
        
        .service-discount {
            background-color: #dc3545;
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .service-btn {
            background-color: var(--accent-blue);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .service-btn:hover {
            background-color: #1e3c6f;
            transform: translateY(-2px);
            color: white;
        }
        
        .pagination {
            justify-content: center;
            margin-top: 50px;
        }
        
        .page-link {
            color: var(--accent-blue);
        }
        
        .page-link:hover {
            background-color: var(--accent-blue);
            color: white;
        }
        
        .active .page-link {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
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

    <section class="services-section">
        <div class="container">
            <h1 class="page-title">Наши услуги</h1>
            
            <?php
            require "handlers/configDB.php";
            
            $services_per_page = 6;
            $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($current_page - 1) * $services_per_page;
            
            $count_query = "SELECT COUNT(*) as total FROM services WHERE service_status = 'active'";
            $count_stmt = $pdo->prepare($count_query);
            $count_stmt->execute();
            $total_services = $count_stmt->fetch()['total'];
            $total_pages = ceil($total_services / $services_per_page);
            
            $query = "SELECT * FROM services 
                      WHERE service_status = 'active' 
                      ORDER BY service_price ASC 
                      LIMIT :limit OFFSET :offset";
            
            $stmt = $pdo->prepare($query);
            $stmt->bindValue(':limit', $services_per_page, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $services = $stmt->fetchAll();
            
            function formatPrice($price) {
                return number_format($price, 0, '', ' ') . ' ₽';
            }
            ?>
            
            <?php if (empty($services)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                    <h5>Услуги временно недоступны</h5>
                    <p>Пожалуйста, зайдите позже</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($services as $service): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="service-card d-flex flex-column h-100">
                                <?php if ($service['service_discount'] > 0): ?>
                                    <div class="service-badge">
                                        -<?php echo $service['service_discount']; ?>%
                                    </div>
                                <?php endif; ?>
                                
                                <img src="<?php echo !empty($service['service_image']) ? htmlspecialchars($service['service_image']) : 'images/placeholder.jpg'; ?>" 
                                     alt="<?php echo htmlspecialchars($service['service_name']); ?>" 
                                     class="service-img">
                                
                                <h3 class="service-title"><?php echo htmlspecialchars($service['service_name']); ?></h3>
                                
                                <p class="service-description flex-grow-1">
                                    <?php echo htmlspecialchars(mb_substr($service['service_description'], 0, 120)) . '...'; ?>
                                </p>
                                
                                <?php if ($service['service_discount'] > 0 && $service['service_discount_months'] > 0): ?>
                                    <div class="service-old-price">
                                        <?php echo formatPrice($service['service_price']); ?>
                                    </div>
                                    <div class="service-price">
                                        <?php 
                                        $discount_price = $service['service_price'] * (1 - $service['service_discount'] / 100);
                                        echo formatPrice($discount_price); 
                                        ?>
                                        <small>/мес</small>
                                        <span class="service-discount">скидка <?php echo $service['service_discount_months']; ?>+ мес</span>
                                    </div>
                                <?php else: ?>
                                    <div class="service-price">
                                        <?php echo formatPrice($service['service_price']); ?>
                                        <small>/мес</small>
                                    </div>
                                <?php endif; ?>
                                
                                <a href="service.php?slug=<?php echo $service['service_slug']; ?>" class="service-btn">Подробнее</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Пагинация услуг">
                        <ul class="pagination">
                            <li class="page-item <?php echo $current_page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo $current_page > 1 ? '?page=' . ($current_page - 1) : '#'; ?>">Назад</a>
                            </li>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <?php if ($i == $current_page): ?>
                                    <li class="page-item active"><span class="page-link"><?php echo $i; ?></span></li>
                                <?php else: ?>
                                    <li class="page-item"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo $current_page < $total_pages ? '?page=' . ($current_page + 1) : '#'; ?>">Вперед</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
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
</html>