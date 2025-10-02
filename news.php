<?php session_start();
require_once('project/connect.php'); ?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новинки - Кондитерский магазин «Наслаждение»</title>
</head>
<body>
    <?php include 'header.php';?>
    <main>
        <h3>Информация о новинке:</h3>
<div class="cards"> 
    <?php 
    // Получение ID новинки
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Конвертация в целое число 
    // Запрос на получение информации о товаре
    $result = mysqli_query($link, "SELECT image, name, description, price FROM new WHERE id = $id");
    // Проверка наличия результатов
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Отображение информации о новинке
        echo "<div class='card'>";
        echo '<img src="' . $row['image'] . '" alt="' . $row['name'] . '">';
        echo "<h2>" . $row['name'] . "</h2>";
        echo "<p>" . $row['description'] . "</p>";
        echo '<p>' . $row['price'] . ' руб.</p>'; 
        echo  '<a href="index.php" class="button">На главную</a>';
        echo "</div>";
    }
} 
// Закрытие соединения с бд
mysqli_close($link);
    ?> 
</div>
</main>
<?php include('includes/footer.php'); ?>
</body>
</html>