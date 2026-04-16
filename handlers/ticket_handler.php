<?php

session_start();

require "configDB.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contacts.php');
    exit;
}

$name = trim($_POST['name'] ?? "");
$telegram = trim($_POST['telegram'] ?? "");
$tel_raw = trim($_POST['tel'] ?? "");

$tel_digits = preg_replace('/[^0-9]/', '', $tel_raw); 

if (strlen($tel_digits) === 11 && ($tel_digits[0] === '7' || $tel_digits[0] === '8')) {
    $tel = substr($tel_digits, 1);
} else {
    $tel = $tel_digits;
}
$email = trim($_POST['email'] ?? "");
$is_individual = isset($_POST['is_individual']);
$company = trim($_POST['company'] ?? "");
$inn = trim($_POST['inn'] ?? "");
$role = trim($_POST['role'] ?? "");
$comment = trim($_POST['comment'] ?? "");
$agree = isset($_POST['agree']);
$user_id = $_SESSION['user_id'] ?? null;

$errors = [];

if (empty($name)) 
{
    $errors[] = "Имя обязательно!";
}

if (empty($email)) 
{
    $errors[] = "Почта обязательна!";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Некорректный email';
}

if (empty($company) && $is_individual) 
{
    $errors[] = "Компания обязательна!";
} 

if (empty($role) && $is_individual) 
{
    $errors[] = "Должность обязателна!";
} 

if (empty($comment)) 
{
    $errors[] = "Комментарий обязателен!";
} 

if (!$agree) 
{
    $errors[] = "Необходимо согласие с условиями обработки персональных данных!";
}

if (!empty($errors)) {
    session_start();
    $_SESSION['ticket_errors'] = $errors;
    $_SESSION['ticket_data'] = [
        'name' => $name,
        'telegram' => $surname,
        'phone' => $te,
        'email' => $email,
        'is_individual' => $is_individual ? 1 : 0,
        'company' => $company,
        'inn' => $inn,
        'role' => $role,
        'comment' => $comment
    ];
    header('Location: ../contacts.php');
    exit;
}

$query = "insert into ticket (ticket_name, ticket_email, ticket_tel, ticket_telegram, ticket_isp, ticket_company, ticket_inn, ticket_role, ticket_comment, user_id, ticket_date) values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_DATE())";

$stmt = $pdo->prepare($query);

$stmt -> execute([$name, $email, $tel, $telegram, $is_individual, $company, $inn, $role, $comment, $user_id]);

$_SESSION["ticket_success"] = true;

header('Location: ../contacts.php');
exit;

?>