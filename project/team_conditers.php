<?php
session_start();
require_once('connect.php');
// Запрос для получения команды кондитеров   
$query = "SELECT * FROM team_conditers";   
$result = mysqli_query($link, $query);   
if (mysqli_num_rows($result) > 0) {   
    while ($row = mysqli_fetch_assoc($result)) {   
        echo '<div class="team-category-card">';   
        echo '<img src="' . $row['image'] . '" alt="' . $row['fio'] . '">';   
        echo '<p>' . $row['fio'] . '</p>';   
        echo '<div class="team-description">' . $row['description'] . '</div>';   
        echo '</div>';   
    }   
} else {   
    echo "<p>Нет членов команды.</p>";   
}   
?>