-- SmartSub : création de la base et des tables
-- Attention : relancer ce script efface les données existantes.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS smartsub CHARACTER SET utf8mb4;
USE smartsub;

DROP TABLE IF EXISTS notification;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS abonnement;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE utilisateur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  budget_mensuel DECIMAL(8,2) NOT NULL DEFAULT 0 CHECK (budget_mensuel >= 0)
);

CREATE TABLE categorie (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE abonnement (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_utilisateur INT NOT NULL,
  id_categorie INT NOT NULL,
  nom_service VARCHAR(120) NOT NULL,
  prix DECIMAL(8,2) NOT NULL CHECK (prix > 0),
  frequence ENUM('mensuel','annuel') NOT NULL,
  prix_offre_annuelle DECIMAL(8,2) NULL,
  date_debut DATE NOT NULL,
  prochaine_echeance DATE NOT NULL,
  peu_utilise BOOLEAN NOT NULL DEFAULT 0,
  statut ENUM('actif','resilie') NOT NULL DEFAULT 'actif',
  CHECK (prochaine_echeance >= date_debut),
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id) ON DELETE CASCADE,
  FOREIGN KEY (id_categorie) REFERENCES categorie(id)
);

CREATE TABLE transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_abonnement INT NOT NULL,
  montant DECIMAL(8,2) NOT NULL CHECK (montant > 0),
  date_transaction DATE NOT NULL,
  FOREIGN KEY (id_abonnement) REFERENCES abonnement(id) ON DELETE CASCADE
);
