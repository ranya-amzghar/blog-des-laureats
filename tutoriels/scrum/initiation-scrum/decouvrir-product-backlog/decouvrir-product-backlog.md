# Le Product Backlog, l'estimation et MoSCoW

## 1. Explication des notions

**Epic :** Un grand thème qui regroupe plusieurs User Stories liées au même objectif.

**Product Backlog :** Une liste de toutes les fonctionnalités et tâches à réaliser dans le projet, classées par ordre de priorité.

**Story Points :** Des points utilisés par l'équipe pour estimer la difficulté et l'effort nécessaire pour réaliser une User Story.

Suite de Fibonacci : **1, 2, 3, 5, 8**.

- 1 : Très facile.
- 2 : Facile.
- 3 : Moyen.
- 5 : Difficile.
- 8 : Très difficile.

**MoSCoW :** Une méthode qui permet de classer les fonctionnalités selon leur importance.

- **Must have :** Indispensable.
- **Should have :** Important.
- **Could have :** Facultatif.
- **Won't have :** Pas prévu dans la version actuelle.

## 2. Application au projet News App

### Epic : Consulter et gérer les articles

Cet Epic regroupe les fonctionnalités qui permettent aux visiteurs de consulter les actualités et à l'administrateur de gérer les articles.

| Priorité | User Story | Story Points | MoSCoW |
|---|---|---:|---|
| 1 | En tant que visiteur, je veux consulter la liste des articles afin de découvrir les actualités. | 3 | Must |
| 2 | En tant que visiteur, je veux voir les détails d'un article afin de lire son contenu complet. | 2 | Must |
| 3 | En tant qu'administrateur, je veux ajouter un article afin de publier une nouvelle actualité. | 5 | Should |
| 4 | En tant que visiteur, je veux rechercher un article par son titre afin de trouver rapidement une information. | 5 | Could |

**Won't have :** Permettre aux visiteurs de commenter les articles. Cette fonctionnalité ne sera pas développée dans la version actuelle.

### Justification des estimations

- Consulter les articles : 3 points, car il faut récupérer et afficher les articles.
- Voir les détails : 2 points, car il faut afficher le contenu d'un article sélectionné.
- Ajouter un article : 5 points, car il faut créer un formulaire, valider les informations et enregistrer l'article.
- Rechercher un article : 5 points, car il faut développer une fonctionnalité de recherche.