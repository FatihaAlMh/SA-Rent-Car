-- =====================================================================
-- GeoParc - Application Gestion Location Voiture
-- Database schema RECONSTRUCTED from the PHP source code
-- (the original SQL dump was not shipped with the project)
-- =====================================================================
DROP DATABASE IF EXISTS `geopcwry_geoparc`;
CREATE DATABASE `geopcwry_geoparc` CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `geopcwry_geoparc`;

-- ---------------------------------------------------------------------
-- Company settings (single row) : identity, legal ids, VAT, alerts
-- ---------------------------------------------------------------------
CREATE TABLE `compte` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom_ste` VARCHAR(255), `nom_repre` VARCHAR(100), `prenom_repre` VARCHAR(100), `cin_repre` VARCHAR(50),
  `nom_bank` VARCHAR(150), `RIB` VARCHAR(100), `rc` VARCHAR(100), `ice` VARCHAR(100), `idf` VARCHAR(100),
  `cnss` VARCHAR(100), `patente` VARCHAR(100), `adresse` VARCHAR(255), `ville` VARCHAR(100),
  `codepostal` VARCHAR(20), `pays` VARCHAR(100), `email` VARCHAR(150), `tel` VARCHAR(50), `fax` VARCHAR(50),
  `siteweb` VARCHAR(150), `capital` VARCHAR(50),
  `tva` DECIMAL(5,2) DEFAULT 20,
  `devis` VARCHAR(800) COMMENT 'currency code (3 chars) + space + label, e.g. "MAD Dirham marocain"',
  `alert_chained` INT DEFAULT 1000  COMMENT 'km before timing-belt alert',
  `alert_vidange` INT DEFAULT 1000  COMMENT 'km before oil-change alert',
  `alert_assur_visite` INT DEFAULT 1 COMMENT 'months before insurance / tech-visit / authorisation alert',
  `image` VARCHAR(255) COMMENT 'logo file in image/logo/',
  `condition_img` VARCHAR(255) COMMENT 'image of rental conditions'
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Agencies / branches
-- ---------------------------------------------------------------------
CREATE TABLE `agence` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `adresse` VARCHAR(255), `ville` VARCHAR(100), `tel` VARCHAR(50), `fax` VARCHAR(50), `email` VARCHAR(150)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Users of the application (staff)
-- role : "Manager d'entreprise" | "Manager d'agence" | "Utilisateur normal"
-- pass : MD5 hash
-- ---------------------------------------------------------------------
CREATE TABLE `agent` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100), `prenom` VARCHAR(100), `sexe` VARCHAR(10), `tel` VARCHAR(50),
  `email` VARCHAR(150) UNIQUE, `pass` VARCHAR(255), `role` VARCHAR(50), `id_agence` INT
) ENGINE=InnoDB;

-- Per-agent permissions on each module ('yes' / 'no')
CREATE TABLE `role` (
  `id_role` INT AUTO_INCREMENT PRIMARY KEY,
  `code_agent` INT NOT NULL,
  `vehicule` VARCHAR(5) DEFAULT 'no', `categorie` VARCHAR(5) DEFAULT 'no', `reservation` VARCHAR(5) DEFAULT 'no',
  `client` VARCHAR(5) DEFAULT 'no', `agence` VARCHAR(5) DEFAULT 'no', `agent` VARCHAR(5) DEFAULT 'no',
  `entretien` VARCHAR(5) DEFAULT 'no', `devis` VARCHAR(5) DEFAULT 'no', `contrat` VARCHAR(5) DEFAULT 'no',
  `facture` VARCHAR(5) DEFAULT 'no', `parametre` VARCHAR(5) DEFAULT 'no', `statistique` VARCHAR(5) DEFAULT 'no'
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Fleet
-- ---------------------------------------------------------------------
CREATE TABLE `categorie` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `categorie` VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE `vehicule` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `matricule` VARCHAR(50), `marque` VARCHAR(100), `modele` VARCHAR(100), `Carburant` VARCHAR(50),
  `num_chas` VARCHAR(100), `date_achat` DATE NULL,
  `assurance` DATE NULL COMMENT 'insurance expiry', `visit_tech` DATE NULL COMMENT 'next technical visit',
  `cartegrise` VARCHAR(100), `vignette` VARCHAR(100), `autorisation` DATE NULL COMMENT 'circulation authorisation expiry',
  `vidange` INT DEFAULT 0 COMMENT 'km of next oil change', `chaine_distr` INT DEFAULT 0 COMMENT 'km of next timing belt',
  `km_compteur` INT DEFAULT 0, `nbr_porte_vehicule` INT,
  `prix_achat` DECIMAL(12,2) DEFAULT 0, `montant_avance_achat` DECIMAL(12,2) DEFAULT 0 COMMENT 'amount already paid (credit)',
  `mois_rester` INT DEFAULT 0 COMMENT 'remaining monthly instalments', `date_traite` DATE NULL,
  `couleur` VARCHAR(50), `prix_jour` DECIMAL(10,2) DEFAULT 0,
  `id_agence` INT, `id_categorie` INT, `image` VARCHAR(255),
  `etat_car` VARCHAR(50) DEFAULT 'Park' COMMENT 'Park = available',
  `code_doc` VARCHAR(100) COMMENT 'folder key in file_vehicule/'
) ENGINE=InnoDB;

-- Car-loan instalments (traites)
CREATE TABLE `traites` (
  `id_trait` INT AUTO_INCREMENT PRIMARY KEY,
  `id_car` INT, `date_trait` DATE, `prix_trait` DECIMAL(12,2) DEFAULT 0
) ENGINE=InnoDB;

-- Insurance history
CREATE TABLE `assurance` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `date_debut` DATE, `date_fin` DATE, `prix_assurance` DECIMAL(12,2) DEFAULT 0, `id_car` INT
) ENGINE=InnoDB;

-- Technical visit history (table name contains a space in the original code)
CREATE TABLE `visite technique` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `date_visite` DATE, `prix_visite` DECIMAL(12,2) DEFAULT 0, `date_prochaine` DATE, `id_car` INT
) ENGINE=InnoDB;

-- Repairs
CREATE TABLE `reparation` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `type_reparation` VARCHAR(255), `frais_reparation` DECIMAL(12,2) DEFAULT 0, `date_reparation` DATE, `id_vehicule` INT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Customers (individuals or companies)
-- ---------------------------------------------------------------------
CREATE TABLE `client` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100), `prenom` VARCHAR(100), `cin` VARCHAR(50), `date_validite` DATE NULL,
  `permis` VARCHAR(50), `date_delivree` DATE NULL, `passport` VARCHAR(50), `passport_validite` DATE NULL,
  `adresse` VARCHAR(255), `adresse_etranger` VARCHAR(255), `sexe` VARCHAR(10), `type` VARCHAR(50),
  `date_naissance` DATE NULL, `nationalite` VARCHAR(100), `pays` VARCHAR(100), `email` VARCHAR(150), `tel` VARCHAR(50),
  `nom_ste_client` VARCHAR(255), `ice_client` VARCHAR(100), `patente_client` VARCHAR(100), `cnss_client` VARCHAR(100),
  `if_client` VARCHAR(100), `rc_client` VARCHAR(100), `adresse_ste` VARCHAR(255),
  `ville_client` VARCHAR(100), `codepostal_client` VARCHAR(20)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Commercial workflow : Reservation -> Devis (quote) -> Contrat -> Facture
-- ---------------------------------------------------------------------
CREATE TABLE `reservation` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_client` INT, `id_vehicule` INT, `date_livraison` DATE, `date_reception` DATE,
  `num_contrat` VARCHAR(50) NULL
) ENGINE=InnoDB;

CREATE TABLE `devis` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `num_devis` VARCHAR(50), `lieu_livraison` VARCHAR(255), `date_livraison` DATE,
  `lieu_reception` VARCHAR(255), `date_reception` DATE, `prix_jour` DECIMAL(10,2) DEFAULT 0,
  `duree_validite` VARCHAR(50), `mode_reglm` VARCHAR(100), `condiction_reglm` VARCHAR(255),
  `id_client` INT, `id_vehicule` INT, `id_agence` INT, `dateinsert` DATE,
  `num_contrat` VARCHAR(50) NULL
) ENGINE=InnoDB;

CREATE TABLE `contrat` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `num_contrat` VARCHAR(50) UNIQUE, `num_devis` VARCHAR(50) NULL,
  `lieu_livraison` VARCHAR(255), `date_livraison` DATE, `heure_livraison` TIME NULL,
  `lieu_reception` VARCHAR(255), `date_reception` DATE, `heure_reception` TIME NULL,
  `prix_jour` DECIMAL(10,2) DEFAULT 0, `caution` DECIMAL(10,2) DEFAULT 0, `frais_assurance` DECIMAL(10,2) DEFAULT 0,
  `reservoir` VARCHAR(50), `km_depart` INT NULL, `km_retour` INT NULL, `id_conducteursupl` INT NULL,
  `mode_reglm` VARCHAR(100), `condiction_reglm` VARCHAR(255), `date_echeance` DATE NULL,
  `prix_avance` DECIMAL(10,2) DEFAULT 0, `note_compl` TEXT,
  `id_client` INT, `id_vehicule` INT, `id_agence` INT, `dateinsert` DATE,
  `documents_car` VARCHAR(500), `option_car` VARCHAR(500),
  `num_facture` VARCHAR(50) NULL
) ENGINE=InnoDB;

CREATE TABLE `facture` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `num_facture` VARCHAR(50) UNIQUE, `num_contrat` VARCHAR(50), `date_facture` DATE,
  `frais_retard` DECIMAL(10,2) NOT NULL DEFAULT 0, `frais_supl` DECIMAL(10,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Incidents
-- ---------------------------------------------------------------------
CREATE TABLE `accidents` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `num_contrat` VARCHAR(50), `lieu_accident` VARCHAR(255), `date_accident` DATE, `heure_accident` TIME NULL,
  `etat_accident` VARCHAR(100), `note_compl_accident` TEXT
) ENGINE=InnoDB;

CREATE TABLE `infraction` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `num_infraction` VARCHAR(100), `dateInfractions` DATE, `id_vehicule` INT, `id_client` INT,
  `num_contrat` VARCHAR(50), `img_infra` VARCHAR(255)
) ENGINE=InnoDB;

-- Legacy / unused tables referenced by orphan pages (listentretien.php)
CREATE TABLE `entretiens`   (`id` INT AUTO_INCREMENT PRIMARY KEY, `libelle` VARCHAR(255), `date` DATE) ENGINE=InnoDB;
CREATE TABLE `chequeclient` (`id_chequeclient` INT AUTO_INCREMENT PRIMARY KEY, `status` VARCHAR(50), `datepay` DATE NULL) ENGINE=InnoDB;
CREATE TABLE `chequeimp`    (`id` INT AUTO_INCREMENT PRIMARY KEY, `idcheque` INT, `date` DATE, `type` VARCHAR(50)) ENGINE=InnoDB;

-- =====================================================================
-- DEMO DATA
-- =====================================================================
INSERT INTO `compte` (`nom_ste`,`nom_repre`,`prenom_repre`,`cin_repre`,`nom_bank`,`RIB`,`rc`,`ice`,`idf`,`cnss`,`patente`,
 `adresse`,`ville`,`codepostal`,`pays`,`email`,`tel`,`fax`,`siteweb`,`capital`,`tva`,`devis`,`alert_chained`,`alert_vidange`,`alert_assur_visite`,`image`,`condition_img`)
VALUES ('GeoParc Location','ALAMI','Youssef','AB123456','Attijariwafa Bank','007 780 0001234567890123 45','RC12345','001234567000089','IF998877','CNSS556677','PAT4455',
 '12 Bd Mohammed V','Casablanca','20000','Maroc','contact@geoparc.com','+212 522 00 00 00','+212 522 00 00 01','www.geoparc.com','100000',20,'MAD Dirham marocain',1000,1000,1,'logo.png','');

INSERT INTO `agence` (`adresse`,`ville`,`tel`,`fax`,`email`) VALUES
 ('12 Bd Mohammed V','Casablanca','+212 522 00 00 00','+212 522 00 00 01','casa@geoparc.com'),
 ('45 Av Hassan II','Rabat','+212 537 00 00 00','+212 537 00 00 01','rabat@geoparc.com');

-- demo@geoparc.com / 1.2.3.4.5.6  (credentials pre-filled on login.php)
INSERT INTO `agent` (`nom`,`prenom`,`sexe`,`tel`,`email`,`pass`,`role`,`id_agence`) VALUES
 ('Demo','Admin','Homme','0600000000','demo@geoparc.com',MD5('1.2.3.4.5.6'),'Manager d''entreprise',1),
 ('Bennani','Sara','Femme','0611111111','sara@geoparc.com',MD5('1.2.3.4.5.6'),'Manager d''agence',2);

INSERT INTO `role` (`code_agent`,`vehicule`,`categorie`,`reservation`,`client`,`agence`,`agent`,`entretien`,`devis`,`contrat`,`facture`,`parametre`,`statistique`) VALUES
 (1,'yes','yes','yes','yes','yes','yes','yes','yes','yes','yes','yes','yes'),
 (2,'yes','yes','yes','yes','no','no','yes','yes','yes','yes','no','yes');

INSERT INTO `categorie` (`categorie`) VALUES ('Citadine'),('Berline'),('SUV'),('Utilitaire');

INSERT INTO `vehicule` (`matricule`,`marque`,`modele`,`Carburant`,`num_chas`,`date_achat`,`assurance`,`visit_tech`,`cartegrise`,`vignette`,`autorisation`,
 `vidange`,`chaine_distr`,`km_compteur`,`nbr_porte_vehicule`,`prix_achat`,`montant_avance_achat`,`mois_rester`,`date_traite`,`couleur`,`prix_jour`,`id_agence`,`id_categorie`,`image`,`etat_car`,`code_doc`) VALUES
 ('12345-A-1','Dacia','Logan','Diesel','VF1LSRA0001','2023-01-10', DATE_ADD(CURDATE(), INTERVAL 8 MONTH), DATE_ADD(CURDATE(), INTERVAL 5 MONTH),'CG-001','VG-001', DATE_ADD(CURDATE(), INTERVAL 10 MONTH),
   60000,90000,58500,4,140000,80000,12,'2023-02-01','Gris',250,1,1,'dacia logan.jpg','Park','demo1'),
 ('67890-B-6','Renault','Clio','Essence','VF1RJA0002','2022-06-15', DATE_ADD(CURDATE(), INTERVAL 15 DAY), DATE_ADD(CURDATE(), INTERVAL 7 MONTH),'CG-002','VG-002', DATE_ADD(CURDATE(), INTERVAL 9 MONTH),
   45000,120000,40000,5,160000,160000,0,'2022-07-01','Rouge',300,1,1,'clio rouge.jpg','Park','demo2'),
 ('11111-D-1','Dacia','Sandero','Diesel','UU15SDA0003','2024-03-01', DATE_ADD(CURDATE(), INTERVAL 11 MONTH), DATE_ADD(CURDATE(), INTERVAL 20 DAY),'CG-003','VG-003', DATE_ADD(CURDATE(), INTERVAL 6 MONTH),
   30000,60000,29200,5,150000,50000,20,'2024-04-01','Bleu',280,2,1,'dacia-sandero-bleu-iron.jpg','Park','demo3');

INSERT INTO `client` (`nom`,`prenom`,`cin`,`date_validite`,`permis`,`date_delivree`,`passport`,`passport_validite`,`adresse`,`adresse_etranger`,`sexe`,`type`,
 `date_naissance`,`nationalite`,`pays`,`email`,`tel`,`ville_client`,`codepostal_client`) VALUES
 ('El Idrissi','Karim','BE778899','2030-05-01','P-445566','2015-09-10','','','22 Rue Atlas, Casablanca','','Homme','Particulier','1990-04-12','Marocaine','Maroc','karim@mail.com','0622334455','Casablanca','20100'),
 ('Martin','Julie','','', 'P-FR1234','2012-01-20','FR998877','2029-01-01','Hotel Sofitel, Rabat','5 rue de Lyon, Paris','Femme','Particulier','1988-11-03','Française','France','julie@mail.fr','+33600000000','Rabat','10000');

INSERT INTO `contrat` (`num_contrat`,`lieu_livraison`,`date_livraison`,`heure_livraison`,`lieu_reception`,`date_reception`,`heure_reception`,`prix_jour`,`caution`,`frais_assurance`,
 `reservoir`,`km_depart`,`km_retour`,`mode_reglm`,`condiction_reglm`,`date_echeance`,`prix_avance`,`note_compl`,`id_client`,`id_vehicule`,`id_agence`,`dateinsert`,`documents_car`,`option_car`,`num_facture`) VALUES
 ('CTR01012026001','Agence Casablanca', DATE_SUB(CURDATE(), INTERVAL 40 DAY),'10:00:00','Agence Casablanca', DATE_SUB(CURDATE(), INTERVAL 33 DAY),'10:00:00',250,5000,100,
  '1/2',57000,57800,'Espèces','Comptant', DATE_SUB(CURDATE(), INTERVAL 33 DAY),1850,'',1,1,1, DATE_SUB(CURDATE(), INTERVAL 40 DAY),'Carte grise,Assurance','GPS','FAC01012026001'),
 ('CTR01012026002','Aéroport Rabat-Salé', DATE_SUB(CURDATE(), INTERVAL 2 DAY),'09:00:00','Aéroport Rabat-Salé', DATE_ADD(CURDATE(), INTERVAL 5 DAY),'18:00:00',300,5000,150,
  'Plein',40000,NULL,'Carte bancaire','50% avance', DATE_ADD(CURDATE(), INTERVAL 5 DAY),1000,'Client étranger',2,2,2, DATE_SUB(CURDATE(), INTERVAL 2 DAY),'Carte grise,Assurance,Vignette','Siège bébé',NULL);

INSERT INTO `facture` (`num_facture`,`num_contrat`,`date_facture`,`frais_retard`,`frais_supl`) VALUES
 ('FAC01012026001','CTR01012026001', DATE_SUB(CURDATE(), INTERVAL 33 DAY),0,50);

INSERT INTO `reservation` (`id_client`,`id_vehicule`,`date_livraison`,`date_reception`,`num_contrat`) VALUES
 (1,3, DATE_ADD(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 14 DAY), NULL);

INSERT INTO `reparation` (`type_reparation`,`frais_reparation`,`date_reparation`,`id_vehicule`) VALUES ('Plaquettes de frein',800, DATE_SUB(CURDATE(), INTERVAL 20 DAY),1);
INSERT INTO `traites` (`id_car`,`date_trait`,`prix_trait`) VALUES (1, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 5000);
