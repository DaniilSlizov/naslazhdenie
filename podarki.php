<?php session_start();
require_once('project/connect.php');?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <?php 
    $pageTitle = "Кондитерский магазин Наслаждение - Подарочные наборы";
    ?>
        <?php include 'header.php';?>
    <main>
        <h3>Подарочные наборы:</h3>
        <div class="cake-cards">
        <?php
            // Запрос для получения пирожных и десертов
            $query = "SELECT * FROM podarki_gallery"; 
            $result = mysqli_query($link, $query); 
            // Проверка, если есть результаты
            if (mysqli_num_rows($result) > 0) {
                echo '<div class="cards">';
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="card">';
                    echo '<img src="' . htmlspecialchars($row['image']) . '" alt="'  . '">';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo "<p>Нет фотографий пирожных и десертов.</p>";
            }
        ?>
    </div>
</main>
<?php include('includes/footer.php'); ?>
</body>
</html>