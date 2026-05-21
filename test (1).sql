-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 19 mai 2026 à 12:51
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `test`
--

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

CREATE TABLE `avis` (
  `id_users` int(11) DEFAULT NULL,
  `id_film` int(11) DEFAULT NULL,
  `avis` varchar(255) DEFAULT NULL,
  `id_avis` int(11) NOT NULL,
  `id_serie` int(11) DEFAULT NULL,
  `note` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `avis`
--

INSERT INTO `avis` (`id_users`, `id_film`, `avis`, `id_avis`, `id_serie`, `note`) VALUES
(27, 1, 'matrix neo', 25, NULL, 5),
(1, 2, 'lol', 53, NULL, 2),
(1, 18, 'J\'ai adoré le film l\'oeuvre était Glacante', 62, NULL, 5),
(1, 1, 'bien', 68, NULL, 4);

-- --------------------------------------------------------

--
-- Structure de la table `film`
--

CREATE TABLE `film` (
  `id_film` int(11) NOT NULL,
  `film` varchar(50) NOT NULL,
  `image` varchar(250) DEFAULT NULL,
  `synopsis` text NOT NULL,
  `acteur_1` text NOT NULL,
  `acteur_2` text NOT NULL,
  `acteur_3` text NOT NULL,
  `wiki1` varchar(255) DEFAULT NULL,
  `wiki2` varchar(255) DEFAULT NULL,
  `wiki3` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `film`
--

INSERT INTO `film` (`id_film`, `film`, `image`, `synopsis`, `acteur_1`, `acteur_2`, `acteur_3`, `wiki1`, `wiki2`, `wiki3`) VALUES
(1, 'MATRIX', 'uploads/film.webp', 'Programmeur anonyme dans un service administratif le jour, Thomas Anderson devient Neo la nuit venue. Sous ce pseudonyme, il est l\'un des pirates les plus recherchés du cyberespace. À cheval entre deux mondes, Neo est assailli par d\'étranges songes et des messages cryptés provenant d\'un certain Morpheus. Celui-ci l\'exhorte à aller au-delà des apparences et à trouver la réponse à la question qui hante constamment ses pensées : qu\'est-ce que la Matrice ?', 'Keanu Reeves', 'Carrie-Anne Moss\r\n', 'Laurence Fisburne', 'https://fr.wikipedia.org/wiki/Keanu_Reeves', 'https://fr.wikipedia.org/wiki/Carrie-Anne_Moss', 'https://fr.wikipedia.org/wiki/Laurence_Fishburne'),
(2, 'Titanic', 'uploads/film_1.webp', 'En 1997, l\'épave du Titanic est l\'objet d\'une exploration fiévreuse, menée par des chercheurs de trésor en quête d\'un diamant bleu qui se trouvait à bord. Frappée par un reportage télévisé, l\'une des rescapées du naufrage, âgée de 102 ans, Rose DeWitt, se rend sur place et évoque ses souvenirs. 1912. Fiancée à un industriel arrogant, Rose croise sur le bateau un artiste sans le sou', 'Leonardo Dicaprio', 'Kate Winslet', 'Billy Zane', NULL, NULL, NULL),
(3, 'Avengers 4', 'uploads/film_2.webp', 'Le Titan Thanos, ayant réussi à s\'approprier les six Pierres d\'Infinité et à les réunir sur le Gantelet doré, a pu réaliser son objectif de pulvériser la moitié de la population de l\'Univers. Cinq ans plus tard, Scott Lang, alias Ant-Man, parvient à s\'échapper de la dimension subatomique où il était coincé. Il propose aux Avengers une solution pour faire revenir à la vie tous les êtres disparus, dont leurs alliés et coéquipiers : récupérer les Pierres d\'Infinité dans le passé.', 'Robert Downey Jr', 'Chris Evans', 'Chris Hemsworth', 'https://fr.wikipedia.org/wiki/Robert_Downey_Jr.', 'https://fr.wikipedia.org/wiki/Chris_Evans_(acteur)', 'https://fr.wikipedia.org/wiki/Chris_Evans_(acteur)'),
(4, 'Avengers 3', 'uploads/film_3.avif', 'Le Titan Thanos, ayant réussi à s\'approprier les six Pierres d\'Infinité et à les réunir sur le Gantelet doré, a pu réaliser son objectif de pulvériser la moitié de la population de l\'Univers. Cinq ans plus tard, Scott Lang, alias Ant-Man, parvient à s\'échapper de la dimension subatomique où il était coincé. Il propose aux Avengers une solution pour faire revenir à la vie tous les êtres disparus, dont leurs alliés et coéquipiers : récupérer les Pierres d\'Infinité dans le passé.', 'Robert Downew Jr', 'Chris Evans', 'Chris Hemsworth', 'https://fr.wikipedia.org/wiki/Robert_Downey_Jr.', 'https://fr.wikipedia.org/wiki/Chris_Evans_(acteur)', 'https://fr.wikipedia.org/wiki/Chris_Evans_(acteur)'),
(5, 'Interstellar', 'uploads/film_3.jpg', 'Dans un proche futur, la Terre est devenue hostile pour l\'homme. Les tempêtes de sable sont fréquentes et il n\'y a plus que le maïs qui peut être cultivé, en raison d\'un sol trop aride. Cooper est un pilote, recyclé en agriculteur, qui vit avec son fils et sa fille dans la ferme familiale.', 'Matthew McConaughey', 'Anne Hathaway', 'Jessica Chastain', 'https://fr.wikipedia.org/wiki/Matthew_McConaughey', 'https://fr.wikipedia.org/wiki/Anne_Hathaway', 'https://fr.wikipedia.org/wiki/Jessica_Chastain'),
(11, 'Projet Derniere Chance', 'uploads/new.jpeg', 'Un professeur de sciences se réveille seul à bord d’un vaisseau spatial, sans mémoire.\r\nPetit à petit, il comprend qu’il est la dernière chance de l’humanité : il doit résoudre une énigme scientifique liée à une substance qui menace le Soleil.', 'Ryan Gosling', 'Sandra Huller', 'Milana Vayntrub', 'https://fr.wikipedia.org/wiki/Ryan_Gosling', 'https://fr.wikipedia.org/wiki/Sandra_H%C3%BCller', 'https://fr.wikipedia.org/wiki/Milana_Vayntrub'),
(12, 'Le Rêve américain (2026)', 'uploads/new_4.jpg', 'Deux Français sans réseau ni argent partent de situations modestes (vidéo-club / ménage à l’aéroport) et deviennent agents influents dans le monde du basket NBA.\r\nC’est une histoire de réussite inspirée de faits réels', 'Jean Pascal Zadi', 'Raphaël Quenard', 'Olga Mouak', 'https://fr.wikipedia.org/wiki/Jean-Pascal_Zadi', 'https://fr.wikipedia.org/wiki/Rapha%C3%ABl_Quenard', 'https://www.imdb.com/fr/name/nm10138559/#:~:text=Olga%20Mouak%20est%20une%20actrice,th%C3%A9orie%20de%20l\'art%20dramatique.'),
(13, 'Michael', 'uploads/new_3.webp', 'Le film retrace la vie de Michael Jackson, de ses débuts avec les Jackson 5 jusqu’à son ascension en icône mondiale, en passant par ses succès, ses conflits et sa carrière solo.', 'Jaafar Jackson', 'Colman Domingo', 'Nia Long', 'https://fr.wikipedia.org/wiki/Jaafar_Jackson', 'https://fr.wikipedia.org/wiki/Colman_Domingo', 'https://fr.wikipedia.org/wiki/Nia_Long'),
(14, 'Hamnet', 'uploads/new_2.jpeg', 'Hamnet est adapté du roman de Maggie O’Farrell.\r\n\r\nL’histoire se déroule dans l’Angleterre du XVIe siècle et suit la vie de la famille de William Shakespeare.\r\nLe film se concentre surtout sur la relation entre Shakespeare et sa femme Agnes, et sur la mort de leur fils Hamnet, un événement tragique qui aurait inspiré la pièce Hamlet', 'Jessie Buckley', 'Paul Mescal', 'Joe Alwyn', 'https://fr.wikipedia.org/wiki/Jessie_Buckley', 'https://fr.wikipedia.org/wiki/Paul_Mescal', 'https://fr.wikipedia.org/wiki/Joe_Alwyn'),
(15, 'infiltre(é)', 'uploads/new_1.jpeg', 'Le film suit Maxime, un fonctionnaire de police enthousiaste mais maladroit qui rêve d’intégrer une prestigieuse unité d’infiltration de la police. Après plusieurs échecs au concours, il obtient enfin une chance lorsque sa supérieure lui confie une mission sensible.\r\n\r\nProblème : pour infiltrer un gang criminel dirigé par Tonton, composé principalement de femmes, Maxime doit se faire passer pour une femme appelée Lupita.\r\n\r\nCette mission d’infiltration va l’entraîner dans une série de situations absurdes et dangereuses, mêlant comédie, déguisement et enquête policière.', 'Ahmed Sylla', 'Kaaris', 'Michèle Laroque', 'https://fr.wikipedia.org/wiki/Ahmed_Sylla', 'https://fr.wikipedia.org/wiki/Kaaris', 'https://fr.wikipedia.org/wiki/Mich%C3%A8le_Laroque'),
(18, 'Obsession', 'uploads/obsession.jpeg', 'Un homme fait le vœu qu\'une belle femme tombe amoureuse de lui. Malheureusement, ce vœu a des conséquences terribles lorsqu\'elle commence à adopter un comportement de plus en plus inquiétant et obsessionnel.', 'Inde Navarrette', 'Michael Johnston', 'Cooper Tomlinson', 'https://fr.wikipedia.org/wiki/Inde_Navarrette', 'https://fr.wikipedia.org/wiki/Michael_Johnston_(acteur)', 'https://www.imdb.com/fr/name/nm7831367/');

-- --------------------------------------------------------

--
-- Structure de la table `serie`
--

CREATE TABLE `serie` (
  `serie` text NOT NULL,
  `id_serie` int(11) NOT NULL,
  `acteur_1` text NOT NULL,
  `acteur_2` text NOT NULL,
  `wiki1` varchar(255) DEFAULT NULL,
  `wiki2` varchar(255) DEFAULT NULL,
  `wiki3` varchar(255) DEFAULT NULL,
  `acteur_3` text NOT NULL,
  `synopsis` text NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `serie`
--

INSERT INTO `serie` (`serie`, `id_serie`, `acteur_1`, `acteur_2`, `wiki1`, `wiki2`, `wiki3`, `acteur_3`, `synopsis`, `image`) VALUES
('Flash', 1, 'Grant Gustin', 'Candice Patton', 'https://en.wikipedia.org/wiki/Grant_Gustin', 'https://en.wikipedia.org/wiki/Candice_Patton', 'https://en.wikipedia.org/wiki/Tom_Cavanagh_(actor)', 'Tom Cavanagh', 'À la suite d\'un accident de laboratoire au cours duquel il est frappé par la foudre, le chercheur Barry Allen, qui travaille pour le département de la police scientifique, découvre qu\'il est capable de se déplacer à une vitesse supersonique.', 'uploads/serie.webp'),
('uploads/Superman et Lois', 2, 'Tyler Hoechlin', 'Elizabeth Tulloch', 'https://en.wikipedia.org/wiki/Tyler_Hoechlin', 'https://en.wikipedia.org/wiki/Elizabeth_Tulloch', 'https://en.wikipedia.org/wiki/Jordan_Elsass', 'Jordan Elsass', 'Les aventures du couple Superman et Lois Lane, qui tentent tant bien que mal de mener de front une vie professionnelle agitée et une vie familiale qui l\'est au moins tout autant en tant que parents.', 'uploads/serie_1.webp'),
('Les Sopranos', 3, 'James Gandolfini', 'Edie Falco', 'https://en.wikipedia.org/wiki/James_Gandolfini', 'https://en.wikipedia.org/wiki/Edie_Falco', 'https://en.wikipedia.org/wiki/Michael_Imperioli', 'Michael Imperioli', 'Tony Soprano, gangster habitant dans le New Jersey, souffre de crises de panique et doit voir en secret un analyste, le docteur Jennifer Melfi. La série suit ses problèmes de famille et sa carrière criminelle sur plusieurs années.', 'uploads/serie_2.jpg'),
('Arrow', 4, 'Stephen Amell', 'David Ramsey', 'https://en.wikipedia.org/wiki/Stephen_Amell', 'https://en.wikipedia.org/wiki/David_Ramsey', 'https://en.wikipedia.org/wiki/Katie_Cassidy', 'Katie Cassidy', 'Disparu en mer avec son père et sa petite amie après un violent naufrage, le milliardaire et playboy Oliver Queen est retrouvé vivant cinq ans plus tard, complètement transformé.', 'uploads/serie_3.webp'),
('Euphoria', 5, 'Zendaya', 'Sydney Sweeney', 'https://en.wikipedia.org/wiki/Zendaya', 'https://en.wikipedia.org/wiki/Sydney_Sweeney', 'https://en.wikipedia.org/wiki/Jacob_Elordi', 'Jacob Elordi', 'Produite par Drake, \'Euphoria\' suit les tumultes de lycéens qui naviguent entre alcool, sexe, drogue et quête identitaire', 'uploads/serie_4.webp'),
('One Piece(live action)', 6, 'Inaki Godoy', 'Mackenyu', 'https://fr.wikipedia.org/wiki/I%C3%B1aki_Godoy', 'https://fr.wikipedia.org/wiki/Mackenyu', 'https://fr.wikipedia.org/wiki/Taz_Skylar', 'Taz Skylar', 'Monkey D. Luffy, un jeune aventurier qui a toujours rêvé d\'une vie de liberté, quitte son village pour se lancer dans un périlleux voyage. Son objectif : devenir le roi des pirates en trouvant le légendaire trésor, le One Piece. Cependant, pour atteindre ce but, Luffy doit d\'abord assembler un équipage, trouver un navire, naviguer à travers les océans, échapper à la Marine qui le poursuit, et se montrer plus astucieux que ses redoutables rivaux qui se dressent sur son chemin à chaque étape de son périple', 'uploads/one-piece-netflix-lifespan-v0-7plciuy91gpg1.webp'),
('The Boys', 7, 'Karl urban', 'Jack Quaid', 'https://fr.wikipedia.org/wiki/Karl_Urban', 'https://fr.wikipedia.org/wiki/Jack_Quaid', 'https://fr.wikipedia.org/wiki/Antony_Starr', 'Antony Starr', 'Lorsque les super-héros abusent de leurs super-pouvoirs au lieu de les utiliser pour faire le bien, les Boys se lancent dans une quête héroïque pour révéler la vérité sur The Seven et Vought, le conglomérat qui couvre leurs sales secrets.', 'uploads/the_boys.jpeg');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'fernand', 'malaure6'),
(9, 'fernandbakoua@yahoo.com', 'hgyyg'),
(11, 'yannoutrack@protonmail.com', '2'),
(12, 'zxzc', 'crvr'),
(13, 'sc', 'czr'),
(14, 'd', 'r'),
(15, '', ''),
(16, 'zefr', 'rfa'),
(17, 'rf', 'ref'),
(18, 'rfer', 'efag'),
(19, 'frz', 'rffa'),
(20, 'gtge', 'tgeg'),
(21, 'grsg', 'geg'),
(22, 'evtg', 'greg'),
(23, 'erg', 'gtgt'),
(24, 'rhyhyr', 'htrhy'),
(25, 'ert', 'h(te'),
(26, 'emma', 'malaure6'),
(27, 'jugg', 'losky'),
(28, 'bakoufer', 'malaure6');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id_avis`),
  ADD KEY `id_users` (`id_users`),
  ADD KEY `id_film` (`id_film`),
  ADD KEY `fk_avis_serie` (`id_serie`);

--
-- Index pour la table `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id_film`);

--
-- Index pour la table `serie`
--
ALTER TABLE `serie`
  ADD PRIMARY KEY (`id_serie`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `avis`
--
ALTER TABLE `avis`
  MODIFY `id_avis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT pour la table `film`
--
ALTER TABLE `film`
  MODIFY `id_film` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `serie`
--
ALTER TABLE `serie`
  MODIFY `id_serie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `avis_ibfk_1` FOREIGN KEY (`id_users`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `avis_ibfk_2` FOREIGN KEY (`id_film`) REFERENCES `film` (`id_film`),
  ADD CONSTRAINT `fk_avis_serie` FOREIGN KEY (`id_serie`) REFERENCES `serie` (`id_serie`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
