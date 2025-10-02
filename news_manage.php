<?php session_start(); 
require_once('project/connect.php');?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление новинками - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
    // Обработка добавления новинки
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
        $name = mysqli_real_escape_string($link, $_POST['name']);
        $description = mysqli_real_escape_string($link, $_POST['description']);
        $price = mysqli_real_escape_string($link, $_POST['price']);
        // Загрузка изображения
        $targetDir = "img/";
        $targetFile = $targetDir . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        // Проверка типа файла
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowedTypes) && move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Экранирование входных данных
            $image = mysqli_real_escape_string($link, $targetFile);

            $insert_query = "INSERT INTO new (name, description, price, image, date_added) VALUES ('$name', '$description', '$price', '$image', NOW())";
            mysqli_query($link, $insert_query);
        }
    }
    // Обработка удаления новинки
    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $delete_query = "DELETE FROM new WHERE id = $id";
        mysqli_query($link, $delete_query);
    }
    // Получение новинки
    $query = "SELECT id, image, name, description, price, date_added FROM new ORDER BY date_added DESC";
    $result = mysqli_query($link, $query);
?>
    <?php include 'header.php';?>
<main>
    <h1>Управление новинками</h1>
    <form class="flex-center" method="POST" action="" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Название" required>
        <input type="text" name="description" placeholder="Описание" required>
        <input type="number" name="price" placeholder="Цена" required>
        <input type="file" name="image" required>
        <button class="button-add" type="submit" name="add">Добавить</button>
    </form>
    <div class="cards">
        <?php   if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='card'>";
                    echo "<img src='" . $row['image'] . "' alt='" . htmlspecialchars($row['name']) . "' />";
                    echo "<h2>" . $row['name'] . "</h2>";
                    echo "<p>" . $row['description'] . "</p>";
                    echo "<p>Цена: " . $row['price'] . " руб.</p>";
                    echo "<p>Добавлено: " . $row['date_added'] . "</p>";
                    echo "<a class='button-delete' href='?delete=" . $row['id'] . "' onclick='return confirm(\"Вы уверены, что хотите удалить эту новинку?\")'>Удалить новинку</a>";
                    echo "</div>";
                }
            } else {
                echo "<p>Новинок нет.</p>";
            }
        ?>
    </div>
</main>
<?php include('includes/footer.php'); ?>
</body>
</html>

