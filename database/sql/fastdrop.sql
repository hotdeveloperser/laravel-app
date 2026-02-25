-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 25 2026 г., 18:58
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `fastdrop`
--

-- --------------------------------------------------------

--
-- Структура таблицы `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `country` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `street` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `house` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lat` float DEFAULT NULL,
  `lng` float DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `country`, `city`, `street`, `house`, `lat`, `lng`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ukraine', 'Kyiv', 'Хрещатик', '10', NULL, NULL, NULL, NULL),
(2, 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-02 16:40:28', '2026-02-02 16:40:28'),
(3, 1, 'Украина', 'Миколаїв', 'Садова вулиця', '15', NULL, NULL, '2026-02-03 00:12:58', '2026-02-03 00:12:58'),
(4, 1, 'Украина', 'Миколаїв', 'Садова вулиця', '15', NULL, NULL, '2026-02-04 07:29:31', '2026-02-04 07:29:31'),
(5, 1, 'Украина', 'Миколаїв', 'Садова вулиця', '15', NULL, NULL, '2026-02-04 07:38:11', '2026-02-04 07:38:11'),
(6, 1, 'Украина', 'Миколаїв', 'Садова вулиця', '15', NULL, NULL, '2026-02-04 08:32:34', '2026-02-04 08:32:34'),
(7, 1, 'Украина', 'Миколаїв', 'Садова вулиця', '15', NULL, NULL, '2026-02-10 11:27:00', '2026-02-10 11:27:00'),
(8, 1, 'Німечина', 'мюнхен', 'Крайтмайрштрассе', '7', NULL, NULL, '2026-02-13 17:39:19', '2026-02-13 17:39:19'),
(10, 8, 'Украина', 'Одесса', 'Дерибасовская', '13', NULL, NULL, '2026-02-21 22:27:37', '2026-02-21 22:27:37'),
(11, 1, 'Украина', 'Одесса', 'Дерибасовская', '15', NULL, NULL, '2026-02-21 22:28:56', '2026-02-21 22:28:56'),
(12, 1, 'Украина', 'Одесса', 'Дерибасовская', '12', NULL, NULL, '2026-02-21 22:35:16', '2026-02-21 22:35:16');

-- --------------------------------------------------------

--
-- Структура таблицы `bas_sync`
--

CREATE TABLE `bas_sync` (
  `id` int NOT NULL,
  `entity_type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `entity_id` int DEFAULT NULL,
  `bas_guid` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `synced_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `bas_sync`
--

INSERT INTO `bas_sync` (`id`, `entity_type`, `entity_id`, `bas_guid`, `synced_at`) VALUES
(1, 'order', 1, 'BAS-ORDER-001', '2026-01-19 10:43:10'),
(2, 'payment', 1, 'BAS-PAYMENT-001', '2026-01-19 10:43:10');

-- --------------------------------------------------------

--
-- Структура таблицы `couriers`
--

CREATE TABLE `couriers` (
  `user_id` bigint UNSIGNED NOT NULL,
  `transport` enum('bike','car','foot') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_online` tinyint(1) DEFAULT '0',
  `rating` float DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `couriers`
--

INSERT INTO `couriers` (`user_id`, `transport`, `is_online`, `rating`, `created_at`, `updated_at`) VALUES
(2, 'bike', 1, 4.8, NULL, NULL),
(7, 'car', 1, 5, '2026-02-03 06:04:54', '2026-02-24 17:37:42'),
(10, 'foot', 0, 5, '2026-02-13 14:48:53', '2026-02-13 14:48:53'),
(11, 'bike', 0, 5, '2026-02-13 14:46:50', '2026-02-13 14:46:50');

-- --------------------------------------------------------

--
-- Структура таблицы `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_02_01_190438_create_support_requests_table', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `restaurant_id` bigint UNSIGNED NOT NULL,
  `courier_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('new','paid','cooking','in_delivery','done','cancelled') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'new',
  `total_price` decimal(10,2) DEFAULT NULL,
  `address_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `client_id`, `restaurant_id`, `courier_id`, `status`, `total_price`, `address_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 'new', '430.00', NULL, '2026-01-19 10:41:41', '2026-02-22 21:33:42'),
(2, 1, 1, NULL, 'new', '210.00', 5, '2026-02-04 07:38:11', '2026-02-22 21:33:42'),
(3, 1, 1, NULL, 'new', '210.00', 6, '2026-02-04 08:32:34', '2026-02-22 21:33:42'),
(4, 1, 1, NULL, 'done', '390.00', 7, '2026-02-10 11:27:00', '2026-02-22 21:33:42'),
(5, 1, 1, NULL, 'done', '180.00', 8, '2026-02-13 17:39:19', '2026-02-22 21:33:42'),
(6, 1, 1, NULL, 'done', '420.00', 9, '2026-02-13 17:41:40', '2026-02-22 21:33:42'),
(7, 8, 1, NULL, 'in_delivery', '420.00', 10, '2026-02-21 22:27:37', '2026-02-24 17:38:26'),
(8, 1, 1, NULL, 'in_delivery', '220.00', 11, '2026-02-21 22:28:56', '2026-02-24 17:38:24'),
(9, 1, 1, NULL, 'in_delivery', '210.00', 12, '2026-02-21 22:35:16', '2026-02-24 17:38:19');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '180.00', '2026-02-04 08:31:42', '2026-02-04 08:31:42'),
(2, 1, 2, 1, '210.00', '2026-02-04 08:31:42', '2026-02-04 08:31:42'),
(3, 1, 3, 1, '40.00', '2026-02-04 08:31:42', '2026-02-04 08:31:42'),
(4, 3, 2, 1, '210.00', '2026-02-04 05:32:34', '2026-02-04 05:32:34'),
(5, 4, 2, 1, '210.00', '2026-02-10 08:27:00', '2026-02-10 08:27:00'),
(6, 4, 1, 1, '180.00', '2026-02-10 08:27:00', '2026-02-10 08:27:00'),
(7, 5, 1, 1, '180.00', '2026-02-13 14:39:19', '2026-02-13 14:39:19'),
(8, 6, 2, 2, '210.00', '2026-02-13 14:41:40', '2026-02-13 14:41:40'),
(9, 7, 2, 2, '210.00', '2026-02-21 19:27:37', '2026-02-21 19:27:37'),
(10, 8, 1, 1, '180.00', '2026-02-21 19:28:56', '2026-02-21 19:28:56'),
(11, 8, 3, 1, '40.00', '2026-02-21 19:28:56', '2026-02-21 19:28:56'),
(12, 9, 2, 1, '210.00', '2026-02-21 19:35:16', '2026-02-21 19:35:16');

-- --------------------------------------------------------

--
-- Структура таблицы `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','paid','failed') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `status`, `amount`, `created_at`, `updated_at`) VALUES
(1, 1, 'paid', '430.00', '2026-01-19 10:42:27', '2026-02-04 08:45:40'),
(2, 3, 'failed', '210.00', '2026-02-04 08:45:51', '2026-02-04 05:45:51'),
(3, 4, 'paid', '390.00', '2026-02-10 11:38:42', '2026-02-10 08:38:42'),
(4, 5, 'paid', '180.00', '2026-02-13 17:39:40', '2026-02-13 14:39:40');

-- --------------------------------------------------------

--
-- Структура таблицы `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `restaurant_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `restaurant_id`, `name`, `price`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 1, 'Піцца Маргарита', '180.00', 1, NULL, NULL),
(2, 1, 'Піцца Пепероні', '210.00', 1, NULL, NULL),
(3, 1, 'Кола 0.5л', '40.00', 1, NULL, NULL),
(5, 2, 'Філадельфія рол', '220.00', 1, '2026-02-23 09:00:58', '2026-02-23 09:00:58'),
(6, 2, 'Каліфорнія рол', '190.00', 1, '2026-02-23 09:00:58', '2026-02-23 09:00:58'),
(7, 2, 'Сет Самурай', '450.00', 1, '2026-02-23 09:00:58', '2026-02-23 09:00:58'),
(8, 3, 'Стейк Рібай', '380.00', 1, '2026-02-23 09:01:29', '2026-02-23 09:01:29'),
(9, 3, 'BBQ Ребра', '310.00', 1, '2026-02-23 09:01:29', '2026-02-23 09:01:29'),
(10, 3, 'Бургер Smoke', '210.00', 1, '2026-02-23 09:01:29', '2026-02-23 09:01:29'),
(11, 4, 'Цезар з куркою', '170.00', 1, '2026-02-23 09:01:54', '2026-02-23 09:01:54'),
(12, 4, 'Грецький салат', '150.00', 1, '2026-02-23 09:01:54', '2026-02-23 09:01:54'),
(13, 4, 'Боул з лососем', '230.00', 1, '2026-02-23 09:01:54', '2026-02-23 09:01:54');

-- --------------------------------------------------------

--
-- Структура таблицы `restaurants`
--

CREATE TABLE `restaurants` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `city` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `owner_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `restaurants`
--

INSERT INTO `restaurants` (`id`, `user_id`, `name`, `description`, `city`, `is_active`, `owner_id`, `created_at`, `updated_at`) VALUES
(1, 8, 'Pizza House', 'Італійська кухня', 'Kyiv', 1, NULL, NULL, '2026-02-23 06:06:00'),
(2, 3, 'Tokyo Roll', 'Японська кухня та суші', 'Mykolaiv', 1, NULL, '2026-02-23 08:58:45', '2026-02-23 08:58:45'),
(3, 4, 'BBQ Smoke', 'Американський гриль та стейки', 'Mykolaiv', 1, NULL, '2026-02-23 08:58:45', '2026-02-23 08:58:45'),
(4, 5, 'Fresh Salads', 'Здорове харчування та салати', 'Mykolaiv', 1, NULL, '2026-02-23 08:58:45', '2026-02-23 08:58:45');

-- --------------------------------------------------------

--
-- Структура таблицы `support_requests`
--

CREATE TABLE `support_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `support_requests`
--

INSERT INTO `support_requests` (`id`, `user_id`, `type`, `title`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 8, 'restaurant', 'Хочу додати заклад', 'Добрий день хочу открить заклад', 'approved', '2026-02-12 08:39:30', '2026-02-21 08:32:27'),
(2, 1, 'payment', 'Проблема с оплатой', 'Проблема с оплатой', 'rejected', '2026-02-21 20:07:08', '2026-02-25 07:43:02'),
(3, 1, 'payment', 'Проблема з опллатою', 'Проблема з опллатою', 'rejected', '2026-02-22 06:27:20', '2026-02-25 07:42:56'),
(4, 1, 'payment', 'Проблема з опллатою', 'Проблема з опллатою', 'approved', '2026-02-22 06:30:00', '2026-02-25 07:42:50');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('client','courier','restaurant','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Щербина Сергій', 'hotdeveloper.ks@gmail.com', NULL, '$2y$12$vrFxJ7B87prhy2S57riP7OA6j6X4ADMXJIoj8Fzv74YJhzf2tDhxy', 'xtxcioZIs0dvx1JUniilrVyG1prcTzPnrnZoguNSaBBUn0m2oIK03PPQeVrx', '2026-02-02 20:05:33', '2026-02-25 11:31:12', 'client'),
(6, 'Test Client', 'client@test.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2026-02-03 08:41:49', '2026-02-03 08:41:49', 'client'),
(7, 'Test Courier', 'couriers@test.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'I4iLp9B5KwkKDSW6JLspyJYjZAVJdUDwK8NCtqCAWqdNO0WeOTW2bsCQ5R26', '2026-02-03 08:41:49', '2026-02-03 08:41:49', 'courier'),
(8, 'Test Restaurant', 'restaurant@test.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tMAD3xcbl1TCJUrDZL70kKx0kK8q1QZ6anZjPip8oO5HJmD8UOLnbrZSSzWC', '2026-02-03 08:41:49', '2026-02-03 08:41:49', 'restaurant'),
(9, 'Admin', 'admin@test.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'r0pC5lxad510FZuSjM69Or7iDIabG6d76E9zdG0WBZEVWaMdCnIjB5WopqCe', '2026-02-03 08:41:49', '2026-02-03 08:41:49', 'admin'),
(10, 'FOLL', 'olgviking00@gmail.com', NULL, '$2y$12$IRilNH4EI7LiCnQQ92.0Fuvu8fjJewcJguxwuSsEFEV6NQL7s7T0q', NULL, '2026-02-13 14:39:57', '2026-02-13 14:48:26', 'courier'),
(11, 'Ярослав', 'tipo_email@gmail.com', NULL, '$2y$12$4q77DCypyHL.dxr0Htr5pu/281fmT01wVma8.nj5.ADgFEjm3Ppxq', NULL, '2026-02-13 14:44:20', '2026-02-13 14:54:23', 'client'),
(12, 'Owner Tokyo Roll', 'tokyo@fastdrop.com', NULL, 'e10adc3949ba59abbe56e057f20f883e', NULL, '2026-02-23 09:17:16', '2026-02-23 09:17:16', 'restaurant'),
(13, 'Owner BBQ Smoke', 'bbq@fastdrop.com', NULL, 'e10adc3949ba59abbe56e057f20f883e', NULL, '2026-02-23 09:17:16', '2026-02-23 09:17:16', 'restaurant'),
(14, 'Owner Fresh Salads', 'salads@fastdrop.com', NULL, 'e10adc3949ba59abbe56e057f20f883e', NULL, '2026-02-23 09:17:16', '2026-02-23 09:17:16', 'restaurant');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `bas_sync`
--
ALTER TABLE `bas_sync`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `couriers`
--
ALTER TABLE `couriers`
  ADD PRIMARY KEY (`user_id`);

--
-- Индексы таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Индексы таблицы `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `restaurant_id` (`restaurant_id`),
  ADD KEY `courier_id` (`courier_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Индексы таблицы `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Индексы таблицы `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Индексы таблицы `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `support_requests`
--
ALTER TABLE `support_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_requests_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `bas_sync`
--
ALTER TABLE `bas_sync`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_courier` FOREIGN KEY (`courier_id`) REFERENCES `couriers` (`user_id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_restaurant` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `support_requests`
--
ALTER TABLE `support_requests`
  ADD CONSTRAINT `support_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
