<?php session_start();
require_once('project/connect.php');?>
   <!DOCTYPE html> 
<html lang="ru"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Управление отзывами - Кондитерский магазин «Наслаждение»</title> 
    <link rel="stylesheet" href="css/style.css"> 
</head> 
<body> 
    <?php 
     include 'header.php';
    // Обработка удаления отзыва 
    if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_query = "DELETE FROM otziv WHERE id = $id";
    mysqli_query($link, $delete_query);
     echo "<p>Отзыв удален.</p>";
        } else {
            echo "<p>Ошибка при удалении отзыва: " . mysqli_error($link) . "</p>";
        }
    ?>
    <div class="reviews-section">
        <div class="existing-reviews">
            <?php
            // Извлечение отзывов из базы данных
            $result = mysqli_query($link, "SELECT * FROM otziv WHERE status != 'новый' ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='review-card'>";
                echo "<div class='review-header'>";
                echo "<strong>{$row['rating']}</strong> <em>{$row['date_created']} {$row['time_created']}</em>";
                echo "<a class='button-delete' href=\"?delete={$row['id']}\">Удалить</a>"; 
                echo "</div>";
                echo "<div class='review-body'>";
                echo "<p>{$row['description']}</p>";

            }
            ?>
        </div>
        <div class="recent-reviews">
            <h3>Последние отзывы:</h3>
            <?php
            // Получение последних 9 отзывов всех пользователей с ФИО
            $recent_reviews_query = "
                SELECT o.id, o.date_created, o.time_created, o.description, o.rating, u.fio 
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
                echo "<a class='button-delete' href=\"?delete={$review['id']}\">Удалить отзыв</a>"; 
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
    <?php
    mysqli_close($link); 
    ?> 
    <?php include('includes/footer.php'); ?>
</body> 
</html>

