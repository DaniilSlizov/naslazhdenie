-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Окт 02 2025 г., 18:39
-- Версия сервера: 8.0.34-26-beget-1-1
-- Версия PHP: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `slizovpz_site1`
--

-- --------------------------------------------------------

--
-- Структура таблицы `actions`
--
-- Создание: Окт 02 2025 г., 08:24
-- Последнее обновление: Окт 02 2025 г., 08:30
--

DROP TABLE IF EXISTS `actions`;
CREATE TABLE `actions` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `date_start` date NOT NULL,
  `date_end` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `actions`
--

INSERT INTO `actions` (`id`, `name`, `image`, `description`, `date_start`, `date_end`) VALUES
(1, 'Счастливые часы!', 'img/action1.png', '30% скидка на всю выпечку собственного производства с 20:00 до закрытия', '2025-09-03', '2025-10-20'),
(2, '3 = -15% ', 'img/action2.png', 'Купите 3 любых вида выпечки и получите скидку 15% на кофе с собой', '2025-09-14', '2025-10-06'),
(3, 'Кофе = булочка 1 рубль', 'img/action3.png', 'Покупаешь кофе и булочка по 1 рублю ваша', '2025-09-18', '2025-10-29');

-- --------------------------------------------------------

--
-- Структура таблицы `cakes_gallery`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `cakes_gallery`;
CREATE TABLE `cakes_gallery` (
  `id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cakes_gallery`
--

INSERT INTO `cakes_gallery` (`id`, `image`) VALUES
(1, 'img/cake1.png'),
(2, 'img/cake2.png'),
(3, 'img/cake3.png'),
(4, 'img/cake4.png'),
(5, 'img/cake5.png'),
(6, 'img/cake6.png');

-- --------------------------------------------------------

--
-- Структура таблицы `cake_orders`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `cake_orders`;
CREATE TABLE `cake_orders` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `flavor` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `design` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `details` text COLLATE utf8mb4_general_ci,
  `date_order` date NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'Новый'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cake_orders`
--

INSERT INTO `cake_orders` (`id`, `id_user`, `category`, `flavor`, `design`, `details`, `date_order`, `email`, `phone`, `status`) VALUES
(1, 1, 'на день рождения', 'шоколадный', 'классический', 'Советская улица, 52, Борисоглебск, Воронежская область. К моему торту хочу, чтобы на торте была цифра \"5\", торт сделать в виде машинки. Заказ оформить доставкой', '2025-02-21', 'petruha@yandex.com', '89521065685', 'Новый'),
(2, 4, 'тематический', 'шоколадный', 'классический', 'Ленинская улица, 83, Поворино, Воронежская область. К моему торту хочу, чтобы на торте было сладкое изображение в виде вашего логотипа магазина. Заказ оформить доставкой', '2025-02-27', 'vita@mail.ru', '89548978566', 'Новый');

-- --------------------------------------------------------

--
-- Структура таблицы `cards`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `cards`;
CREATE TABLE `cards` (
  `id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cards`
--

INSERT INTO `cards` (`id`, `image`, `name`, `description`, `price`) VALUES
(1, 'img/1.png', 'Слезы дракона', 'Эти капкейки имеют белую и шоколадную кремовую глазурь соответственно, а третий — с белым кремом сверху. Все капкейки украшены разноцветными посыпками.', '50.00'),
(2, 'img/2.png', 'Клубничный рай', 'С шоколадным тестом, покрытые нежным сливочным кремом. Каждый капкейк украшен свежей малиной, что придаёт им яркий и аппетитный вид.', '35.00'),
(3, 'img/3.png', 'Фейерверк', 'Разноцветные крем, с бисквитной основой', '45.00'),
(4, 'img/4.png', 'Шоколадный мир', 'Ореховая стружка, нежный крем и шоколадная основа', '55.00'),
(5, 'img/5.png', 'Кремовый замок', 'Нежный крем любого цвета на выбор, вафельная основа', '57.00'),
(6, 'img/6.png', 'Летняя фантазия', 'Украшения в форме сердец, для любимого человека', '59.00'),
(7, 'img/7.png', 'Мыс безумия', 'Разноцветная основа, стружка и нежный крем', '37.00'),
(8, 'img/8.png', 'Облачная сказка', 'Светлая основа, нежный крем со стружкой сверху', '47.00'),
(9, 'img/9.png', 'Темный рыцарь', 'Тёмная основа, нежный крем и вкусные шарики', '52.00');

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--
-- Создание: Окт 02 2025 г., 08:28
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE `cart` (
  `id` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `id_category` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `order_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cart`
--

INSERT INTO `cart` (`id`, `id_user`, `id_category`, `name`, `description`, `price`, `quantity`, `image`, `order_id`) VALUES
(2, 1, 3, 'Слезы дракона', 'Эти капкейки имеют белую и шоколадную кремовую глазурь соответственно, а третий — с белым кремом сверху. Все капкейки украшены разноцветными посыпками.', '120.00', '4', 'img/1.png', NULL),
(4, 4, 3, 'Клубничный рай', 'С шоколадным тестом, покрытые нежным сливочным кремом. Каждый капкейк украшен свежей малиной, что придаёт им яркий и аппетитный вид.', '60.00', '1', 'img/2.png', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `category_cakes`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `category_cakes`;
CREATE TABLE `category_cakes` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `category_cakes`
--

INSERT INTO `category_cakes` (`id`, `name`, `description`, `image`) VALUES
(1, 'На день рождения', 'Праздничные торты для вашего важного дня.', 'img/category1.png'),
(2, 'Детские', 'Яркие и веселые торты для детских празников.', 'img/category2.png'),
(3, 'Свадебные', 'Нежные торты для вашего самого важного события.', 'img/category3.png'),
(4, 'Тематические', 'Уникальные торты с оригинальным оформлением.', 'img/category4.png'),
(5, 'МультоТорты', 'Торты, вдохновленные любимыми мультпесонажами.', 'img/category5.png');

-- --------------------------------------------------------

--
-- Структура таблицы `category_tovars`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `category_tovars`;
CREATE TABLE `category_tovars` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `category_tovars`
--

INSERT INTO `category_tovars` (`id`, `name`) VALUES
(1, 'Торты'),
(2, 'Пирожные'),
(3, 'Десерты'),
(4, 'Кофе'),
(5, 'Печеньки'),
(6, 'Напитки');

-- --------------------------------------------------------

--
-- Структура таблицы `desert_gallery`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `desert_gallery`;
CREATE TABLE `desert_gallery` (
  `id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `desert_gallery`
--

INSERT INTO `desert_gallery` (`id`, `image`) VALUES
(1, 'img/desert1.png'),
(2, 'img/desert2.png'),
(3, 'img/desert3.png'),
(4, 'img/desert4.png'),
(5, 'img/desert5.png'),
(6, 'img/desert6.png'),
(7, 'img/desert7.png'),
(8, 'img/desert8.png'),
(9, 'img/desert9.png');

-- --------------------------------------------------------

--
-- Структура таблицы `katalog`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `katalog`;
CREATE TABLE `katalog` (
  `id` int NOT NULL,
  `id_category` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `katalog`
--

INSERT INTO `katalog` (`id`, `id_category`, `name`, `description`, `price`, `image`) VALUES
(1, 3, 'Слезы дракона', 'Эти капкейки имеют белую и шоколадную кремовую глазурь соответственно, а третий — с белым кремом сверху. Все капкейки украшены разноцветными посыпками.', '120.00', 'img/1.png'),
(2, 3, 'Клубничный рай', 'С шоколадным тестом, покрытые нежным сливочным кремом. Каждый капкейк украшен свежей малиной, что придаёт им яркий и аппетитный вид.', '60.00', 'img/2.png'),
(3, 5, 'Овсянка с изюмом, Сэр!', 'Это сдобное маслянистое печенье весом шесть унций каждое, золотисто-коричневое снаружи, влажное внутри и наполненное пухлым сладким изюмом.', '120.00', 'img/cookie2.png'),
(5, 5, 'Арахисовый рай', 'Сладкое, пикантное и идеально сбалансированное печенье удовлетворяет тягу любителей арахисового масл', '70.00', 'img/cookie4.png'),
(6, 1, 'Свадебный торт', 'Красивый свадебный торт, состоящий из двух уровней. Он украшен шоколадной глазурью, которая стекает с краев, создавая эффект потеков. Торт украшен свежими ягодами: клубникой, черникой, малиной и черной смородиной, а также зелеными листьями. На верхних орнаментах будут расположены две шоколадные таблички с вашими именами. Этот торт выглядит очень аппетитно, подходя для свадебного торжества.', '3800.00', 'img/cake1.png'),
(7, 1, 'Единорожек', 'Тортик в форме единорога. Он украшен яркой розовой кремовой отделкой на верхушке, а также свежими ягодами и шоколадными элементами. На торте может быть золотая атрибутика с именем вашего ребёнка и количество лет, включая рог единорога, который выглядит очень эффектно. С одной стороны торта расположены буквы, которые, вероятно, составляют слово \"С Днем Рождения!\" или что-то подобное. Этот торт выглядит весело и подходит для праздничного мероприятия, особенно для детей.', '699.00', 'img/cake2.png'),
(8, 4, 'Капучино', 'Легендарный рецепт кофе: эспрессо, горячее молоко и плотная молочная пенка', '159.00', 'img/cofe1.png'),
(12, 6, 'Добрый Кола ', 'Объём 0,5 л', '85.00', 'img/cola.png'),
(14, 2, 'Пирожное Choco Pie ( Чоко Пай) 360 гр.', 'Orion Choco Pie Original - ЛЕГЕНДАРНАЯ КЛАССИКА! Тот самый вкус детства, уникальная рецептура, создана компанией ORION в 1974 году. Сочетание нежнейшего бисквита, шоколадной глазури и мягкой начинки суфле не оставляет равнодушным уже многие поколения сладкоежек.\r\n\r\n12 штук в упаковке', '171.00', 'img/choco_pie1.png'),
(15, 3, 'Фейерверк', 'Разноцветные крем, с бисквитной основой', '45.00', 'img/3.png'),
(16, 3, 'Шоколадный мир', 'Ореховая стружка, нежный крем и шоколадная основа', '55.00', 'img/4.png'),
(17, 3, 'Кремовый замок', 'Нежный крем любого цвета на выбор, вафельная основа', '57.00', 'img/5.png'),
(18, 3, 'Летняя фантазия', 'Украшения в форме сердец, для любимого человека', '59.00', 'img/6.png'),
(19, 3, 'Мыс безумия', 'Разноцветная основа, стружка и нежный крем', '37.00', 'img/7.png'),
(20, 3, 'Облачная сказка', 'Светлая основа, нежный крем со стружкой сверху', '47.00', 'img/8.png'),
(21, 3, 'Темный рыцарь', 'Тёмная основа, нежный крем и вкусные шарики', '52.00', 'img/9.png'),
(22, 4, 'Кофе Латте ', 'Идеально сбалансированное сочетание кофе, увеличенной порции молока и нежнейшей пенки', '129.00', 'img/cofe2.png'),
(23, 6, 'Добрый Апельсин', 'Объём 0,5 л', '85.00', 'img/fanta.png');

-- --------------------------------------------------------

--
-- Структура таблицы `new`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `new`;
CREATE TABLE `new` (
  `id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `price` decimal(10,2) NOT NULL,
  `date_added` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `new`
--

INSERT INTO `new` (`id`, `image`, `name`, `description`, `price`, `date_added`) VALUES
(1, 'img/cookie1.png', 'Лучшие друзья', 'Наше фирменное печенье с шоколадной крошкой и грецкими орехами хрустящее снаружи с достаточно толстой и липкой серединкой.', '130.00', '2025-02-04 11:37:26'),
(2, 'img/cookie2.png', 'Овсянка с изюмом, Сэр!', 'Это сдобное маслянистое печенье весом шесть унций каждое, золотисто-коричневое снаружи, влажное внутри и наполненное пухлым сладким изюмом.', '120.00', '2025-02-04 11:51:32'),
(3, 'img/cookie3.png', 'Шоколадное наслаждение', 'Идеально хрустящее снаружи и достаточно густое и липкое в центре, это печенье наполнено полусладкой и тёмной шоколадной стружкой, придающей богатую глубину вкуса.', '90.00', '2025-02-04 11:51:32'),
(4, 'img/cookie4.png', 'Арахисовый рай', 'Сладкое, пикантное и идеально сбалансированное печенье удовлетворяет тягу любителей арахисового масл', '70.00', '2025-02-04 11:55:07'),
(5, 'img/cookie5.png', 'Шоколадный француз', 'Это печенье, изготовленное из тёмного французского какао и полусладкой шоколадной стружки, наверняка удовлетворит даже самого заядлого любителя шоколада.', '45.00', '2025-02-04 12:00:30');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--
-- Создание: Окт 02 2025 г., 08:27
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Новый'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `id_user`, `name`, `description`, `price`, `quantity`, `image`, `status`) VALUES
(1, 1, 'Клубничный рай', 'С шоколадным тестом, покрытые нежным сливочным кремом. Каждый капкейк украшен свежей малиной, что придаёт им яркий и аппетитный вид.', '60.00', '1', 'img/2.png', 'Новый'),
(2, 4, 'Добрый Апельсин', 'Объём 0,5 л', '85.00', '1', 'img/fanta.png', 'Новый'),
(3, 5, 'Единорожек', 'Тортик в форме единорога. Он украшен яркой розовой кремовой отделкой на верхушке, а также свежими ягодами и шоколадными элементами. На торте может быть золотая атрибутика с именем вашего ребёнка и количество лет, включая рог единорога, который выглядит оч', '699.00', '2', 'img/cake2.png', 'Новый');

-- --------------------------------------------------------

--
-- Структура таблицы `otziv`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `otziv`;
CREATE TABLE `otziv` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `date_created` date NOT NULL,
  `time_created` time NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `rating` int DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Новый'
) ;

--
-- Дамп данных таблицы `otziv`
--

INSERT INTO `otziv` (`id`, `id_user`, `date_created`, `time_created`, `description`, `rating`, `status`) VALUES
(1, 1, '2025-02-19', '12:41:07', 'Хороший магазин', 4, 'Новый'),
(2, 4, '2025-02-19', '12:42:02', 'Отзыв от Ивана', 5, 'Новый');

-- --------------------------------------------------------

--
-- Структура таблицы `podarki_gallery`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `podarki_gallery`;
CREATE TABLE `podarki_gallery` (
  `id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `podarki_gallery`
--

INSERT INTO `podarki_gallery` (`id`, `image`) VALUES
(1, 'img/podarok1.png'),
(2, 'img/podarok2.png'),
(3, 'img/podarok3.png'),
(4, 'img/podarok4.png'),
(5, 'img/podarok5.png'),
(6, 'img/podarok6.png');

-- --------------------------------------------------------

--
-- Структура таблицы `recipes`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `recipes`;
CREATE TABLE `recipes` (
  `id` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Новый'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `recipes`
--

INSERT INTO `recipes` (`id`, `id_user`, `title`, `description`, `image`, `created_at`, `status`) VALUES
(1, 1, 'Тирамису', 'Тирамису – это изысканный итальянский десерт, который завоевал популярность во всем мире. Этот нежный и ароматный десерт обладает неповторимым вкусом, сочетающим кремовую маскарпоне с согревающим ароматом кофе и шоколадом. ', 'img/recept1.png', '2025-02-15 09:05:44', 'готов'),
(2, 1, 'Рецепт 2', 'Рецепт 2', 'img/a89535e61cf63e7c3233ce77ed19d63fcc076fea.jpg', '2025-02-15 09:35:55', 'новый');

-- --------------------------------------------------------

--
-- Структура таблицы `team_conditers`
--
-- Создание: Окт 02 2025 г., 08:24
--

DROP TABLE IF EXISTS `team_conditers`;
CREATE TABLE `team_conditers` (
  `id` int NOT NULL,
  `fio` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(2000) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `team_conditers`
--

INSERT INTO `team_conditers` (`id`, `fio`, `image`, `description`) VALUES
(1, 'Сладкоежкина Татьяна Сергеевна', 'img/woman1.png', 'Сладкоежкина Татьяна Сергеевна — мастер сладкого творчества, которая превращает обычные ингредиенты в настоящие произведения искусства. С детства увлеченная кондитерским искусством, Татьяна создает уникальные десерты, каждый из которых насыщен вкусом и любовью.\r\nЕе сладости не только радуют глаз, но и восхищают своим неповторимым вкусом. Вдохновленная природой и искусством, она экспериментирует с новыми рецептами и сочетаниями, чтобы каждый клиент мог насладиться эксклюзивной сладостью.\r\nДоверьте свои сладкие мечты Татьяне, и она с радостью выполнит их с высоким мастерством и творческим подходом!');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--
-- Создание: Окт 02 2025 г., 15:00
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `fio` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(17) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rules` enum('user','admin','moderator','') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id_user`, `fio`, `login`, `phone`, `email`, `password`, `rules`) VALUES
(1, 'Петров Петр Петрович', 'petruha_5452', '89521065685', 'petruha@yandex.com', '123321', 'user'),
(2, 'Иванов Иван Иванович', 'ivanov', '89515780156', 'ivanov@mail.ru', 'admin25', 'admin'),
(3, 'Семёнов Семён Семёнович', 'semenov', '89521065685', 'semenov@mail.ru', 'moderator1', 'moderator'),
(4, 'Васильев Виталий Владимирович', 'vasliev', '89805307556', 'vita@mail.ru', '123321', 'user'),
(5, 'test_user', 'test_user', '89548978566', 'test_user@mail.ru', '123321', 'user'),
(6, 'Петров Петр Петрович', 'petruha_5452', '9521065685', 'petruha@yandex.com', '$2y$10$f1pC9Xo7hXjKbfATGT0Jou72DBbKzWIp7v13hha0CDh', 'user'),
(7, 'Петров Петр Петрович', 'petruha_5452', '89521065685', 'petruha@yandex.com', '$2y$10$.JgJ.IvHU/WaL/zXHg9vROSYtpWHAVV0JbU.AB6ADrO', 'user'),
(8, 'Тест', 'test', '8955', 'test@mail.ru', '$2y$10$.J7jBHDeukTfvo7WTzvPeOZOaBJxjtGIfPOTQt1k/k0', 'user');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `actions`
--
ALTER TABLE `actions`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `cakes_gallery`
--
ALTER TABLE `cakes_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `cake_orders`
--
ALTER TABLE `cake_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fio` (`id_user`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Индексы таблицы `category_cakes`
--
ALTER TABLE `category_cakes`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `category_tovars`
--
ALTER TABLE `category_tovars`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `desert_gallery`
--
ALTER TABLE `desert_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `katalog`
--
ALTER TABLE `katalog`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_category` (`id_category`);

--
-- Индексы таблицы `new`
--
ALTER TABLE `new`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Индексы таблицы `otziv`
--
ALTER TABLE `otziv`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `podarki_gallery`
--
ALTER TABLE `podarki_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `team_conditers`
--
ALTER TABLE `team_conditers`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_role` (`rules`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `actions`
--
ALTER TABLE `actions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `cakes_gallery`
--
ALTER TABLE `cakes_gallery`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `cake_orders`
--
ALTER TABLE `cake_orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `cards`
--
ALTER TABLE `cards`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `category_cakes`
--
ALTER TABLE `category_cakes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `category_tovars`
--
ALTER TABLE `category_tovars`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `desert_gallery`
--
ALTER TABLE `desert_gallery`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `katalog`
--
ALTER TABLE `katalog`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `new`
--
ALTER TABLE `new`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `otziv`
--
ALTER TABLE `otziv`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `podarki_gallery`
--
ALTER TABLE `podarki_gallery`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `team_conditers`
--
ALTER TABLE `team_conditers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cake_orders`
--
ALTER TABLE `cake_orders`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `katalog`
--
ALTER TABLE `katalog`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`id_category`) REFERENCES `category_tovars` (`id`);

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `otziv`
--
ALTER TABLE `otziv`
  ADD CONSTRAINT `otziv_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Ограничения внешнего ключа таблицы `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
