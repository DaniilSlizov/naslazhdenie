<?php session_start();
require_once('project/connect.php');?>
   <!DOCTYPE html>    
<html lang="ru">    
<head>    
    <meta charset="UTF-8">    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <title>Поиск - Кондитерский магазин «Наслаждение»</title>    
</head>    
<body>    
    <main> 
     <?php include 'header.php';?>
        <h3>Результаты поиска:</h3>    
        <div class="cards">     
            <?php     
            // Получение строки запроса   
            if (isset($_GET['query'])) {    
                $query = mysqli_real_escape_string($link, $_GET['query']);   
                $found = false; // Переменная для отслеживания найденых товаров
                // Функция для отображения товаров  
                function displayProducts($result) {  
                    while ($row = $result->fetch_assoc()) {   
                        echo "<div class='card'>";    
                        echo "<h2>" . $row["name"] . "</h2>";   
                        echo "<img src='" . $row["image"] . "' alt='" . $row["name"] . "'/>";   
                        echo "<p>" . $row["description"] . "</p>";   
                        echo "<p>Цена: " . $row["price"] . " руб.</p>";   
                        echo "<form method='POST' action='cart.php'>";   
                        echo "<input type='hidden' name='product_id' value='" . $row["id"] . "'/>";   
                        echo "<input type='hidden' name='name' value='" . $row["name"] . "'/>";   
                        echo "<input type='hidden' name='description' value='" . $row["description"] . "'/>";   
                        echo "<input type='hidden' name='price' value='" . $row["price"] . "'/>";   
                        echo "<input type='hidden' name='image' value='" . $row["image"] . "'/>";   
                        if (isset($_SESSION['id_user'])) {   
                            echo "<button class='button' type='submit'>Добавить в корзину</button>";   
                        }  
                        echo "</form>";   
                        echo '</div>';   
                    }  
                }  
                // Запрос к бд
                $sql = "SELECT * FROM katalog WHERE name LIKE '%$query%' OR description LIKE '%$query%'";    
                $result = mysqli_query($link, $sql);    
                if ($result->num_rows > 0) {   
                    displayProducts($result);  
                    $found = true; // Товары найдены
                }  
                // Если ни одного товара не найдено
                if (!$found) {
                    echo "<h3>По вашему запросу ничего не найдено.</h3>";  
                }
            } 
            ?>    
        </div>  
    </main>  
    <?php  include('includes/footer.php'); ?> 
</body>  
</html>

