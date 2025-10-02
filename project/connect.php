<?php

$host = "localhost";
$bd = "slizovpz_site1";
$user = "slizovpz_site1";
$password = "123!D321";

$link = mysqli_connect($host, $user, $password, $bd);

// Проверяем соединение
if (!$link) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

// Устанавливаем кодировку utf8mb4
mysqli_set_charset($link, "utf8mb4");

// Проверяем, работает ли сессия
$_SESSION['test'] = 'session_works';
?>
