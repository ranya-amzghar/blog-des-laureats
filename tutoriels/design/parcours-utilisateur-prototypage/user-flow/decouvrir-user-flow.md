# Découvrir le User Flow — News App

## Les notions à comprendre

| Notion | Définition |
|---|---|
| User Flow | Représentation des étapes suivies par un utilisateur pour atteindre un objectif dans une application. |
| Point d'entrée | Première étape du parcours utilisateur. |
| Action | Opération effectuée par l'utilisateur ou par le système. |
| Décision | Question qui permet de choisir entre plusieurs chemins. |
| Résultat final | Objectif atteint ou message affiché à la fin du parcours. |
| Cas particulier | Situation alternative ou inattendue, comme aucun résultat trouvé. |
| Mermaid | Langage permettant de créer des diagrammes à partir de texte. |

## Syntaxe de base Mermaid

On utilise `flowchart TD` pour créer un diagramme vertical (Top Down).

| Syntaxe | Signification |
|---|---|
| `flowchart TD` | Créer un diagramme vertical. |
| `[Action]` | Rectangle : représente une action ou un écran. |
| `{Choix ?}` | Losange : représente une décision. |
| `-->` | Flèche : représente une liaison entre deux étapes. |
| `-->|Oui|` | Flèche avec une étiquette pour indiquer un choix. |

## Scénario principal

Un visiteur ouvre News App, arrive sur la page d'accueil et recherche une actualité à l'aide d'un mot-clé.

- Si des actualités sont trouvées, il consulte les résultats, choisit un article et lit son contenu.
- Si aucun résultat n'est trouvé, l'application affiche un message et permet de modifier la recherche.

## Diagramme Mermaid

```mermaid
flowchart TD
    A[Ouvrir News App] --> B[Afficher la page d'accueil]
    B --> C[Saisir un mot-clé]
    C --> D{Actualités trouvées ?}

    D -->|Oui| E[Afficher les résultats]
    E --> F[Choisir un article]
    F --> G[Afficher le détail de l'article]
    G --> H[Lire l'article]

    D -->|Non| I[Afficher Aucun résultat trouvé]
    I --> J[Modifier le mot-clé]
    J --> C
```

## Explication du parcours

- **Point d'entrée :** le visiteur ouvre News App.
- **Actions :** il saisit un mot-clé et choisit un article.
- **Décision :** l'application vérifie si des actualités correspondent à la recherche.
- **Résultat :** le visiteur consulte le détail de l'article ou modifie sa recherche si aucun résultat n'est trouvé.