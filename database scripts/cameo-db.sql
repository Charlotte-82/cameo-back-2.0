-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 25 août 2025 à 14:16
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `cameo-db`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

DROP TABLE IF EXISTS `article`;
CREATE TABLE `article` (
  `id_article` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `author` varchar(50) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `boissons_chaudes`
--

DROP TABLE IF EXISTS `boissons_chaudes`;
CREATE TABLE `boissons_chaudes` (
  `id_boissonschaudes` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `price` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `boissons_chaudes`
--

INSERT INTO `boissons_chaudes` (`id_boissonschaudes`, `name`, `price`) VALUES
(5, 'Expresso', 1.50),
(6, 'Petit décaféiné', 1.60),
(7, 'Café allongé', 1.70),
(8, 'Grand café', 3.00),
(9, 'Cappuccino', 3.00),
(10, 'Thé (tasse)', 3.00),
(11, 'Thé (théière)', 4.00),
(12, 'Décaféiné allongé', 1.80),
(13, 'Grand décaféiné', 3.10),
(14, 'LatteMacchiato', 3.40),
(15, 'Chocolat chaud', 3.80),
(16, 'Chocolat chaud cannelle', 3.90),
(17, 'Chocolat Poulain (enfant)', 3.00),
(18, 'Chocolat chaud (végétal)', 3.90),
(19, 'Chocolat chaud cannelle (végétal)', 4.00);

-- --------------------------------------------------------

--
-- Structure de la table `boissons_froides`
--

DROP TABLE IF EXISTS `boissons_froides`;
CREATE TABLE `boissons_froides` (
  `id_boissonsfroides` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `price` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `boissons_froides`
--

INSERT INTO `boissons_froides` (`id_boissonsfroides`, `name`, `price`) VALUES
(2, 'Coca-cola', 3.60),
(3, 'Ice-Tea', 3.60),
(4, 'Eau minérale plate', 3.20),
(5, 'Perrier', 2.80),
(6, 'Limonade', 2.80),
(7, 'Jus de fruits bio', 3.00),
(8, `Sirop à l'eau`, 2.00),
(9, 'Café glacé', 3.20),
(10, 'Café latte glacé', 3.50),
(11, 'Thé / Infusion glacé·e', 3.20);

-- --------------------------------------------------------

--
-- Structure de la table `cake`
--

DROP TABLE IF EXISTS `cake`;
CREATE TABLE `cake` (
  `id_cake` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cake`
--

INSERT INTO `cake` (`id_cake`, `name`, `price`) VALUES
(17, 'Brownie Cacahuètes (entier)', 18.00),
(18, 'Brownie Nature (entier)', 16.00),
(19, 'Banana Bread (entier)', 12.00),
(20, 'Cake au citron 8/10p', 11.00),
(21, 'Cheesecake 8p', 19.00),
(22, 'Bakba 6/8p', 16.00),
(23, 'Carrot cake 8p', 16.00),
(24, 'Apple pie 8p', 15.00),
(25, 'Tarte au sucre 6p', 17.00),
(26, 'Tarte chocolat cacahuètes caramel 6p', 19.00),
(27, 'Tarte aux noix de pécan 6p', 23.00),
(28, 'Tarte citron meringuée 6p', 17.00),
(29, 'Tarte Bakewell 6p', 17.00),
(30, 'Tarte tatin (pomme ou poire) 6p', 15.00),
(31, 'Cookie', 2.60),
(32, 'Cookie (sans gluten / sans lactose)', 2.80),
(33, 'Brownie Nature (part)', 3.40),
(34, 'Brownie Cacahuètes (part)', 3.80),
(35, 'Banana Bread (part)', 2.70),
(37, 'Scones (x2)', 5.80),
(39, 'Muffin', 3.80);

-- --------------------------------------------------------

--
-- Structure de la table `comment`
--

DROP TABLE IF EXISTS `comment`;
CREATE TABLE `comment` (
  `id_comment` int(11) NOT NULL,
  `content` text NOT NULL,
  `article_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `event`
--

DROP TABLE IF EXISTS `event`;
CREATE TABLE `event` (
  `id_event` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `contributor` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `places` int(11) NOT NULL DEFAULT 0,
  `price` decimal(15,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `glaces`
--

DROP TABLE IF EXISTS `glaces`;
CREATE TABLE `glaces` (
  `id_glace` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `price` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `glaces`
--

INSERT INTO `glaces` (`id_glace`, `name`, `price`) VALUES
(1, 'Petit milkshake', 4.50),
(2, 'Grand milkshake', 5.50),
(3, 'Glace 1 boule', 3.50),
(4, 'Glace 2 boules', 4.50),
(5, 'Chantilly', 0.50);

-- --------------------------------------------------------

--
-- Structure de la table `homepage_highlight`
--

DROP TABLE IF EXISTS `homepage_highlight`;
CREATE TABLE `homepage_highlight` (
  `id` int(11) NOT NULL,
  `type` enum('event','workshop') NOT NULL,
  `related_id` int(11) NOT NULL,
  `photo_filename` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `homepage_highlight`
--

INSERT INTO `homepage_highlight` (`id`, `type`, `related_id`, `photo_filename`) VALUES
(1, 'workshop', 25, 'highlight_68a46b90e117a4.73432914.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `media`
--

DROP TABLE IF EXISTS `media`;
CREATE TABLE `media` (
  `id_media` int(11) NOT NULL,
  `photo_filename` varchar(255) NOT NULL,
  `video_filename` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `type` enum('image','video','youtube') NOT NULL DEFAULT 'image',
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `media`
--

INSERT INTO `media` (`id_media`, `photo_filename`, `video_filename`, `youtube_url`, `type`, `uploaded_at`) VALUES
(35, 'media_68a9ed51339239.42340482.jpg', 'media_68a9ed51342f95.81902874.mp4', NULL, 'video', '2025-08-23 18:33:21');

-- --------------------------------------------------------

--
-- Structure de la table `reservable`
--

DROP TABLE IF EXISTS `reservable`;
CREATE TABLE `reservable` (
  `id_reservable` int(11) NOT NULL,
  `type` enum('event','workshop') NOT NULL,
  `related_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservable`
--

INSERT INTO `reservable` (`id_reservable`, `type`, `related_id`) VALUES
(7, 'workshop', 18),
(8, 'workshop', 19),
(9, 'workshop', 20),
(10, 'workshop', 21),
(11, 'workshop', 22),
(12, 'workshop', 23),
(13, 'workshop', 24),
(14, 'workshop', 25);

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
CREATE TABLE `reservation` (
  `id_reservation` int(11) NOT NULL,
  `reservable_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `places_count` int(11) NOT NULL DEFAULT 1,
  `guest_firstname` varchar(255) DEFAULT NULL,
  `guest_lastname` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `email` varchar(250) NOT NULL,
  `tel` varchar(50) NOT NULL,
  `newsletter` tinyint(1) NOT NULL DEFAULT 0,
  `id_cake` int(11) DEFAULT NULL,
  `password` varchar(250) DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `lastname`, `firstname`, `email`, `tel`, `newsletter`, `id_cake`, `password`, `is_admin`) VALUES
(1, 'Régis', 'Charlotte', 'charlotteregis1@gmail.com', '0766261047', 1, 29, '$2y$10$UJ/DH.r6k94o2hPN340PBuFyTj8MLWqFw8Gt6QuyvnjijU8p8mSCC', 0),
(2, 'Admin', 'Mathilde', 'lecameo17@gmail.com', '0674714073', 0, 21, '$2y$10$sUVftM2Egsz/gpeztCxZNeAlmTHMhF4phpCrdn1HIX465V2hKMbyC', 1),
(3, 'Invité', 'Invité', 'guest@example.com', '0123456789', 0, 21, 'guest_password', 0);

-- --------------------------------------------------------

--
-- Structure de la table `workshop`
--

DROP TABLE IF EXISTS `workshop`;
CREATE TABLE `workshop` (
  `id_workshop` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `contributor` varchar(50) NOT NULL,
  `date` datetime NOT NULL,
  `places` int(11) NOT NULL,
  `description` text NOT NULL,
  `duration` int(11) NOT NULL DEFAULT 60,
  `price` decimal(15,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `workshop`
--

INSERT INTO `workshop` (`id_workshop`, `title`, `contributor`, `date`, `places`, `description`, `duration`, `price`) VALUES
(18, 'Atelier Couture', 'Mathilde', '2025-09-03 18:30:00', 2, 'Vous êtes débutant ou vous avez déjà quelques bases ?  Venez apprendre, vous perfectionner et être accompagné sur votre projet !', 120, 12),
(19, 'Atelier Couture', 'Mathilde', '2025-09-10 18:30:00', 3, 'Vous êtes débutant ou vous avez déjà quelques bases ?  Venez apprendre, vous perfectionner et être accompagné sur votre projet !', 120, 12),
(20, 'Atelier Couture', 'Mathilde', '2025-09-24 18:00:00', 3, 'Vous êtes débutant ou vous avez déjà quelques bases ?  Venez apprendre, vous perfectionner et être accompagné sur votre projet !', 120, 12),
(21, 'Atelier Couture', 'Mathilde', '2025-09-05 14:00:00', 3, 'Vous êtes débutant ou vous avez déjà quelques bases ?  Venez apprendre, vous perfectionner et être accompagné sur votre projet !', 120, 12),
(22, 'Atelier Couture', 'Mathilde', '2025-09-12 14:00:00', 3, 'Vous êtes débutant ou vous avez déjà quelques bases ?  Venez apprendre, vous perfectionner et être accompagné sur votre projet !', 120, 12),
(23, 'Atelier Couture', 'Mathilde', '2025-09-26 14:00:00', 3, 'Vous êtes débutant ou vous avez déjà quelques bases ?  Venez apprendre, vous perfectionner et être accompagné sur votre projet !', 120, 12),
(24, 'Atelier Bullet Journal', 'Mathilde', '2025-09-14 10:30:00', 4, 'Créer votre agenda idéal pour organiser votre année en douceur. Notes, objectifs, coup de cœur, planning... À vous de décider ce que vous voulez y mettre !', 120, 15),
(25, 'Booste ton Instagram', 'Virginie Gosserez', '2025-09-10 10:00:00', 5, 'Découvre les fonctionnalités clés, crée un profil clair, attractif et des contenus efficaces et développe une connexion avec tes abonnées. Pré-requis: avoir déjà un compte Instagram !', 120, 20);

-- --------------------------------------------------------

--
-- Structure de la table `wpastry`
--

DROP TABLE IF EXISTS `wpastry`;
CREATE TABLE `wpastry` (
  `id_pastry` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(6,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `film_title` varchar(250) DEFAULT NULL,
  `film_director` varchar(250) DEFAULT NULL,
  `film_release_date` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `wpastry`
--

INSERT INTO `wpastry` (`id_pastry`, `name`, `price`, `created_at`, `film_title`, `film_director`, `film_release_date`) VALUES
(10, 'Tarte à la pêche', 45.00, '2025-08-01 17:08:49', 'un film', `de Quelqu'un`, '2024');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id_article`),
  ADD UNIQUE KEY `title` (`title`);

--
-- Index pour la table `boissons_chaudes`
--
ALTER TABLE `boissons_chaudes`
  ADD PRIMARY KEY (`id_boissonschaudes`);

--
-- Index pour la table `boissons_froides`
--
ALTER TABLE `boissons_froides`
  ADD PRIMARY KEY (`id_boissonsfroides`);

--
-- Index pour la table `cake`
--
ALTER TABLE `cake`
  ADD PRIMARY KEY (`id_cake`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Index pour la table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id_comment`),
  ADD KEY `article_id` (`article_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`id_event`);

--
-- Index pour la table `glaces`
--
ALTER TABLE `glaces`
  ADD PRIMARY KEY (`id_glace`);

--
-- Index pour la table `homepage_highlight`
--
ALTER TABLE `homepage_highlight`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id_media`);

--
-- Index pour la table `reservable`
--
ALTER TABLE `reservable`
  ADD PRIMARY KEY (`id_reservable`),
  ADD UNIQUE KEY `type` (`type`,`related_id`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `reservable_id` (`reservable_id`),
  ADD KEY `reservation_ibfk_2` (`user_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `favorite_cake_id` (`id_cake`);

--
-- Index pour la table `workshop`
--
ALTER TABLE `workshop`
  ADD PRIMARY KEY (`id_workshop`);

--
-- Index pour la table `wpastry`
--
ALTER TABLE `wpastry`
  ADD PRIMARY KEY (`id_pastry`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `article`
--
ALTER TABLE `article`
  MODIFY `id_article` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `boissons_chaudes`
--
ALTER TABLE `boissons_chaudes`
  MODIFY `id_boissonschaudes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `boissons_froides`
--
ALTER TABLE `boissons_froides`
  MODIFY `id_boissonsfroides` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `cake`
--
ALTER TABLE `cake`
  MODIFY `id_cake` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT pour la table `comment`
--
ALTER TABLE `comment`
  MODIFY `id_comment` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `event`
--
ALTER TABLE `event`
  MODIFY `id_event` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `glaces`
--
ALTER TABLE `glaces`
  MODIFY `id_glace` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `media`
--
ALTER TABLE `media`
  MODIFY `id_media` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT pour la table `reservable`
--
ALTER TABLE `reservable`
  MODIFY `id_reservable` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `workshop`
--
ALTER TABLE `workshop`
  MODIFY `id_workshop` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `wpastry`
--
ALTER TABLE `wpastry`
  MODIFY `id_pastry` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `comment_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `article` (`id_article`),
  ADD CONSTRAINT `comment_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`);

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`reservable_id`) REFERENCES `reservable` (`id_reservable`),
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_cake`) REFERENCES `cake` (`id_cake`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
