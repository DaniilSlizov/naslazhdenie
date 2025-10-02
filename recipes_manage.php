<?php session_start();
require_once('project/connect.php');?>
   <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление статьями и рецептами - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php 
 include 'header.php';
   if (!isset($_SESSION['rules']) || ($_SESSION['rules'] !== 'admin' && $_SESSION['rules'] !== 'moderator')) {
       echo "Вам нужно авторизоваться как администратор или как модератор, чтобы управлять рецептами.";
       exit; 
   }
   // Обработка удаления рецепта
   if (isset($_GET['delete'])) {
       $id = intval($_GET['delete']);
       $deleteQuery = "DELETE FROM recipes WHERE id = $id";
       mysqli_query($link, $deleteQuery);
       echo "Рецепт удалён.";
   }
   // Обработка изменения статуса рецепта
   if (isset($_POST['change_status'])) {
       $id_recipe = intval($_POST['recipe_id']);
       $new_status = mysqli_real_escape_string($link, $_POST['status']);
       $updateQuery = "UPDATE recipes SET status='$new_status' WHERE id='$id_recipe'";
       mysqli_query($link, $updateQuery);
   }
   // Получение и отображение рецептов с именами авторов
   $query = "SELECT recipes.*, users.fio FROM recipes JOIN users ON recipes.id_user = users.id_user";
   $result = mysqli_query($link, $query);

   echo "<div class='form'>";
   echo "<table>";
   echo "<tr>
            <th>Название рецепта</th>
            <th>Автор</th>
            <th>Описание</th>
            <th>Фото</th>
            <th>Статус</th>
            <th>Действия</th>
         </tr>";
   while ($recipe = mysqli_fetch_assoc($result)) {
       echo "<tr>";
       echo "<td>" . $recipe['title'] . "</td>";
       echo "<td>" . $recipe['fio'] . "</td>";
       echo "<td>" . $recipe['description'] . "</td>";
       echo "<td><img src='" . $recipe['image'] . "' alt='Рецепт' style='max-width:100px;'></td>";
       echo "<td>
               <form method='POST' style='display:inline;'>
                   <input type='hidden' name='recipe_id' value='" . $recipe['id'] . "'>
                   <select name='status'>
                       <option value='новый'" . ($recipe['status'] == 'новый' ? ' selected' : '') . ">Новый</option>
                       <option value='обрабатывается'" . ($recipe['status'] == 'обрабатывается' ? ' selected' : '') . ">Обрабатывается</option>
                       <option value='готов'" . ($recipe['status'] == 'готов' ? ' selected' : '') . ">Готов</option>
                       <option value='отклонён'" . ($recipe['status'] == 'отклонён' ? ' selected' : '') . ">Отклонён</option>
                   </select>
                   <button class='button-warning' type='submit' name='change_status'>Изменить</button>
               </form>
             </td>";
       echo "<td><a class='button-delete' href='?delete=" . $recipe['id'] . "' onclick='return confirm(\"Вы уверены, что хотите удалить этот рецепт?\");'>Удалить</a></td>";
       echo "</tr>";
   }
   echo "</table>";
   echo "</div>";
?>
<?php include('includes/footer.php'); ?>
</body>
</html>

