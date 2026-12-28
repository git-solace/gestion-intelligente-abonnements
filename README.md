# SmartSub : application intelligente de gestion des abonnements

SmartSub aide à maîtriser son budget : suivre ses abonnements (Netflix, Spotify, salle de sport, logiciels...), enregistrer ses transactions, savoir quand on paie et quoi garder ou supprimer.

![Tableau de bord de SmartSub](docs/smartsub_maquette.png)

## Contenu du dépôt

| Fichier | Contenu |
|---|---|
| [docs/cahier_des_charges.md](docs/cahier_des_charges.md) | Le besoin, les fonctionnalités et les règles |
| [docs/diagrammes_uml.md](docs/diagrammes_uml.md) | Cas d'utilisation, classes, séquence, activité |
| [docs/modele_relationnel.md](docs/modele_relationnel.md) | Relations, clés et schéma des tables |
| [database/schema.sql](database/schema.sql) | Création des tables MySQL |
| [database/donnees.sql](database/donnees.sql) | Données d'exemple |
| [app](app) | L'application PHP |
| [index.html](index.html) | Maquette cliquable, sans base de données |

Maquette en ligne : https://git-solace.github.io/gestion-intelligente-abonnements/

## Lancer l'application

1. Installer [XAMPP](https://www.apachefriends.org) et démarrer **Apache** et **MySQL**.
2. Copier le dossier `app` dans `C:\xampp\htdocs` et le renommer `smartsub`.
3. Ouvrir http://localhost/phpmyadmin, onglet **Importer** : importer `database/schema.sql`, puis `database/donnees.sql`.
4. Ouvrir http://localhost/smartsub

Compte de démonstration : `demo@smartsub.ma`, mot de passe `demo1234`.

## Autrices

Safae ARRADI ALAOUI et Aya CHAROUIF, 2026
