<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подробнее об акции - Кондитерский магазин «Наслаждение»</title>
</head>
<body>
    <?php 
    include('header.php');
    ?>
    <main>
         <a class="breadcrumbs" href="index.php">Главная</a>/ <a class="breadcrumbs"  href="season.php">Сезонные предложения</a>/ <a class="breadcrumbs"  href="action.php">Подробнее об акции</a>/
    <?php 
// Получение id акции из GET-запроса
$action_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($action_id > 0) {
    // Запрос на получение информации о конкретной акции
    $result = mysqli_query($link, "SELECT id, image, name, description, date_start, date_end FROM actions WHERE id = $action_id LIMIT 1");
    // Проверка наличия результатов
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Приведение даты начала и окончания акции к формату 'd-m-Y' 
        $date_start = date('d-m-Y', strtotime($row['date_start']));
        $date_end = date('d-m-Y', strtotime($row['date_end']));
        // Отображение акции 
        echo "<h3>" . $row['name'] . "</h3>";
        echo '<div class="card">';
        echo '<img src="' . $row['image'] . '" alt="' . $row['name'] . '">';
        echo "<p>" . $row['description'] . "</p>";
        echo "<p>Дата начала: " . $date_start . "</p>";
        echo "<p>Дата окончания: " . $date_end . "</p>";
        echo "<a class='button-action' href='season.php'>Вернуться к акциям</a>";
        echo '</div>';
    } else {
        echo "<p>Акция не найдена.</p>";
    }
}
?>
    </main>
 <?php 
    include('footer.php');
    ?>
</body>
</html>