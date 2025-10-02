<?php session_start();
require_once('project/connect.php');?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статьи и рецепты - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
        <?php include 'header.php';?>
<main>
      <a class="breadcrumbs" href="index.php">Главная</a>/ <a class="breadcrumbs"  href="recipes.php">Статьи и рецепты</a>/ 
    <h1>Статьи и рецепты</h1>
    <h3>Рецепты от наших пользователей:</h3>
    <?php 
    // Проверка, авторизован ли пользователь для добавления рецепта
    if (isset($_SESSION['rules']) && $_SESSION['rules'] === 'user') {
        ?>
            <form class="form-recipes" method="post" enctype="multipart/form-data">
                Название рецепта: <input type="text" name="title" required><br>
                Описание рецепта: <textarea name="description" required></textarea><br>
                Фото результата: <input type="file" name="image" required><br>
                <input class="button-add" type="submit" value="Добавить рецепт">
            </form>
        <?php 
        }
        // Обработка формы добавления рецепта
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
            $title = mysqli_real_escape_string($link, $_POST['title']);
            $description = mysqli_real_escape_string($link, $_POST['description']);  
            // Загрузка изображения
            $targetDir = "img/";
            $targetFile = $targetDir . basename($_FILES["image"]["name"]);
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            // Проверка типа файла
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($imageFileType, $allowedTypes)) {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    // Добавление статус по умолчанию "новый"
                    $status = 'новый';
                    $query = "INSERT INTO recipes (id_user, title, description, image, status) VALUES ($id_user, '$title', '$description', '$targetFile', '$status')";
                    if (mysqli_query($link, $query)) {
                        echo "<script>alert('Ваш рецепт находится на рассмотрении!');</script>";
                        echo "<script>window.location.href = 'index.php'</script>";
                    } else {
                        echo "Ошибка: " . mysqli_error($link);
                    }
                } else {
                    echo "<script>alert('Ошибка загрузки файла.');</script>";
                    echo "<script>window.location.href = 'recipes.php'</script>";
                }
            } else {
                echo "<script>alert('Недопустимый тип файла. Пожалуйста, загрузите изображение в формате JPG, JPEG, PNG или GIF.');</script>";
                echo "<script>window.location.href = 'recipes.php'</script>";
            }
        }
    // Запрос для получения рецептов со статусом "готов" с автором
    $query = "SELECT r.*, u.fio AS id_user FROM recipes r JOIN users u ON r.id_user = u.id_user WHERE r.status='готов'";
    $result = mysqli_query($link, $query);
    // Отображение рецептов
    while ($recipe = mysqli_fetch_assoc($result)) {
        echo "<div class='card'>"; 
        echo "<h2>Автор: " .$recipe['id_user'] . "</h2>"; 
        echo "<img src='" . $recipe['image'] . "' alt='Рецепт'><br>";
        echo "<h2>" . $recipe['title'] . "</h2>";
        echo "<p>" . $recipe['description'] . "</p>";
        echo "</div>"; 
    }
    ?>
</main>
<?php include('includes/footer.php'); ?>
</body>
</html>

