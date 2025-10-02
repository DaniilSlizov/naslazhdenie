<?php
session_start();
require_once('project/connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);
    $image = $_POST['image'];

    // Инициализация корзины в сессии
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Проверка, есть ли товар в корзине в сессии
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id_product'] == $product_id) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = [
            'id_product' => $product_id,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'image' => $image,
            'quantity' => 1
        ];
    }

    // Если пользователь авторизован, сохраняем в базу
    if (isset($_SESSION['id_user'])) {
        $id_user = intval($_SESSION['id_user']);
        // Проверка, есть ли товар уже в корзине у пользователя
        $check_sql = "SELECT * FROM cart WHERE id_product = $product_id AND id_user = $id_user";
        $check_result = mysqli_query($link, $check_sql);
        if (mysqli_num_rows($check_result) > 0) {
            $update_sql = "UPDATE cart SET quantity = quantity + 1 WHERE id_product = $product_id AND id_user = $id_user";
            mysqli_query($link, $update_sql);
        } else {
            $insert_sql = "INSERT INTO cart (id_product, id_user, name, description, price, quantity, image) VALUES ($product_id, $id_user, '$name', '$description', $price, 1, '$image')";
            mysqli_query($link, $insert_sql);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css" />
    <title>Кондитерский магазин Наслаждение - Каталог</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <main>
        <h3>Каталог товаров:</h3>
        <?php
        // Форма для фильтрации по категориям
        echo '<form action="" method="GET">';
        echo '<label for="category">Выберите категорию: </label>';
        echo '<select name="id_category" id="category">';
        echo '<option value="">Все категории</option>';

        // Получение списка категорий
        $categories_sql = "SELECT id, name FROM category_tovars";
        $categories_result = $link->query($categories_sql);

        if ($categories_result->num_rows > 0) {
            while ($cat_row = $categories_result->fetch_assoc()) {
                $selected = (isset($_GET['id_category']) && intval($_GET['id_category']) === $cat_row['id']) ? 'selected' : '';
                echo "<option value='" . htmlspecialchars($cat_row["id"]) . "' $selected>" . htmlspecialchars($cat_row["name"]) . "</option>";
            }
        }
        echo '</select>';
        echo '<button class="button" type="submit">Фильтровать</button>';
        echo '</form>';

        // Получение выбранной категории
        $id_category = isset($_GET['id_category']) ? intval($_GET['id_category']) : '';

        // Название категории для отображения
        $category_name = '';
        if ($id_category) {
            $category_sql = "SELECT name FROM category_tovars WHERE id = " . $link->real_escape_string($id_category);
            $category_result = $link->query($category_sql);
            if ($category_result->num_rows > 0) {
                $category_row = $category_result->fetch_assoc();
                $category_name = htmlspecialchars($category_row['name']);
            }
        }

        // Запрос товаров
        $sql = "SELECT id, name, description, price, image FROM katalog";
        if ($id_category) {
            $sql .= " WHERE id_category = " . $link->real_escape_string($id_category);
        }
        $result = $link->query($sql);

        // Заголовок по категории
        if ($category_name) {
            echo "<h1>" . $category_name . "</h1>";
        } else {
            echo "<h1>Все товары</h1>";
        }

        echo '<div class="cards-katalog">';
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='card'>";
                echo "<h2>" . htmlspecialchars($row["name"]) . "</h2>";
                echo "<img src='" . htmlspecialchars($row["image"]) . "' alt='" . htmlspecialchars($row["name"]) . "'/>";
                echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
                echo "<p>Цена: " . htmlspecialchars($row["price"]) . " руб.</p>";
                echo "<form method='POST' action=''>";
                echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($row["id"]) . "'/>";
                echo "<input type='hidden' name='name' value='" . htmlspecialchars($row["name"]) . "'/>";
                echo "<input type='hidden' name='description' value='" . htmlspecialchars($row["description"]) . "'/>";
                echo "<input type='hidden' name='price' value='" . htmlspecialchars($row["price"]) . "'/>";
                echo "<input type='hidden' name='image' value='" . htmlspecialchars($row["image"]) . "'/>";
                echo "<button class='button' type='submit'>Добавить в корзину</button>";
                echo "</form>";
                echo "</div>";
            }
        } else {
            echo "<p>Нет товаров для отображения.</p>";
        }
        echo '</div>';

        // Для просмотра корзины (просто пример, можно расширить)
        echo '<h3>Корзина</h3>';
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            echo '<ul>';
            foreach ($_SESSION['cart'] as $item) {
                echo "<li>" . htmlspecialchars($item['name']) . " - Количество: " . $item['quantity'] . "</li>";
            }
            echo '</ul>';
        } else {
            echo "<p>Корзина пуста.</p>";
        }

        mysqli_close($link);
        ?>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>