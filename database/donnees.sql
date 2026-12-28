-- SmartSub : données d'exemple (prix fictifs), à importer après schema.sql
-- Les dates sont calculées à partir du jour de l'import.
SET NAMES utf8mb4;
USE smartsub;

INSERT INTO categorie (id, nom) VALUES
  (1, 'Streaming'), (2, 'Musique'), (3, 'Sport'), (4, 'Logiciel'), (5, 'Téléphone'), (6, 'Internet');

-- Compte de démonstration : demo@smartsub.ma / demo1234
INSERT INTO utilisateur (id, nom, email, mot_de_passe, budget_mensuel) VALUES
  (1, 'Compte démo', 'demo@smartsub.ma', '$2y$10$R8V1kACdo63VUhA7ADXROO.ka5iWSVgL/TuUCRJY6xCbbguui3ga.', 300);

INSERT INTO abonnement
  (id, id_utilisateur, id_categorie, nom_service, prix, frequence, prix_offre_annuelle, date_debut, prochaine_echeance, peu_utilise, statut) VALUES
  (1, 1, 1, 'Netflix', 65, 'mensuel', NULL, DATE_SUB(CURDATE(), INTERVAL 200 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), 0, 'actif'),
  (2, 1, 2, 'Spotify', 50, 'mensuel', 500, DATE_SUB(CURDATE(), INTERVAL 150 DAY), DATE_ADD(CURDATE(), INTERVAL 12 DAY), 0, 'actif'),
  (3, 1, 3, 'Salle de sport', 2400, 'annuel', NULL, DATE_SUB(CURDATE(), INTERVAL 320 DAY), DATE_ADD(CURDATE(), INTERVAL 45 DAY), 1, 'actif');

INSERT INTO transactions (id_abonnement, montant, date_transaction) VALUES
  (3, 2400, DATE_SUB(CURDATE(), INTERVAL 320 DAY)),
  (1, 65, DATE_SUB(CURDATE(), INTERVAL 88 DAY)),
  (1, 65, DATE_SUB(CURDATE(), INTERVAL 58 DAY)),
  (1, 65, DATE_SUB(CURDATE(), INTERVAL 27 DAY)),
  (2, 50, DATE_SUB(CURDATE(), INTERVAL 79 DAY)),
  (2, 50, DATE_SUB(CURDATE(), INTERVAL 49 DAY)),
  (2, 50, DATE_SUB(CURDATE(), INTERVAL 18 DAY));
