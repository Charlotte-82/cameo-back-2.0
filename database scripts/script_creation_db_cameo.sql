CREATE SCHEMA IF NOT EXISTS `neso0983_cameo_db2` DEFAULT CHARACTER SET utf8 ;
USE `neso0983_cameo_db2` ;

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`PRODUCT` (
  `id_product` INT NOT NULL AUTO_INCREMENT,
  `product_name` VARCHAR(150) NOT NULL UNIQUE,
  `product_price` DECIMAL(5,2) NOT NULL,
  `product_photo_filename` VARCHAR(150) NULL,
  `product_ingredients` VARCHAR(250) NULL,
  `product_type` ENUM('gateau-entier','gateau-part', 'boissons-chaudes', 'boissons-froides', 'thes-verts', 'thes-noirs', 'infusions', 'rooibos', 'goodies', 'sachet', 'glaces') NOT NULL,
  PRIMARY KEY (`id_product`));

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`CLIENT` (
  `id_client` INT NOT NULL AUTO_INCREMENT,
  `client_firstname` VARCHAR(150) NOT NULL,
  `client_lastname` VARCHAR(150) NOT NULL,
  `client_mail` VARCHAR(150) NOT NULL UNIQUE,
  `client_telephone` VARCHAR(50) NULL,
  `client_newsletter_agreement` TINYINT(1) DEFAULT 0,
  `client_password` VARCHAR(150) NOT NULL,
  `product_id` INT NULL,
  PRIMARY KEY (`id_client`),
  CONSTRAINT `fk_client_product`
    FOREIGN KEY (`product_id`)
    REFERENCES `neso0983_cameo_db2`.`PRODUCT` (`id_product`)
    ON DELETE SET NULL
    ON UPDATE CASCADE);

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`ARTICLE` (
  `id_article` INT NOT NULL AUTO_INCREMENT,
  `article_title` VARCHAR(250) NOT NULL UNIQUE,
  `article_content` TEXT NOT NULL,
  `article_author` VARCHAR(150) NOT NULL,
  `article_date` DATETIME NOT NULL,
  PRIMARY KEY (`id_article`));

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`ACTIVITY` (
  `id_activity` INT NOT NULL AUTO_INCREMENT,
  `activity_title` VARCHAR(150) NOT NULL,
  `activity_type` ENUM('event','workshop') NOT NULL,
  `activity_start` DATETIME NOT NULL,
  `activity_end` DATETIME NOT NULL,
  `activity_places` INT NULL,
  `activity_price` DECIMAL(5,2) NOT NULL,
  `activity_description` TEXT NOT NULL,
  `activity_contributor` VARCHAR(150) NULL,
  `activity_featured` BOOLEAN DEFAULT FALSE,
  PRIMARY KEY (`id_activity`));

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`COLLECTION` (
  `id_collection` INT NOT NULL AUTO_INCREMENT,
  `collection_name` VARCHAR(45) NOT NULL UNIQUE,
  PRIMARY KEY (`id_collection`));

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`COMMENT` (
  `id_comment` INT NOT NULL AUTO_INCREMENT,
  `comment_content` VARCHAR(250) NOT NULL,
  `comment_date` DATETIME NOT NULL,
  `client_id` INT NULL,
  `article_id` INT NOT NULL,
  PRIMARY KEY (`id_comment`),
  CONSTRAINT `fk_comment_client`
    FOREIGN KEY (`client_id`)
    REFERENCES `neso0983_cameo_db2`.`CLIENT` (`id_client`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_comment_article`
    FOREIGN KEY (`article_id`)
    REFERENCES `neso0983_cameo_db2`.`ARTICLE` (`id_article`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION);

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`contain` (
  `product_id` INT NOT NULL,
  `collection_id` INT NOT NULL,
  PRIMARY KEY (`product_id`, `collection_id`),
  CONSTRAINT `fk_contain_product`
    FOREIGN KEY (`product_id`)
    REFERENCES `neso0983_cameo_db2`.`PRODUCT` (`id_product`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_contain_collection`
    FOREIGN KEY (`collection_id`)
    REFERENCES `neso0983_cameo_db2`.`COLLECTION` (`id_collection`)
    ON DELETE CASCADE
    ON UPDATE CASCADE);

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`booking` (
  `client_id` INT NOT NULL,
  `activity_id` INT NOT NULL,
  `places_reserved` INT NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`client_id`, `activity_id`),
  CONSTRAINT `fk_book_client`
    FOREIGN KEY (`client_id`)
    REFERENCES `neso0983_cameo_db2`.`CLIENT` (`id_client`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_book_activity`
    FOREIGN KEY (`activity_id`)
    REFERENCES `neso0983_cameo_db2`.`ACTIVITY` (`id_activity`)
    ON DELETE CASCADE
    ON UPDATE CASCADE);

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`media` (
    `id_media` INT PRIMARY KEY AUTO_INCREMENT,
    `image_name` VARCHAR(100),
    `image_url` VARCHAR(255),
    `image_featured` BOOLEAN DEFAULT FALSE,
    `image_weekly` BOOLEAN DEFAULT FALSE,
    `youtube_url` VARCHAR(255));

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`weekly` (
      `id_weekly` INT(1) PRIMARY KEY, 
      `weekly_name` VARCHAR(150), 
      `weekly_price` DECIMAL(5.2), 
      `weekly_filmtitle` VARCHAR(255), 
      `weekly_filmreal` VARCHAR(255), 
      `weekly_filmdate` VARCHAR(50));

CREATE TABLE IF NOT EXISTS `neso0983_cameo_db2`.`admin` (`id` INT NOT NULL AUTO_INCREMENT, `name` VARCHAR(20) NOT NULL, `password` VARCHAR(255) NOT NULL, PRIMARY KEY (`id`));

INSERT INTO `neso0983_cameo_db2`.`admin` (`id`, `name`, `password`) VALUES
(1, 'admin', '$2y$10$vd7xZ5W6IZh24p0FAmgwgeK3MqbNBbt6.lhPZQZY4RgEsf20I1X9q');