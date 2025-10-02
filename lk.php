<?php session_start();
require_once('project/connect.php'); 
$id_user = $_SESSION['id_user'];

// Обработка POST-запроса для обновления данных
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fio = mysqli_real_escape_string($link, $_POST['fio']);
    $login = mysqli_real_escape_string($link, $_POST['login']);
    $phone = mysqli_real_escape_string($link, $_POST['phone']);
    $email = mysqli_real_escape_string($link, $_POST['email']);

    $update_query = "UPDATE users SET fio='$fio', login='$login', phone='$phone', email='$email' WHERE id_user=$id_user";
if (mysqli_query($link, $update_query)) {
        // Обновляем сессию, чтобы тут же отразить изменения
        
$_SESSION['id_user'] = $id_user;  // ID пользователя
$_SESSION['userfio'] = $fio; // ФИО пользователя

        

        echo "<script>alert('Ваши данные были обновлены!');</script>";
        echo "<script>window.location.href = 'profile.php';</script>";
        exit();
    } else {
        echo "<script>alert('Ошибка при обновлении данных. Попробуйте позже.');</script>";
    }
}

// Получаем данные пользователя из БД
$query = "SELECT * FROM users WHERE id_user = '$id_user'";
$result = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($result);
?>

<div class="user-greeting">
    Привет, <?= htmlspecialchars($_SESSION['userfio']) ?>!
    <a href="logout.php" class="logout-button">Выход</a>
</div>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет - Кондитерский магазин «Наслаждение»</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php';?>
<main>
<div class="lk">
    <h1>Добро пожаловать, <b><?= htmlspecialchars($_SESSION['userfio']); ?></b>!</h1>  
    <h1>Личный кабинет</h1>

    <div class="user-info">
        <h2>Информация о пользователе</h2>
        <p><strong>ФИО:</strong> <?= htmlspecialchars($user['fio']); ?></p>
        <p><strong>Логин:</strong> <?= htmlspecialchars($user['login']); ?></p>
        <p><strong>Телефон:</strong> <?= htmlspecialchars($user['phone']); ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
    </div>

    <div class="edit-form">
        <h2>Редактировать данные</h2>
        <form method="POST" action="">
            <input class="input-lk" type="text" name="fio" placeholder="ФИО" value="<?= htmlspecialchars($user['fio']); ?>" required>
            <input class="input-lk" type="text" name="login" placeholder="Логин" value="<?= htmlspecialchars($user['login']); ?>" required>
            <input class="input-lk" type="text" name="phone" placeholder="Телефон" value="<?= htmlspecialchars($user['phone']); ?>" required>
            <input class="input-lk" type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($user['email']); ?>" required>
            <button type="submit" class="save-button">Сохранить</button>
        </form>
    </div>   
</div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
