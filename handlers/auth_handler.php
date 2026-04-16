<?php

session_start();

require "configDB.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../auth.php');
    exit;
}

$email = trim($_POST['email'] ?? "");
$password = trim($_POST['password'] ?? "");

$errors = [];

if (empty($email)) 
{
    $errors[] = "Введите почту!";
}

if (empty($password)) 
{
    $errors[] = "Введите пароль!";
}

if (!empty($errors)) {
    $_SESSION['auth_errors'] = $errors;
    $_SESSION['auth_data'] = [
        'email' => $email
    ];
    header('Location: ../auth.php');
    exit;
}

$query = "select user_id, user_name, user_surname, user_password from users where user_email = ?";

$stmt = $pdo->prepare($query);

$stmt -> execute([$email]);

$user = $stmt -> fetch();

if ($user && $password === $user['user_password']) 
{
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_name'] = $user['user_name'];
    $_SESSION['user_surname'] = $user['user_surname'];

    header('Location: ../cabinet.php');
    exit;
} else {
    $_SESSION['auth_errors'] = ["Неверный логин или пароль!"];
    $_SESSION['auth_data'] = [
        'email' => $email
    ];
    header('Location: ../auth.php');
    exit;
}

?>