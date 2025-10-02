<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление акциями - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php';?>
<main>
    <h1>Управление акциями</h1>
<div class="container">
    <h2 class="title">Добавление акции</h2>
    <form method="post" action="" enctype="multipart/form-data">
        <label class="label" for="name">Название акции</label>
        <input class="input" type="text" name="name" placeholder="Название акции" required>
        
        <label class="label" for="image">Изображение</label>
        <input class="input" type="file" name="image" required>
        
        <label class="label" for="description">Описание</label>
        <textarea class="textarea" name="description" placeholder="Описание" required></textarea>
        
        <label class="label" for="date_start">Дата начала</label>
        <input class="input" type="date" name="date_start" required>
        
        <label class="label" for="date_end">Дата окончания</label>
        <input class="input" type="date" name="date_end" required>
        
        <button class="button-add" type="submit" name="add_action">Добавить акцию</button>
    </form>
</div>
    <h3>Список акций</h3>
<div class="cards">
<?php
// Получение всех акций
$result = mysqli_query($link, "SELECT * FROM actions ORDER BY id DESC");
// Получение текущей даты
$current_date = date('d-m-Y'); // Использование формат Y-m-d для корректного сравнения
// Проверка наличия результатов
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $date_end = $row['date_end'];
        $date_start = $row['date_start'];
        // Проверка, если акция ещё активна
        if ($date_end >= $current_date) {
            echo "<div class='card'>";
            echo '<img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
            echo "<p><strong>" . htmlspecialchars($row['name']) . "</strong></p>";
            echo "<p>" . 'Дата начала: ' . htmlspecialchars($date_start) . "</p>";
            echo "<p>" . 'Дата окончания: ' . htmlspecialchars($date_end) . "</p>";
            echo "<a href='action.php?id={$row['id']}' class='button'>Подробнее</a>";
            echo "<form method='post'>";
            echo "<input type='hidden' name='id' value='" . intval($row['id']) . "'>";      
            echo "<button class='button-delete' type='submit' name='delete_action'>Удалить акцию</button>";
            echo "</form>";
            echo "</div>";
        }
    }
} else {
    echo "<p>Нет доступных акций.</p>";
}
?>
</div>
<?php
// Обработка отправленных данных для добавления, удаления акций
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_action'])) {
        $name = mysqli_real_escape_string($link, $_POST['name']);
        $description = mysqli_real_escape_string($link, $_POST['description']);
        $date_start = mysqli_real_escape_string($link, $_POST['date_start']);
        $date_end = mysqli_real_escape_string($link, $_POST['date_end']);
        // Загрузка изображения
        $targetDir = "img/";
        $targetFile = $targetDir . basename($_FILES["image"]["name"]);
        // Проверка на загрузку файла
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Вставка информации в базу данных
            $query = "INSERT INTO actions (name, image, description, date_start, date_end) VALUES ('$name', '$targetFile', '$description', '$date_start', '$date_end')";
            if (mysqli_query($link, $query)) {
                echo "<script>alert('Акция успешно добавлена');</script>";
            } else {
                echo "<script>alert('Ошибка при добавлении акции');</script>";
            }
        } else {
            echo "<script>alert('Ошибка загрузки изображения');</script>";
        }
        echo "<script>window.location.href = 'index.php'</script>";
        exit();
    }
}
    if (isset($_POST['delete_action'])) {
        $id = intval($_POST['id']);
        $query = "DELETE FROM actions WHERE id = $id";
        if (mysqli_query($link, $query)) {
            echo "<script>alert('Акция успешно удалена');</script>";
        } else {
            echo "<script>alert('Ошибка при удалении акции');</script>";
        }
        echo "<script>window.location.href = 'index.php'</script>";
        exit();
    }
?>

</main> 
<?php  
   include('includes/footer.php'); 
?> 
</body>
</html>


