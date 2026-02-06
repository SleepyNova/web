CREATE TABLE `user` (
 `id` int unsigned NOT NULL AUTO_INCREMENT,
 `firstname` varchar(30) NOT NULL,
 `lastname` varchar(30) NOT NULL,
 PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
 
INSERT INTO `user` (`id`, `firstname`, `lastname`) VALUES
(1, 'John ', 'Fitzgerald '),
(2, 'Pongsatorn', 'Santhuenkeaw');