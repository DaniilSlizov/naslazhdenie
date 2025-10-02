<!DOCTYPE html> 
<html lang="ru"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Корзина - Кондитерский магазин «Наслаждение»</title> 
    <link rel="stylesheet" href="css/style.css"> 
</head> 
<body> 
<?php  
    include('header.php'); 
?> 
<main> 
<?php 
if (!isset($_SESSION['id_user'])){ 
    echo "<script>alert('Пожалуйста, авторизируйтесь, чтобы посмотреть свою корзину.');</script>";
    echo "<script>window.location.href = 'index.php'</script>";
}else{ 
    $total_sum = 0; // Переменная для считания товара в корзине
    // Обрабатка изменений и удаление товаров в корзине 
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
        if (isset($_POST['update_quantity'])) { 
            $cart_id = intval($_POST['cart_id']); 
            $quantity = intval($_POST['quantity']); 
            if ($quantity > 0) { 
                // Обновление количества товара в корзине 
                $update_sql = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND id_user = $id_user"; 
                mysqli_query($link, $update_sql); 
            } 
        } elseif (isset($_POST['remove_item'])) { 
            $cart_id = intval($_POST['cart_id']); 
            // Удаление товара из корзины 
            $delete_sql = "DELETE FROM cart WHERE id = $cart_id AND id_user = $id_user"; 
            mysqli_query($link, $delete_sql); 
        } else { 
            // Добавление товара в корзину
            $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0; 
            $name = mysqli_real_escape_string($link, $_POST['name']); 
            $description = mysqli_real_escape_string($link, $_POST['description']); 
            $price = mysqli_real_escape_string($link, $_POST['price']); 
            $image = mysqli_real_escape_string($link, $_POST['image']); 
            // Запрос на добавление товара в корзину 
            $sql = "INSERT INTO cart (id_user, id_category, name, description, price, quantity, image)  
                    VALUES ($id_user, (SELECT id_category FROM katalog WHERE id = $product_id), '$name', '$description', '$price', 1, '$image') 
                    ON DUPLICATE KEY UPDATE quantity = quantity + 1"; 
            if (mysqli_query($link, $sql)) { 
                echo "<script>alert('Ваш товар успешно добавлен в корзину!');</script>"; 
                echo "<script>window.location.href = 'cart.php'</script>"; 
            } else { 
                echo "Ошибка: " . mysqli_error($link); 
            } 
        } 
    } 
    // Получение товаров из корзины пользователя 
    $sql = "SELECT id, id_category, name, description, price, quantity, image  
            FROM cart  
            WHERE id_user = $id_user"; 
    $result = mysqli_query($link, $sql); 
    if (mysqli_num_rows($result) > 0) { 
        echo '<div class="form-cart">';  
        echo '<table>'; 
        echo '<tr><th>Название</th><th>Описание</th><th>Цена</th><th>Количество</th><th>Изображение</th><th>Действие</th></tr>'; 
        //Проверка на наличие результатов
        while ($row = mysqli_fetch_assoc($result)) { 
            $subtotal = $row['price'] * $row['quantity']; 
            $total_sum += $subtotal; 
            echo '<tr>'; 
            echo '<td>' . htmlspecialchars($row['name']) . '</td>'; 
            echo '<td>' . htmlspecialchars($row['description']) . '</td>'; 
            echo '<td>' . htmlspecialchars($row['price']) . ' руб.</td>'; 
            echo '<td> 
                    <form method="POST" action=""> 
                        <input type="hidden" name="cart_id" value="' . htmlspecialchars($row['id']) . '" /> 
                        <input type="number" name="quantity" value="' . htmlspecialchars($row['quantity']) . '" min="1" /> 
                        <input class="button-warning" type="submit" name="update_quantity" value="Изменить" /> 
                    </form> 
                  </td>'; 
           echo '<td><img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '" width="100" /></td>';
            echo '<td> 
                    <form method="POST"
                        action="orders.php">
                        <input type="hidden" name="cart_id" value="' . htmlspecialchars($row['id']) . '"/>
                        <input class="button-add" type="submit" name="order_item" value="Заказать" />
                    </form>
                    <form method="POST" action=""> 
                        <input type="hidden" name="cart_id" value="' . htmlspecialchars($row['id']) . '" /> 
                        <input class="button-delete" type="submit" name="remove_item" value="Удалить" /> 
                    </form> 
                  </td>'; 
            echo '</tr>'; 
        }
        echo '</table>'; 
          // Вывод общей сумму корзины
          echo '<h3>Общая сумма: ' . htmlspecialchars($total_sum) . ' руб.</h3>';
        echo '</div>'; 
    } else { 
        echo "<h3>Ваша корзина пуста.</h3>"; 
        echo "<img src='img/cart-big.svg' alt='' class='big-img'>";
    } 
} 
?>
</main> 
<?php include('footer.php'); ?>
</body> 
</html>
