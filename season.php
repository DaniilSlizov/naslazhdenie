<?php session_start();
require_once('project/connect.php');
include 'header.php';?>   
<main>
         <a class="breadcrumbs" href="index.php">Главная</a>/ <a class="breadcrumbs"  href="season.php">Сезонные предложения</a>/
    <h3>Текущие акции и предложения</h3>
    <h1 class='flex-center'>Не упускайте возможности!</h1>
    <div class="cards">  
        <?php  
        // Запрос на получение трех последних акций  
        $result = mysqli_query($link, "SELECT id, image, date_start, date_end FROM actions ORDER BY id DESC LIMIT 3");  

        $current_date = date('Y-m-d'); // текущая дата в формате Y-m-d

        $actions_found = false; // флаг, есть ли акции

        if (mysqli_num_rows($result) > 0) {  
            while ($row = mysqli_fetch_assoc($result)) {  
                $date_start = date('Y-m-d', strtotime($row['date_start']));
                $date_end = date('Y-m-d', strtotime($row['date_end']));

                if ($date_start <= $current_date && $date_end >= $current_date) { 
                    $actions_found = true; // нашли активную акцию
                    echo "<div class='card'>";  
                    echo '<img src="' . $row['image'] . '" alt="Акция">';        
                    echo "<p>Дата начала: " . date('d-m-Y', strtotime($row['date_start'])) . "</p>";  
                    echo "<p>Дата окончания: " . date('d-m-Y', strtotime($row['date_end'])) . "</p>";  
                    echo "<a href='action.php?id={$row['id']}' class='button'>Подробнее</a>";
                    echo "</div>";  
                } 
            }  
        } 
        if (!$actions_found) {
            // Вывод скрипта alert, если акций не найдено
            echo "<script>alert('На данный момент нет акций');</script>";
        }
        ?>
    </div>
</main>
<?php
include('includes/footer.php');
?>