<?php session_start();
require_once('project/connect.php'); ?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
 <?php include 'header.php';?>
    <main>
             <a class="breadcrumbs" href="index.php">Главная</a>/ <a class="breadcrumbs"  href="contacts.php">Контакты</a>/ 
        <div class="flex-center">
             <div class="wrapper">
        <iframe
        width="700"
        height="400"
        style="border:0"
        loading="lazy"
        allowfullscreen
        src="https://maps.google.com/maps?q=Парковая+улица,+3,+посёлок+Солнечный,+Яменское+сельское+поселение,+Рамонский+район,+Воронежская+область,+396005&hl=ru&z=15&output=embed">
        </iframe>
        </div>
           
        </div>
        <div class="text-center">
            <h1>Контактные данные:</h1>
            <p>Телефон: +7 (123) 456-7890</p>
            <p>Email: info@naslazhdenie.ru</p>
            <p>Адрес: Парковая улица, 3, посёлок Солнечный, Яменское сельское поселение, Рамонский район, Воронежская область, 396005</p>
        </div>
    </main>
    <?php include('footer.php'); ?>
</body>
</html>

