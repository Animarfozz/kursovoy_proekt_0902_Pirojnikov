<?php

if (isset($_SESSION['user_id'])) {
    $fi = htmlspecialchars($_SESSION['user_name']." ".$_SESSION['user_surname']);
    echo <<<HTML
<span class="text-light me-3"><a href="cabinet.php" class="fi">$fi</a></span>
<button onclick="window.location.href='handlers/logout.php'" class="vhod-btn">Выйти</button>
HTML;
} else 
{
    echo <<<HTML
    <button class="vhod-btn" onclick="window.location.href='auth.php'">Войти в личный кабинет</button>
    HTML;
}

?>