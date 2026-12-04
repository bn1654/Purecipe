-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: db:3306
-- Время создания: Дек 02 2026 г., 17:33
-- Версия сервера: 8.4.13
-- Версия PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `recipe_project`
--

-- --------------------------------------------------------

--
-- Структура таблицы `category`
--

CREATE TABLE `category` (
  `categoryID` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `commentary`
--

CREATE TABLE `commentary` (
  `commentaryID` int NOT NULL,
  `author` int NOT NULL,
  `recipe` int NOT NULL,
  `publish_date` date NOT NULL,
  `text` text NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `commentary_report`
--

CREATE TABLE `commentary_report` (
  `reportID` int NOT NULL,
  `commentary` int NOT NULL,
  `author` int NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` int NOT NULL,
  `report_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `commentary_status`
--

CREATE TABLE `commentary_status` (
  `statusID` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `likes` (голоса за рецепты, составной PK)
--

CREATE TABLE `likes` (
  `user_id` int NOT NULL,
  `recipe_id` int NOT NULL,
  `is_like` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `commentary_likes` (голоса за комментарии, составной PK)
--

CREATE TABLE `commentary_likes` (
  `user_id` int NOT NULL,
  `commentary_id` int NOT NULL,
  `is_like` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `image`
--

CREATE TABLE `image` (
  `imageID` int NOT NULL,
  `path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `ingredient`
--

CREATE TABLE `ingredient` (
  `ingID` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `default_unt` int DEFAULT NULL,
  `carbohyds` int DEFAULT NULL,
  `lipids` int DEFAULT NULL,
  `proteins` int DEFAULT NULL,
  `calories` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `note`
--

CREATE TABLE `note` (
  `noteID` int NOT NULL,
  `text` text,
  `recipeID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `recipe`
--

CREATE TABLE `recipe` (
  `recipeID` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `authorID` int NOT NULL,
  `creation_date` date NOT NULL,
  `cooking_time` int DEFAULT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `recipe_category`
--

CREATE TABLE `recipe_category` (
  `rec_categoryID` int NOT NULL,
  `category` int NOT NULL,
  `recipe` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `recipe_image`
--

CREATE TABLE `recipe_image` (
  `rec_imageID` int NOT NULL,
  `image` int NOT NULL,
  `recipe` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `recipe_ingredient`
--

CREATE TABLE `recipe_ingredient` (
  `rec_ingredientID` int NOT NULL,
  `ingredient` int NOT NULL,
  `recipe` int NOT NULL,
  `qount` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `recipe_report`
--

CREATE TABLE `recipe_report` (
  `reportID` int NOT NULL,
  `recipe` int NOT NULL,
  `author` int NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` int NOT NULL,
  `report_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `recipe_status`
--

CREATE TABLE `recipe_status` (
  `statusID` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `report_status`
--

CREATE TABLE `report_status` (
  `statusID` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `role`
--

CREATE TABLE `role` (
  `roleID` int NOT NULL,
  `name` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `step`
--

CREATE TABLE `step` (
  `stepID` int NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `step_image` int DEFAULT NULL,
  `recipeID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `unit`
--

CREATE TABLE `unit` (
  `unitID` int NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `userID` int NOT NULL,
  `username` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `avatarID` int DEFAULT NULL,
  `registration_date` date NOT NULL,
  `password` varchar(255) NOT NULL,
  `login` varchar(50) NOT NULL,
  `roleID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`categoryID`);

--
-- Индексы таблицы `commentary`
--
ALTER TABLE `commentary`
  ADD PRIMARY KEY (`commentaryID`),
  ADD KEY `fk_commentary_author` (`author`),
  ADD KEY `fk_commentary_recipe` (`recipe`),
  ADD KEY `fk_commentary_status` (`status`);

--
-- Индексы таблицы `commentary_report`
--
ALTER TABLE `commentary_report`
  ADD PRIMARY KEY (`reportID`),
  ADD KEY `fk_comm_report_commentary` (`commentary`),
  ADD KEY `fk_comm_report_author` (`author`),
  ADD KEY `fk_comm_report_status` (`status`);

--
-- Индексы таблицы `commentary_status`
--
ALTER TABLE `commentary_status`
  ADD PRIMARY KEY (`statusID`);

--
-- Индексы таблицы `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`user_id`,`recipe_id`),
  ADD KEY `fk_likes_recipe` (`recipe_id`);

--
-- Индексы таблицы `commentary_likes`
--
ALTER TABLE `commentary_likes`
  ADD PRIMARY KEY (`user_id`,`commentary_id`),
  ADD KEY `fk_comm_like_commentary` (`commentary_id`);

--
-- Индексы таблицы `image`
--
ALTER TABLE `image`
  ADD PRIMARY KEY (`imageID`);

--
-- Индексы таблицы `ingredient`
--
ALTER TABLE `ingredient`
  ADD PRIMARY KEY (`ingID`),
  ADD KEY `fk_ingredient_unit` (`default_unt`);

--
-- Индексы таблицы `note`
--
ALTER TABLE `note`
  ADD PRIMARY KEY (`noteID`),
  ADD KEY `fk_note_recipe` (`recipeID`);

--
-- Индексы таблицы `recipe`
--
ALTER TABLE `recipe`
  ADD PRIMARY KEY (`recipeID`),
  ADD KEY `fk_recipe_author` (`authorID`),
  ADD KEY `fk_recipe_status` (`status`);

--
-- Индексы таблицы `recipe_category`
--
ALTER TABLE `recipe_category`
  ADD PRIMARY KEY (`rec_categoryID`),
  ADD UNIQUE KEY `unique_recipe_category` (`recipe`,`category`),
  ADD KEY `fk_rec_cat_category` (`category`);

--
-- Индексы таблицы `recipe_image`
--
ALTER TABLE `recipe_image`
  ADD PRIMARY KEY (`rec_imageID`),
  ADD UNIQUE KEY `uq_recipe_image_image` (`image`),
  ADD KEY `fk_recipe_image_recipe` (`recipe`);

--
-- Индексы таблицы `recipe_ingredient`
--
ALTER TABLE `recipe_ingredient`
  ADD PRIMARY KEY (`rec_ingredientID`),
  ADD UNIQUE KEY `unique_recipe_ingredient` (`recipe`,`ingredient`),
  ADD KEY `fk_rec_ing_ingredient` (`ingredient`);

--
-- Индексы таблицы `recipe_report`
--
ALTER TABLE `recipe_report`
  ADD PRIMARY KEY (`reportID`),
  ADD KEY `fk_recipe_report_recipe` (`recipe`),
  ADD KEY `fk_recipe_report_author` (`author`),
  ADD KEY `fk_recipe_report_status` (`status`);

--
-- Индексы таблицы `recipe_status`
--
ALTER TABLE `recipe_status`
  ADD PRIMARY KEY (`statusID`);

--
-- Индексы таблицы `report_status`
--
ALTER TABLE `report_status`
  ADD PRIMARY KEY (`statusID`);

--
-- Индексы таблицы `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`roleID`);

--
-- Индексы таблицы `step`
--
ALTER TABLE `step`
  ADD PRIMARY KEY (`stepID`),
  ADD UNIQUE KEY `step_image` (`step_image`),
  ADD KEY `fk_step_recipe` (`recipeID`);

--
-- Индексы таблицы `unit`
--
ALTER TABLE `unit`
  ADD PRIMARY KEY (`unitID`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `login` (`login`),
  ADD KEY `fk_user_role` (`roleID`),
  ADD KEY `fk_user_avatar` (`avatarID`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `category`
--
ALTER TABLE `category`
  MODIFY `categoryID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `commentary`
--
ALTER TABLE `commentary`
  MODIFY `commentaryID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `commentary_report`
--
ALTER TABLE `commentary_report`
  MODIFY `reportID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `commentary_status`
--
ALTER TABLE `commentary_status`
  MODIFY `statusID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `image`
--
ALTER TABLE `image`
  MODIFY `imageID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `ingredient`
--
ALTER TABLE `ingredient`
  MODIFY `ingID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `note`
--
ALTER TABLE `note`
  MODIFY `noteID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `recipe`
--
ALTER TABLE `recipe`
  MODIFY `recipeID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `recipe_category`
--
ALTER TABLE `recipe_category`
  MODIFY `rec_categoryID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `recipe_image`
--
ALTER TABLE `recipe_image`
  MODIFY `rec_imageID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `recipe_ingredient`
--
ALTER TABLE `recipe_ingredient`
  MODIFY `rec_ingredientID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `recipe_report`
--
ALTER TABLE `recipe_report`
  MODIFY `reportID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `recipe_status`
--
ALTER TABLE `recipe_status`
  MODIFY `statusID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `report_status`
--
ALTER TABLE `report_status`
  MODIFY `statusID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `role`
--
ALTER TABLE `role`
  MODIFY `roleID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `step`
--
ALTER TABLE `step`
  MODIFY `stepID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `unit`
--
ALTER TABLE `unit`
  MODIFY `unitID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `userID` int NOT NULL AUTO_INCREMENT;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `commentary`
--
ALTER TABLE `commentary`
  ADD CONSTRAINT `fk_commentary_author` FOREIGN KEY (`author`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `fk_commentary_recipe` FOREIGN KEY (`recipe`) REFERENCES `recipe` (`recipeID`),
  ADD CONSTRAINT `fk_commentary_status` FOREIGN KEY (`status`) REFERENCES `commentary_status` (`statusID`);

--
-- Ограничения внешнего ключа таблицы `commentary_likes`
--
ALTER TABLE `commentary_likes`
  ADD CONSTRAINT `fk_comm_like_commentary` FOREIGN KEY (`commentary_id`) REFERENCES `commentary` (`commentaryID`),
  ADD CONSTRAINT `fk_comm_like_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`userID`);

--
-- Ограничения внешнего ключа таблицы `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `fk_likes_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipe` (`recipeID`),
  ADD CONSTRAINT `fk_likes_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`userID`);

--
-- Ограничения внешнего ключа таблицы `commentary_report`
--
ALTER TABLE `commentary_report`
  ADD CONSTRAINT `fk_comm_report_author` FOREIGN KEY (`author`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `fk_comm_report_commentary` FOREIGN KEY (`commentary`) REFERENCES `commentary` (`commentaryID`),
  ADD CONSTRAINT `fk_comm_report_status` FOREIGN KEY (`status`) REFERENCES `report_status` (`statusID`);

--
-- Ограничения внешнего ключа таблицы `ingredient`
--
ALTER TABLE `ingredient`
  ADD CONSTRAINT `fk_ingredient_unit` FOREIGN KEY (`default_unt`) REFERENCES `unit` (`unitID`);

--
-- Ограничения внешнего ключа таблицы `note`
--
ALTER TABLE `note`
  ADD CONSTRAINT `fk_note_recipe` FOREIGN KEY (`recipeID`) REFERENCES `recipe` (`recipeID`);

--
-- Ограничения внешнего ключа таблицы `recipe`
--
ALTER TABLE `recipe`
  ADD CONSTRAINT `fk_recipe_author` FOREIGN KEY (`authorID`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `fk_recipe_status` FOREIGN KEY (`status`) REFERENCES `recipe_status` (`statusID`);

--
-- Ограничения внешнего ключа таблицы `recipe_category`
--
ALTER TABLE `recipe_category`
  ADD CONSTRAINT `fk_rec_cat_category` FOREIGN KEY (`category`) REFERENCES `category` (`categoryID`),
  ADD CONSTRAINT `fk_rec_cat_recipe` FOREIGN KEY (`recipe`) REFERENCES `recipe` (`recipeID`);

--
-- Ограничения внешнего ключа таблицы `recipe_image`
--
ALTER TABLE `recipe_image`
  ADD CONSTRAINT `fk_recipe_image_image` FOREIGN KEY (`image`) REFERENCES `image` (`imageID`),
  ADD CONSTRAINT `fk_recipe_image_recipe` FOREIGN KEY (`recipe`) REFERENCES `recipe` (`recipeID`);

--
-- Ограничения внешнего ключа таблицы `recipe_ingredient`
--
ALTER TABLE `recipe_ingredient`
  ADD CONSTRAINT `fk_rec_ing_ingredient` FOREIGN KEY (`ingredient`) REFERENCES `ingredient` (`ingID`),
  ADD CONSTRAINT `fk_rec_ing_recipe` FOREIGN KEY (`recipe`) REFERENCES `recipe` (`recipeID`);

--
-- Ограничения внешнего ключа таблицы `recipe_report`
--
ALTER TABLE `recipe_report`
  ADD CONSTRAINT `fk_recipe_report_author` FOREIGN KEY (`author`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `fk_recipe_report_recipe` FOREIGN KEY (`recipe`) REFERENCES `recipe` (`recipeID`),
  ADD CONSTRAINT `fk_recipe_report_status` FOREIGN KEY (`status`) REFERENCES `report_status` (`statusID`);

--
-- Ограничения внешнего ключа таблицы `step`
--
ALTER TABLE `step`
  ADD CONSTRAINT `fk_step_image` FOREIGN KEY (`step_image`) REFERENCES `image` (`imageID`),
  ADD CONSTRAINT `fk_step_recipe` FOREIGN KEY (`recipeID`) REFERENCES `recipe` (`recipeID`);

--
-- Ограничения внешнего ключа таблицы `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `fk_user_avatar` FOREIGN KEY (`avatarID`) REFERENCES `image` (`imageID`),
  ADD CONSTRAINT `fk_user_role` FOREIGN KEY (`roleID`) REFERENCES `role` (`roleID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
