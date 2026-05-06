-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:33532
-- Время создания: Май 05 2026 г., 15:18
-- Версия сервера: 5.7.39
-- Версия PHP: 8.0.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `green_haven`
--

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `plant_id` int(10) UNSIGNED NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `customer_phone` varchar(30) NOT NULL,
  `customer_email` varchar(190) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT '1',
  `comment` text,
  `status` enum('new','processing','done','cancelled') NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `plant_id`, `customer_name`, `customer_phone`, `customer_email`, `quantity`, `comment`, `status`, `created_at`) VALUES
(1, 2, 2, 'Ангелина', '89872530419', 'adminka@w.re', 1, '', 'new', '2026-05-05 12:09:52');

-- --------------------------------------------------------

--
-- Структура таблицы `plants`
--

CREATE TABLE `plants` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `light` varchar(100) NOT NULL,
  `watering` varchar(100) NOT NULL,
  `difficulty` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `plants`
--

INSERT INTO `plants` (`id`, `title`, `description`, `light`, `watering`, `difficulty`, `price`, `image`, `is_active`, `created_at`) VALUES
(1, 'Monstera Deliciosa', 'Эффектное растение с крупными резными листьями. Быстро растёт и легко адаптируется к домашним условиям.', 'рассеянный', 'умеренный', 'лёгкая', '2490.00', 'assets/img/Rectangle 157.png', 1, '2026-05-05 11:46:45'),
(2, 'Snake Plant', 'Практически неубиваемое растение. Подходит тем, кто забывает поливать.', 'любой', 'редкий', 'очень лёгкая', '1790.00', 'assets/img/Rectangle 159.png', 1, '2026-05-05 11:46:45'),
(3, 'Fiddle Leaf Fig', 'Стильное растение с крупными листьями, которое часто используют в интерьерах.', 'яркий', 'регулярный', 'средняя', '3290.00', 'assets/img/Rectangle 160.png', 1, '2026-05-05 11:46:45'),
(4, 'Golden Pothos', 'Идеален для подвесных кашпо. Быстро растёт и очищает воздух.', 'любой', 'умеренный', 'лёгкая', '1490.00', 'assets/img/Rectangle 163.png', 1, '2026-05-05 11:46:45');

-- --------------------------------------------------------

--
-- Структура таблицы `questions`
--

CREATE TABLE `questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','answered','closed') NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `questions`
--

INSERT INTO `questions` (`id`, `user_id`, `name`, `email`, `message`, `status`, `created_at`) VALUES
(1, NULL, 'ффф ффф фф', 'angelina.makarova05@mail.ru', 'sdfdd', 'new', '2026-05-05 11:47:14'),
(2, 2, 'Ангелина', 'adminka@w.re', 'srgfdgfv', 'new', '2026-05-05 12:10:04');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `is_admin`, `created_at`) VALUES
(1, 'Администратор', 'admin@greenhaven.local', '$2y$12$InG1OA6IRh.uMaZtciTK4OfE5XlJwd7oqGvFxu0o1xf8vsN/gp/Qy', 1, '2026-05-05 11:46:45'),
(2, 'Ангелина', 'adminka@w.re', '$2y$10$fnj2sv7KaZhD3Bdj.VCGVeF.UHaN2ZZJULvkr7egxDOFuT4.bpCHO', 0, '2026-05-05 12:09:37');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`),
  ADD KEY `fk_orders_plant` (`plant_id`);

--
-- Индексы таблицы `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `title` (`title`);

--
-- Индексы таблицы `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_questions_user` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `plants`
--
ALTER TABLE `plants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_plant` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`),
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `fk_questions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
