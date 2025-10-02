<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

<div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="registerModalLabel">Регистрация</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Закрыть">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="profile.php">
          <input type="text" name="fio" placeholder="Ваше ФИО" class="form-control mb-2" required>
          <input type="text" name="login" placeholder="Имя пользователя" class="form-control mb-2" required>
          <input type="tel" name="phone" placeholder='Ваш телефон' maxlength="12" class="form-control mb-2" required>
          <input type="email" name="email" placeholder="Эл. почта" class="form-control mb-2" required>
          <input type="password" name="password" placeholder="Пароль" class="form-control mb-2" minlength="6" required>
          <input type="password" name="confirm_password" placeholder="Подтверждение пароля" class="form-control mb-2" required>
          <div class="form-group form-check">
            <input type="checkbox" class="form-check-input" id="rulesCheck" required>
            <label class="form-check-label" for="rulesCheck">Я согласен(а) с правилами регистрации</label>
          </div>
          <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Модальное окно для авторизации -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="loginModalLabel">Авторизация</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Закрыть">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="profile.php">
          <input type="email" name="email" placeholder="email" class="form-control mb-2" required>
          <input type="password" name="password" placeholder="Пароль" class="form-control mb-2" required>
          <button type="submit" class="btn btn-primary">Авторизоваться</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php 
include 'footer.php'; 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fio'])) {
    include('reg_pr.php'); 
}
require_once('login_pr.php');
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Получение элементов модальных окон и кнопок закрытия
    var closeModalButtons = document.querySelectorAll('.close'); // Находим все кнопки закрытия
    var registerModal = document.getElementById('registerModal');
    var loginModal = document.getElementById('loginModal');

    // Функция для закрытия модального окна
    function closeModal(modal) {
        modal.style.display = 'none'; // Скрытое модальное окно
    }

    // Обработчик клика на кнопки закрытия
    closeModalButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            if (button.closest('.modal')) {
                closeModal(button.closest('.modal')); // Закрытие модального окна, к которому принадлежит кнопка
            }
        });
    });

    // Закрытие модального окна при клике вне его
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            closeModal(event.target);
        }
    });
});
</script>

</body>
</html>
