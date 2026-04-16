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

$current_password = trim($_POST['current_password'] ?? "");
$new_password = trim($_POST['new_password'] ?? "");
$confirm_password = trim($_POST['confirm_password'] ?? "");

$errors = [];

if (empty($current_password)) 
{
    $errors[] = "Текущий пароль обязателен!";
}

$query = "select user_password from users where user_id = ?";

$stmt = $pdo->prepare($query);

$stmt -> execute([$_SESSION['user_id']]);

$user = $stmt -> fetch();

$password = $user['user_password'];

if ($current_password !== $password) 
{
    $errors[] = "Неверный пароль!";
}

if (empty($new_password)) 
{
    $errors[] = "Новый пароль обязателен!";
} elseif (strlen($new_password) < 6) {
    $errors[] = 'Пароль должен быть не менее 6 символов!';
}

if (empty($confirm_password)) 
{
    $errors[] = "Повторный новый пароль обязателен!";
}

if ($new_password !== $confirm_password) 
{
    $errors[] = "Пароли не совпадают!";
}

if (!empty($errors)) {
    session_start();
    $_SESSION['edit_errors'] = $errors;
    header('Location: ../profile_edit.php');
    exit;
}

$query = "update users 
SET
    user_password = ?
Where user_id = ? ";

$stmt = $pdo->prepare($query);

$stmt -> execute([$new_password, $_SESSION['user_id']]);

$_SESSION["password_success"] = true;

header('Location: ../profile_edit.php');
exit;

?>