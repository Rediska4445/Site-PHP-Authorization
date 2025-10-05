<?php
    require_once $_SERVER['DOCUMENT_ROOT'] . '/index.php';

    session_start();
    if (!isset($_SESSION[$USER_SESSION_]) || $_SESSION[$USER_SESSION_] !== true) {
        header('Location: /sys/auth.php');
        exit();
    }

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <title>Добро пожаловать</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .centered {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="centered">Добро пожаловать, пользователь!</div>
</body>
</html>