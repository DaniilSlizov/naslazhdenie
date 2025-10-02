<?php session_start();
require_once('project/connect.php');?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php 
include 'header.php';
if (!isset($_SESSION['rules']) || ($_SESSION['rules'] !== 'admin' && $_SESSION['rules'] !== 'moderator')) {
    echo "Вам нужно авторизоваться как администратор или как модератор, чтобы управлять пользователями.";
    exit; 
}
// Изменение роли пользователя
if (isset($_POST['update_role'])) {
    $id_user = $_POST['id_user'];
    $new_role = $_POST['rules'];

    $query = "UPDATE users SET rules = '$new_role' WHERE id_user = '$id_user'";
    mysqli_query($link, $query);
}
// Удаление пользователя
if (isset($_POST['delete_user'])) {
    $id_user = $_POST['id_user'];
    $query = "DELETE FROM users WHERE id_user = '$id_user'";
    mysqli_query($link, $query);
}
// Получение списка пользователей
$result = mysqli_query($link, "SELECT * FROM users");
?>
<h1>Управление пользователями</h1>
<div class="form-cart"> 
<table>
    <tr>
        <th>ID</th>
        <th>ФИО</th>
        <th>Логин</th>
        <th>Телефон</th>
        <th>Email</th>
        <th>Роль</th>
        <th>Изменить роль</th>
        <th>Удалить</th>
    </tr>
    <?php while ($user = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $user['id_user']; ?></td>
            <td><?php echo $user['fio']; ?></td>
            <td><?php echo $user['login']; ?></td>
            <td><?php echo $user['phone']; ?></td>
            <td><?php echo $user['email']; ?></td>
            <td><?php echo $user['rules']; ?></td>
            <td>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id_user" value="<?php echo $user['id_user']; ?>">
                    <select name="rules" required>
                        <option value="">Выберите роль</option>
                        <option value="admin" <?php if($user['rules'] === 'admin') echo 'selected'; ?>>Администратор</option>
                        <option value="moderator" <?php if($user['rules'] === 'moderator') echo 'selected'; ?>>Модератор</option>
                        <option value="user" <?php if($user['rules'] === 'user') echo 'selected'; ?>>Пользователь</option>
                    </select>
                    <button class="button-warning" type="submit" name="update_role">Изменить роль</button>
                </form>
            </td>
            <td>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id_user" value="<?php echo $user['id_user']; ?>">
                    <button class="button-delete" type="submit" name="delete_user" onclick="return confirm('Вы уверены, что хотите удалить этого пользователя?');">Удалить пользователя</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
</div>
<?php include('includes/footer.php'); ?>
</body>
</html>

