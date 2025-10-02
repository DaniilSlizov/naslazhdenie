<?php session_start();
require_once('project/connect.php');?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
     <?php include 'header.php';?>
<?php 
   //Отзыв добавляется по времени МСК
   date_default_timezone_set('Europe/Moscow');
?>
<main>
    <div class="reviews-section">
        <h3>Отзывы наших клиентов:</h3>
        <div class="existing-reviews">
            <?php
            // Извлечение отзывов из бд, исключая новые
            $result = mysqli_query($link, "SELECT * FROM otziv WHERE status != 'новый' ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='review-card'>";
                echo "<div class='review-header'>";
                echo "<strong>{$row['rating']}</strong> <em>{$row['date_created']} {$row['time_created']}</em>";
                echo "</div>";
                echo "<div class='review-body'>";
                echo "<p>{$row['description']}</p>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>
        <div class="recent-reviews">
            <h3>Последние отзывы</h3>
            <?php
            // Получение последних 9 отзывов всех пользователей с ФИО и сортировка по id
            $recent_reviews_query = "
                SELECT o.id, o.date_created, o.time_created, o.description, o.rating, o.status, u.fio 
                FROM otziv o 
                JOIN users u ON o.id_user = u.id_user 
                ORDER BY o.id DESC 
                LIMIT 9";
            $recent_reviews_result = mysqli_query($link, $recent_reviews_query);
            // Вывод последних 9 отзывов в виде карточек
            while ($review = mysqli_fetch_assoc($recent_reviews_result)) {
                echo "<div class='review-card'>";
                echo "<div class='review-header'>";
                echo "<strong>{$review['fio']}</strong> <span>{$review['date_created']} {$review['time_created']}</span>";
                echo "</div>";
                echo "<div class='review-body'>";
                echo "<p><strong>Оценка: " . str_repeat("⭐", intval($review['rating'])) . "</strong></p>";
                echo "<p>{$review['description']}</p>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>
        <form action="" method="POST">
            <input type="hidden" name="id_user" value="<?php echo $id_user; ?>"> 
            <textarea name="description" required placeholder="Ваш отзыв"></textarea>
            <input type="number" name="rating" min="1" max="5" required placeholder="Оценка от 1 до 5">
            <button class="button-add" type="submit">Добавить отзыв</button>
        </form>
        <?php
        // Обработка отправленного отзыва
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_user = mysqli_real_escape_string($link, $_POST['id_user']);
            $description = mysqli_real_escape_string($link, $_POST['description']);
            $rating = mysqli_real_escape_string($link, $_POST['rating']);
            // Получение текущей даты и времени в нужном формате
            $date_created = date("Y-m-d"); 
            $time_created = date("H:i:s");
            // Запрос на вставку данных
            $insert_query = "INSERT INTO otziv (id_user, description, rating, date_created, time_created) 
                             VALUES ('$id_user', '$description', '$rating', '$date_created', '$time_created')";
            if (mysqli_query($link, $insert_query)) {
                echo "<script>alert('Отзыв успешно добавлен!');</script>";
                echo "<script>window.location.href = 'otziv.php'</script>";
            } else {
                echo "<script>alert('Неверное имя пользователя или пароль!');</script>";
                echo "<script>window.location.href = 'index.php'</script>";
            }
        }
        // Вывод 5 последних отзывов текущего пользователя
        if ($id_user) {
            $user_reviews_query = "
                SELECT date_created, time_created, description, rating, status 
                FROM otziv 
                WHERE id_user = '$id_user' 
                ORDER BY id DESC 
                LIMIT 5";
            $user_reviews_result = mysqli_query($link, $user_reviews_query);
            echo "<h3>Ваши 5 последних отзывов:</h3>";
            while ($user_review = mysqli_fetch_assoc($user_reviews_result)) {
                echo "<div class='review-card'>";
                echo "<div class='review-header'>";
                echo "<em>{$user_review['date_created']} {$user_review['time_created']}</em> <strong>Оценка: " . str_repeat("⭐", intval($user_review['rating'])) . "</strong>";
                echo "</div>";
                echo "<div class='review-body'>";
                echo "<p>{$user_review['description']}</p>";
                echo "</div>";
                echo "</div>";
            }
        }
        ?>
    </div>
</main>
<?php  include('includes/footer.php');?>
</body>
</html>

