<?php session_start();
// Подключение к БД
require_once('project/connect.php');?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <?php 
    include('header.php');
    $pageTitle = "Кондитерский магазин Наслаждение - Главная";
    ?>
    <main>
        <h1>Добро пожаловать в наш кондитерский магазин «Наслаждение»!</h1>
        <h2>Мы рады предложить вам широкий ассортимент вкусных и качественных сладостей, сделанных с любовью и вниманием к деталям.</h2> 
        <a href="katalog.php" class="button-katalog">Перейти в каталог</a><br><br>
        <h3>Для любых событий и дорогих вам людей</h3>
        <div class="cards">
        <?php 
    // Запрос на получение данных о карточках
    $result = mysqli_query($link, "SELECT id, image, price, name FROM cards LIMIT 9"); 
    // Проверка наличия результатов 
    if (mysqli_num_rows($result) > 0) { 
        while ($row = mysqli_fetch_assoc($result)) { 
            echo "<div class='card'>"; 
            echo '<img src="' . $row['image'] . '" alt="' . $row['name'] . '">';     
            echo "<h2>" . $row['name'] . "</h2>"; 
             echo "<h3>" . $row['price'] . " руб </h3>"; 
            echo "<a href='cards.php?id={$row['id']}' class='button'>Подробнее</a>"; 
            echo "</div>"; 
        } 
    } else { 
        echo "<p>Нет доступных товаров.</p>"; 
    } 
    ?> 
        </div>
        
        <h3>Наши свежие новинки:</h3>
<div class="carousel" id="carouselExample">
    <div class="carousel-inner">
        <?php 
        // Запрос на получение пяти последних новинок 
        $result = mysqli_query($link, "SELECT id, image, name FROM new ORDER BY date_added DESC LIMIT 5");
        // Настройка счетчика
        $firstItem = true;
        // Проверка наличия результатов 
        if (mysqli_num_rows($result) > 0) { 
            while ($row = mysqli_fetch_assoc($result)) { 
                echo '<div class="carousel-item ' . ($firstItem ? 'active' : '') . '">';
                echo '<img src="' . $row['image'] . '" alt="' . $row['name'] . '">';
                echo '<h4 class="text-center">' . $row['name'] . '</h4>'; 
                echo "<a class='button-center' href='news.php?id={$row['id']}' class='button'>Подробнее</a>"; 
                echo '</div>'; 
                $firstItem = false; 
            } 
        } else { 
            echo "<p>Нет доступных товаров.</p>"; 
        } 
        ?>
    </div>
    <button class="carousel-control carousel-control-prev" onclick="prevSlide()">&#10094;</button>
    <button class="carousel-control carousel-control-next" onclick="nextSlide()">&#10095;</button>
</div>
</main>
<?php include 'footer.php'; ?>
<!-- Скрипты -->
<script src="js/slider.js"></script>
<script src="js/cart.js"></script>
</body>
</html>


