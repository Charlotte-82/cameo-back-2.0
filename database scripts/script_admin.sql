CREATE TABLE IF NOT EXISTS `cameo_db`.`admin` (`id` INT NOT NULL AUTO_INCREMENT, `name` VARCHAR(20) NOT NULL, `password` VARCHAR(255) NOT NULL, PRIMARY KEY (`id`));

INSERT INTO `cameo_db`.`admin` (`id`, `name`, `password`) VALUES
(1, 'admin', '$2y$10$vd7xZ5W6IZh24p0FAmgwgeK3MqbNBbt6.lhPZQZY4RgEsf20I1X9q');