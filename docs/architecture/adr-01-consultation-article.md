
# ADR-01 — Architecture MVC + Couche Service pour la consultation des articles

## 1. Contexte

Dans le Sprint 1, l’User Story US-01 consiste à afficher la page d’accueil du Blog des Lauréats et la page détaillée d’un article.

Si toutes les opérations sont placées dans le Contrôleur, celui-ci devient trop chargé. Il doit récupérer les articles, vérifier leur statut de publication, calculer le temps de lecture et gérer l’accès aux brouillons.

Cette organisation mélange plusieurs responsabilités et rend le code plus difficile à maintenir et à tester.

## 2. Décision

Nous choisissons l’architecture MVC + Couche Service.

Cette architecture conserve les rôles du Modèle, de la Vue et du Contrôleur, et ajoute une couche Service entre le Contrôleur et le Modèle.

### Diagramme de l'architecture

```mermaid
flowchart LR
    U[Utilisateur / Navigateur] --> C[Contrôleur]
    C --> S[Couche Service]
    S --> M[Modèle]
    M --> DB[(Base de données)]
    DB --> M
    M --> S
    S --> C
    C --> V[Vue HTML]
    V --> U
```

### Responsabilités des couches

- **Contrôleur :** reçoit les requêtes HTTP, appelle le Service et renvoie la Vue.
- **Service :** contient les règles métier, comme le filtrage des articles publiés, le calcul du temps de lecture et la gestion des accès aux brouillons.
- **Modèle :** gère les données et les échanges avec la base de données.
- **Vue :** affiche les informations de l’article en HTML.

## 3. Conséquences

### Avantages

- Les responsabilités sont clairement séparées.
- Le Contrôleur reste mince et facile à comprendre.
- La logique métier peut être testée indépendamment.
- Le code est plus facile à maintenir et à faire évoluer.

### Limites

- Cette architecture ajoute des fichiers et une couche supplémentaire.
- Pour un traitement très simple, créer un Service peut sembler inutile.
- Il faut respecter les responsabilités de chaque couche pour éviter de mélanger le code.