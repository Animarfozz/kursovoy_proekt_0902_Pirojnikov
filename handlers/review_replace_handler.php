<?php
session_start();
require "configDB.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['pending_review'])) {
    header('Location: ../reviews.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$pending = $_SESSION['pending_review'];
$action = $_POST['action'] ?? '';

if ($action === 'replace') {
    try {
        $pdo->beginTransaction();
        
        $delete = $pdo->prepare("DELETE FROM reviews WHERE user_id = ?");
        $delete->execute([$user_id]);
        
        $insert = $pdo->prepare("INSERT INTO reviews (user_id, review_author, review_position, review_text, review_rating, review_status, review_created_at) 
                                 VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $insert->execute([
            $user_id,
            $pending['name'],
            $pending['position'],
            $pending['text'],
            $pending['rating']
        ]);
        
        $pdo->commit();
        $_SESSION['review_success'] = true;
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['review_error'] = 'Ошибка при замене отзыва';
    }
}

unset($_SESSION['pending_review']);
header('Location: ../reviews.php#review');
exit;
?>