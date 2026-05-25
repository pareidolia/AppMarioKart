-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 08 déc. 2025 à 23:49
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS mariokart_mn;
USE mariokart_mn;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `mariokart_mn`
--

-- --------------------------------------------------------

--
-- Structure de la table `circuit`
--

DROP TABLE IF EXISTS `circuit`;
CREATE TABLE IF NOT EXISTS `circuit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(60) NOT NULL,
  `difficulte` enum('facile','moyen','difficile') NOT NULL,
  `longueur` int NOT NULL,
  `idCup` int DEFAULT NULL,
  `imageUrl` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`),
  KEY `idCup` (`idCup`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `circuit`
--

INSERT INTO `circuit` (`id`, `nom`, `difficulte`, `longueur`, `idCup`, `imageUrl`) VALUES
(1, 'Mario Kart Stadium', 'facile', 1200, 1, 'MarioKartStadium.png'),
(2, 'Water Park', 'facile', 1300, 1, 'WaterPark.png'),
(3, 'Sweet Sweet Canyon', 'moyen', 1250, 1, 'SweetSweetCanyon.png'),
(4, 'Thwomp Ruins', 'moyen', 1400, 1, 'ThwompRuins.png'),
(5, 'Mario Circuit', 'facile', 1150, 2, 'MarioCircuit.png'),
(6, 'Toad Harbor', 'moyen', 1450, 2, 'ToadHarbor.png'),
(7, 'Twisted Mansion', 'difficile', 1500, 2, 'TwistedMansion.png'),
(8, 'Shy Guy Falls', 'moyen', 1350, 2, 'ShyGuyFalls.png'),
(9, 'Sunshine Airport', 'facile', 1250, 3, 'SunshineAirport.png'),
(10, 'Dolphin Shoals', 'moyen', 1400, 3, 'DolphinShoals.png'),
(11, 'Electrodrome', 'difficile', 1500, 3, 'Electrodrome.png'),
(12, 'Mount Wario', 'difficile', 1700, 3, 'MountWario.png'),
(13, 'Cloudtop Cruise', 'moyen', 1450, 4, 'CloudtopCruise.png'),
(14, 'Bone-Dry Dunes', 'moyen', 1350, 4, 'BoneDryDunes.png'),
(15, 'Bowser\'s Castle', 'difficile', 1550, 4, 'BowsersCastle.png'),
(16, 'Rainbow Road', 'difficile', 1600, 4, 'RainbowRoad.png'),
(17, 'Moo Moo Meadows', 'facile', 1100, 5, 'MooMooMeadows.png'),
(18, 'Mario Circuit 2', 'moyen', 1250, 5, 'MarioCircuit2.png'),
(19, 'Cheep Cheep Beach', 'facile', 1200, 5, 'CheepCheepBeach.png'),
(20, 'Toad\'s Turnpike', 'moyen', 1275, 5, 'ToadsTurnpike.png'),
(21, 'Dry Dry Desert', 'moyen', 1300, 6, 'DryDryDesert.png'),
(22, 'Donut Plains 3', 'facile', 1250, 6, 'DonutPlains3.png'),
(23, 'Royal Raceway', 'facile', 1150, 6, 'RoyalRaceway.png'),
(24, 'DK Jungle', 'moyen', 1400, 6, 'DKJungle.png'),
(25, 'Wario Stadium', 'moyen', 1350, 7, 'WarioStadium.png'),
(26, 'Sherbet Land', 'facile', 1200, 7, 'SherbetLand.png'),
(27, 'Music Park', 'moyen', 1450, 7, 'MusicPark.png'),
(28, 'Yoshi Valley', 'difficile', 1500, 7, 'YoshiValley.png'),
(29, 'Tick-Tock Clock', 'difficile', 1500, 8, 'TickTockClock.png'),
(30, 'Piranha Plant Slide', 'moyen', 1400, 8, 'PiranhaPlantSlide.png'),
(31, 'Grumble Volcano', 'difficile', 1550, 8, 'GrumbleVolcano.png'),
(32, 'Rainbow Road (N64)', 'difficile', 1600, 8, 'RainbowRoadN64.png'),
(33, 'Circuit Yoshi', 'facile', 1200, 9, 'CircuitYoshi.png'),
(34, 'Arène d\'Excitebike', 'moyen', 1350, 9, 'Exictebike.png'),
(35, 'DragonRoad', 'moyen', 1400, 9, 'DragonRoad.png'),
(36, 'MuteCity', 'difficile', 1500, 9, 'MuteCity.png'),
(37, 'Gold Mine Wario', 'moyen', 1350, 10, 'Goldmine.png'),
(38, 'Rainbow Road SNES', 'moyen', 1400, 10, 'SNESRainbowRoad.png'),
(39, 'Station Glagla', 'difficile', 1550, 10, 'StationGlagla.png'),
(40, 'Plaine d\'Hyrule', 'difficile', 1600, 10, 'Hyrule.png'),
(41, 'Parc Baby', 'facile', 1200, 11, 'ParcBaby.png'),
(42, 'Cheese Country', 'moyen', 1350, 11, 'CheeseCountry.png'),
(43, 'Passage Feuillage', 'moyen', 1400, 11, 'PassageFeuillage.png'),
(44, 'Animal Crossing', 'difficile', 1500, 11, 'AnimalCrossing.png'),
(45, 'Koopapolis', 'moyen', 1350, 12, 'Koopapolis.png'),
(46, 'Urban Road', 'moyen', 1200, 12, 'UrbanRoad.png'),
(47, 'Turbo Métro', 'difficile', 1400, 12, 'TurboMetro.png'),
(48, 'Big Blue', 'difficile', 1525, 12, 'BigBlue.png'),
(49, 'Promenade à Paris', 'facile', 1350, 13, 'ParisPromenade.png');

-- --------------------------------------------------------

--
-- Structure de la table `cup`
--

DROP TABLE IF EXISTS `cup`;
CREATE TABLE IF NOT EXISTS `cup` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `imageUrl` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `cup`
--

INSERT INTO `cup` (`id`, `nom`, `imageUrl`) VALUES
(1, 'Mushroom Cup', 'Mushroom.png'),
(2, 'Flower Cup', 'Flower.png'),
(3, 'Star Cup', 'Star.png'),
(4, 'Special Cup', 'Special.png'),
(5, 'Shell Cup', 'Shell.png'),
(6, 'Banana Cup', 'Banana.png'),
(7, 'Leaf Cup', 'Leaf.png'),
(8, 'Lightning Cup', 'Lightning.png'),
(9, 'Egg Cup', 'Egg.png'),
(10, 'Triforce Cup', 'Triforce.png'),
(11, 'Crossing Cup', 'Crossing.png'),
(12, 'Bell Cup', 'Bell.png'),
(13, 'Golden Dash Cup', 'GoldenDash.png');

-- --------------------------------------------------------

--
-- Structure de la table `kart`
--

DROP TABLE IF EXISTS `kart`;
CREATE TABLE IF NOT EXISTS `kart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `vitesse` decimal(4,2) NOT NULL,
  `acceleration` decimal(4,2) NOT NULL,
  `maniabilite` decimal(4,2) NOT NULL,
  `specifique`boolean NOT NULL DEFAULT 0,
  `imageUrl` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `objet`
--

DROP TABLE IF EXISTS `objet`;
CREATE TABLE IF NOT EXISTS `objet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `effet` text NOT NULL,
  `rarete` enum('commun','rare','epique') DEFAULT 'commun',
  `imageUrl` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `objet`
--

INSERT INTO `objet` (`id`, `nom`, `effet`, `rarete`, `imageUrl`) VALUES
(1, 'Champignon', 'Accélère fortement le kart pendant une courte durée.', 'commun', 'Champignon.webp'),
(2, 'Triple Champignon', 'Permet trois boosts successifs.', 'commun', 'TripleChampignon.webp'),
(3, 'Champignon doré', 'Offre des boosts illimités pendant quelques secondes.', 'rare', 'ChampignonOr.webp'),
(4, 'Banane', 'Fait glisser le pilote qui roule dessus ; peut être tenue en protection.', 'commun', 'Banane.webp'),
(5, 'Triple Banane', 'Trois bananes tournent autour du kart ; lançables individuellement.', 'commun', 'TripleBanane.webp'),
(6, 'Carapace verte', 'Projétil en ligne droite rebondissant sur les murs.', 'commun', 'CarapaceVerte.webp'),
(7, 'Triple Carapace verte', 'Trois carapaces vertes tournent autour du kart.', 'commun', 'TripleCarapaceVerte.webp'),
(8, 'Carapace rouge', 'Projétil auto-guidé visant le pilote devant.', 'rare', 'CarapaceRouge.webp'),
(9, 'Triple Carapace rouge', 'Trois carapaces rouges tournent autour du kart.', 'rare', 'TripleCarapaceRouge.webp'),
(10, 'Carapace bleue', 'Cible le joueur en tête et explose à l’impact.', 'epique', 'CarapaceBleue.webp'),
(11, 'Bob-omb', 'Explose après un délai ou au contact d’un adversaire.', 'rare', 'Bob-Omb.webp'),
(12, 'Eclair', 'Rétrécit et ralentit tous les autres pilotes ; fait perdre leurs objets.', 'epique', 'Eclair.webp'),
(13, 'Etoile', 'Rend invincible, augmente la vitesse et renverse les adversaires.', 'rare', 'Etoile.webp'),
(14, 'Bill Balle', 'Transforme le joueur en Bill guidé automatiquement, très rapide et invincible.', 'epique', 'Billball.webp'),
(15, 'Plante Piranha', 'Mord les ennemis proches et accélère légèrement le kart.', 'rare', 'Piranha.webp'),
(16, 'Boomerang', 'Peut être lancé jusqu’à trois fois et revient vers le joueur.', 'commun', 'Boomerang.webp'),
(17, 'Fleur de feu', 'Permet de lancer plusieurs boules de feu.', 'commun', 'FleurDeFeu.webp'),
(18, 'Super Klaxon', 'Génère une onde de choc détruisant les objets proches, y compris la carapace bleue.', 'epique', 'SuperKlaxon.webp'),
(19, 'Pièce', 'Ajoute deux pièces et augmente légèrement la vitesse maximale.', 'commun', 'Piece.webp'),
(20, 'Fantôme', 'Rend invisible temporairement et vole un objet à un adversaire.', 'rare', 'Boo.webp'),
(21, 'Crazy 8', 'Fournit huit objets différents tournant autour du kart.', 'epique', 'GrandHuit.webp');

-- --------------------------------------------------------

--
-- Structure de la table `personnage`
--

DROP TABLE IF EXISTS `personnage`;
CREATE TABLE IF NOT EXISTS `personnage` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `categoriePoids` enum('léger','normal','lourd') NOT NULL,
  `vitesse` decimal(4,2) NOT NULL,
  `acceleration` decimal(4,2) NOT NULL,
  `maniabilite` decimal(4,2) NOT NULL,
  `imageUrl` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `personnage`
--

INSERT INTO `personnage` (`id`, `nom`, `categoriePoids`, `vitesse`, `acceleration`, `maniabilite`, `imageUrl`) VALUES
(1, 'Mario', 'normal', 2.50, 1.25, 1.75, 'Mario.webp'),
(2, 'Luigi', 'normal', 2.50, 1.25, 2.00, 'Luigi.webp'),
(3, 'Peach', 'léger', 2.50, 1.25, 2.25, 'Peach.webp'),
(4, 'Toad', 'léger', 1.75, 1.75, 3.00, 'Toad.webp'),
(5, 'Daisy', 'léger', 2.50, 1.25, 2.25, 'Daisy.webp'),
(6, 'Yoshi', 'normal', 2.50, 1.50, 2.00, 'Yoshi.webp'),
(7, 'Shy Guy', 'léger', 1.75, 1.75, 2.75, 'Shy_guy.webp'),
(8, 'King Boo', 'lourd', 3.00, 1.00, 1.25, 'King_boo.webp'),
(9, 'Dry Bones', 'léger', 1.50, 1.75, 2.75, 'Dry_bones.webp'),
(10, 'Rosalina', 'lourd', 2.75, 1.00, 1.50, 'Rosalina.webp'),
(11, 'Toadette', 'léger', 1.75, 1.75, 3.00, 'Toadette.webp'),
(12, 'Baby Mario', 'léger', 1.50, 1.75, 3.25, 'Baby_mario.webp'),
(13, 'Koopa Troopa', 'léger', 1.75, 1.75, 3.00, 'Koopa_troopa.webp'),
(14, 'Wario', 'lourd', 3.25, 0.75, 1.00, 'Wario.webp');

-- --------------------------------------------------------

--
-- Structure de la table `personnage_kart`
--

DROP TABLE IF EXISTS `personnage_kart`;
CREATE TABLE IF NOT EXISTS `personnage_kart` (
  `idPersonnage` int NOT NULL,
  `idKart` int NOT NULL,
  PRIMARY KEY (`idPersonnage`,`idKart`),
  KEY `idKart` (`idKart`),
  KEY `idPersonnage` (`idPersonnage`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `login` varchar(50) NOT NULL,
  `mdp` varchar(150) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `login`, `mdp`) VALUES
(1, 'n7', '$2y$10$.k.hZvWnNO.jxdaQo0i8HefOgMhZuzF8JzYiADwlbkgWrd9VKwmJ.');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `circuit`
--
ALTER TABLE `circuit`
  ADD CONSTRAINT `circuit_ibfk_1` FOREIGN KEY (`idCup`) REFERENCES `cup` (`id`);
COMMIT;

--
-- Contraintes pour la table `personnage_kart`
--

ALTER TABLE `personnage_kart`
  ADD CONSTRAINT `personnage_kart_ibfk_1` FOREIGN KEY (`idPersonnage`) REFERENCES `personnage` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `personnage_kart_ibfk_2` FOREIGN KEY (`idKart`) REFERENCES `kart` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;




/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
