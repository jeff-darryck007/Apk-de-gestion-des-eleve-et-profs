-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 12 avr. 2025 à 11:30
-- Version du serveur : 10.4.27-MariaDB
-- Version de PHP : 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `school`
--

-- --------------------------------------------------------

--
-- Structure de la table `cours`
--


CREATE TABLE `cours` (
  `id_cour` int(11) NOT NULL,
  `matiere` varchar(50) DEFAULT NULL,
  `heure_debut` time DEFAULT NULL,
  `heure_fin` time DEFAULT NULL,
  `niveau` varchar(10) DEFAULT NULL,
  `enseignant` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cours`
--

INSERT INTO `cours` (`id_cour`, `matiere`, `heure_debut`, `heure_fin`, `niveau`, `enseignant`) VALUES
(2, 'Français', '09:00:00', '12:04:00', 'CEP', 'Martin Marie'),
(3, 'Sciences', '10:00:00', '12:00:00', 'CE1', 'Durand Piere'),
(4, 'Histoire', '11:00:00', '12:00:00', 'CE2', 'Lefevre Sophie'),
(5, 'Géographie', '12:00:00', '13:00:00', 'CM1', 'Moreau Paul'),
(6, 'Anglais', '13:00:00', '14:00:00', 'CM2', 'Dubois Claire'),
(7, 'Arts Plastiques', '14:00:00', '15:00:00', 'CEP', 'Leroy Marc'),
(8, 'Éducation Physique', '15:00:00', '16:00:00', 'CE1', 'Garnier Julie'),
(9, 'Musique', '16:00:00', '17:00:00', 'CE2', 'Chevalier Luc'),
(10, 'TIC', '17:00:00', '18:00:00', 'CM1', 'Tene Elvis'),
(11, 'Mathématiques', '08:00:00', '09:00:00', 'SIL', 'Gomez Arthur'),
(12, 'Français', '09:00:00', '10:00:00', 'CEP', 'Yonta Nathalie'),
(13, 'Sciences', '10:00:00', '11:00:00', 'CE1', 'Tchoffo Tasse'),
(15, 'Mathématiques', '02:15:00', '03:15:00', 'SIL', 'Dupont Jean');

-- --------------------------------------------------------

--
-- Structure de la table `eleves`
--

CREATE TABLE `eleves` (
  `id_eleve` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `sexe` char(1) DEFAULT NULL CHECK (`sexe` in ('F','M')),
  `imag` blob DEFAULT NULL,
  `niveau` varchar(10) DEFAULT NULL,
  `nom_parent` varchar(30) DEFAULT NULL,
  `telephone_parent` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `eleves`
--

INSERT INTO `eleves` (`id_eleve`, `nom`, `prenom`, `date_naissance`, `sexe`, `imag`, `niveau`, `nom_parent`, `telephone_parent`) VALUES
(2, 'Martin', 'Yves', '2011-08-22', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74312e6a7067, 'CEP', 'Jean Marie', 67852025),
(3, 'Durand', 'Pierre', '2009-12-03', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74312e706e67, 'CE1', 'Jean Dupont', 67852024),
(4, 'Lefevre', 'Sophie', '2012-03-10', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74332e706e67, 'CE2', 'Marie Curie', 67852025),
(5, 'Moreau', 'Paul', '2010-07-25', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74342e706e67, 'CM1', 'Luc Martin', 67852026),
(6, 'Dubois', 'Claire', '2011-01-18', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74352e706e67, 'CM2', 'Sophie Durand', 67852027),
(7, 'Leroy', 'Marc', '2009-06-30', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74362e706e67, 'SIL', 'Pierre Lemoine', 67852028),
(8, 'Garnier', 'Julie', '2012-04-05', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74372e706e67, 'CE1', 'Claire Lefebvre', 67852029),
(9, 'Chevalier', 'Luc', '2010-09-12', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74382e706e67, 'CM1', 'Antoine Roche', 67852030),
(10, 'Fontaine', 'Nathalie', '2011-11-28', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74392e706e67, 'CM2', 'Émilie Fournier', 67852031),
(11, 'Girard', 'Laurent', '2010-02-14', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e7431302e706e67, 'CEP', 'Nicolas Bernard', 67852032),
(12, 'Boyer', 'Catherine', '2011-05-20', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e7431312e706e67, 'SIL', 'Isabelle Simon', 67852033),
(13, 'Lemaire', 'Philippe', '2009-09-08', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e7431322e706e67, 'CE1', 'Julien Moreau', 67852034),
(14, 'Dumont', 'Sandrine', '2012-07-16', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e7431332e706e67, 'CM1', 'Céline Petit', 67852035),
(15, 'Michaud', 'François', '2010-11-29', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657475736572322e706e67, 'CM2', 'Marc Leroy', 67852036),
(16, 'Renaud', 'Valérie', '2011-03-05', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657475736572332e6a7067, 'CE2', 'Valérie Gauthier', 67852037),
(17, 'Gauthier', 'Patrick', '2009-08-19', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74322e706e67, 'CEP', 'François Garnier', 67852038),
(18, 'Perrin', 'Caroline', '2012-01-12', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74312e706e67, 'CE1', 'Caroline Blanchard', 67852039),
(19, 'Lambert', 'Sébastien', '2010-06-24', 'M', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74332e706e67, 'SIL', 'Olivier Lambert', 67852040),
(20, 'Fournier', 'Anne', '2011-10-03', 'F', 0x433a78616d70706874646f637370726f5f7450726f6a657473747564656e74322e706e67, 'CM2', 'Sophie Richard', 67852041),
(21, 'Martin', 'Marie', '2025-02-18', 'M', '', 'SIL', 'Philippe Rousseau', 67852042),
(22, 'Landry', 'Yves', '2025-02-25', 'F', '', 'CE2', 'Aline Barbier', 67852043),
(24, 'Tawe', 'Parfait', '2025-02-12', 'M', '', 'CM2', 'Diane Perrin', 67852045),
(25, 'Kegne ', 'Merveille', '2025-02-26', 'F', '', 'CE2', 'Lucas Mathieu', 67852046),
(26, 'Giraud', 'Thomas', '2010-01-01', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432312e706e67, 'SIL', 'Clara Chevalier', 67852047),
(27, 'Lemoine', 'Emma', '2011-02-02', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432322e706e67, 'CEP', 'Alexandre Fontaine', 67852048),
(28, 'Dumas', 'Lucas', '2012-03-03', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432332e706e67, 'CE1', 'Élise Dupuis', 67852049),
(29, 'Roussel', 'Chloé', '2009-04-04', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432342e706e67, 'CE2', 'David Jean', 67852050),
(30, 'Brun', 'Julien', '2008-05-05', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432352e706e67, 'CM1', 'Hélène Côté', 67852051),
(31, 'Garnier', 'Léa', '2010-06-06', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432362e706e67, 'CM2', 'Mathieu Charpentier', 67852052),
(32, 'Pires', 'Hugo', '2011-07-07', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432372e706e67, 'SIL', 'Chloé Gagnon', 67852053),
(33, 'Henry', 'Inès', '2012-08-08', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432382e706e67, 'CE1', 'Antoine Fournier', 67852054),
(34, 'Barbier', 'Victor', '2009-09-09', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432392e706e67, 'CM1', 'Camille Vasseur', 67852055),
(35, 'Simon', 'Zoé', '2011-10-10', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433302e706e67, 'CM2', 'Philippe Hebert', 67852056),
(36, 'Dufour', 'Noah', '2010-11-11', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433312e706e67, 'SIL', 'Nathalie Marchand', 67852057),
(37, 'Renaud', 'Alice', '2011-12-12', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433322e706e67, 'CEP', 'Thomas Roy', 67852058),
(38, 'Colin', 'Paul', '2012-01-13', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433332e706e67, 'CE1', 'Amandine Leblanc', 67852059),
(39, 'Bourgeois', 'Emma', '2009-02-14', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433342e706e67, 'CE2', 'Julien Lefèvre', 67852060),
(40, 'Gillet', 'Antoine', '2008-03-15', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433352e706e67, 'CM1', 'Laura Lambert', 67852061),
(41, 'Blanc', 'Camille', '2010-04-16', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433362e706e67, 'CM2', 'Victor Lemoine', 67852062),
(42, 'Lucas', 'Louis', '2011-05-17', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433372e706e67, 'SIL', 'Anaïs Dupuis', 67852063),
(43, 'Meyer', 'Mathilde', '2012-06-18', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433382e706e67, 'CE1', 'Yannick Bernard', 67852064),
(44, 'David', 'Maxime', '2009-07-19', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433392e706e67, 'CM1', 'Claire Simon', 67852065),
(45, 'Bouchard', 'Clara', '2011-08-20', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7434302e706e67, 'CM2', 'Olivier Morel', 67852066),
(46, 'Petit', 'Sacha', '2012-09-30', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e743430302e706e67, 'CM2', 'Céline Martin', 67852067),
(47, 'Bernard', 'Alice', '2010-05-15', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74312e706e67, 'SIL', 'Philippe Dumont', 67852068),
(48, 'Giraud', 'Thomas', '2011-06-17', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74322e706e67, 'CEP', 'Sophie Roy', 67852069),
(49, 'Rousseau', 'Clara', '2012-07-19', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74332e706e67, 'CE1', 'Hugo Lefebvre', 67852070),
(50, 'Lemoine', 'Lucas', '2009-08-21', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74342e706e67, 'CE2', 'Élodie Lefort', 67852071),
(51, 'Pires', 'Emma', '2010-09-23', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74352e706e67, 'CM1', 'Gérard Lemaire', 67852072),
(52, 'Brunet', 'Maxime', '2011-10-25', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74362e706e67, 'CM2', 'Inès Blanchard', 67852073),
(53, 'Collet', 'Léa', '2008-11-27', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74372e706e67, 'SIL', 'François Chevalier', 67852074),
(54, 'David', 'Hugo', '2012-12-29', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74382e706e67, 'CE1', 'Amélie Caron', 67852075),
(55, 'Garnier', 'Zoé', '2009-01-31', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e74392e706e67, 'CM1', 'Léo Bernard', 67852076),
(56, 'Fournier', 'Nathan', '2010-02-02', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431302e706e67, 'CM2', 'Alice Gauthier', 67852077),
(57, 'Chevalier', 'Juliette', '2011-03-04', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431312e706e67, 'CEP', 'Maxime Lamoureux', 67852078),
(58, 'Leroy', 'Louis', '2009-04-06', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431322e706e67, 'CE1', 'Émilien Gagnon', 67852079),
(59, 'Renaud', 'Inès', '2012-05-08', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431332e706e67, 'CE2', 'Béatrice Gendre', 67852080),
(60, 'Meyer', 'Sacha', '2010-06-10', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431342e706e67, 'CM1', 'Samuel Roche', 67852081),
(61, 'Boyer', 'Chloé', '2011-07-12', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431352e706e67, 'CM2', 'Juliette Noël', 67852082),
(62, 'Dufour', 'Jules', '2008-08-14', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431362e706e67, 'SIL', 'Julien Perrot', 67852083),
(63, 'Simon', 'Anaïs', '2012-09-16', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431372e706e67, 'CE1', 'Sonia Bourgeois', 67852084),
(64, 'Gauthier', 'Gabriel', '2010-10-18', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431382e706e67, 'CM1', 'Victor Lefèvre', 67852085),
(65, 'Bourgeois', 'Lola', '2011-11-20', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7431392e706e67, 'CM2', 'Lucie Picard', 67852086),
(66, 'Perrin', 'Victor', '2009-12-22', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432302e706e67, 'CEP', 'Boris Lefebvre', 67852087),
(67, 'Delacroix', 'Nina', '2010-01-01', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432312e706e67, 'SIL', 'Catherine Dubois', 67852088),
(68, 'Lemoine', 'Théo', '2011-02-02', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432322e706e67, 'CEP', 'Jacques Boucher', 67852089),
(69, 'Dumas', 'Mia', '2012-03-03', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432332e706e67, 'CE1', 'Mélanie Guy', 67852090),
(70, 'Roussel', 'Ethan', '2009-04-04', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432342e706e67, 'CE2', 'Éric Cormier', 67852091),
(71, 'Brun', 'Sofia', '2008-05-05', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432352e706e67, 'CM1', 'Nina St-Pierre', 67852092),
(72, 'Garnier', 'Paul', '2010-06-06', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432362e706e67, 'CM2', 'Henri Blais', 67852093),
(73, 'Pires', 'Alice', '2011-07-07', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432372e706e67, 'SIL', 'Carole Gagnon', 67852094),
(74, 'Henry', 'Noah', '2012-08-08', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432382e706e67, 'CE1', 'Antoine Gauthier', 67852095),
(75, 'Barbier', 'Clara', '2009-09-09', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7432392e706e67, 'CM1', 'Laurette Fournier', 67852096),
(76, 'Petit', 'Liam', '2011-10-10', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433302e706e67, 'CM2', 'Louis Côté', 67852097),
(77, 'Giraud', 'Maya', '2010-11-11', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433312e706e67, 'SIL', 'Noémie Langlois', 67852098),
(78, 'Lemoine', 'Lucas', '2011-12-12', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433322e706e67, 'CEP', 'Damien Ferland', 67852099),
(79, 'Dumas', 'Chloé', '2012-01-13', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433332e706e67, 'CE1', 'Émilie Granger', 67852100),
(80, 'Roussel', 'Malo', '2009-02-14', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433342e706e67, 'CE2', 'Yves Charest', 67852101),
(81, 'Brun', 'Lou', '2008-03-15', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433352e706e67, 'CM1', 'Marianne Tremblay', 67852102),
(82, 'Garnier', 'Eliott', '2010-04-16', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433362e706e67, 'CM2', 'Jacqueline Roy', 67852103),
(83, 'Pires', 'Lina', '2011-05-17', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433372e706e67, 'SIL', 'Pascal Moreau', 67852104),
(84, 'Henry', 'Mathis', '2012-06-18', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433382e706e67, 'CE1', 'Caroline Gagnon', 67852105),
(85, 'Barbier', 'Ella', '2009-07-19', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7433392e706e67, 'CM1', 'Raphaël Boucher', 67852106),
(86, 'Petit', 'Tom', '2011-08-20', 'M', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e7434302e706e67, 'CM2', 'Lise Lefebvre', 67852107),
(87, 'Delacroix', 'Ana', '2010-09-30', 'F', 0x433a5c78616d70705c6874646f63735c70726f5f745c50726f6a65745c73747564656e743430302e706e67, 'CM2', 'Samuel Dubois', 67852108),
(88, 'Martin', 'Lucas', '2015-07-22', 'M', 0x6c756361735f6d617274696e2e6a7067, 'Sil', 'Emilie Carpentier', 67852109),
(89, 'Bernard', 'Emma', '2014-05-10', 'F', 0x656d6d615f6265726e6172642e6a7067, 'Sil', 'Gaspard Fortin', 67852110),
(90, 'Dubois', 'Louis', '2015-09-15', 'M', 0x6c6f7569735f6475626f69732e6a7067, 'Sil', 'Marie-Claude Lefort', 67852111),
(91, 'Thomas', 'Jade', '2014-12-03', 'F', 0x6a6164655f74686f6d61732e6a7067, 'Sil', 'Victorine Milot', 67852112),
(92, 'Robert', 'Gabriel', '2015-02-28', 'M', 0x6761627269656c5f726f626572742e6a7067, 'Sil', 'Fanny Langlois', 67852113),
(93, 'Petit', 'Chloé', '2014-08-17', 'F', 0x63686c6f655f70657469742e6a7067, 'CP', 'Julien Thibault', 67852114),
(94, 'Richard', 'Raphaël', '2013-11-25', 'M', 0x7261706861656c5f726963686172642e6a7067, 'CP', 'Lydia Gauthier', 67852115),
(95, 'Durand', 'Léa', '2014-04-12', 'F', 0x6c65615f647572616e642e6a7067, 'CP', 'Romain St-Laurent', 67852116),
(96, 'Leroy', 'Adam', '2013-06-19', 'M', 0x6164616d5f6c65726f792e6a7067, 'CP', 'Cédric Bourgeois', 67852117),
(97, 'Moreau', 'Manon', '2014-01-30', 'F', 0x6d616e6f6e5f6d6f726561752e6a7067, 'CP', 'Mireille Gagnon', 67852118),
(98, 'Simon', 'Nathan', '2013-03-14', 'M', 0x6e617468616e5f73696d6f6e2e6a7067, 'CE1', 'Simon Grégoire', 67852119),
(99, 'Laurent', 'Camille', '2012-07-08', 'F', 0x63616d696c6c655f6c617572656e742e6a7067, 'CE1', 'Patricia Côté', 67852120),
(100, 'Lefebvre', 'Hugo', '2013-10-22', 'M', 0x6875676f5f6c656665627672652e6a7067, 'CE1', 'Nicolas Martin', 67852121),
(101, 'Michel', 'Sarah', '2012-09-05', 'F', 0x73617261685f6d696368656c2e6a7067, 'CE1', 'Anne-Sophie Caron', 67852122),
(102, 'Garcia', 'Ethan', '2013-12-18', 'M', 0x657468616e5f6761726369612e6a7067, 'CE1', 'Guillaume Lefebvre', 67852123),
(103, 'David', 'Inès', '2012-02-20', 'F', 0x696e65735f64617669642e6a7067, 'CE2', 'Sabrina Dubé', 67852124),
(104, 'Bertrand', 'Mathis', '2011-05-11', 'M', 0x6d61746869735f6265727472616e642e6a7067, 'CE2', 'Pascal Lemoine', 67852125),
(105, 'Roux', 'Lola', '2012-08-07', 'F', 0x6c6f6c615f726f75782e6a7067, 'CE2', 'Laurent Picard', 67852126),
(106, 'Vincent', 'Tom', '2011-04-25', 'M', 0x746f6d5f76696e63656e742e6a7067, 'CE2', 'Catherine Moreau', 67852127),
(107, 'Fournier', 'Zoé', '2012-11-12', 'F', 0x7a6f655f666f75726e6965722e6a7067, 'CE2', 'Renaud Tremblay', 67852128),
(108, 'Morel', 'Noah', '2011-01-29', 'M', 0x6e6f61685f6d6f72656c2e6a7067, 'CM1', 'Margaux Gagnon', 67852129),
(109, 'Girard', 'Louise', '2010-06-14', 'F', 0x6c6f756973655f6769726172642e6a7067, 'CM1', 'Florian Desjardins', 67852130),
(110, 'André', 'Léo', '2011-09-03', 'M', 0x6c656f5f616e6472652e6a7067, 'CM1', 'Gabriel Proulx', 67852131),
(111, 'Lefèvre', 'Mia', '2010-03-22', 'F', 0x6d69615f6c6566657672652e6a7067, 'CM1', 'Roxane Vachon', 67852132),
(112, 'Mercier', 'Enzo', '2011-07-19', 'M', 0x656e7a6f5f6d6572636965722e6a7067, 'CM1', 'Boris Vincent', 67852133),
(113, 'Dupont', 'Clara', '2010-10-08', 'F', 0x636c6172615f6475706f6e742e6a7067, 'CM2', 'Cassandra Langlois', 67852134),
(114, 'Lambert', 'Théo', '2009-12-01', 'M', 0x7468656f5f6c616d626572742e6a7067, 'CM2', 'Élise Richard', 67852135),
(115, 'Bonnet', 'Juliette', '2010-02-15', 'F', 0x6a756c69657474655f626f6e6e65742e6a7067, 'CM2', 'Victor Vachon', 67852136),
(116, 'François', 'Maxime', '2009-08-27', 'M', 0x6d6178696d655f6672616e636f69732e6a7067, 'CM2', 'Juliette Gagnon', 67852137),
(117, 'Martinez', 'Eva', '2010-05-30', 'F', 0x6576615f6d617274696e657a2e6a7067, 'CM2', 'Charles Perreault', 67852138),
(118, 'Legrand', 'Paul', '2009-11-10', 'M', 0x7061756c5f6c656772616e642e6a7067, 'Sil', 'Émilie Boucher', 67852139),
(119, 'Faure', 'Léna', '2015-04-05', 'F', 0x6c656e615f66617572652e6a7067, 'Sil', 'Stéphane Gauthier', 67852140),
(120, 'Rousseau', 'Arthur', '2014-07-20', 'M', 0x6172746875725f726f7573736561752e6a7067, 'CP', 'Chantal Cormier', 67852141),
(121, 'Blanc', 'Anna', '2013-10-15', 'F', 0x616e6e615f626c616e632e6a7067, 'CE1', 'Iris Dubois', 67852142),
(122, 'Guerin', 'Maël', '2012-01-12', 'M', 0x6d61656c5f67756572696e2e6a7067, 'CE2', 'Julien Dubé', 67852143),
(123, 'Muller', 'Lucie', '2011-06-28', 'F', 0x6c756369655f6d756c6c65722e6a7067, 'CM1', 'Estelle Lefort', 67852144),
(124, 'Boyer', 'Timéo', '2010-09-09', 'M', 0x74696d656f5f626f7965722e6a7067, 'CM2', 'Nicolas Tremblay', 67852145),
(125, 'Chevalier', 'Romane', '2009-03-25', 'F', 0x726f6d616e655f63686576616c6965722e6a7067, 'Sil', 'Laure Côté', 67852146),
(126, 'Perrin', 'Sacha', '2015-08-14', 'M', 0x73616368615f70657272696e2e6a7067, 'Sil', 'Thibault Langlois', 67852147),
(127, 'Caron', 'Ambre', '2014-12-22', 'F', 0x616d6272655f6361726f6e2e6a7067, 'CP', 'Sophie Lemoine', 67852148),
(128, 'Arnaud', 'Yanis', '2013-02-18', 'M', 0x79616e69735f61726e6175642e6a7067, 'CE1', 'Cédric Gagnon', 67852149),
(129, 'Picard', 'Lilou', '2012-05-07', 'F', 0x6c696c6f755f7069636172642e6a7067, 'CE2', 'Marie-France Picard', 67852150),
(130, 'Gauthier', 'Aaron', '2011-08-30', 'M', 0x6161726f6e5f67617574686965722e6a7067, 'CM1', 'Gabriel Lefebvre', 67852151),
(131, 'Fernandez', 'Léonie', '2010-11-11', 'F', 0x6c656f6e69655f6665726e616e64657a2e6a7067, 'CM2', 'Véronique Gauthier', 67852152),
(132, 'Colin', 'Nolan', '2009-04-03', 'M', 0x6e6f6c616e5f636f6c696e2e6a7067, 'Sil', 'Benjamin Côté', 67852153),
(133, 'Robin', 'Elisa', '2015-01-19', 'F', 0x656c6973615f726f62696e2e6a7067, 'Sil', 'Amélie Fortin', 67852154),
(134, 'Mefotié', 'Hillary', '2025-02-14', 'F', '', 'CM1', 'Noah Lemoine', 67852155),
(135, 'Mantho', 'Chirelle', '2025-02-06', 'F', '', 'CE1', 'Emma Gagnon', 67852156),
(136, 'Ngongang', 'Ange', '2025-02-12', 'F', '', 'CM1', 'Léa Dubois', 67852157),
(137, 'Nguemkam', 'Carel', '2025-02-12', 'M', '', 'SIL', 'Julien Boucher', 67852158),
(138, 'Maeva', 'Nguems', '2025-02-20', 'F', '', 'CE1', 'Lucie Martin', 67852159),
(139, 'Simo', 'Rachelle', '2025-02-11', 'F', '', 'CM1', 'Simon Gagnon', 67852160),
(140, 'Mafoné', 'Laure', '2025-02-19', 'F', '', 'SIL', 'Éva Dubé', 67852161),
(141, 'Towa', 'Sandra', '2025-02-19', 'F', '', 'CM1', 'Léonard St-Pierre', 67852162),
(142, 'Kawo', 'Donfack', '2025-01-28', 'M', 0x77616c6c7061706572666c6172652e636f6d5f77616c6c706170657220283539292e6a7067, 'SIL', 'Maëlle Cormier', 67852024),
(143, 'Noubisi', 'Calvin', '2025-02-10', 'M', '', 'SIL', 'Sacha Gagnon', 67852163),
(144, 'Nzoning', 'Joker', '2025-02-06', 'M', '', 'SIL', 'Gabrielle Thibault', 67852025),
(145, 'Fotso ', 'Loic', '2025-02-27', 'M', '', 'CE1', 'Édouard Roy', 67852164),
(146, 'Kamga', 'Gilles', '2025-02-18', 'M', '', 'CE2', 'Clémentine Lefebvre', 67852026),
(147, 'Madjo', 'Ornela', '2025-02-05', 'F', '', 'CE2', 'Julien Mercier', 67852165),
(148, 'Fokou', 'Amora', '2025-02-11', 'F', '', 'SIL', 'Aurélie Lefort', 67852027),
(149, 'Tchong', 'Alex', '2025-02-12', 'F', '', 'CP', 'Victorien Gauthier', 67852166),
(150, 'Sidze', 'Fred', '2025-02-05', 'M', '', 'CE1', 'Stella Bernard', 67852028),
(151, 'Tchinda', 'Million', '2025-02-04', 'M', '', 'CE1', NULL, NULL),
(152, 'Franck', 'Borel', '2025-02-21', 'M', '', 'SIL', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `enseignants`
--

CREATE TABLE `enseignants` (
  `id_ens` int(11) NOT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `status` enum('Present','Absent','Excuse') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `enseignants`
--

INSERT INTO `enseignants` (`id_ens`, `nom`, `prenom`, `telephone`, `email`, `status`) VALUES
(1, 'Dupont Jean', 'Jean', '676782030', 'jean.dupont@example.com', 'Present'),
(2, 'Martin Marie', 'Martine', '654321098', 'marie.martin@example.com', 'Absent'),
(3, 'Durand Piere', 'Rierre', '654012398', 'pierre.durand@example.com', 'Present'),
(4, 'Lefevre Sophie', 'Sophia', '687543210', 'sophie.lefevre@example.com', 'Excuse'),
(5, 'Moreau Paul', 'Paulin', '656231520', 'paul.moreau@example.com', 'Present'),
(6, 'Dubois Claire', 'Ilaire', '678901234', 'claire.dubois@example.com', 'Absent'),
(7, 'Leroy Marc', 'Marco', '654321098', 'marc.leroy@example.com', 'Present'),
(8, 'Garnier Julie', 'Lie', '654023987', 'julie.garnier@example.com', 'Excuse'),
(9, 'Chevalier Luc', 'HuLk', '675432101', 'luc.chevalier@example.com', 'Present'),
(10, 'Tene Elvis', 'Lelouch', '694340341', 'tene.elvis@example.com', 'Absent'),
(11, 'Gomez Arthur', 'Thur', '676744870', 'gomez.fontaine@example.com', 'Absent'),
(12, 'Yonta Nathalie', 'Thalie', '653654789', 'yonta.fontaine@example.com', 'Absent'),
(13, 'Tchoffo Tasse', 'Dasse', '665478910', 'tchoffo.fontaine@example.com', 'Absent');

-- --------------------------------------------------------

--
-- Structure de la table `notes`
--

CREATE TABLE `notes` (
  `note_id` int(11) NOT NULL,
  `eleve` varchar(50) DEFAULT NULL,
  `matiere` varchar(50) DEFAULT NULL,
  `valeur` float DEFAULT NULL,
  `niveau` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notes`
--

INSERT INTO `notes` (`note_id`, `eleve`, `matiere`, `valeur`, `niveau`) VALUES
(1, 'Tawe Parfait', 'Français', 15, 'CM2'),
(2, 'Tawe Parfait', 'Sciences', 15, 'CM2'),
(3, 'Tawe Parfait', 'Histoire', 10, 'CM2'),
(4, 'Tawe Parfait', 'Géographie', 9, 'CM2'),
(5, 'Tawe Parfait', 'Anglais', 10, 'CM2'),
(6, 'Tawe Parfait', 'Arts Plastiques', 12, 'CM2'),
(7, 'Tawe Parfait', 'Éducation Physique', 10, 'CM2'),
(8, 'Tawe Parfait', 'Musique', 10, 'CM2'),
(9, 'Tawe Parfait', 'TIC', 10, 'CM2'),
(11, 'Tawe Parfait', 'Mathématiques', 11, 'CM2'),
(12, 'Towa', 'Français', 16, 'CM1');

-- --------------------------------------------------------

--
-- Structure de la table `presences`
--

CREATE TABLE `presences` (
  `id_presence` int(11) NOT NULL,
  `eleve` varchar(30) DEFAULT NULL,
  `date_pr` date DEFAULT NULL,
  `matiere` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `presences`
--

INSERT INTO `presences` (`id_presence`, `eleve`, `date_pr`, `matiere`, `status`) VALUES
(1, 'Dupont', '2021-06-04', 'Mathématiques', 'absent'),
(2, 'Durand', '2025-02-15', 'Français', 'present'),
(3, 'Moreau', '2025-02-19', 'Arts Plastiques', 'absent'),
(4, 'Boyer', '2025-02-12', 'Éducation Physique', 'present'),
(5, 'Dumont', '2025-02-18', 'TIC', 'present'),
(6, 'Landry', '2025-02-22', 'Histoire', 'absent'),
(7, 'Gauthier', '2025-02-13', 'Géographie', 'absent'),
(8, 'Garnier', '2025-02-14', 'Français', 'present'),
(9, 'Moreau', '2025-02-19', 'Sciences', 'present'),
(10, 'Lemaire', '2025-02-14', 'Anglais', 'absent'),
(11, 'Leroy', '2025-02-06', 'Mathématiques', 'absent'),
(12, 'Boyer', '2025-02-12', 'Histoire', 'absent'),
(13, 'Lambert', '2025-03-02', 'Sciences', 'present'),
(14, 'Martin', '2025-02-19', 'Histoire', 'present'),
(15, 'Girard', '2025-02-27', 'TIC', 'present'),
(16, 'Gauthier', '2025-02-06', 'Anglais', 'absent');

-- --------------------------------------------------------

--
-- Structure de la table `salle`
--

CREATE TABLE `salle` (
  `id_salle` int(11) NOT NULL,
  `niveau` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `salle`
--

INSERT INTO `salle` (`id_salle`, `niveau`) VALUES
(1, 'SIL'),
(2, 'CP'),
(3, 'CE1'),
(4, 'CE2'),
(5, 'CM1'),
(6, 'CM2');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_uti` int(11) NOT NULL,
  `nom` varchar(30) DEFAULT NULL,
  `motdepasse` varchar(20) DEFAULT NULL,
  `rolle` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_uti`, `nom`, `motdepasse`, `rolle`) VALUES
(1, 'Jean Dupont', 'admin123', 'maitre'),
(2, 'Marie Martin', 'password1', 'maitre'),
(3, 'Martin Yves', 'password2', 'maitre'),
(4, 'Tawe Parfait', '30385', 'maitre'),
(6, 'Dupont Jean', '123', 'maitre'),
(7, 'Lefevre Sophie', '12345', 'maitresse'),
(8, 'Garnier Julie', '12345', 'maitresse'),
(9, 'Yonta Nathalie', '12345', 'maitresse'),
(10, 'Tchoffo Tasse', '12345', 'maitresse'),
(11, 'Maureau Paul', '12345', 'maitre'),
(12, 'Leroy Marc', '00000', 'maitre'),
(13, 'Gomez Arthur', '2025', 'maitre'),
(14, 'Chevalier Luc', '12345', 'maitre'),
(15, 'Guemkam Carel', 'carel12345', 'admin'),
(16, 'Tene elvis', '30385000', 'admin');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cours`
--
ALTER TABLE `cours`
  ADD PRIMARY KEY (`id_cour`);

--
-- Index pour la table `eleves`
--
ALTER TABLE `eleves`
  ADD PRIMARY KEY (`id_eleve`);

--
-- Index pour la table `enseignants`
--
ALTER TABLE `enseignants`
  ADD PRIMARY KEY (`id_ens`);

--
-- Index pour la table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`note_id`);

--
-- Index pour la table `presences`
--
ALTER TABLE `presences`
  ADD PRIMARY KEY (`id_presence`);

--
-- Index pour la table `salle`
--
ALTER TABLE `salle`
  ADD PRIMARY KEY (`id_salle`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_uti`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cours`
--
ALTER TABLE `cours`
  MODIFY `id_cour` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `eleves`
--
ALTER TABLE `eleves`
  MODIFY `id_eleve` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT pour la table `enseignants`
--
ALTER TABLE `enseignants`
  MODIFY `id_ens` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `notes`
--
ALTER TABLE `notes`
  MODIFY `note_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `presences`
--
ALTER TABLE `presences`
  MODIFY `id_presence` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `salle`
--
ALTER TABLE `salle`
  MODIFY `id_salle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_uti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
