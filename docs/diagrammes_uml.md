# Diagrammes UML : SmartSub

## 1. Cas d'utilisation

Que peut faire l'utilisateur ?

```mermaid
flowchart LR
    U["👤 Utilisateur"]
    subgraph S["SmartSub"]
        A(["S'inscrire"])
        C(["Se connecter"])
        G1(["Ajouter un abonnement"])
        G2(["Modifier un abonnement"])
        G3(["Résilier ou supprimer un abonnement"])
        T1(["Enregistrer un paiement"])
        T2(["Consulter les transactions"])
        B(["Fixer son budget"])
        D(["Consulter les dépenses"])
        E(["Consulter les échéances"])
        R(["Consulter les conseils"])
    end
    U --- A
    U --- C
    U --- G1
    U --- G2
    U --- G3
    U --- T1
    U --- T2
    U --- B
    U --- D
    U --- E
    U --- R
```

Tous les cas, sauf « S'inscrire », demandent d'être connecté.

## 2. Classes

De quoi l'application est-elle composée ?

```mermaid
classDiagram
    class Utilisateur {
        -int id
        -String nom
        -String email
        -String motDePasse
        -float budgetMensuel
        +seConnecter() boolean
        +totalMensuel() float
        +totalAnnuel() float
    }
    class Abonnement {
        -int id
        -String nomService
        -float prix
        -Frequence frequence
        -float prixOffreAnnuelle
        -Date dateDebut
        -Date prochaineEcheance
        -boolean peuUtilise
        -Statut statut
        +coutMensuel() float
        +joursRestants() int
        +payer() Transaction
        +resilier() void
    }
    class Categorie {
        -int id
        -String nom
    }
    class Transaction {
        -int id
        -float montant
        -Date dateTransaction
    }
    class Frequence {
        <<enumeration>>
        MENSUEL
        ANNUEL
    }
    class Statut {
        <<enumeration>>
        ACTIF
        RESILIE
    }
    Utilisateur "1" *-- "0..*" Abonnement : possède
    Categorie "1" -- "0..*" Abonnement : classe
    Abonnement "1" *-- "0..*" Transaction : est payé par
    Abonnement ..> Frequence
    Abonnement ..> Statut
```

Le losange plein est une **composition** : si on supprime l'utilisateur, ses abonnements disparaissent avec lui.

## 3. Séquence : enregistrer un paiement

Que se passe-t-il, dans l'ordre, quand on clique sur « Payé » pour Netflix ?

```mermaid
sequenceDiagram
    actor U as Utilisateur
    participant P as Page web
    participant S as Serveur PHP
    participant B as Base MySQL
    U->>P: Clique sur « Payé »
    P->>S: Envoie l'identifiant de l'abonnement
    S->>B: Cherche l'abonnement de cet utilisateur
    B-->>S: Résultat
    alt Abonnement trouvé
        S->>B: Avance l'échéance (UPDATE)
        S->>B: Crée la transaction (INSERT)
        B-->>S: Confirmation
    else Abonnement introuvable
        S->>S: Ne modifie rien
    end
    S-->>P: Tableau de bord à jour
    P-->>U: Affiche la nouvelle échéance
```

L'`UPDATE` et l'`INSERT` sont liés : soit les deux réussissent, soit aucun.

## 4. Activité : alerter avant un paiement

Comment l'application décide-t-elle d'afficher une alerte ?

```mermaid
flowchart TD
    D((Début)) --> A{Reste-t-il un abonnement actif à vérifier ?}
    A -- Non --> F((Fin))
    A -- Oui --> B[Calculer les jours avant l'échéance]
    B --> C{7 jours ou moins ?}
    C -- Oui --> N[Ajouter à l'alerte du tableau de bord]
    C -- Non --> A
    N --> A
```
