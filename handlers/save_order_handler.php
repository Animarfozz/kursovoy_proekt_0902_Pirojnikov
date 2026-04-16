<?php
session_start();
require "configDB.php";

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Пожалуйста, авторизуйтесь.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['services']) || empty($input['services'])) {
    echo json_encode(['success' => false, 'message' => 'Нет данных для сохранения.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$services = $input['services'];

try {
    $pdo->beginTransaction();
    
    $insertStmt = $pdo->prepare("INSERT INTO user_services 
        (user_id, service_id, quantity, months, price_per_month, total_price, discount_applied, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
    
    foreach ($services as $service) {
        $insertStmt->execute([
            $user_id,
            $service['service_id'],
            $service['quantity'],
            $service['months'],
            $service['price_per_month'],
            $service['total_price'],
            $service['discount_applied']
        ]);
    }
    
    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $e->getMessage()]);
}
?>