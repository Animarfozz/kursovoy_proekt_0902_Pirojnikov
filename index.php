<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аренда серверов и IT-услуги | IT-Услуги</title>
    <meta name="description" content="Предлагаем аренду VPS серверов и виртуальных выделенных серверов для сайтов, 
    интернет-магазинов и проектов любого масштаба. Бесплатное резервное копирование, защита от DDoS, выбор тарифа. Москва, круглосуточная поддержка">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">
    <style>

        .glavniy-slider {
            background-color: var(--medium-blue);
            padding: 0;
        }
        
        .karusel-img {
            height: 500px;
            object-fit: cover;
            filter: brightness(0.7);
        }
        
        .karusel-text {
            bottom: 20%;
            color: white;
        }
        
        .karusel-btn {
            background-color: var(--accent-blue);
            border: none;
            padding: 10px 30px;
            font-weight: 500;
            color: white;
        }
        
        .o-kompanii {
            padding: 80px 0;
            background-color: #f8f9fa;
        }
        
        .kompaniya-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .partnery {
            padding: 60px 0;
            background-color: var(--medium-blue);
        }
        
        .kartochka-partner {
            background-color: white;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        
        .kartochka-partner:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            border-color: var(--accent-blue);
        }
        
        .novosti {
            padding: 60px 0;
            background-color: #f8f9fa;
        }
        
        .karusel-novosti {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .novost-img {
            height: 200px;
            object-fit: cover;
            border-radius: 6px;
            width: 100%;
        }
        
        .novost-btn {
            background-color: transparent;
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
            padding: 8px 25px;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .novost-btn:hover {
            background-color: var(--accent-blue);
            color: white;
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

    <section class="glavniy-slider">
        <div id="karuselGlavniy" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="images/host.webp" class="d-block w-100 karusel-img" alt="Облачный хостинг">
                    <div class="carousel-caption karusel-text">
                        <h2>Облачный хостинг</h2>
                        <p class="lead">Безлимитный трафик, 2 vCPU, 4 ГБ RAM, SSD 100 ГБ. Бесплатная настройка и SSL.</p>
                        <button class="btn karusel-btn">Подробнее</button>
                    </div>
                </div>
                
                <div class="carousel-item">
                    <img src="images/virtual.jpg" class="d-block w-100 karusel-img" alt="Акция - Виртуальный сервер">
                    <div class="carousel-caption karusel-text">
                        <h2>Виртуальный сервер</h2>
                        <p class="lead">Скидка 20% при оплате за год. Выделенные ресурсы для вашего бизнеса от 1 990 ₽/мес.</p>
                        <button class="btn karusel-btn">Перейти</button>
                    </div>
                </div>
                
                <div class="carousel-item">
                    <img src="images/cdn.jpg" class="d-block w-100 karusel-img" alt="CDN-ускорение">
                    <div class="carousel-caption karusel-text">
                        <h2>CDN-ускорение</h2>
                        <p class="lead">Ускорение загрузки сайтов по всему миру. Первый месяц бесплатно при подключении.</p>
                        <button class="btn karusel-btn">Подробнее</button>
                    </div>
                </div>
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#karuselGlavniy" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Назад</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#karuselGlavniy" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Вперед</span>
            </button>
        </div>
    </section>

    <h1 class="page-title">Аренда серверов и IT-услуги</h1>

    <section class="o-kompanii">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="mb-4">О компании</h2>
                    <p>IT-Услуги — российская компания, которая помогает бизнесу запускать и развивать сайты, интернет-магазины и веб-приложения. Мы предоставляем понятные IT-решения без сложных терминов и скрытых платежей.</p>
                    <p>Наша главная задача — сделать технологии доступными для каждого. Вместо аббревиатур и технических характеристик мы объясняем простыми словами, как та или иная услуга поможет вашему бизнесу расти.</p>
                    <p>Более 500 компаний уже доверили нам свои проекты. Мы работаем с 2015 года и гарантируем стабильность, безопасность и поддержку 24/7. Наши серверы находятся в России, а техническая поддержка отвечает за 5 минут.</p>
                </div>
                <div class="col-md-6">
                    <img src="images/company.webp" class="kompaniya-img" alt="Офис компании IT-Услуги">
                </div>
            </div>
        </div>
    </section>

<section class="partnery">
    <div class="container">
        <h2 class="text-center mb-5 text-light">Наши партнеры</h2>
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="kartochka-partner">
                    <div>
                        <img src="images/castcom_bitrix1c.png" alt="1С-Битрикс" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 15px;">
                        <h5>1С-Битрикс</h5>
                        <p class="mb-0">Официальный партнер</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6">
                <div class="kartochka-partner">
                    <div>
                        <img src="images/kasp.jpg" alt="Лаборатория Касперского" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 15px;">
                        <h5>Лаборатория Касперского</h5>
                        <p class="mb-0">Сертифицированный партнер</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6">
                <div class="kartochka-partner">
                    <div>
                        <img src="images/ros.png" alt="Ростелеком" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 15px;">
                        <h5>Ростелеком</h5>
                        <p class="mb-0">Партнер по облачным решениям</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6">
                <div class="kartochka-partner">
                    <div>
                        <img src="images/Yadro_logo.svg.png" alt="YADRO" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 15px;">
                        <h5>YADRO</h5>
                        <p class="mb-0">Технологический партнер</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <section class="novosti">
        <div class="container">
            <h2 class="text-center mb-5">Последние новости и акции</h2>
            
            <div id="karuselNovosti" class="carousel slide karusel-novosti" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <img src="images/servers.jpg" class="novost-img" alt="Новость">
                            </div>
                            <div class="col-md-8">
                                <h3>Запуск новых тарифов облачного хостинга</h3>
                                <p>Мы обновили линейку облачных серверов. Теперь доступны конфигурации до 8 vCPU и 32 ГБ RAM. Все новые тарифы уже доступны в калькуляторе цен. Для действующих клиентов — миграция бесплатно.</p>
                                <p><small>Дата публикации: 10 февраля 2026</small></p>
                                <button class="btn novost-btn">Подробнее</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="carousel-item">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <img src="images/backup.webp" class="novost-img" alt="Акция">
                            </div>
                            <div class="col-md-8">
                                <h3>Скидка 30% на резервное копирование</h3>
                                <p>Только в феврале — скидка 30% на услугу «Резервное копирование» при подключении на год. Автоматические ежедневные бэкапы, хранение 30 дней, быстрое восстановление. Акция действует для новых и текущих клиентов.</p>
                                <p><small>Дата публикации: 1 февраля 2026</small></p>
                                <button class="btn novost-btn">Подробнее</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="carousel-item">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <img src="images/astra.png" class="novost-img" alt="Новость">
                            </div>
                            <div class="col-md-8">
                                <h3>Новый партнер — ГК «Астра»</h3>
                                <p>IT-Услуги заключили партнерское соглашение с ГК «Астра», разработчиком ОС Astra Linux. Теперь наши клиенты могут получить сертифицированные решения для импортозамещения с технической поддержкой от вендора.</p>
                                <p><small>Дата публикации: 25 января 2026</small></p>
                                <button class="btn novost-btn">Подробнее</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button class="carousel-control-prev" type="button" data-bs-target="#karuselNovosti" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" style="filter: invert(1);" aria-hidden="true"></span>
                    <span class="visually-hidden">Назад</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#karuselNovosti" data-bs-slide="next">
                    <span class="carousel-control-next-icon" style="filter: invert(1);" aria-hidden="true"></span>
                    <span class="visually-hidden">Вперед</span>
                </button>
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
</html>