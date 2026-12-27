CREATE DATABASE IF NOT EXISTS smartsub CHARACTER SET utf8mb4;
USE smartsub;

CREATE TABLE utilisateur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL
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
  peu_utilise BOOLEAN NOT NULL DEFAULT FALSE,
  CHECK (prochaine_echeance >= date_debut),
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id) ON DELETE CASCADE,
  FOREIGN KEY (id_categorie) REFERENCES categorie(id)
);

CREATE TABLE notification (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_abonnement INT NOT NULL,
  message VARCHAR(255) NOT NULL,
  date_envoi DATE NOT NULL,
  lue BOOLEAN NOT NULL DEFAULT FALSE,
  FOREIGN KEY (id_abonnement) REFERENCES abonnement(id) ON DELETE CASCADE
);

INSERT INTO categorie (nom) VALUES ('Streaming'), ('Musique'), ('Sport'), ('Logiciel');
