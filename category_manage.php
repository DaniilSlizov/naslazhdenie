<?php session_start();
require_once('project/connect.php');
// Проверка на отправку POST запроса
if ($_SERVER['REQUEST_METHOD'] === 'POST') {  
    // Проверка на добавление категории
    if (isset($_POST['name'])) {  
        if (!empty($_POST['name'])) {  
            $name = mysqli_real_escape_string($link, $_POST['name']);  
            $sql = "INSERT INTO category_tovars (name) VALUES ('$name')";  
            if (mysqli_query($link, $sql)) {  
                echo "Новая категория добавлена!";  
            } else {  
                echo "Ошибка: " . mysqli_error($link);  
            }  
        } else {  
            echo "Название категории не может быть пустым!";  
        }  
    } 
    // Проверка удаления категории
    if (isset($_POST['delete'])) { 
        $id = intval($_POST['delete']); 
        $delete_sql = "DELETE FROM category_tovars WHERE id = $id"; 
         
        if (mysqli_query($link, $delete_sql)) { 
            echo "Категория удалена!"; 
        } else { 
            echo "Ошибка: " . mysqli_error($link); 
        } 
    } 
}  
// Получение списока категорий
$query = "SELECT * FROM category_tovars";   
$result = mysqli_query($link, $query);   
?>  
<!DOCTYPE html>  
<html lang="ru">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Управление категориями товаров</title>  
    <link rel="stylesheet" href="css/style.css">  
</head>  
<body>  
 <?php include 'header.php';?>
    <h1>Категории Товаров</h1>  
    <!-- Форма для добавления новой категории -->
    <form class="flex-center" method="POST" action="">  
        <input type="text" name="name" placeholder="Введите название категории" required>  
        <button class="button-add" type="submit">Добавить категорию</button>  
    </form>  
    <h2 class="flex-center">Существующие категории:</h2>  
    <div class="form-cart"> 
        <table> 
            <thead>  
                <tr>  
                    <th>ID</th>  
                    <th>Название категории</th>  
                    <th>Действие</th> 
                </tr>  
            </thead>  
            <tbody>  
                <?php while ($row = mysqli_fetch_assoc($result)): ?>  
                <tr>  
                    <td data-label="ID"><?php echo $row['id']; ?></td>  
                    <td data-label="Название категории"><?php echo $row['name']; ?></td> 
                    <td data-label="Действия"> 
                        <form method="POST" action=""> 
                            <input type="hidden" name="delete" value="<?php echo $row['id']; ?>"> 
                            <button class="button-delete" type="submit" onclick="return confirm('Вы уверены, что хотите удалить эту категорию?');">Удалить</button> 
                        </form> 
                    </td> 
                </tr>  
                <?php endwhile; ?>  
            </tbody>  
        </table>  
    </div> 
    <?php mysqli_close($link);   
    include('includes/footer.php');?>  
</body>  
</html> 

