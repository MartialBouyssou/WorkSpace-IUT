# Sujet 1 — Plateforme de réservation d'espaces de coworking
## « WorkSpace IUT »

## Contexte et objectif

L'espace de coworking **WorkSpace IUT** souhaite automatiser la réservation de ses salles de réunion et bureaux partagés afin d'éviter les doublons de planning et les erreurs de facturation.

Vous devez développer une **application web basée sur l'architecture MVC** permettant aux utilisateurs de :
- Filtrer les espaces disponibles.
- Estimer le coût de leur location en temps réel.
- Réserver un créneau sans conflit.

---

## 1. Création de la base de données

Créer une base de données nommée `workspace_iut` contenant les trois tables suivantes.

### A. Table `users` — Utilisateurs

| Champ | Type | Contraintes |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| nom | VARCHAR | |
| email | VARCHAR | UNIQUE |
| password | VARCHAR | |
| date_inscription | TIMESTAMP | |

### B. Table `espaces` — Salles et bureaux

| Champ | Type | Contraintes |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| nom | VARCHAR | |
| capacite | INT | |
| tarif_horaire | DECIMAL | |
| equipements | VARCHAR | |

**Consigne :** Insérer au moins 4 espaces de test dans cette table.

### C. Table `reservations` — Réservations

| Champ | Type | Contraintes |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| espace_id | INT | FK |
| utilisateur_id | INT | FK |
| date_reservation | DATE | |
| duree | INT | |
| options | VARCHAR | |
| prix_total | DECIMAL | |

---

## 2. Fonctionnalités à implémenter

### A. Gestion des utilisateurs

- **Inscription :** utiliser `password_hash()` pour sécuriser les mots de passe.
- **Connexion :** utiliser `password_verify()` pour vérifier les mots de passe.
- **Gestion des droits :** seul un utilisateur connecté peut réserver ou annuler ses propres réservations.

### B. Affichage et filtrage du catalogue

**1. Affichage dynamique**

- Afficher les espaces dynamiquement à partir de la base de données.
- Présenter les espaces sous forme de cartes Bootstrap (*cards*), par exemple.

**2. Filtrage JavaScript en direct**

Mettre en place deux contrôles permettant de filtrer les espaces sans rechargement de page :

- **Capacité minimale :** afficher uniquement les espaces pouvant accueillir le nombre de personnes souhaité.
- **Budget horaire maximal :** utiliser un `<input type="range">` pour définir le tarif horaire maximal.

Les salles ne correspondant pas aux critères doivent être masquées instantanément.

### C. Réservation et calculateur de devis

**1. Simulateur JavaScript**

Le montant total TTC doit être actualisé automatiquement dès que l'utilisateur :
- Sélectionne une salle.
- Modifie la durée de réservation (de 1 à 8 heures).
- Coche ou décoche des options.

**Tarification des options :**

| Option | Tarif |
|---|---:|
| Écran | +5 € (forfait) |
| Café | +3 €/h |

**2. Validation double (JavaScript + PHP)**

- **Côté client (JavaScript) :** vérifier que la date est future et que les champs obligatoires sont renseignés.
- **Côté serveur (PHP) :** effectuer une seconde vérification dans le contrôleur avant de valider la réservation.

**3. Prévention des conflits SQL**

Avant toute insertion d'une réservation, une méthode du modèle doit vérifier qu'aucune réservation n'existe déjà pour cet espace à la date sélectionnée.

### D. AJAX et interactivité JavaScript

**1. Vérification de disponibilité en direct (AJAX)**

Dès que l'utilisateur sélectionne une salle et une date dans le formulaire :

1. Une requête `fetch()` interroge un endpoint PHP.
2. Le serveur vérifie la disponibilité de l'espace.
3. Un message s'affiche immédiatement à l'utilisateur :
   - **Disponible**
   - **Déjà réservé**

**2. Annulation asynchrone**

Permettre à un utilisateur connecté d'annuler ses propres réservations sans recharger la page.

- Effectuer la suppression via AJAX.
- Supprimer dynamiquement la ligne correspondante dans le DOM après confirmation du serveur.

---

## 3. Bonus — Mode sombre

Ajouter un commutateur (*toggle*) permettant de basculer entre deux thèmes :

- Thème clair.
- Thème sombre.

**Contraintes techniques :**
- Utiliser JavaScript pour gérer le changement de thème.
- Utiliser `localStorage` pour conserver le thème choisi, même après le rechargement de la page.

---

**Fin du sujet**