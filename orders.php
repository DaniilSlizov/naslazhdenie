<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказы - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('header.php'); 
    if (!isset($_SESSION['id_user'])){ 
        echo "<script>alert('Пожалуйста, авторизируйтесь, чтобы посмотреть свои заказы.');</script>";
        echo "<script>window.location.href = 'index.php'</script>";
    } else { ?>
    <main>
    <h3>Мои заказы</h3>
<?php
// Проверка на отправку POST запроса
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    if (isset($_POST['order_item'])) {
        $cart_id = $_POST['cart_id'];
        // Получение информации о товаре из корзины
        $cart_query = "SELECT id_user, name, description, price, quantity, image FROM cart WHERE id = $cart_id";
        $cart_result = mysqli_query($link, $cart_query);
        if ($cart_row = mysqli_fetch_assoc($cart_result)) {
            // Добавление товара в таблицу orders
            $id_user = $cart_row['id_user'];
            $name = $cart_row['name'];
            $description = $cart_row['description'];
            $price = $cart_row['price'];
            $quantity = $cart_row['quantity'];
            $image = $cart_row['image'];
            $insert_order = "INSERT INTO orders (id_user, name, description, price, quantity, image) 
                             VALUES ('$id_user', '$name', '$description', '$price', '$quantity', '$image')";
            mysqli_query($link, $insert_order);
            // Удаление товара из таблицы cart
            $delete_cart_item = "DELETE FROM cart WHERE id = $cart_id";
            mysqli_query($link, $delete_cart_item);
            echo "<script>alert('Заказ успешно создан!');</script>";
            echo "<script>window.location.href = 'orders.php'</script>";
        } else {
            echo "Ошибка: товар не найден в корзине.";
        }
    }
}
$orders_query = "SELECT id_user, name, description, price, quantity, image FROM orders WHERE id_user = $id_user";
$orders_result = mysqli_query($link, $orders_query);
// Проверка наличия заказов
if (mysqli_num_rows($orders_result) > 0) {
    echo '<div class="form-cart">';
    echo '<table>';
    echo '<tr><th>Название товара</th><th>Описание</th><th>Цена</th><th>Количество</th><th>Изображение</th></tr>'; 
    while ($order_row = mysqli_fetch_assoc($orders_result)) {
        echo '<tr>';
        echo '<td>' . $order_row['name'] . '</td>';
        echo '<td>' . $order_row['description'] . '</td>';
        echo '<td>'. number_format($order_row['price'], 2) . ' Руб.</td>'; 
        echo '<td>' . $order_row['quantity'] . '</td>';
        echo '<td><img src="' . $order_row['image'] . '" alt="Изображение" style="width: 50%;"></td>'; 
        echo '</tr>';
    }
    echo '</table>';
    echo '</div>'; 
} else {
    echo "<h3>Вы ничего не заказали.</h3>";
    echo "<img src='img/order.svg' alt='' class='big-img'>";
}
    }
mysqli_close($link);
?>
    </main>
    <?php include('footer.php'); ?>
</body>
</html>

