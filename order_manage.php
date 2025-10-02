<?php session_start(); 
require_once('project/connect.php');?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление заказами - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php 
 include 'header.php';
// Проверка на наличие прав
if (!isset($_SESSION['rules']) || ($_SESSION['rules'] !== 'admin' && $_SESSION['rules'] !== 'moderator')) {
    echo "Вам нужно авторизоваться как администратор или как модератор, чтобы управлять заказами.";
    exit; 
}
// Обработка изменения статуса заказа
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];
    $update_query = "UPDATE orders SET status = '$new_status' WHERE id = $order_id";
    mysqli_query($link, $update_query);
}
// Обработка удаления заказа
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_order'])) {
    $order_id = $_POST['order_id'];
    $delete_query = "DELETE FROM orders WHERE id = $order_id";
    mysqli_query($link, $delete_query);
}
// Получение заказов из базы данных с объединением таблиц
$query = "
    SELECT o.*, CONCAT(u.fio) AS fio 
    FROM orders o
    JOIN users u ON o.id_user = u.id_user
";
$result = mysqli_query($link, $query);
?>
<div class="form-cart"> 
    <h1>Управление заказами</h1>
    <table>
        <thead>
            <tr>
                <th>ФИО пользователя</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Цена</th>
                <th>Количество</th>
                <th>Изображение</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($order = mysqli_fetch_assoc($result)) {
                    echo "<tr>";          
                    echo "<td>{$order['fio']}</td>"; 
                    echo "<td>{$order['name']}</td>";
                    echo "<td>{$order['description']}</td>";
                    echo "<td>{$order['price']}</td>";
                    echo "<td>{$order['quantity']}</td>";
                    echo '<td><img src="' . $order['image'] . '" alt="Изображение" style="width: 50%;"></td>'; 
                    echo "<td>{$order['status']}</td>";           
                    echo "<td>
                    <form method='POST' style='display:inline;'>
                        <input type='hidden' name='order_id' value='{$order['id']}'>
                        <select name='new_status'>
                            <option value='Новый'>Новый</option>
                             <option value='В процессе'>В процессе</option>
                            <option value='Выполнен'>Выполнен</option>
                            <option value='Отменен'>Отменен</option>
                        </select>
                        <button class='button-warning' type='submit' name='update_status'>Обновить</button>
                    </form>
                    <form method='POST' style='display:inline;'>
                        <input type='hidden' name='order_id' value='{$order['id']}'>
                        <button class='button-delete' type='submit' name='delete_order' onclick='return confirm(\"Вы уверены, что хотите удалить этот заказ?\");'>Удалить</button>
                    </form>
                  </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='9'>Заказы не найдены</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php 
mysqli_close($link);
include('includes/footer.php'); 
?>
</body>
</html>
