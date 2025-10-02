<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php 
     $pageTitle = "Кондитерский магазин Наслаждение - Торты на заказ";
?>
  <?php include 'header.php';?>
<main>
     <a class="breadcrumbs" href="index.php">Главная</a>/ <a class="breadcrumbs"  href="cakes.php">Торты на заказ</a>/
    <h1>Торты на заказ</h1>
    <h2>Здесь вы можете заказать торты на любой праздник — дни рождения, свадьбы, юбилеи и другие торжества. Мы предложим вам множество вариантов начинок и дизайна.</h2>
    <h3>Категории тортов:</h3>
    <div class="cake-category-container"> 
    <?php  
        // Запрос для получения категорий тортов  
        $query = "SELECT * FROM category_cakes"; 
        $result = mysqli_query($link, $query);  
        // Проверка наличия результатов 
        if (mysqli_num_rows($result) > 0) {  
            while ($row = mysqli_fetch_assoc($result)) {  
                echo '<div class="cake-category-card">';  
                echo '<img src="' . $row['image'] . '" alt="' . $row['name'] . '">';  
                echo '<p>' . $row['name'] . '</p>';  
                echo '<div class="cake-description">' . $row['description'] . '</div>';  
                echo '</div>';  
            }  
        } else {  
            echo "<p>Нет категорий тортов.</p>";  
        }  
    ?> 
</div>
<h3>Закажите торт для себя или для знакомых:</h3>
<h1>* Оплата пока только наличными</h1>
    <form method="POST">      
    <div class="cake-order-container">      
        <h1 class="cake-order-title">Заказать торт</h1>        
        <label class="cake-order-label" for="category">Выберите категорию торта:</label>      
        <select class="cake-order-select" id="category" name="category" required onchange="calculateTotal()">       
    <option value="на день рождения">На день рождения</option>   
    <option value="детский">Детский</option>         
    <option value="свадебный">Свадебный</option>         
    <option value="тематический">Тематический</option>       
    <option value="мультоторт">МультоТорт</option>       
</select>    
<label class="cake-order-label" for="flavor">Выберите вкус:</label>       
<select class="cake-order-select" id="flavor" name="flavor" required onchange="calculateTotal()">       
    <option value="шоколадный">Шоколадный</option>       
    <option value="ванильный">Ванильный</option>       
    <option value="фруктовый">Фруктовый</option>            
</select>  
<label class="cake-order-label" for="design">Выберите дизайн:</label>       
<select class="cake-order-select" id="design" name="design" required onchange="calculateTotal()">       
    <option value="классический">Классический</option>       
    <option value="современный">Современный</option>       
    <option value="тематический">Тематический</option>           
</select> 
        <label class="cake-order-label" for="details">Напишите дополнительные детали к вашему заказу:</label>      
        <textarea class="cake-order-textarea" id="details" name="details" required placeholder="Адрес куда нужен торт, самовывоз/доставкой, что добавить к торту (Свечки на торт с цифрой, сладкое изображение, статуэтку)"></textarea>      
        <label class="cake-order-label" for="date">Выберите дату, когда нужен торт:</label>      
        <input class="cake-order-input" type="date" id="date" name="date" required>      
        <label class="cake-order-label" for="email">Введите свою почту:</label>      
        <input class="cake-order-input" type="email" id="email" name="email" required>      
        <label class="cake-order-label" for="phone">Введите свой телефон:</label>      
        <input class="cake-order-input" type="tel" id="phone" name="phone" required>      
        <p id="total-cost" class="cake-order-total"></p> 
        <button class="cake-order-button" type="submit">Заказать</button>        
    </div> 
    <p id="total-cost" class="cake-order-total"></p>      
</form> 
<!-- Форма для заказа торта -->
<?php 
  if (isset($_SESSION['id_user'])) { // Проверка на авторизацию пользователя
    $id_user = $_SESSION['id_user'];
    if (isset($_POST['flavor'], $_POST['design'], $_POST['details'], $_POST['date'], $_POST['email'], $_POST['phone'], $_POST['category'])) {
        // Получение данных из формы
        $category = mysqli_real_escape_string($link, $_POST['category']);
        $flavor = mysqli_real_escape_string($link, $_POST['flavor']);
        $design = mysqli_real_escape_string($link, $_POST['design']);
        $details = mysqli_real_escape_string($link, $_POST['details']);
        $date_order = mysqli_real_escape_string($link, $_POST['date']);
        $email = mysqli_real_escape_string($link, $_POST['email']);
        $phone = mysqli_real_escape_string($link, $_POST['phone']);
        // Запрос для формирования заказа тортов
        $stmt = "INSERT INTO cake_orders (id_user, category, flavor, design, details, date_order, email, phone) VALUES ('$id_user', '$category', '$flavor', '$design', '$details', '$date_order', '$email', '$phone')";
        // Выполнение запроса
        if (mysqli_query($link, $stmt)) {
            echo "<script>alert('Ваш заказ успешно оформлен!');</script>";
            echo "<script>window.location.href = 'index.php'</script>";
        } else {
            echo "Ошибка: " . mysqli_error($link); // вывод ошибки
        }
    } else {
        echo "<h2 class='flex-center'>Пожалуйста, заполните данные для вашего заказа.</h2>";
    }
} else {
    echo "<h1 class='flex-center'>Для оформления заказа торта вам нужно авторизоваться!</h1>";
}?>
<?php 
// Проверка на удаление заказа торта
if (isset($_POST['delete_order'])) {  
    $order_id = intval($_POST['id']);  
    $delete_query = "DELETE FROM cake_orders WHERE id = '$order_id' AND id_user = '$id_user'";  
    mysqli_query($link, $delete_query);  
}  
$query = "SELECT id, category, flavor, design, details, date_order, email, phone, status FROM cake_orders WHERE id_user = '$id_user'";   
$result = mysqli_query($link, $query);   
if ($result && mysqli_num_rows($result) > 0) { 
    echo '<h3>Торты, которые вы оформили под заказ:</h3>';  
    echo '<div class="form-cart">';   
    echo '<table>';   
    echo '<thead>';   
    echo '<tr>';   
    echo '<th>Категория</th>';   
    echo '<th>Вкус</th>';   
    echo '<th>Дизайн</th>';   
    echo '<th>Детали</th>';   
    echo '<th>Дата заказа</th>';   
    echo '<th>Email</th>';   
    echo '<th>Телефон</th>';   
    echo '<th>Статус</th>';   
    // echo '<th>Цена</th>';   
    echo '<th>Удаление заказа</th>';   
    echo '</tr>';   
    echo '</thead>';   
    echo '<tbody>';   
    while ($row = mysqli_fetch_assoc($result)) {   
        echo '<tr>';   
        echo '<td>' . $row['category'] . '</td>';   
        echo '<td>' . $row['flavor'] . '</td>';   
        echo '<td>' . $row['design'] . '</td>';   
        echo '<td>' . $row['details'] . '</td>';   
        // Форматирование даты заказа
        $date = strtotime($row['date_order']);   
        $formattedDate = date('d-m-Y', $date); 
        echo '<td>' . $formattedDate . '</td>';   
        echo '<td>' . $row['email'] . '</td>';   
        echo '<td>' . $row['phone'] . '</td>';   
        echo '<td>' . $row['status'] . '</td>';   
        // echo '<td>' . htmlspecialchars($row['price']) . ' руб.</td>';  
        echo '<td>';   
        echo '<form method="post" style="display:inline;">';   
        echo '<input type="hidden" name="id" value="' . $row['id'] . '">';   
        echo '<input class="button-delete" type="submit" name="delete_order" value="Удалить" onclick="return confirm(\'Вы уверены, что хотите удалить этот заказ?\');">';   
        echo '</form>';   
        echo '</td>';   
        echo '</tr>';   
    }   
    echo '</tbody>';   
    echo '</table>';   
    echo '</div>';   
} else {   
    echo "<h1 class='flex-center'>У вас в данный момент нет заказов.</h1>";   
}
?>
<h3>Примеры заказов от наших клиентов:</h3>
    <div class="cake-cards">
        <?php
            // Запрос для получения тортов из галереи
            $query = "SELECT * FROM cakes_gallery"; 
            $result = mysqli_query($link, $query); 
            // Проверка, есть ли результаты
            if (mysqli_num_rows($result) > 0) {
                echo '<div class="cards">';
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="card">';
                    echo '<img src="' . $row['image'] . '" alt="'  . '">';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo "<p>Нет фотографий тортов.</p>";
            }
        ?>
    </div>
<?php
mysqli_close($link);
?>  
<!-- Цены для заказов для подсчёта общей суммы заказа -->
<script>  
    function calculateTotal() {  
        const categoryPrices = {  
            'на день рождения': 599,  
            'детский': 499,  
            'свадебный': 2999,  
            'тематический': 1599,  
            'мультоторт': 1399  
        };  
        const flavorPrices = {  
            'шоколадный': 250,  
            'ванильный': 200,  
            'фруктовый': 300  
        };  
        const designPrices = {  
            'классический': 150,  
            'современный': 250,  
            'тематический': 350  
        };  
        const category = document.getElementById('category').value;  
        const flavor = document.getElementById('flavor').value;  
        const design = document.getElementById('design').value; 
        // Подсчёт общей стоимости
        const totalPrice = (categoryPrices[category] || 0) + (flavorPrices[flavor] || 0) + (designPrices[design] || 0);  
        document.getElementById('total-cost').innerText = 'Общая стоимость заказа: ' + totalPrice + ' рублей';  
    } 
</script>
</main>
    <?php  include('includes/footer.php'); ?>
</body>
</html>

