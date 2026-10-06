-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 14 juin 2026 à 20:02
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
-- Base de données : `bjj_store`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(1, 'admin@gmail.com', '1234');

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `description`, `prix`, `image`) VALUES
(2, 'Ceinture Noire', 'Ceinture officielle BJJ', 199.00, 'ceinture.jng.jpg'),
(3, 'Gants MMA', 'Gants résistants', 299.00, 'gants.jng.jpg'),
(4, 'Protège Dents Venum', 'Protection haute qualité pour entraînement et combat', 149.00, 'protege1.jpg.webp'),
(5, 'Protège Dents Shock Doctor', 'Protège dents confortable avec double couche', 179.00, 'protege2.jpg.webp'),
(6, 'Protège Dents UFC', 'Protège dents officiel UFC très résistant', 199.00, 'protege3.jpg.webp'),
(7, 'Protège Dents Everlast', 'Protection efficace contre les chocs', 129.00, 'protege4.jpg.webp'),
(8, 'Protège Dents Nike Combat', 'Protège dents léger et durable', 159.00, 'protege5.jpg.jpg'),
(9, 'Boxing Bag', 'TechTools Punching Bag with Stand, Boxing Bag for Teens & Adults - Height Adjustable - Speed Bag for Training, Boxing Equipment, Stress Relief & Fitness', 700.00, 'materiat.jng.jpg'),
(10, 'PUMA Men’s', 'PUMA Men’s All-pro Nitro Skybreak Basketball Shoes', 299.00, 'puma.jng.jpg'),
(11, 'Men\'s Knitted', 'Men\'s Knitted Mesh Breathable Mid-Top Basketball Shoes with Round Toe, Non-Slip and Lightweight Lace-Up Casual Sports Shoes Suitable for Walking, Running and Daily Travel', 569.00, 'Men\'s Knitted.jng.jpg'),
(12, 'Boxing Pads', 'Boxing Pads for Men, Women, & Kids, Leather Focus Mitts for Martial Arts, Boxing Training, Curved Punch Mitts for Karate, Kickboxing,Muay Thai, Taekwondo', 399.00, 'Boxing Pads.jng.jpg'),
(13, 'Upgraded Music', 'Upgraded Music Punching Machine for Kids and Adults, Wall Boxing Punching Pad with Bluetooth & Rhythm Lights, 3 Speed Modes, Home Fitness Boxing Equipment with Gloves for Boys Girls Teenagers\r\n', 599.00, 'Upgraded Music.jpg');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
