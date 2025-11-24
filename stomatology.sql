-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Ноя 18 2024 г., 17:05
-- Версия сервера: 10.4.27-MariaDB
-- Версия PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `stomatology`
--

-- --------------------------------------------------------

--
-- Структура таблицы `patient`
--

CREATE TABLE `patient` (
  `PatientCode` int(11) NOT NULL,
  `PatientSurname` varchar(40) NOT NULL,
  `PatientName` varchar(40) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Telefon` char(12) NOT NULL,
  `DateOfBirth` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `patient`
--

INSERT INTO `patient` (`PatientCode`, `PatientSurname`, `PatientName`, `Email`, `Telefon`, `DateOfBirth`) VALUES
(1, 'Иванов', 'Иван', 'ivanov@gmail.com', '+79161234567', '1980-01-15'),
(2, 'Петров', 'Петр', 'petrov@gmail.com', '+79162345678', '1985-02-20'),
(5, 'Сидоров', 'Сидор', 'sidorov@gmail.com', '+79163456789', '1990-03-25'),
(6, 'Кузнецова', 'Мария', 'kuznetsova@gmail.com', '+79164567890', '1992-04-10'),
(7, 'Смирнова', 'Елена', 'smirnova@gmail.com', '+79165678901', '1988-05-15'),
(8, 'Фёдоров', 'Алексей', 'fedorov@gmail.com', '+79166789012', '1995-06-20'),
(9, 'Попова', 'Анна', 'popova@gmail.com', '+79167890123', '1982-07-30'),
(10, 'Волков', 'Николай', 'volkov@gmail.com', '+79168901234', '1978-08-05'),
(11, 'Морозов', 'Дмитрий', 'morozov@gmail.com', '+79169012345', '1986-09-10'),
(12, 'Новикова', 'Ольга', 'novikova@gmail.com', '+79170123456', '1993-10-15'),
(13, 'Егоров', 'Андрей', 'egorov@gmail.com', '+79171234567', '1977-11-20'),
(14, 'Семенова', 'Виктория', 'semenova@gmail.com', '+79172345678', '1990-12-25'),
(15, 'Павлов', 'Игорь', 'pavlov@gmail.com', '+79173456789', '1984-01-30'),
(16, 'Голубева', 'Татьяна', 'golubeva@gmail.com', '+79174567890', '1989-02-15'),
(17, 'Михайлов', 'Сергей', 'mikhailov@gmail.com', '+79175678901', '1991-03-10');

-- --------------------------------------------------------

--
-- Структура таблицы `services`
--

CREATE TABLE `services` (
  `ServiceCode` int(11) NOT NULL,
  `PatientCode` int(11) NOT NULL,
  `ServiceName` varchar(30) NOT NULL,
  `ServiceTax` decimal(6,2) NOT NULL,
  `ServiceDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `services`
--

INSERT INTO `services` (`ServiceCode`, `PatientCode`, `ServiceName`, `ServiceTax`, `ServiceDate`) VALUES
(1, 1, 'Очищение зубов', '3000.00', '2024-01-10'),
(2, 2, 'Удаление зуба', '5000.00', '2024-02-15'),
(3, 5, 'Лечение кариеса', '4000.00', '2024-03-20'),
(4, 6, 'Протезирование', '9500.00', '2024-04-25'),
(5, 7, 'Фторирование', '2500.00', '2024-05-30'),
(6, 8, 'Имплантация', '9800.00', '2024-06-10'),
(7, 9, 'Отбеливание', '7000.00', '2024-07-15'),
(8, 10, 'Пломбирование', '3500.00', '2024-08-20'),
(9, 11, 'Удаление зубного камня', '2000.00', '2024-09-25'),
(10, 12, 'Установка брекетов', '9900.00', '2024-10-30'),
(11, 13, 'Лечение десен', '4500.00', '2024-11-10'),
(12, 14, 'Исправление прикуса', '9500.00', '2024-12-15'),
(13, 15, 'Восстановление зубов', '9500.00', '2024-01-20'),
(14, 16, 'Герметизация зубов', '5000.00', '2024-02-25'),
(15, 17, 'Полировка зубов', '1500.00', '2024-03-30'),
(16, 8, 'Лечение десен', '4500.00', '2024-10-30'),
(17, 1, 'Удаление зубного камня', '2000.00', '2024-10-30');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`PatientCode`);

--
-- Индексы таблицы `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`ServiceCode`),
  ADD KEY `PatientCode` (`PatientCode`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `patient`
--
ALTER TABLE `patient`
  MODIFY `PatientCode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `services`
--
ALTER TABLE `services`
  MODIFY `ServiceCode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`PatientCode`) REFERENCES `patient` (`PatientCode`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
