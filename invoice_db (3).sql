-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 10 avr. 2026 à 11:09
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `invoice_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `invoices_tbl`
--

DROP TABLE IF EXISTS `invoices_tbl`;
CREATE TABLE IF NOT EXISTS `invoices_tbl` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `invoice_code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tel` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cni` text COLLATE utf8mb4_general_ci NOT NULL,
  `datenaiss` date NOT NULL,
  `typeop` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `devise` text COLLATE utf8mb4_general_ci NOT NULL,
  `valeurchange` text COLLATE utf8mb4_general_ci NOT NULL,
  `tauxchange` text COLLATE utf8mb4_general_ci NOT NULL,
  `contrevaleurchange` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_10000` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_5000` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_2000` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_1000` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_500` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_200` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_100` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_50` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_20` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_10` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_5` text COLLATE utf8mb4_general_ci NOT NULL,
  `billetage_1` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `user_id` int DEFAULT NULL,
  `agence` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_user_invoice` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=136 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `invoices_tbl`
--

INSERT INTO `invoices_tbl` (`id`, `invoice_code`, `name`, `tel`, `cni`, `datenaiss`, `typeop`, `devise`, `valeurchange`, `tauxchange`, `contrevaleurchange`, `billetage_10000`, `billetage_5000`, `billetage_2000`, `billetage_1000`, `billetage_500`, `billetage_200`, `billetage_100`, `billetage_50`, `billetage_20`, `billetage_10`, `billetage_5`, `billetage_1`, `created_at`, `updated_at`, `user_id`, `agence`) VALUES
(124, 'FACT-202604-29428', 'NGOUFO', '659068655', '100565852', '0000-00-00', 'ACHAT', 'DOLLAR USD', '600', '600', '360000.00', '', '', '', '', '', '', '6', '', '', '', '', '', '2026-04-09 20:24:15', NULL, 3, 'HILTON'),
(125, 'FACT-202604-83948', 'SELAJU KICHU', '654887421', '114870268', '0000-00-00', 'ACHAT', 'DOLLAR USD', '200', '650', '130000.00', '', '', '', '', '', '', '', '', '', '', '', '', '2026-04-09 20:25:02', NULL, 3, 'HILTON'),
(126, 'FACT-202604-42248', 'SELAJU KICHU', '654887421', '114870268', '0000-00-00', 'ACHAT', 'DOLLAR USD', '600', '600', '360000.00', '', '', '', '', '', '', '', '', '', '', '', '', '2026-04-09 20:25:50', NULL, 3, 'HILTON'),
(127, 'FACT-202604-19806', 'SELAJU KICHU', '654887421', '114870268', '0000-00-00', 'ACHAT', 'EURO', '600', '600', '360000.00', '', '', '', '', '', '', '', '', '', '', '', '', '2026-04-09 20:29:39', NULL, 3, 'HILTON'),
(128, 'FACT-202604-48558', 'SELAJU KICHU', '654887421', '114870268', '0000-00-00', 'ACHAT', 'EURO', '600', '600', '360000.00', '', '', '', '', '', '', '6', '', '', '', '', '', '2026-04-09 20:30:07', NULL, 3, 'HILTON'),
(129, 'FACT-202604-92849', 'PELAGIE IMMO', '673883735', 'AA1245568', '0000-00-00', 'VENTE', 'POUNDS', '100', '950', '95000.00', '', '', '', '', '', '', '', '2', '', '', '', '', '2026-04-09 20:32:52', NULL, 3, 'HILTON'),
(130, 'FACT-202604-95513', 'SELAJU KICHU', '654887421', '114870268', '0000-00-00', 'ACHAT', 'EURO', '100', '656', '65600.00', '', '', '', '', '', '', '', '', '', '', '', '', '2026-04-09 22:17:17', NULL, 1, 'HILTON'),
(131, 'FACT-202604-02646', 'NGOUFO', '674010197', '100365510', '2000-05-24', 'ACHAT', 'EURO', '600', '600', '360000.00', '', '', '', '', '', '', '6', '', '', '', '', '', '2026-04-10 11:32:14', NULL, 1, 'HILTON'),
(132, 'FACT-202604-64318', 'NGOUFO', '674010197', '100365510', '2000-05-24', 'ACHAT', 'EURO', '600', '600', '360000.00', '', '', '', '', '', '', '', '', '30', '4', '', '', '2026-04-10 11:42:36', NULL, 1, 'HILTON'),
(133, 'FACT-202604-99664', 'NGOUFO', '674010197', '100365510', '2000-05-24', 'ACHAT', 'EURO', '600', '600', '360000.00', '', '', '', '', '', '', '6', '', '', '', '', '', '2026-04-10 11:45:47', NULL, 1, 'HILTON'),
(134, 'FACT-202604-76618', 'NGOUFO', '674010197', '100365510', '2000-05-24', 'ACHAT', 'EURO', '100', '600', '60000.00', '', '', '', '', '', '', '', '2', '', '', '', '', '2026-04-10 11:46:26', NULL, 1, 'HILTON'),
(135, 'FACT-202604-36749', 'JOJO', '686868686', 'AA125896', '2000-01-01', 'ACHAT', 'EURO', '600', '600', '360000.00', '', '', '', '', '', '', '', '', '30', '', '', '', '2026-04-10 11:47:51', NULL, 1, 'HILTON');

-- --------------------------------------------------------

--
-- Structure de la table `invoice_meta_tbl`
--

DROP TABLE IF EXISTS `invoice_meta_tbl`;
CREATE TABLE IF NOT EXISTS `invoice_meta_tbl` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint NOT NULL,
  `item` text COLLATE utf8mb4_general_ci NOT NULL,
  `price` float(12,2) NOT NULL,
  `qty` float NOT NULL,
  `unit` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `total` float(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_id_fk` (`invoice_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `settings_tbl`
--

DROP TABLE IF EXISTS `settings_tbl`;
CREATE TABLE IF NOT EXISTS `settings_tbl` (
  `id` int NOT NULL AUTO_INCREMENT,
  `meta_field` text COLLATE utf8mb4_general_ci NOT NULL,
  `meta_value` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `settings_tbl`
--

INSERT INTO `settings_tbl` (`id`, `meta_field`, `meta_value`, `created_at`, `updated_at`) VALUES
(1, 'store_name', '.', '2025-12-19 11:14:14', '2026-04-09 20:06:26'),
(2, 'store_address', '.', '2025-12-19 11:14:14', '2026-04-09 20:06:26'),
(3, 'store_contact', '.', '2025-12-19 11:14:14', '2026-04-09 20:06:26'),
(4, 'footer_note', '.', '2025-12-19 11:14:14', '2026-04-09 20:06:26');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `agence` varchar(255) NOT NULL,
  `is_superadmin` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `password`, `agence`, `is_superadmin`) VALUES
(1, 'BENGA NATACHA', 'NATACHA', 'HILTON', 0),
(2, 'JULES KAMNANG', 'JULES', '', 1),
(3, 'NGOUFO FRANK', 'FRANK', 'HILTON', 0),
(4, 'YANNICK NANTCHOUANG', 'YANNICK', 'TSINGA', 0),
(5, 'MICROFINANCE', 'MICROFINANCE', 'MOKOLO', 0);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `invoices_tbl`
--
ALTER TABLE `invoices_tbl`
  ADD CONSTRAINT `fk_user_invoice` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `invoice_meta_tbl`
--
ALTER TABLE `invoice_meta_tbl`
  ADD CONSTRAINT `invoice_id_fk` FOREIGN KEY (`invoice_id`) REFERENCES `invoices_tbl` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
