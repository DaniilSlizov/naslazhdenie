<?php
    session_start();
require_once('project/connect.php');
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />

<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : "Кондитерский магазин «Наслаждение»" ?></title>
<meta name="description" content=
<?php
if (isset($pageTitle)) {
    switch ($pageTitle) {
        case "Кондитерский магазин Наслаждение - Каталог":
            echo "Каталог товаров";
            break;
        case "Кондитерский магазин Наслаждение - О нас":
            echo "Мы рады предложить вам широкий ассортимент вкусных и качественных сладостей, сделанных с любовью и вниманием к деталям.";
            break;
        case "Кондитерский магазин Наслаждение ТОРТЫ на заказ":
            echo "Закажите лучшие торты на любой повод: дни рождения, свадьбы, юбилеи. Варианты начинок и дизайна на любой вкус.";
            break;
        case "Кондитерский магазин Наслаждение Пирожные и Десерты":
            echo "Примеры заказов";
            break;
        case "Кондитерский магазин Наслаждение Подарочные наборы":
            echo "Примеры подарочных наборов";
            break;
        case "Кондитерский магазин Наслаждение Детские Праздники":
            echo "Примеры подарочных наборов";
            break;
        default:
            echo "Добро пожаловать в наш кондитерский магазин! У нас широкий ассортимент сладостей, пирожных и десертов.";
            break;
    }
} else {
    echo "Добро пожаловать в наш кондитерский магазин!";
}
?>
<meta name="keywords" content=
<?php
if (isset($pageTitle)) {
    switch ($pageTitle) {
        case "Кондитерский магазин Наслаждение - О нас":
            echo "сладости, кондитерский магазин, о нас, десерты, пирожные, конфеты";
            break;
        case "Кондитерский магазин Наслаждение Торты на заказ":
            echo "торты, заказ тортов, праздники, свадебные торты, десерты на заказ";
            break;
        default:
            echo "кондитерский магазин Наслаждение";
            break;
    }
} else {
    echo "кондитерский магазин Наслаждение";
}
?>
<--Ваши стили-->
<link rel="stylesheet" href="css/style.css" />
  <!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=104275297', 'ym');

    ym(104275297, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/104275297" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
</head>
<body>

 <header>
  <div class="head-logo">
   <a href="index.php"><img src="img/logo.png" alt="Логотип"></a>
  </div>
  <div class="head-menu">
   <div class="search-container">
    <form action="search.php" method="GET" class="search-form">
     <input type="text" name="query" class="search-input" placeholder="Поиск" required>
     <button class="search-button" type="submit"><img src="img/search.svg" alt="Поиск"></button>
    </form>
   </div>
  </div>
 </header>

 <nav>
  <button id="toggleSidebar" class="hidden">☰</button>
  <div class="side-menu">
   <button class="close-btn" id="close-btn">✖</button>
   <ul class="list-unstyled">
    <li><b><a class="a-head" href="index.php">Главная</a></b></li>
    <li><b><a class="a-head" href="about.php">О нас</a></b></li>
    <li><b><a class="a-head" href="cakes.php">Торты на заказ</a></b></li>
    <li><b><a class="a-head" href="pastries.php">Пирожные и десерты</a></b></li>
    <li><b><a class="a-head" href="podarki.php">Подарочные наборы</a></b></li>
    <li><b><a class="a-head" href="season.php">Сезонные предложения</a></b></li>
    <li><b><a class="a-head" href="recipes.php">Статьи и рецепты</a></b></li>
    <li><b><a class="a-head" href="contacts.php">Контакты</a></b></li>
    <li><b><a class="a-head" href="cart.php">Корзина</a></b></li>
    <?php
    // Получаем id пользователя из сессии, если он установлен, иначе 0
    $id_user = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : 0;
    // Формируем SQL запрос для получения количества товаров в корзине для текущего пользователя
    $sql = "SELECT COUNT(*) AS quantity FROM cart WHERE id_user = $id_user";

    // Выполняем SQL запрос
    $result = mysqli_query($link, $sql);

    // Проверяем, успешно ли выполнен запрос
    if ($result) {
     // Извлекаем ассоциативный массив из результата запроса
     $row = mysqli_fetch_assoc($result);
     // Получаем количество товаров в корзине
     $cart_count = $row['quantity'];
    } else {
     // Если запрос не удался, устанавливаем количество товаров в корзине равным нулю
     $cart_count = 0;
    } ?>
    <li><b><a class="a-head" href="orders.php">Заказы</a></b></li>
    <li class="cart-container" id="cart-container">
     <a class="a-head" href="cart.php">
      <img src="img/cart.svg" alt="Корзина" class="cart-icon" id="cart-icon">
     </a>
     <span class="cart-count" id="cart-count"><?= $cart_count; ?></span>
    </li>
    <li class="social-icons" id="profile-link">
     <img src="img/profile.svg" alt="">
     <a class="a-head" href="profile.php">Профиль</a>
    </li>

 <?php
if (isset($_SESSION['userfio']) || isset($_SESSION['fio'])) {


    $user_role = $_SESSION['rules'] ?? '';
    switch ($user_role) {
        case 'user':
            echo '<a class="button" href="lk.php">Личный кабинет</a>';
            echo '<p class="text-user">Добро пожаловать, <b>' . htmlspecialchars($_SESSION['fio']) . '</b>!</p>';
            echo '<a href="project/logout.php" class="btn btn-danger">Выйти</a>';
            break;

        case 'admin':
            echo '<a class="button" href="lk.php">Личный кабинет</a>';
            echo '<a class="button" href="user_manage.php">Управление пользователями</a>';
            echo '<p class="text-user">Добро пожаловать в панель администратора!</p>';
            echo '<a class="button" href="katalog_manage.php">Управление каталогом</a>';
            echo '<a class="button" href="category_manage.php">Управление категориями товаров</a>';
            echo '<a class="button" href="recipes_manage.php">Управление статьями и рецептами</a>';
            echo '<a class="button" href="otziv_manage.php">Управление отзывами</a>';
            echo '<a class="button" href="action_manage.php">Управление акциями и скидками</a>';
            echo '<a class="button" href="news_manage.php">Управление новинками</a>';
            echo '<a href="project/logout.php" class="btn btn-danger">Выйти</a>';
            break;

        case 'moderator':
            echo '<a class="button" href="lk.php">Личный кабинет</a>';
            echo '<a class="button" href="user_manage.php">Управление пользователями</a>';
            echo '<p class="text-user">Добро пожаловать в панель модератора!</p>';
            echo '<a class="button" href="katalog_manage.php">Управление каталогом</a>';
            echo '<a class="button" href="recipes_manage.php">Управление статьями и рецептами</a>';
            echo '<a class="button" href="otziv_manage.php">Управление отзывами</a>';
            echo '<a class="button" href="action_manage.php">Управление акциями и скидками</a>';
            echo '<a class="button" href="news_manage.php">Управление новинками</a>';
            echo '<a href="project/logout.php" class="btn btn-danger">Выйти</a>';
            break;

        default:
            // Если роль не определена
            echo '<a href="project/logout.php" class="btn btn-danger">Выйти</a>';
            break;
    }
} else {
    // Если пользователь не авторизован, предлагаем войти.
    echo '<a href="#" class="button" data-bs-toggle="modal" data-bs-target="#loginModal">Вход</a>';
}
?>



   </ul>
  </div>
 </nav>




        </ul>
    </div> 
</nav>
<!-- Модальное окно авторизации -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="loginModalLabel">Авторизация</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        <form action="project/login_pr.php" method="POST">
          <div class="mb-2">
            <label for="exampleInputEmail1" class="form-label">Введите E-mail</label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email_a" required>
            <div id="emailHelp" class="form-text">Мы не сообщаем вашу почту сторонним лицам.</div>
          </div>
          <div class="mb-2">
            <label for="exampleInputPassword1" class="form-label">Введите пароль</label>
            <input type="password" class="form-control" id="exampleInputPassword1" name="password_a"required>
          </div>
          <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
            <label class="form-check-label" for="exampleCheck1">Я согласен войти</label>
          </div>
          <a href="#" data-bs-toggle="modal" data-bs-target="#registrationModal" data-bs-dismiss="modal">Регистрация</a>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Закрыть</button>
        <button type="submit" class="btn btn-primary">Войти</button>
      </div>
        </form>
    </div>
  </div>
</div>

<!-- Модальное окно регистрации -->
<div class="modal fade" id="registrationModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="registrationModalLabel">Регистрация</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        <form action="project/reg_pr.php" method="POST">
          <div class="mb-3">
            <label for="fio" class="form-label">Введите ФИО</label>
            <input type="text" class="form-control" id="fio" name="fio_r" required>
          </div>
          <div class="mb-3">
            <label for="tel" class="form-label">Номер телефона</label>
            <input type="text" class="form-control" id="tel" name="tel_r" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Эл. почта</label>
            <input type="email" class="form-control" id="email" placeholder="user@example.com" name="email_r" required>
          </div>
          <div class="mb-3">
            <label for="login" class="form-label">Логин</label>
            <input type="text" class="form-control" id="login" placeholder="" name="login_r" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" class="form-control" id="password" placeholder="" name="password_r" required>
          </div>
          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="terms" required>
              <label class="form-check-label" for="terms">Примите условия и соглашения</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Закрыть</button>
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Скрипты -->
<script>
// Скрипт для шторки
const side_menu = document.querySelector(".side-menu");
const close_btn = document.getElementById("close-btn");
document.getElementById('toggleSidebar').addEventListener('click', function() {
    side_menu.classList.toggle("show");
});
close_btn.addEventListener('click', function() {
    side_menu.classList.toggle("show");
});

// Обновление счетчика корзины
document.addEventListener('DOMContentLoaded', function() {
    const initialCartCount = <?= $cart_count; ?>;
    const cartCountElement = document.getElementById('cart-count');
    cartCountElement.textContent = initialCartCount;
});
</script>

<!-- Модальные окна и другие скрипты -->
<script>
const modalElements = document.querySelectorAll('.modal');
const openButtons = document.querySelectorAll('.open-modal-btn');
const closeButtons = document.querySelectorAll('[data-close]');

openButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    const modalId = btn.getAttribute('data-modal');
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add('show');
      document.body.classList.add('modal-open');
    }
  });
});

closeButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    const modal = btn.closest('.modal');
    if (modal) {
      modal.classList.remove('show');
      document.body.classList.remove('modal-open');
    }
  });
});

modalElements.forEach(modal => {
  modal.addEventListener('click', e => {
    if (e.target === modal) {
      modal.classList.remove('show');
      document.body.classList.remove('modal-open');
    }
  });
});
</script>

<!-- Bootstrap JS -->
<script src="js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>