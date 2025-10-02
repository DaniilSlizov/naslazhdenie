<!DOCTYPE html>
<html lang="ru">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Карточки - Кондитерский магазин «Наслаждение»</title>
</head>
<body>
    <?php  include 'header.php';?>
    <main>
        <h3>Информация о товаре:</h3>
        <div class="cards"> 
            <?php 
            // Проверка на наличия ID товара
            if (isset($_GET['id'])) {
                $id = intval($_GET['id']); // Получение ID в целое число
                // Запрос информации о товаре из бд
                $result = mysqli_query($link, "SELECT image, name, description, price FROM cards WHERE id = $id");
                // Проверка наличия результата запроса
                if (mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result); // Получение данных о товаре
                    // Вывод информации о товаре на страницу
                    echo "<div class='card'>";
                    echo '<img src="' . $row['image'] . '" alt="' . $row['name'] . '">'; // Картинка товара
                    echo "<h2>" . $row['name'] . "</h2>"; // Название товара
                    echo "<p>" . $row['description'] . "</p>"; // Описание товара
                    echo '<h3>' . $row['price'] . ' руб.</h3>'; // Цена товара
                    echo '<a href="index.php" class="button">На главную</a>'; // Ссылка на главную страницу
                    echo "</div>";
                }
            } 
            // Закрытие соединения с бд
            mysqli_close($link);
            ?> 
        </div>
    </main>
    <?php include('includes/footer.php');  ?>
</body>
</html>

