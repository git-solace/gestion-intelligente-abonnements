# Cahier des charges : SmartSub

Application intelligente de gestion des abonnements

Auteur : Safae ARRADI ALAOUI · Version 1.0 · Décembre 2026

## 1. Contexte et problématique

Une personne cumule souvent plusieurs abonnements : Netflix, Spotify, une salle de sport, un logiciel. Chacun a son prix et sa date de paiement. Elle oublie des renouvellements, ne connaît pas son total et continue de payer des services peu utilisés.

**Problématique :** comment concevoir une application qui rassemble les abonnements, suit les dépenses et aide l'utilisateur à décider lesquels garder ?

## 2. Objectifs

- Rassembler tous les abonnements au même endroit.
- Savoir combien on dépense, par mois et par an.
- Savoir quand on paie, et être prévenu avant.
- Ajouter, modifier ou supprimer un abonnement facilement.
- Recevoir des conseils pour économiser.

## 3. Périmètre

Le projet est une phase de **conception** : cahier des charges, diagrammes UML, schéma de base de données et maquette. L'application n'est pas développée. SmartSub n'effectue aucun paiement et ne se connecte pas aux comptes Netflix ou Spotify : l'utilisateur saisit lui-même ses abonnements.

## 4. Acteur

**Utilisateur** : il crée un compte, gère ses abonnements, consulte son tableau de bord et ses conseils.

## 5. Exigences fonctionnelles

| Réf. | Fonctionnalité | Priorité |
|---|---|---|
| F1 | S'inscrire et se connecter | Essentielle |
| F2 | Ajouter un abonnement | Essentielle |
| F3 | Modifier un abonnement | Essentielle |
| F4 | Supprimer un abonnement | Essentielle |
| F5 | Consulter la liste, classée par catégorie | Essentielle |
| F6 | Voir le total des dépenses par mois et par an | Essentielle |
| F7 | Voir les prochaines dates de paiement | Essentielle |
| F8 | Être alerté 7 jours et 3 jours avant un paiement | Importante |
| F9 | Recevoir des conseils d'économie | Importante |

## 6. Fonctionnalités intelligentes

L'application applique des règles simples et explicables :

| Règle | Condition | Conseil affiché |
|---|---|---|
| Abonnement coûteux | Il dépasse 30 % du total mensuel | « Cet abonnement pèse lourd dans votre budget » |
| Doublon | Deux abonnements actifs dans la même catégorie | « Avez-vous besoin des deux ? » |
| Offre annuelle | Le prix annuel est inférieur à 12 mensualités | « Passez à l'offre annuelle » |
| Peu utilisé | L'utilisateur l'a marqué « peu utilisé » | « Pensez à le résilier » |

## 7. Règles de gestion

- R1. Un utilisateur possède zéro, un ou plusieurs abonnements.
- R2. Un abonnement appartient à un seul utilisateur et à une seule catégorie.
- R3. Un abonnement est mensuel ou annuel.
- R4. Le coût mensuel d'un abonnement annuel est son prix divisé par 12.
- R5. Le prix est strictement positif.
- R6. La prochaine échéance ne peut pas précéder la date de début.
- R7. Quand l'échéance est passée, elle avance d'un mois ou d'un an.
- R8. Supprimer un abonnement supprime aussi ses notifications.

## 8. Exemple (prix fictifs)

| Abonnement | Catégorie | Prix | Fréquence | Coût mensuel |
|---|---|---|---|---|
| Netflix | Streaming | 65 DH | Mensuel | 65 DH |
| Spotify | Musique | 50 DH | Mensuel | 50 DH |
| Salle de sport | Sport | 2 400 DH | Annuel | 200 DH |
| **Total** | | | | **315 DH par mois, 3 780 DH par an** |

La salle de sport représente 63 % du total : la règle « abonnement coûteux » se déclenche.

## 9. Exigences non fonctionnelles

- Interface simple, lisible sur téléphone.
- Mots de passe hachés, jamais stockés en clair.
- Aucune donnée bancaire enregistrée.
- Tableau de bord affiché en moins de 2 secondes.

## 10. Technologies envisagées

HTML, CSS, JavaScript, PHP, MySQL (XAMPP), Git et GitHub.

## 11. Livrables

- Ce cahier des charges
- Les [diagrammes UML](diagrammes_uml.md)
- Le [schéma de base de données](../database/schema.sql)
- La maquette des écrans
- Le dépôt GitHub
