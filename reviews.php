<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы о VPS хостинге и серверах | IT-Услуги</title>
    <meta name="description" content="Читайте отзывы о нашей работе: VPS серверы, 
     аренда выделенных серверов, техническая поддержка. Более 100 положительных отзывов">
    <meta name="description">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">
    <style>
        .reviews-section {
            padding: 60px 0;
            background-color: #f8f9fa;
        }
        
        .page-title {
            color: var(--dark-blue);
            font-weight: 700;
            text-align: center;
            margin-bottom: 50px;
            font-size: 2.5rem;
        }
        
        .review-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 30px;
            height: 100%;
            transition: all 0.3s;
            border: 1px solid #eaeaea;
        }
        
        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            border-color: var(--accent-blue);
        }
        
        .review-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .review-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-blue);
            font-weight: 600;
            font-size: 24px;
            margin-right: 15px;
        }
        
        .review-author h4 {
            color: var(--dark-blue);
            margin: 0;
            font-weight: 600;
        }
        
        .review-author p {
            color: #6c757d;
            margin: 5px 0 0;
            font-size: 14px;
        }
        
        .review-rating {
            color: #ffc107;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .review-text {
            color: #555;
            line-height: 1.7;
            font-size: 16px;
        }
        
        .review-text p {
            margin-bottom: 15px;
        }
        
        .review-date {
            color: #6c757d;
            font-size: 14px;
            margin-top: 15px;
            text-align: right;
        }

        .review-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .review-text {
            flex-grow: 1; 
        }

        .review-date {
            margin-top: auto; 
        }
        
        .btn-all-reviews {
            background-color: var(--accent-blue);
            border: none;
            color: white;
            padding: 15px 40px;
            font-weight: 600;
            border-radius: 5px;
            transition: all 0.3s;
            display: inline-block;
            margin-top: 50px;
        }
        
        .btn-all-reviews:hover {
            background-color: #1e3c6f;
            transform: translateY(-2px);
            color: white;
        }
        
        .add-review-section {
            background-color: white;
            border-radius: 10px;
            padding: 40px;
            margin-top: 60px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .add-review-title {
            color: var(--dark-blue);
            font-weight: 600;
            margin-bottom: 30px;
        }
        
        .rating-input {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .rating-star {
            color: #ffc107;
            font-size: 30px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .rating-star:hover {
            transform: scale(1.2);
        }
        
        .rating-star.inactive {
            color: #eaeaea;
        }
        
        .btn-submit-review {
            background-color: var(--accent-blue);
            border: none;
            color: white;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .btn-submit-review:hover {
            background-color: #1e3c6f;
            transform: translateY(-2px);
        }
        
        #review {
            scroll-margin-top: 100px;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .review-header {
                flex-direction: column;
                text-align: center;
            }
            
            .review-avatar {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }

        .border-warning {
            border-color: #ffc107 !important;
        }
        .border-danger {
            border-color: #dc3545 !important;
        }
        textarea.form-control.border-danger:focus {
            box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.25);
        }
        textarea.form-control.border-warning:focus {
            box-shadow: 0 0 0 0.2rem rgba(255,193,7,0.25);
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

    <section class="reviews-section">
        <div class="container">
            
            <h1 class="page-title">Отзывы наших клиентов</h1>
            
            <div class="row">
               <?php
                    require "handlers/reviews_display.php"; 
               ?>
            </div>
            
            <div class="text-center">
                <a href="all_reviews.php" class="btn-all-reviews">
                    <i class="fas fa-comments me-2"></i>Посмотреть все отзывы (<?php require "handlers/reviews_quantity_display.php"?>)
                </a>
            </div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="add-review-section">
                <h3 id="review" class="add-review-title">Оставить свой отзыв</h3>
                
                <?php
                $errors = $_SESSION['review_errors'] ?? [];
                $old_data = $_SESSION['review_data'] ?? [];
                unset($_SESSION['review_errors']);
                unset($_SESSION['review_data']);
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

                <?php 
                $show_replace_modal = isset($_GET['action']) && $_GET['action'] === 'confirm_replace';
                $pending = $_SESSION['pending_review'] ?? null;
                ?>

                <?php if ($show_replace_modal && $pending): ?>
                <div class="modal fade show" id="replaceReviewModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Отзыв уже существует</h5>
                            </div>
                            <div class="modal-body">
                                <p>Вы уже оставляли отзыв. Хотите удалить старый и добавить новый?</p>
                            </div>
                            <div class="modal-footer justify-content-center">
                                <form method="POST" action="handlers/review_replace_handler.php">
                                    <input type="hidden" name="action" value="replace">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>Да, удалить старый и добавить новый
                                    </button>
                                </form>
                                <form method="POST" action="handlers/review_replace_handler.php">
                                    <input type="hidden" name="action" value="keep">
                                    <button type="submit" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Нет, оставить старый
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    window.addEventListener('click', function(e) {
                        if (e.target.classList.contains('modal')) {
                            window.location.href = 'reviews.php#review';
                        }
                    });
                </script>
                <?php endif; ?>

                <?php if (isset($_SESSION['review_success']) && $_SESSION['review_success']): ?>
                    <div class="alert alert-primary">
                        <ul class="mb-0">
                                <li>Отзыв отправлен на обработку!</li>
                        </ul>
                    </div>
                <?php endif; unset($_SESSION['review_success']) ?>

                <form method="POST" action="handlers/review_handler.php">
                    <div class="mb-3">
                        <label class="form-label">Ваше имя</label>
                        <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($_SESSION['user_name'] . ' ' . $_SESSION['user_surname']); ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Ваша компания / должность (необязательно)</label>
                        <input type="text" class="form-control" name="position" placeholder="Например: Владелец интернет-магазина">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Оценка</label>
                        <div class="rating-input" id="ratingStars">
                            <i class="fas fa-star rating-star" data-rating="1"></i>
                            <i class="fas fa-star rating-star" data-rating="2"></i>
                            <i class="fas fa-star rating-star" data-rating="3"></i>
                            <i class="fas fa-star rating-star" data-rating="4"></i>
                            <i class="fas fa-star rating-star" data-rating="5"></i>
                        </div>
                        <input type="hidden" name="rating" id="ratingValue" value="5">
                    </div>
                    
                    <div class="mb-3 position-relative">
                        <label class="form-label">Ваш отзыв</label>
                        <textarea class="form-control" 
                                name="review" 
                                id="reviewText" 
                                rows="5" 
                                placeholder="Расскажите о своем опыте..."
                                required></textarea>
                        
                        <div class="position-absolute bottom-0 end-0 bg-white px-2 py-1 small text-muted" 
                            id="charCounter"
                            style="margin-bottom: 10px; margin-right: 10px; border-radius: 4px; border: 1px solid #eaeaea;">
                            0/400
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit-review">
                        <i class="fas fa-paper-plane me-2"></i>Отправить отзыв
                    </button>
                </form>
            </div>
            <?php else: ?>
            <div class="alert alert-info text-center mt-5">
                <i class="fas fa-info-circle me-2" id="review"></i>
                Чтобы оставить отзыв, <a href="auth.php" class="alert-link">войдите в личный кабинет</a> или <a href="registration.php" class="alert-link">зарегистрируйтесь</a>.
            </div>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.rating-star');
            const ratingInput = document.getElementById('ratingValue');
            
            if (stars.length > 0) {
                stars.forEach(star => {
                    star.addEventListener('click', function() {
                        const rating = this.dataset.rating;
                        ratingInput.value = rating;
                        
                        stars.forEach((s, index) => {
                            if (index < rating) {
                                s.classList.remove('inactive');
                            } else {
                                s.classList.add('inactive');
                            }
                        });
                    });
                    
                    star.addEventListener('mouseenter', function() {
                        const rating = this.dataset.rating;
                        stars.forEach((s, index) => {
                            if (index < rating) {
                                s.style.color = '#ffc107';
                            } else {
                                s.style.color = '#eaeaea';
                            }
                        });
                    });
                    
                    star.addEventListener('mouseleave', function() {
                        const currentRating = ratingInput.value;
                        stars.forEach((s, index) => {
                            if (index < currentRating) {
                                s.style.color = '#ffc107';
                            } else {
                                s.style.color = '#eaeaea';
                            }
                        });
                    });
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.getElementById('reviewText');
            const counter = document.getElementById('charCounter');
            
            function calculateTotal(text) {
                if (text.length === 0) return 0; 
                
                const chars = text.length;
                
                const enters = (text.match(/\n/g) || []).length;
                
                return chars + (enters * 40);
            }
            
            function updateCounter() {
                const total = calculateTotal(textarea.value);
                counter.textContent = total + '/400';
                
                if (total > 400) {
                    counter.classList.add('text-danger');
                    counter.classList.remove('text-muted', 'text-warning');
                    counter.textContent = '❗ ' + total + '/400';
                } else if (total > 350) {
                    counter.classList.add('text-warning');
                    counter.classList.remove('text-danger', 'text-muted');
                } else {
                    counter.classList.remove('text-danger', 'text-warning');
                    counter.classList.add('text-muted');
                }
            }
            
            textarea.addEventListener('input', updateCounter);
            updateCounter();
        });

    </script>
</body>
</html>