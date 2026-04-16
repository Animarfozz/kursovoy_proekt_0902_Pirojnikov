<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Все отзывы о VPS серверах | IT-Услуги</title>
    <meta name="description" content="Все отзывы о нашей компании: VPS серверы,
    облачный хостинг, выделенные серверы. Честные мнения и оценки клиентов">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">
    <style>
        .reviews-section {
    padding: 60px 0;
    background-color: #f8f9fa;
    min-height: calc(100vh - 300px);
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

.back-link {
    display: inline-block;
    margin-bottom: 30px;
    color: var(--accent-blue);
    text-decoration: none;
    font-weight: 500;
}

.back-link:hover {
    text-decoration: underline;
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
    
    .review-header {
        flex-direction: column;
        text-align: center;
    }
    
    .review-avatar {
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
            <a href="reviews.php" class="back-link">
                <i class="fas fa-arrow-left me-2"></i>Вернуться к отзывам
            </a>
            
            <h1 class="page-title">Все отзывы наших клиентов</h1>
            
            <?php
            require "handlers/configDB.php";
            
            $reviews_per_page = 9;
            $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($current_page - 1) * $reviews_per_page;
            
            $count_query = "SELECT COUNT(*) as total FROM reviews WHERE review_status = 'Принят'";
            $count_stmt = $pdo->prepare($count_query);
            $count_stmt->execute();
            $total_reviews = $count_stmt->fetch()['total'];
            $total_pages = ceil($total_reviews / $reviews_per_page);
            
            $query = "SELECT * FROM reviews 
                      WHERE review_status = 'Принят' 
                      ORDER BY review_created_at DESC 
                      LIMIT :limit OFFSET :offset";
            
            $stmt = $pdo->prepare($query);
            $stmt->bindValue(':limit', $reviews_per_page, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $reviews = $stmt->fetchAll();
            
            function formatDate($date) {
                $months = [
                    1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
                    5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
                    9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря'
                ];
                $timestamp = strtotime($date);
                $day = date('j', $timestamp);
                $month = (int)date('n', $timestamp);
                $year = date('Y', $timestamp);
                return $day . ' ' . $months[$month] . ' ' . $year;
            }
            
            function getInitials($name) {
                $parts = explode(' ', $name);
                $initials = '';
                foreach ($parts as $part) {
                    $initials .= mb_substr($part, 0, 1, 'UTF-8');
                }
                return $initials ?: '?';
            }
            
            function formatReviewText($text) {
                $paragraphs = explode("\n\n", $text);
                $formatted = '';
                foreach ($paragraphs as $paragraph) {
                    $paragraph = trim($paragraph);
                    if (!empty($paragraph)) {
                        $formatted .= '<p>' . nl2br(htmlspecialchars($paragraph)) . '</p>';
                    }
                }
                return $formatted;
            }
            ?>
            
            <?php if (empty($reviews)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-comment-slash fa-3x mb-3 d-block"></i>
                    <h5>Пока нет одобренных отзывов</h5>
                    <p>Будьте первым, кто оставит отзыв о нашей работе!</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($reviews as $review): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="review-card d-flex flex-column h-100">
                                <div class="review-header">
                                    <div class="review-avatar">
                                        <?php echo htmlspecialchars(getInitials($review['review_author'])); ?>
                                    </div>
                                    <div class="review-author">
                                        <h4><?php echo htmlspecialchars($review['review_author']); ?></h4>
                                        <?php if (!empty($review['review_position'])): ?>
                                            <p><?php echo htmlspecialchars($review['review_position']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="review-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $review['review_rating']): ?>
                                            <i class="fas fa-star"></i>
                                        <?php else: ?>
                                            <i class="far fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                                <div class="review-text flex-grow-1">
                                    <?php echo formatReviewText($review['review_text']); ?>
                                </div>
                                <div class="review-date">
                                    <?php echo formatDate($review['review_created_at']); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Пагинация отзывов">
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