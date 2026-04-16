<?php

session_start();

require "configDB.php";

if (!isset($_SESSION['user_id'])) 
    {
        header('Location: ../auth.php');
        exit;
    }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../reviews.php#review');
    exit;
}

$name = trim($_POST['name'] ?? "");
$position = trim($_POST['position'] ?? "");
$user_id = $_SESSION['user_id'] ?? null;
$rating = $_POST['rating'];
$text = trim($_POST['review'] ?? "");

$errors = [];

if (empty($name)) 
{
    $errors[] = "Имя обязательно!";
}

if (empty($text)) 
{
    $errors[] = "Текст отзыва обязателен!";
} 

if (empty($text)) 
{
    $errors[] = "Оценка обязательна!";
}

if (!empty($errors)) {
    session_start();
    $_SESSION['review_errors'] = $errors;
    $_SESSION['review_data'] = [
        'name' => $name,
        'rating' => $rating,
        'text' => $text,
        'position' => $position,
    ];
    header('Location: ../reviews.php#review');
    exit;
}

$query = "SELECT review_id FROM reviews WHERE user_id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$existing = $stmt->fetch();

if ($existing) {
    $_SESSION['pending_review'] = [
        'name' => $name,
        'rating' => $rating,
        'text' => $text,
        'position' => $position
    ];
    header('Location: ../reviews.php?action=confirm_replace');
    exit;
}

$query = "insert into reviews (review_author, review_position, review_text, review_rating, user_id, review_created_at) values (?, ?, ?, ?, ?, CURRENT_DATE())";

$stmt = $pdo->prepare($query);

$stmt -> execute([$name, $position, $text, $rating, $user_id]);

$_SESSION["review_success"] = true;

header('Location: ../reviews.php#review');
exit;

?>