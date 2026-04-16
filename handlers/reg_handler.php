<?php

require "configDB.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../registration.php');
    exit;
}

$name = trim($_POST['name'] ?? "");
$surname = trim($_POST['surname'] ?? "");
$tel_raw = trim($_POST['tel'] ?? "");

$tel_digits = preg_replace('/[^0-9]/', '', $tel_raw); 

if (strlen($tel_digits) === 11 && ($tel_digits[0] === '7' || $tel_digits[0] === '8')) {
    $tel = substr($tel_digits, 1);
} else {
    $tel = $tel_digits;
}

$email = trim($_POST['email'] ?? "");
$password = trim($_POST['password'] ?? "");
$password2 = trim($_POST['password2'] ?? "");
$agree = isset($_POST['agree']);

$errors = [];

if (empty($name)) 
{
    $errors[] = "Фамилия обязательна!";
}

if (empty($surname)) 
{
    $errors[] = "Имя обязательно!";
} 

if (empty($tel)) 
{
    $errors[] = "Телефон обязателен!";
} 

if (empty($email)) 
{
    $errors[] = "Почта обязательна!";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Некорректный email';
}

if (empty($password)) 
{
    $errors[] = "Пароль обязателен!";
} elseif (strlen($password) < 6) {
    $errors[] = 'Пароль должен быть не менее 6 символов';
}

if (empty($password2)) 
{
    $errors[] = "Повторный пароль обязателен!";
}

if ($password !== $password2) 
{
    $errors[] = "Пароли не совпадают";
}

if (!$agree) 
{
    $errors[] = "Необходимо согласие с условиями обработки персональных данных!";
}

if (!empty($errors)) {
    session_start();
    $_SESSION['register_errors'] = $errors;
    $_SESSION['register_data'] = [
        'surname' => $surname,
        'name' => $name,
        'email' => $email,
        'tel' => $tel
    ];
    header('Location: ../registration.php');
    exit;
}

$query = "select user_id from users where user_email = ?";

$stmt = $pdo->prepare($query);

$stmt -> execute([$email]);

if ($stmt->fetch()) {
    session_start();
    $_SESSION['register_errors'] = ['Пользователь с таким email уже существует'];
        $_SESSION['register_data'] = [
        'surname' => $surname,
        'name' => $name,
        'email' => $email,
        'tel' => $tel
    ];
    header('Location: ../registration.php');
    exit;
}

$query = "select user_id from users where user_tel = ?";

$stmt = $pdo->prepare($query);

$stmt -> execute([$tel]);

if ($stmt->fetch()) {
    session_start();
    $_SESSION['register_errors'] = ['Пользователь с таким номером телефона уже существует'];
        $_SESSION['register_data'] = [
        'surname' => $surname,
        'name' => $name,
        'email' => $email,
        'tel' => $tel
    ];
    header('Location: ../registration.php');
    exit;
}

$query = "insert into users (user_name, user_surname, user_email, user_tel, user_password, user_date) values (?, ?, ?, ?, ?, CURRENT_DATE())";

$stmt = $pdo->prepare($query);

$stmt -> execute([$name, $surname, $email, $tel, $password]);

$_SESSION['user_id'] = $pdo->lastInsertId();;
$_SESSION['user_name'] = $name;
$_SESSION['user_surname'] = $surname;

header('Location: ../index.php');
exit;

?>