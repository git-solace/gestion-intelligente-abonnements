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
        G3(["Supprimer un abonnement"])
        D(["Consulter les dépenses"])
        E(["Consulter les échéances"])
        R(["Consulter les conseils"])
    end
    U --- A
    U --- C
    U --- G1
    U --- G2
    U --- G3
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
        +coutMensuel() float
        +joursRestants() int
        +avancerEcheance() void
    }
    class Categorie {
        -int id
        -String nom
    }
    class Notification {
        -int id
        -String message
        -Date dateEnvoi
        -boolean lue
        +marquerLue() void
    }
    class Frequence {
        <<enumeration>>
        MENSUEL
        ANNUEL
    }
    Utilisateur "1" *-- "0..*" Abonnement : possède
    Categorie "1" -- "0..*" Abonnement : classe
    Abonnement "1" *-- "0..*" Notification : génère
    Abonnement ..> Frequence
```

Le losange plein est une **composition** : si on supprime l'utilisateur, ses abonnements disparaissent avec lui.

## 3. Séquence : ajouter un abonnement

Que se passe-t-il, dans l'ordre, quand on ajoute Netflix ?

```mermaid
sequenceDiagram
    actor U as Utilisateur
    participant I as Interface
    participant S as Serveur
    participant B as Base de données
    U->>I: Remplit le formulaire (Netflix, 65 DH, mensuel)
    I->>S: Envoie les données
    S->>S: Vérifie le prix et les dates
    alt Données valides
        S->>B: Enregistre l'abonnement
        B-->>S: Confirmation
        S->>S: Recalcule le total mensuel
        S-->>I: Abonnement ajouté et nouveau total
        I-->>U: Affiche le tableau de bord
    else Données invalides
        S-->>I: Message d'erreur
        I-->>U: Demande de corriger
    end
```

## 4. Activité : alerter avant un paiement

Comment l'application décide-t-elle d'envoyer une alerte ?

```mermaid
flowchart TD
    D((Début)) --> A{Reste-t-il un abonnement à vérifier ?}
    A -- Non --> F((Fin))
    A -- Oui --> B[Calculer les jours avant l'échéance]
    B --> C{7 ou 3 jours ?}
    C -- Oui --> N[Créer une notification]
    C -- Non --> A
    N --> A
```
