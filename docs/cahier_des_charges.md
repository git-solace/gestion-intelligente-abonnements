# Cahier des charges : SmartSub

Application intelligente de gestion des abonnements

Autrices : Safae ARRADI ALAOUI et Aya CHAROUIF · Version 1.0 · Décembre 2026

## 1. Contexte et problématique

Une personne cumule souvent plusieurs abonnements : Netflix, Spotify, une salle de sport, un logiciel. Chacun a son prix et sa date de paiement. Elle oublie des renouvellements, ne connaît pas son total et continue de payer des services peu utilisés.

**Problématique :** comment aider une personne à maîtriser son budget, en rassemblant ses abonnements, en suivant ses transactions et en l'aidant à décider quoi garder ?

## 2. Objectifs

- Rassembler tous les abonnements au même endroit.
- Savoir combien on dépense, par mois et par an.
- Savoir quand on paie, et être prévenu avant.
- Garder l'historique des paiements (transactions).
- Comparer ses dépenses à un budget mensuel.
- Ajouter, modifier ou supprimer un abonnement facilement.
- Recevoir des conseils pour économiser.

## 3. Périmètre

Le projet comprend la conception (cahier des charges, diagrammes UML, modèle relationnel), la base de données avec des données d'exemple, et une application web qui lit et modifie cette base. SmartSub n'effectue aucun paiement réel et ne se connecte pas aux comptes Netflix ou Spotify : l'utilisateur saisit ses abonnements et indique quand il a payé.

**Une transaction**, dans ce projet, est un paiement effectué pour un abonnement : un montant et une date.

## 4. Acteur

**Utilisateur** : il crée un compte, gère ses abonnements et ses transactions, consulte son tableau de bord et ses conseils.

## 5. Exigences fonctionnelles

| Réf. | Fonctionnalité | Priorité |
|---|---|---|
| F1 | S'inscrire et se connecter | Essentielle |
| F2 | Ajouter un abonnement | Essentielle |
| F3 | Modifier un abonnement | Essentielle |
| F4 | Résilier ou supprimer un abonnement | Essentielle |
| F5 | Consulter la liste, avec la catégorie de chacun | Essentielle |
| F6 | Voir le total des dépenses par mois et par an | Essentielle |
| F7 | Voir les prochaines dates de paiement | Essentielle |
| F8 | Enregistrer un paiement (transaction) | Essentielle |
| F9 | Consulter l'historique des transactions | Essentielle |
| F10 | Fixer un budget mensuel | Importante |
| F11 | Voir une alerte quand un paiement est dû dans 7 jours ou moins | Importante |
| F12 | Recevoir des conseils d'économie | Importante |

## 6. Fonctionnalités intelligentes

L'application applique des règles simples et explicables :

| Règle | Condition | Conseil affiché |
|---|---|---|
| Budget dépassé | Le coût mensuel total dépasse le budget | « Vos abonnements dépassent votre budget » |
| Abonnement coûteux | Il dépasse 30 % du total mensuel (avec au moins deux abonnements) | « Il représente … % de vos abonnements » |
| Doublon | Deux abonnements actifs dans la même catégorie | « Avez-vous besoin de tout ? » |
| Offre annuelle | Le prix annuel est inférieur à 12 mensualités | « L'offre annuelle économiserait … par an » |
| Peu utilisé | L'utilisateur l'a marqué « peu utilisé » | « Le résilier économiserait … par an » |

## 7. Règles de gestion

- R1. Un utilisateur possède zéro, un ou plusieurs abonnements.
- R2. Un abonnement appartient à un seul utilisateur et à une seule catégorie.
- R3. Un abonnement est mensuel ou annuel.
- R4. Le coût mensuel d'un abonnement annuel est son prix divisé par 12.
- R5. Le prix est strictement positif.
- R6. La prochaine échéance ne peut pas précéder la date de début.
- R7. Marquer un abonnement comme payé crée une transaction et avance l'échéance d'un mois ou d'un an.
- R8. Une transaction concerne un seul abonnement ; un abonnement a zéro, une ou plusieurs transactions.
- R9. Résilier un abonnement l'enlève des calculs mais conserve ses transactions.
- R10. Supprimer un abonnement supprime aussi ses transactions.

## 8. Exemple (prix fictifs)

| Abonnement | Catégorie | Prix | Fréquence | Coût mensuel |
|---|---|---|---|---|
| Netflix | Streaming | 65 DH | Mensuel | 65 DH |
| Spotify | Musique | 50 DH | Mensuel | 50 DH |
| Salle de sport | Sport | 2 400 DH | Annuel | 200 DH |
| **Total** | | | | **315 DH par mois, 3 780 DH par an** |

La salle de sport représente 63 % du total : la règle « abonnement coûteux » se déclenche. Avec un budget de 300 DH, la règle « budget dépassé » se déclenche aussi (15 DH de trop).

## 9. Exigences non fonctionnelles

- Interface simple, lisible sur téléphone.
- Mots de passe hachés, jamais stockés en clair.
- Aucune donnée bancaire enregistrée.
- Chaque utilisateur ne voit que ses propres données.
- Requêtes préparées contre les injections SQL.

## 10. Technologies utilisées

HTML, CSS, PHP et MySQL (XAMPP) pour l'application ; JavaScript pour la maquette cliquable ; Git et GitHub.

## 11. Livrables

- Ce cahier des charges
- Les [diagrammes UML](diagrammes_uml.md)
- Le [modèle relationnel](modele_relationnel.md)
- Le [schéma des tables](../database/schema.sql) et les [données d'exemple](../database/donnees.sql)
- L'application web (dossier `app`)
- La maquette cliquable
- Le dépôt GitHub
