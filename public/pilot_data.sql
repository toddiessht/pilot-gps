-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0
-- Время создания: Мар 17 2026 г., 17:00
-- Версия сервера: 8.0.41
-- Версия PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `pilot_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `pilot_data`
--

CREATE TABLE `pilot_data` (
  `id` int NOT NULL,
  `object_name` varchar(50) DEFAULT NULL,
  `imei` varchar(20) DEFAULT NULL,
  `speed` int DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `altitude` int DEFAULT NULL,
  `satellites` int DEFAULT NULL,
  `direction` int DEFAULT NULL,
  `mileage` int DEFAULT NULL,
  `data_time` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `pilot_data`
--

INSERT INTO `pilot_data` (`id`, `object_name`, `imei`, `speed`, `latitude`, `longitude`, `altitude`, `satellites`, `direction`, `mileage`, `data_time`, `created_at`) VALUES
(72, 'TSLD-40', '863719065151236_2', 0, -33.47371800, -70.77049000, 468, 19, 140, 17060, '2026-03-17 16:37:56', '2026-03-17 13:47:24');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `pilot_data`
--
ALTER TABLE `pilot_data`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `pilot_data`
--
ALTER TABLE `pilot_data`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
