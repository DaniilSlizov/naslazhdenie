<?php session_start();
require_once('project/connect.php');?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php 
$pageTitle = "Кондитерский магазин Наслаждение - Пирожные и десерты";
    ?>
        <?php include 'header.php';?>
    <main>
         <a class="breadcrumbs" href="index.php">Главная</a>/ <a class="breadcrumbs"  href="pastries.php">Пирожные и десерты</a>/
        <h3>Пирожные и десерты:</h3>
        <div class="cake-cards">
        <?php
            // Запрос для получения галереи пирожных и десертов
            $query = "SELECT * FROM desert_gallery"; 
            $result = mysqli_query($link, $query); 
            // Проверка наличия результатов
            if (mysqli_num_rows($result) > 0) {
                echo '<div class="cards">';
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="card">';
                    echo '<img src="' . $row['image'] . '" alt="'  . '">';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo "<p>Нет фотографий пирожных и десертов.</p>";
            }
        ?>
    </div>
    </main>
    <?php  include('includes/footer.php'); ?>
</body>
</html>

