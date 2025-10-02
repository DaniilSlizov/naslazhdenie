<?php session_start();
require_once('project/connect.php'); ?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление каталогом - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php 
include 'header.php';
    // Обработка формы после её отправки для добавления товара
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category_id = intval($_POST['category_id']); // Получение id категории
        // Загрузка изображения
        $targetDir = "img/";
        $targetFile = $targetDir . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        // Проверка типа файла
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                // Валидация входных данных
                $name = htmlspecialchars($name);
                $description = htmlspecialchars($description);
                $price = htmlspecialchars($price);      
                // SQL-запрос для добавления товара в таблицу
                $sql = "INSERT INTO katalog (name, description, price, image, id_category) VALUES ('$name', '$description', '$price', '$targetFile', $category_id)";
                if ($link->query($sql) === TRUE) {
                    echo "<script>alert('Товар успешно добавлен!');</script>";
                    echo "<script>window.location.href = 'katalog_manage.php'</script>";
                } else {
                    echo "<p>Ошибка: " . $link->error . "</p>";
                }
            } else {
                echo "<script>alert('Ошибка загрузки файла.');</script>";
                echo "<script>window.location.href = 'katalog_manage.php'</script>";
            }
        } else {
            echo "<script>alert('Недопустимый тип файла. Пожалуйста, загрузите изображение в формате JPG, JPEG, PNG или GIF.');</script>";
            echo "<script>window.location.href = 'katalog_manage.php'</script>";
        }
    }
    // Обработка удаления товара
    if (isset($_GET['delete_id'])) {
        $delete_id = intval($_GET['delete_id']);
        $sqlDelete = "DELETE FROM katalog WHERE id = $delete_id"; 
        if ($link->query($sqlDelete) === TRUE) {
            echo "<script>alert('Товар успешно удалён!');</script>";
            echo "<script>window.location.href = 'katalog_manage.php'</script>";
        } else {
            echo "<p>Ошибка: " . $link->error . "</p>";
        }
    }
?>
<main>
    <h1>Управление каталогом</h1>
    <form method="post" action="" enctype="multipart/form-data">
        <label for="name">Название:</label>
        <input type="text" id="name" name="name" required>
        <label for="category">Выберите категорию:</label>
        <select name="category_id" id="category" required>
            <option value="">Выберите категорию</option>
            <?php
            // Получение списока категорий
            $categories_sql = "SELECT id, name FROM category_tovars";
            $categories_result = $link->query($categories_sql);
            if ($categories_result->num_rows > 0) {
                while ($cat_row = $categories_result->fetch_assoc()) {
                    echo "<option value='" . htmlspecialchars($cat_row["id"]) . "'>" . htmlspecialchars($cat_row["name"]) . "</option>";
                }
            }
            ?>
        </select>
        <label for="description">Описание:</label>
        <textarea id="description" name="description" required></textarea>
        <label for="price">Цена:</label>
        <input type="number" id="price" name="price" required>
        <label for="image">Загрузить изображение:</label>
        <input type="file" id="image" name="image" required>
        <input class="button-add" type="submit" name="add_product" value="Добавить товар">
    </form>
    <?php
    // Запрос для получения всех товаров из каталога
    $sql = "SELECT k.id, k.name, k.description, k.price, k.image, c.name AS category_name 
            FROM katalog k 
            LEFT JOIN category_tovars c ON k.id_category = c.id"; 
    $result = $link->query($sql);
    if ($result->num_rows > 0) {
        echo '<div class="cards">'; 
        while($row = $result->fetch_assoc()) {
            echo "<div class='card'>"; 
            echo "<h2>" . htmlspecialchars($row["name"]) . "</h2>";
            echo "<img src='" . htmlspecialchars($row["image"]) . "' alt='" . htmlspecialchars($row["name"]) . "'>";
            echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
            echo "<p>Цена: " . htmlspecialchars($row["price"]) . " руб.</p>";
            echo "<p>Категория: " . htmlspecialchars($row["category_name"]) . "</p>";
            echo "<a class='button-delete' href='?delete_id=" . $row['id'] . "' onclick='return confirm(\"Вы уверены, что хотите удалить этот товар?\");'>Удалить из каталога</a>";
            echo "</div>"; 
        }
        echo '</div>';
    } else {
        echo "<p>Нет товаров в каталоге.</p>";
    }
    ?>
</main>
<?php include('includes/footer.php');?>
</body>
</html>

