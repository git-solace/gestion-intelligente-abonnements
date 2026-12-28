# Modèle relationnel : SmartSub

## 1. Du diagramme de classes aux tables

- Chaque classe devient une table.
- L'identifiant devient la **clé primaire**.
- Une relation « un à plusieurs » devient une **clé étrangère**, placée du côté « plusieurs ».
- Les énumérations `Frequence` et `Statut` deviennent des colonnes à valeurs fixes (`ENUM`).

## 2. Relations

La clé primaire est en gras, les clés étrangères commencent par `#`.

- utilisateur (**id**, nom, email, mot_de_passe, budget_mensuel)
- categorie (**id**, nom)
- abonnement (**id**, #id_utilisateur, #id_categorie, nom_service, prix, frequence, prix_offre_annuelle, date_debut, prochaine_echeance, peu_utilise, statut)
- transactions (**id**, #id_abonnement, montant, date_transaction)

La table s'appelle `transactions`, au pluriel, car `TRANSACTION` est un mot du langage SQL.

## 3. Schéma des tables

```mermaid
erDiagram
    utilisateur ||--o{ abonnement : "possède"
    categorie ||--o{ abonnement : classe
    abonnement ||--o{ transactions : "est payé par"
    utilisateur {
        int id PK
        varchar nom
        varchar email UK
        varchar mot_de_passe
        decimal budget_mensuel
    }
    categorie {
        int id PK
        varchar nom UK
    }
    abonnement {
        int id PK
        int id_utilisateur FK
        int id_categorie FK
        varchar nom_service
        decimal prix
        enum frequence
        decimal prix_offre_annuelle
        date date_debut
        date prochaine_echeance
        boolean peu_utilise
        enum statut
    }
    transactions {
        int id PK
        int id_abonnement FK
        decimal montant
        date date_transaction
    }
```

## 4. Contraintes

| Contrainte | Où | Pourquoi |
|---|---|---|
| `UNIQUE` | utilisateur.email, categorie.nom | Pas de doublon |
| `CHECK (prix > 0)` | abonnement | Un prix est positif |
| `CHECK (prochaine_echeance >= date_debut)` | abonnement | On ne paie pas avant le début |
| `ON DELETE CASCADE` | abonnement, transactions | Supprimer un utilisateur supprime ses abonnements, et supprimer un abonnement supprime ses transactions |

## 5. Exemples de requêtes

Transactions du compte démo, de la plus récente à la plus ancienne :

```sql
SELECT t.date_transaction, a.nom_service, t.montant
FROM transactions t
JOIN abonnement a ON a.id = t.id_abonnement
WHERE a.id_utilisateur = 1
ORDER BY t.date_transaction DESC;
```

Total payé par catégorie :

```sql
SELECT c.nom, SUM(t.montant) AS total
FROM transactions t
JOIN abonnement a ON a.id = t.id_abonnement
JOIN categorie c ON c.id = a.id_categorie
GROUP BY c.nom;
```
