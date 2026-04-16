<?php
session_start();
require "handlers/configDB.php";

// Получаем все активные услуги
$query = "SELECT service_id, service_name, service_price, service_discount, service_discount_months, service_price_period 
          FROM services 
          WHERE service_status = 'active' 
          ORDER BY service_price ASC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Обработка GET-параметра add_service (slug услуги для автоматического добавления)
$serviceToAdd = null;
if (isset($_GET['add_service']) && !empty($_GET['add_service'])) {
    $slug = trim($_GET['add_service']);
    $query = "SELECT service_id, service_name, service_price, service_discount, service_discount_months, service_price_period 
              FROM services 
              WHERE service_slug = :slug AND service_status = 'active'";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['slug' => $slug]);
    $serviceToAdd = $stmt->fetch(PDO::FETCH_ASSOC);
}

function formatPrice($price) {
    return number_format($price, 0, '', ' ') . ' ₽';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор стоимости услуг хостинга | IT-Услуги</title>
    <meta name="description" content="Онлайн-калькулятор хостинга и VPS серверов. Выберите конфигурацию: 
     процессор, RAM, диск, трафик. Мгновенный расчет стоимости аренды сервера">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles/style.css">
    <style>
        :root {
            --dark-blue: #0a1f3d;
            --accent-blue: #2d5aa0;
            --light-gray: #f8f9fa;
        }
        .calculator-section {
            padding: 40px 0;
            background-color: #f5f7fa;
            min-height: calc(100vh - 300px);
        }
        .services-list-panel {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 20px;
            min-height: 500px;
        }
        .services-list-panel h3 {
            color: var(--dark-blue);
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-blue);
        }
        .selected-service-card {
            background: var(--light-gray);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid var(--accent-blue);
            transition: all 0.2s;
        }
        .selected-service-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .service-name {
            font-weight: 700;
            color: var(--dark-blue);
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        .service-price {
            color: var(--accent-blue);
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 10px;
        }
        .service-controls {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .control-group {
            flex: 1;
            min-width: 100px;
        }
        .control-group label {
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 2px;
        }
        .control-group input {
            width: 100%;
            padding: 5px 8px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        .remove-service {
            background: none;
            border: none;
            color: #dc3545;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0 5px;
            margin-top: 20px;
            transition: transform 0.2s;
        }
        .remove-service:hover {
            transform: scale(1.1);
        }
        .right-panel {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 25px;
            position: sticky;
            top: 100px;
        }
        .total-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin: 20px 0;
            text-align: center;
        }
        .btn-add-service {
            background-color: var(--accent-blue);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            font-weight: 600;
            border-radius: 8px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        .btn-add-service:hover {
            background-color: #1e3c6f;
            transform: translateY(-2px);
        }
        .btn-primary-custom {
            background-color: var(--accent-blue);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            font-weight: 600;
            border-radius: 8px;
            margin-bottom: 12px;
        }
        .btn-outline-custom {
            background-color: transparent;
            color: var(--accent-blue);
            border: 2px solid var(--accent-blue);
            padding: 10px;
            width: 100%;
            font-weight: 600;
            border-radius: 8px;
        }
        .service-item-modal {
            padding: 12px 15px;
            border-bottom: 1px solid #eaeaea;
            cursor: pointer;
            transition: background 0.2s;
        }
        .service-item-modal:hover {
            background-color: var(--light-gray);
        }
        .service-name-modal {
            font-weight: 600;
            color: var(--dark-blue);
        }
        .service-price-modal {
            color: var(--accent-blue);
            font-size: 0.9rem;
        }
        .empty-services {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        @media (max-width: 768px) {
            .right-panel {
                margin-top: 20px;
                position: static;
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
                            <li class="nav-item"><a class="nav-link active" href="calculator.php">Калькулятор цен</a></li>
                            <li class="nav-item"><a class="nav-link" href="reviews.php">Отзывы</a></li>
                            <li class="nav-item"><a class="nav-link" href="contacts.php">Обратная связь</a></li>
                        </ul>
                        <?php require "handlers/authstatus_handler.php"; ?>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <h1 class="page-title">Рассчитать стоимость услуг хостинга</h1>

    <section class="calculator-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="services-list-panel">
                        <h3><i class="fas fa-list me-2"></i> Выбранные услуги</h3>
                        <div id="selectedServicesContainer">
                            <div class="empty-services" id="emptyMessage">
                                <i class="fas fa-cart-plus fa-3x mb-3 d-block"></i>
                                <p>У вас пока нет выбранных услуг</p>
                                <p class="small">Нажмите "Добавить услугу", чтобы начать</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="right-panel">
                        <button class="btn-add-service" id="addServiceBtn">
                            <i class="fas fa-plus me-2"></i> Добавить услугу
                        </button>
                        <div class="total-price">
                            <span id="totalPrice">0 ₽</span>
                        </div>
                        <button class="btn-primary-custom" id="connectBtn">
                            <i class="fas fa-plug me-2"></i> Подключить
                        </button>
                        <button class="btn-outline-custom" id="saveReportBtn">
                            <i class="fas fa-save me-2"></i> Сохранить расчёт
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Модальное окно со списком услуг -->
    <div class="modal fade" id="servicesModal" tabindex="-1" aria-labelledby="servicesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: var(--dark-blue); color: white;">
                    <h5 class="modal-title" id="servicesModalLabel"><i class="fas fa-server me-2"></i>Выберите услугу</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                    <div id="servicesList">
                        <div class="text-center py-4"><div class="spinner-border text-primary"></div> Загрузка...</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="futer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="futer-nazvanie">IT-Сервис</div>
                    <ul class="futer-svyaz">
                        <li>Адрес: г. Ярославль, ул. Свободы, д.26</li>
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
    <script>
        const servicesFromDB = <?php echo json_encode($services); ?>;
        const serviceToAdd = <?php echo json_encode($serviceToAdd); ?>;

        function formatPrice(price) {
            return price.toLocaleString('ru-RU') + ' ₽';
        }

        function getDiscountedPrice(service, months) {
            let price = service.basePrice;
            if (service.discount > 0 && service.discountMonths > 0 && months >= service.discountMonths) {
                price = price * (1 - service.discount / 100);
            }
            return price;
        }

        let selectedServices = [];

        function renderSelectedServices() {
            const container = document.getElementById('selectedServicesContainer');
            if (selectedServices.length === 0) {
                container.innerHTML = `<div class="empty-services" id="emptyMessage">
                    <i class="fas fa-cart-plus fa-3x mb-3 d-block"></i>
                    <p>У вас пока нет выбранных услуг</p>
                    <p class="small">Нажмите "Добавить услугу", чтобы начать</p>
                </div>`;
                document.getElementById('totalPrice').innerText = '0 ₽';
                return;
            }
            
            let html = '';
            selectedServices.forEach((service, index) => {
                const discountedPricePerMonth = getDiscountedPrice(service, service.months);
                const totalForService = discountedPricePerMonth * service.months * service.quantity;
                html += `
                    <div class="selected-service-card" data-index="${index}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="service-name">${escapeHtml(service.name)}</div>
                                <div class="service-price">${formatPrice(discountedPricePerMonth)} /мес</div>
                            </div>
                            <button class="remove-service" data-index="${index}"><i class="fas fa-trash-alt"></i></button>
                        </div>
                        <div class="service-controls">
                            <div class="control-group">
                                <label>Количество месяцев</label>
                                <input type="number" class="form-control months-input" data-index="${index}" value="${service.months}" min="1" step="1">
                            </div>
                            <div class="control-group">
                                <label>Количество машин (экз.)</label>
                                <input type="number" class="form-control quantity-input" data-index="${index}" value="${service.quantity}" min="1" step="1">
                            </div>
                        </div>
                        <div class="small text-muted mt-2">Итого за услугу: ${formatPrice(totalForService)}</div>
                    </div>
                `;
            });
            container.innerHTML = html;
            
            document.querySelectorAll('.remove-service').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const idx = parseInt(btn.getAttribute('data-index'));
                    removeService(idx);
                });
            });
            document.querySelectorAll('.months-input').forEach(input => {
                input.addEventListener('change', (e) => {
                    const idx = parseInt(input.getAttribute('data-index'));
                    let val = parseInt(input.value);
                    if (isNaN(val) || val < 1) val = 1;
                    selectedServices[idx].months = val;
                    renderSelectedServices();
                    updateTotalPrice();
                });
            });
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', (e) => {
                    const idx = parseInt(input.getAttribute('data-index'));
                    let val = parseInt(input.value);
                    if (isNaN(val) || val < 1) val = 1;
                    selectedServices[idx].quantity = val;
                    renderSelectedServices();
                    updateTotalPrice();
                });
            });
            updateTotalPrice();
        }
        
        function removeService(index) {
            selectedServices.splice(index, 1);
            renderSelectedServices();
        }
        
        function updateTotalPrice() {
            let total = 0;
            for (let service of selectedServices) {
                const pricePerMonth = getDiscountedPrice(service, service.months);
                total += pricePerMonth * service.months * service.quantity;
            }
            document.getElementById('totalPrice').innerText = formatPrice(total);
        }
        
        function addService(serviceFromDB) {
            const alreadyExists = selectedServices.some(s => s.id === serviceFromDB.service_id);
            if (alreadyExists) {
                alert('Эта услуга уже добавлена в список.');
                return;
            }
            const newService = {
                id: serviceFromDB.service_id,
                name: serviceFromDB.service_name,
                basePrice: serviceFromDB.service_price,
                discount: serviceFromDB.service_discount,
                discountMonths: serviceFromDB.service_discount_months,
                months: 1,
                quantity: 1
            };
            selectedServices.push(newService);
            renderSelectedServices();
        }
        
        function escapeHtml(str) {
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        function fillModalServices() {
            const container = document.getElementById('servicesList');
            if (!servicesFromDB.length) {
                container.innerHTML = '<div class="text-center py-4">Нет доступных услуг</div>';
                return;
            }
            let modalHtml = '';
            servicesFromDB.forEach(service => {
                let priceDisplay = formatPrice(service.service_price);
                if (service.service_discount > 0 && service.service_discount_months > 0) {
                    priceDisplay += ` (скидка ${service.service_discount}% от ${service.service_discount_months} мес.)`;
                }
                modalHtml += `
                    <div class="service-item-modal" data-id="${service.service_id}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="service-name-modal">${escapeHtml(service.service_name)}</div>
                                <div class="service-price-modal">${priceDisplay} /мес</div>
                            </div>
                            <i class="fas fa-plus-circle text-primary" style="font-size: 1.4rem;"></i>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = modalHtml;
            
            document.querySelectorAll('.service-item-modal').forEach(item => {
                item.addEventListener('click', () => {
                    const id = parseInt(item.getAttribute('data-id'));
                    const service = servicesFromDB.find(s => s.service_id === id);
                    if (service) {
                        addService(service);
                        const modal = bootstrap.Modal.getInstance(document.getElementById('servicesModal'));
                        modal.hide();
                    }
                });
            });
        }
        
        // Функция сохранения отчёта в текстовый файл
        function saveReport() {
            if (selectedServices.length === 0) {
                alert('Нет выбранных услуг для сохранения отчёта.');
                return;
            }
            let report = "ОТЧЁТ ПО УСЛУГАМ\n";
            report += "===============================\n\n";
            let totalOverall = 0;
            selectedServices.forEach((service, idx) => {
                const pricePerMonth = getDiscountedPrice(service, service.months);
                const totalService = pricePerMonth * service.months * service.quantity;
                totalOverall += totalService;
                report += `${idx+1}. ${service.name}\n`;
                report += `   Цена за месяц: ${formatPrice(pricePerMonth)}\n`;
                report += `   Количество месяцев: ${service.months}\n`;
                report += `   Количество машин: ${service.quantity}\n`;
                report += `   Итого: ${formatPrice(totalService)}\n\n`;
            });
            report += "===============================\n";
            report += `ОБЩАЯ СТОИМОСТЬ: ${formatPrice(totalOverall)}\n`;
            report += `Дата формирования: ${new Date().toLocaleString()}`;
            
            // Создаём Blob и скачиваем
            const blob = new Blob([report], {type: "text/plain"});
            const link = document.createElement("a");
            const url = URL.createObjectURL(blob);
            link.href = url;
            link.download = "report_services.txt";
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }
        
        // Функция подключения услуг (сохраняет в БД)
        function connectServices() {
            if (selectedServices.length === 0) {
                alert('Пожалуйста, добавьте хотя бы одну услугу.');
                return;
            }
            if (!confirm('Вы действительно хотите подключить выбранные услуги?')) {
                return;
            }
            
            // Отправка данных на сервер через fetch
            const servicesData = selectedServices.map(s => ({
                service_id: s.id,
                quantity: s.quantity,
                months: s.months,
                price_per_month: getDiscountedPrice(s, s.months),
                total_price: getDiscountedPrice(s, s.months) * s.months * s.quantity,
                discount_applied: s.discount
            }));
            
            fetch('handlers/save_order_handler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ services: servicesData })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Услуги успешно подключены!');
                } else {
                    alert('Ошибка: ' + (data.message || 'Не удалось подключить услуги.'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при подключении. Попробуйте позже.');
            });
        }
        
        // Обработчики кнопок
        document.getElementById('connectBtn').addEventListener('click', connectServices);
        document.getElementById('saveReportBtn').addEventListener('click', saveReport);
        
        const addBtn = document.getElementById('addServiceBtn');
        const modalElem = document.getElementById('servicesModal');
        let myModal = new bootstrap.Modal(modalElem);
        addBtn.addEventListener('click', () => {
            fillModalServices();
            myModal.show();
        });
        
        if (serviceToAdd) {
            window.addEventListener('DOMContentLoaded', () => {
                addService(serviceToAdd);
            });
        }
        
        renderSelectedServices();
    </script>
</body>
</html>