--
-- Base de données: `concessionnaire`
--

CREATE DATABASE IF NOT EXISTS `concessionnaire` DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE `concessionnaire`;

DROP TABLE IF EXISTS `utilisateurs`;
DROP TABLE IF EXISTS `vehicules`;
-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `identifiant` varchar(190) COLLATE utf8_unicode_ci NOT NULL,
  `motdepasse` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `role` enum('utilisateur','administrateur') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'utilisateur',
  PRIMARY KEY (`id`),
  UNIQUE KEY `identifiant` (`identifiant`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Contenu de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `identifiant`, `motdepasse`, `role`) VALUES
(1, 'Concessionnaire', '$2y$10$jtyEazSfw4o1fr1K4onQ2eCPnxFrzxCYIGYo5b4Fa5GBZEbloO/U2', 'administrateur'),
(2, 'admin_quentin', '$2y$10$ytg3D1BPY1vxVdjM8mn9iePwUkkAggc.cN8WyDOd24BDJgQIDnWYy', 'administrateur'),
(3, 'admin_chef', '$2y$10$lbi525u5Vj1iZYff35nWhen.EX.Bq2.j4I2m1fW/U3xJ3RkVP5uW2', 'administrateur'),
(4, 'vendeur1', '$2y$10$RP1DomLNfgXmDG5SJ7EHHewvWovDXTPUh0xfUIlP5/kT4Pt/pkDbu', 'utilisateur'),
(5, 'vendeur2', '$2y$10$nIwEZMWdOdpBbgL8KNHk8ewhFO9i0La0.Hbnb1FpEIh2kO7EXWTUu', 'utilisateur'),
(6, 'j.dubois', '$2y$10$Jqlz2eLRK7YM1L4QO5uFoe0YUmA2AG5a64/lgpBBhr62AppYmORpK', 'utilisateur'),
(7, 'c.laurent', '$2y$10$QUa6f9WvGUXrN9ARGa7NOu0Qlm/GIzfibZ3EvqU3mj2tDOefpy/kW', 'utilisateur'),
(8, 'm.simon', '$2y$10$2I04/qt0VjPbhF/YDgph2eGZigfBNHW8SvrhThLg9taXJwoEfEEZa', 'utilisateur'),
(9, 's.michel', '$2y$10$v7DaAbgxvxlNNaszfrADAeeuNuJphTsWiK3Lg78ep2Ug/VRDDQ2HO', 'utilisateur'),
(10, 'a.lefebvre', '$2y$10$cW.upnunyUcwDD57PJ36XeIYl3MMR9tF1PBm12Qz6r78Q1H8Lg9Wm', 'utilisateur'),
(11, 'l.leroy', '$2y$10$U7QkhemBzuRNDIexgoA1TOvmMhSI8OcbFztKY5mBTNeu/KK8GJl.a', 'utilisateur'),
(12, 'n.roux', '$2y$10$Wg25R6WULwj0xMm9cbvoi.py4plgRt2OdMpBayXjC84nAGIBc49fy', 'utilisateur'),
(13, 'e.david', '$2y$10$fvZnl9Hx9RXd.j4mlREA8eZWnfVBJcS/Ohvxu6TNFM4wngEgd4Xde', 'utilisateur'),
(14, 'r.bertrand', '$2y$10$PjDQZG4xaPhXrzA3B.xuweBHXUZBjQR7V3eZwV0uOlbwiawHv0mzm', 'utilisateur'),
(15, 'm.robert', '$2y$10$BzqhFs164v4EKZHrIHp7ieR.KG2Bdd0e0B9lGKLCpSB1rgVYPyJN2', 'utilisateur'),
(16, 'p.richard', '$2y$10$AvfW0Uh0hYfHR6LqcTkBdubNpFBy3cnEEckSJXMYfNp0pbU8mQLYC', 'utilisateur'),
(17, 'c.petit', '$2y$10$E5amlub5tMFZKhjY2o6J3O03OX8LWgJ5nmTWgIdWamTJxP.NFIoxC', 'utilisateur'),
(18, 'h.durand', '$2y$10$s6s5CRXBSSyDCDy76I6L0.3yWs5w/c2ONqMeaSJqXd5r/lTMe/YIi', 'utilisateur'),
(19, 'i.garnier', '$2y$10$.Vti9sfvivvweBmEO9lsEuL/CHoOjc45uHVfpQgWs2xV1wRqFP1QW', 'utilisateur'),
(20, 't.faure', '$2y$10$aV.FHYbpEkMSx8/9DKBU1u/WRhF4NLCR9nA2xjtKApL6nB/a2ruQ2', 'utilisateur');

--
-- Structure de la table `vehicules`
--

CREATE TABLE `vehicules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom_vehicule` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `marque` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `annee_vehicule` year(4) NOT NULL,
  `carburant` enum('Essence','Diesel','Hybride','Electrique') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'Essence',
  `kilometrage` int(11) NOT NULL DEFAULT '0',
  `prix` decimal(10,2) NOT NULL DEFAULT '0.00',
  `statut` enum('Disponible','Vendu','Réservé') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'Disponible',
  `description` text COLLATE utf8_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=31 ;

--
-- Contenu de la table `vehicules`
--

INSERT INTO `vehicules` (`id`, `nom_vehicule`, `marque`, `annee_vehicule`, `carburant`, `kilometrage`, `prix`, `statut`, `description`) VALUES
(1, 'Peugeot 206', 'Peugeot', 1998, 'Essence', 168500, 2900.00, 'Disponible', 'Citadine fiable, entretien suivi, contrôle technique à jour.'),
(2, 'Nissan Qashqai', 'Nissan', 2007, 'Diesel', 142000, 6490.00, 'Disponible', 'SUV compact familial, climatisation automatique et régulateur.'),
(3, 'Renault Clio V', 'Renault', 2022, 'Essence', 28400, 15990.00, 'Disponible', 'Finition Techno, écran tactile, caméra de recul, première main.'),
(4, 'Peugeot 208 GT', 'Peugeot', 2023, 'Electrique', 14500, 24800.00, 'Disponible', 'e-208 136 ch, autonomie 360 km WLTP, câble de recharge fourni.'),
(5, 'Citroën C3 Aircross', 'Citroën', 2021, 'Essence', 41200, 16400.00, 'Réservé', 'SUV urbain confortable, sièges Advanced Comfort, radars AR.'),
(6, 'Dacia Sandero Stepway', 'Dacia', 2023, 'Essence', 19800, 14900.00, 'Disponible', 'Version Extreme, barres de toit modulables, Apple CarPlay.'),
(7, 'Volkswagen Golf 8', 'Volkswagen', 2021, 'Hybride', 46300, 23900.00, 'Disponible', 'eTSI 150 ch DSG7, tableau de bord numérique, phares LED.'),
(8, 'Toyota Yaris Hybride', 'Toyota', 2022, 'Hybride', 31000, 19500.00, 'Disponible', 'Boîte automatique e-CVT, consommation urbaine très faible.'),
(9, 'Peugeot 3008 Allure', 'Peugeot', 2020, 'Diesel', 68500, 21900.00, 'Disponible', 'BlueHDi 130 EAT8, i-Cockpit, hayon mains libres.'),
(10, 'Renault Captur E-Tech', 'Renault', 2023, 'Hybride', 18200, 24500.00, 'Réservé', 'Hybride 145 ch, carrosserie bi-ton gris et toit noir.'),
(11, 'Tesla Model 3', 'Tesla', 2023, 'Electrique', 22100, 34900.00, 'Disponible', 'Propulsion, Autopilot inclus, toit vitré panoramique.'),
(12, 'Audi A3 Sportback', 'Audi', 2020, 'Essence', 54700, 25400.00, 'Vendu', '35 TFSI S-Line, jantes 18 pouces, virtual cockpit.'),
(13, 'BMW Série 1 118i', 'BMW', 2021, 'Essence', 49000, 26200.00, 'Disponible', 'Finition M Sport, boîte automatique, sièges chauffants.'),
(14, 'Ford Puma ST-Line', 'Ford', 2022, 'Hybride', 33600, 20400.00, 'Disponible', 'EcoBoost mHEV 125 ch, coffre MegaBox très pratique.'),
(15, 'Hyundai Tucson', 'Hyundai', 2022, 'Hybride', 39400, 29800.00, 'Disponible', 'Hybrid 230 ch Creative, garantie constructeur restante.'),
(16, 'Kia Niro EV', 'Kia', 2023, 'Electrique', 16900, 31500.00, 'Disponible', 'Batterie 64.8 kWh, pompe à chaleur, charge rapide DC.'),
(17, 'Opel Corsa F', 'Opel', 2020, 'Essence', 52300, 12900.00, 'Disponible', '1.2 100 ch Elegance, faible kilométrage, carnet complet.'),
(18, 'Fiat 500e', 'Fiat', 2022, 'Electrique', 12400, 18900.00, 'Réservé', 'Icône urbaine 118 ch, finition La Prima, chargeur 11 kW.'),
(19, 'Mercedes Classe A 200', 'Mercedes', 2021, 'Essence', 44800, 28900.00, 'Disponible', 'AMG Line, double écran MBUX, éclairage d''ambiance.'),
(20, 'Skoda Octavia Combi', 'Skoda', 2019, 'Diesel', 89500, 16800.00, 'Disponible', 'Break spacieux 2.0 TDI 150, attelage amovible inclus.'),
(21, 'Renault Mégane E-Tech', 'Renault', 2024, 'Electrique', 8900, 32900.00, 'Disponible', 'EV60 220 ch Optimum Charge, système Google intégré.'),
(22, 'Peugeot 308 SW', 'Peugeot', 2022, 'Hybride', 37100, 26500.00, 'Disponible', 'Hybride rechargeable 180 ch, grand volume de coffre.'),
(23, 'Citroën C4 Shine', 'Citroën', 2021, 'Diesel', 58000, 17900.00, 'Vendu', 'BlueHDi 130 EAT8, affichage tête haute, suspensions confort.'),
(24, 'Dacia Duster', 'Dacia', 2020, 'Diesel', 74200, 15200.00, 'Disponible', 'Blue dCi 115 4x2 Prestige, caméra multivues, GPS.'),
(25, 'Volkswagen T-Roc', 'Volkswagen', 2022, 'Essence', 29500, 25900.00, 'Disponible', '1.5 TSI 150 R-Line, régulateur adaptatif ACC.'),
(26, 'Toyota Corolla Touring', 'Toyota', 2021, 'Hybride', 51400, 22400.00, 'Disponible', '122h Design, break hybride fiable et économique.'),
(27, 'Volvo XC40 Recharge', 'Volvo', 2023, 'Electrique', 19300, 38500.00, 'Disponible', 'Finition Plus, aides à la conduite avancées, état neuf.'),
(28, 'Seat Ibiza FR', 'Seat', 2019, 'Essence', 64000, 13400.00, 'Vendu', '1.0 TSI 115 ch, châssis sport, pack full LED.'),
(29, 'Renault Kangoo Express', 'Renault', 2021, 'Diesel', 61800, 16200.00, 'Disponible', 'Utilitaire 2 places, cloison tôlée, porte latérale coulissante.'),
(30, 'Peugeot 5008 GT', 'Peugeot', 2023, 'Hybride', 24600, 35400.00, 'Disponible', 'SUV 7 places modulables, finition haut de gamme, caméra 360.');