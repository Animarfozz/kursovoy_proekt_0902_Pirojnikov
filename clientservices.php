<?php
session_start();
require "handlers/configDB.php";

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Обработка отмены услуги
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_service'])) {
    $user_service_id = (int)$_POST['user_service_id'];
    
    // Проверяем, что услуга принадлежит пользователю и активна
    $check_query = "SELECT status FROM user_services WHERE user_service_id = ? AND user_id = ?";
    $check_stmt = $pdo->prepare($check_query);
    $check_stmt->execute([$user_service_id, $user_id]);
    $service_to_cancel = $check_stmt->fetch();
    
    if ($service_to_cancel && $service_to_cancel['status'] == 'active') {
        $cancel_query = "UPDATE user_services SET status = 'cancelled' WHERE user_service_id = ? AND user_id = ?";
        $cancel_stmt = $pdo->prepare($cancel_query);
        if ($cancel_stmt->execute([$user_service_id, $user_id])) {
            $_SESSION['cancel_message'] = "Услуга успешно отменена";
        } else {
            $_SESSION['cancel_error'] = "Ошибка при отмене услуги";
        }
    } else {
        $_SESSION['cancel_error'] = "Услуга не найдена или уже отменена";
    }
    
    // ВАЖНО: редирект на эту же страницу после обработки POST
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Получаем сообщения из сессии и удаляем их (чтобы не показывались повторно)
$cancel_message = $_SESSION['cancel_message'] ?? '';
$cancel_error = $_SESSION['cancel_error'] ?? '';
unset($_SESSION['cancel_message']);
unset($_SESSION['cancel_error']);

// Получаем все услуги пользователя с деталями
$query = "SELECT us.*, s.service_name, s.service_slug, s.service_price as base_price, s.service_price_period 
          FROM user_services us 
          JOIN services s ON us.service_id = s.service_id 
          WHERE us.user_id = ? 
          ORDER BY 
              CASE us.status 
                  WHEN 'active' THEN 1 
                  WHEN 'pending' THEN 2 
                  WHEN 'completed' THEN 3 
                  WHEN 'cancelled' THEN 4 
                  ELSE 5 
              END,
              us.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$user_services = $stmt->fetchAll();

// Функция форматирования цены
function formatPrice($price) {
    return number_format($price, 0, '', ' ') . ' ₽';
}

// Функция получения статуса с цветом
function getStatusInfo($status) {
    switch ($status) {
        case 'active':
            return ['text' => 'Активен', 'class' => 'status-active', 'badge' => 'bg-success'];
        case 'pending':
            return ['text' => 'В обработке', 'class' => 'status-pending', 'badge' => 'bg-warning text-dark'];
        case 'completed':
            return ['text' => 'Завершён', 'class' => 'status-completed', 'badge' => 'bg-secondary'];
        case 'cancelled':
            return ['text' => 'Отменён', 'class' => 'status-cancelled', 'badge' => 'bg-danger'];
        default:
            return ['text' => 'Неизвестно', 'class' => '', 'badge' => 'bg-secondary'];
    }
}

// Функция форматирования даты
function formatDateRu($date) {
    $months = ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
               'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
    
    $time = strtotime($date);
    return date('j', $time) . ' ' . $months[date('n', $time)-1] . ' ' . date('Y', $time);
}

// Получаем данные пользователя для отображения
$user_query = "SELECT user_name, user_surname FROM users WHERE user_id = ?";
$user_stmt = $pdo->prepare($user_query);
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch();

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои услуги | IT-Услуги</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">
    <style>
        .page-section {
            padding: 40px 0 60px;
            min-height: calc(100vh - 300px);
            background-color: #f8f9fa;
        }
        
        .page-header {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 25px 30px;
            margin-bottom: 30px;
        }
        
        .page-title {
            color: var(--dark-blue);
            font-weight: 700;
            margin: 0;
            font-size: 28px;
        }
        
        .page-subtitle {
            color: #6c757d;
            margin-top: 5px;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: var(--accent-blue);
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .total-spent {
            background: linear-gradient(135deg, var(--dark-blue), var(--accent-blue));
            color: white;
        }
        
        .total-spent .stat-number {
            color: white;
        }
        
        .total-spent .stat-label {
            color: rgba(255,255,255,0.8);
        }
        
        .services-table-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow-x: auto;
        }
        
        .services-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .services-table th {
            background-color: var(--light-blue);
            color: var(--dark-blue);
            padding: 15px;
            font-weight: 600;
            text-align: left;
            border-bottom: 2px solid #eaeaea;
        }
        
        .services-table td {
            padding: 15px;
            border-bottom: 1px solid #eaeaea;
            vertical-align: middle;
        }
        
        .services-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .service-name {
            font-weight: 600;
            color: var(--dark-blue);
        }
        
        .service-name a {
            color: var(--dark-blue);
            text-decoration: none;
        }
        
        .service-name a:hover {
            color: var(--accent-blue);
            text-decoration: underline;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .cancel-btn {
            background-color: transparent;
            border: 1px solid #dc3545;
            color: #dc3545;
            padding: 6px 15px;
            border-radius: 4px;
            font-size: 13px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .cancel-btn:hover {
            background-color: #dc3545;
            color: white;
        }
        
        .cancel-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .view-service-btn {
            background-color: transparent;
            border: 1px solid var(--accent-blue);
            color: var(--accent-blue);
            padding: 6px 15px;
            border-radius: 4px;
            font-size: 13px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .view-service-btn:hover {
            background-color: var(--accent-blue);
            color: white;
        }
        
        .alert-message {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            min-width: 300px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 64px;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        .empty-state h4 {
            color: var(--dark-blue);
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: #6c757d;
            margin-bottom: 25px;
        }
        
        .filter-buttons {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background-color: transparent;
            border: 1px solid #ced4da;
            color: #6c757d;
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 14px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .filter-btn.active {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
            color: white;
        }
        
        .filter-btn:hover {
            border-color: var(--accent-blue);
            color: var(--accent-blue);
        }
        
        .modal-content {
            border-radius: 10px;
        }
        
        .modal-header {
            background-color: var(--light-blue);
            border-bottom: none;
        }
        
        @media (max-width: 768px) {
            .services-table th,
            .services-table td {
                padding: 10px;
            }
            
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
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

    <!-- Уведомления -->
    <?php if ($cancel_message): ?>
    <div class="alert-message">
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($cancel_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if ($cancel_error): ?>
    <div class="alert-message">
        <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($cancel_error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>

    <section class="page-section">
        <div class="container">
            <!-- Шапка страницы -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h1 class="page-title">Мои услуги</h1>
                        <p class="page-subtitle">
                            <?php echo htmlspecialchars($user['user_name'] . ' ' . $user['user_surname']); ?>, 
                            управление вашими подключенными услугами
                        </p>
                    </div>
                    <a href="services.php" class="view-service-btn">
                        <i class="fas fa-plus me-1"></i> Подключить новую
                    </a>
                </div>
            </div>
            
            <!-- Таблица услуг -->
            <div class="services-table-container">
                <?php if (empty($user_services)): ?>
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <h4>У вас пока нет подключенных услуг</h4>
                        <p>Выберите подходящий тариф и подключите первую услугу</p>
                        <a href="services.php" class="view-service-btn">
                            <i class="fas fa-arrow-right me-1"></i> Перейти к услугам
                        </a>
                    </div>
                <?php else: ?>
                    <table class="services-table">
                        <thead>
                            <tr>
                                <th>Услуга</th>
                                <th>Количество</th>
                                <th>Период</th>
                                <th>Цена за месяц</th>
                                <th>Общая стоимость</th>
                                <th>Статус</th>
                                <th>Дата подключения</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user_services as $service): 
                                $statusInfo = getStatusInfo($service['status']);
                                $end_date = date('d.m.Y', strtotime($service['created_at'] . ' + ' . $service['months'] . ' months'));
                            ?>
                                <tr data-status="<?php echo $service['status']; ?>">
                                    <td>
                                        <div class="service-name">
                                            <a href="service.php?slug=<?php echo $service['service_slug']; ?>">
                                                <?php echo htmlspecialchars($service['service_name']); ?>
                                            </a>
                                        </div>
                                        <?php if ($service['discount_applied'] > 0): ?>
                                            <small class="text-success">Скидка: <?php echo $service['discount_applied']; ?>%</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $service['quantity']; ?> шт.</td>
                                    <td><?php echo $service['months']; ?> мес.</td>
                                    <td><?php echo formatPrice($service['price_per_month']); ?></td>
                                    <td><strong><?php echo formatPrice($service['total_price']); ?></strong></td>
                                    <td>
                                        <span class="status-badge <?php echo $statusInfo['badge']; ?>">
                                            <?php echo $statusInfo['text']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo formatDateRu($service['created_at']); ?>
                                        <?php if ($service['status'] == 'active'): ?>
                                            <br><small class="text-muted">до <?php echo $end_date; ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($service['status'] == 'active'): ?>
                                            <button type="button" class="cancel-btn" data-bs-toggle="modal" data-bs-target="#cancelModal" data-service-id="<?php echo $service['user_service_id']; ?>" data-service-name="<?php echo htmlspecialchars($service['service_name']); ?>">
                                                <i class="fas fa-times"></i> Отменить
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Модальное окно подтверждения отмены -->
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cancelModalLabel">Подтверждение отмены</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Вы действительно хотите отменить услугу <strong id="serviceNameToCancel"></strong>?</p>
                    <p class="text-danger mb-0"><small>После отмены услуга перестанет быть доступной. Возврат средств производится согласно договору.</small></p>
                </div>
                <div class="modal-footer">
                    <form method="POST" action="">
                        <input type="hidden" name="user_service_id" id="userServiceIdToCancel" value="">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" name="cancel_service" class="btn btn-danger">Да, отменить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
        // Настройка модального окна
        const cancelModal = document.getElementById('cancelModal');
        if (cancelModal) {
            cancelModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const serviceId = button.getAttribute('data-service-id');
                const serviceName = button.getAttribute('data-service-name');
                
                document.getElementById('userServiceIdToCancel').value = serviceId;
                document.getElementById('serviceNameToCancel').textContent = serviceName;
            });
        }
        
        // Автоматическое скрытие уведомлений через 5 секунд
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-message');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            });
        }, 5000);
    </script>
</body>
</html>