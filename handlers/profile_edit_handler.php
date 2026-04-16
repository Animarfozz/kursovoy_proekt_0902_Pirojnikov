<?php

session_start();

require "configDB.php";

if (!isset($_SESSION['user_id'])) 
    {
        header('Location: ../index.php');
        exit;
    }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../profile_edit.php');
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

if (!empty($errors)) {
    session_start();
    $_SESSION['edit_errors'] = $errors;
    $_SESSION['edit_data'] = [
        'surname' => $surname,
        'name' => $name,
        'email' => $email,
        'tel' => $tel
    ];
    header('Location: ../profile_edit.php');
    exit;
}

$query = "select user_id from users where user_email = ? AND user_id != ?";

$stmt = $pdo->prepare($query);

$stmt -> execute([$email, $_SESSION['user_id']]);

if ($stmt->fetch()) {
    session_start();
    $_SESSION['edit_errors'] = ['Пользователь с таким email уже существует'];
        $_SESSION['edit_data'] = [
        'surname' => $surname,
        'name' => $name,
        'email' => $email,
        'tel' => $tel
    ];
    header('Location: ../profile_edit.php');
    exit;
}

$query = "select user_id from users where user_tel = ? AND user_id != ?";

$stmt = $pdo->prepare($query);

$stmt -> execute([$tel, $_SESSION['user_id']]);

if ($stmt->fetch()) {
    session_start();
    $_SESSION['edit_errors'] = ['Пользователь с таким номером телефона уже существует'];
        $_SESSION['edit_data'] = [
        'surname' => $surname,
        'name' => $name,
        'email' => $email,
        'tel' => $tel
    ];
    header('Location: ../profile_edit.php');
    exit;
}

$query = "update users 
SET
    user_name = ?, 
    user_surname = ?, 
    user_email = ?, 
    user_tel = ?
Where user_id = ?";

$stmt = $pdo->prepare($query);

$stmt -> execute([$name, $surname, $email, $tel, $_SESSION['user_id']]);

$_SESSION['user_name'] = $name;
$_SESSION['user_surname'] = $surname;
$_SESSION["profile_success"] = true;

header('Location: ../profile_edit.php');
exit;

?>