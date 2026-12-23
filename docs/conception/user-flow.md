# User Flow : Page d'Accueil du Blog des Lauréats

## 1. Objectifs & Acteurs du Flux

### Acteurs Cibles
- **Youssef (Apprenant) :** Cherche des conseils, des retours d'expérience et des tutoriels pour préparer son stage et son entretien.
- **Sara (Lauréate) :** Souhaite accéder à son espace pour publier des articles et consulter ses publications.
- **Visiteur / Recruteur :** Découvre les articles, les profils des lauréats et leurs parcours professionnels.

### Objectifs du Parcours
1. Comprendre rapidement l'objectif du blog.
2. Trouver des articles grâce à la recherche et aux catégories.
3. Lire un article en aperçu ou en détail.
4. Découvrir le profil et les réseaux professionnels de l'auteur.
5. Accéder à l'espace Lauréat pour se connecter.

---

## 2. Modélisation du Parcours Utilisateur

```mermaid
flowchart TD
    A["Arrivée sur la Page d'Accueil (/)"] --> B["Découverte de la Navbar et de la Hero Section"]
    B --> C["Consultation des Articles"]

    C --> D{"Action Utilisateur"}

    D -->|"Recherche"| E["Filtrage par Mot-Clé"]
    D -->|"Choix Catégorie"| F["Filtrage par Catégorie"]
    D -->|"Espace Lauréat"| G["Redirection vers /login"]
    D -->|"Explorer les Articles"| C

    E --> H{"Articles Trouvés ?"}
    F --> H

    H -->|"Oui"| I["Affichage des Cartes d'Articles"]
    H -->|"Non"| J["Affichage de l'Empty State"]

    I --> K{"Choix Utilisateur"}
    K -->|"Lire un Article"| L["Ouverture de la Modale de Lecture"]
    K -->|"Voir l'Auteur"| M["Accès au Profil du Lauréat"]
    K -->|"Changer de Page"| N["Pagination"]

    J --> O["Réinitialiser les Filtres"]
    O --> C
```

---

## 3. Description des Étapes

### Étape 1 : Accueil & Navbar
- **Point d'entrée :** `/`
- **Composants :** Logo, recherche, lien Articles et bouton Espace Lauréat.
- **Comportement Mobile :** Les liens sont regroupés dans un menu hamburger.

### Étape 2 : Hero Section
- **Contenu :** Présentation du blog, titre, description et statistiques.
- **CTA :** « Explorer les articles » permet de défiler vers la grille d'articles.

### Étape 3 : Recherche & Filtres
- **Filtres :** Tous, Conseils Carrière, Tutoriels, Insertion Professionnelle et Bonnes Pratiques.
- **Recherche :** L'utilisateur saisit un mot-clé pour trouver des articles.
- **Réaction Système :** Les articles sont filtrés dynamiquement sans recharger la page.

### Étape 4 : Cartes d'Articles
Chaque carte contient :
- Catégorie de l'article.
- Titre et résumé.
- Nom et avatar de l'auteur.
- Date de publication et temps de lecture.

**Actions possibles :**
- Cliquer sur un article : ouvrir la modale de lecture rapide.
- Cliquer sur l'auteur : consulter son profil professionnel et ses liens LinkedIn/GitHub.

### Étape 5 : Pagination
- Permet de consulter les autres articles.
- Elle apparaît lorsque le nombre d'articles dépasse 9.

---

## 4. Gestion des États Limites (Edge Cases)

- **Empty State :** Aucun article trouvé. Afficher un message et un bouton « Réinitialiser les filtres ».
- **Mobile State :** Une carte par ligne, filtres défilants horizontalement et menu hamburger.
- **Error State :** En cas d'erreur de chargement, afficher un message et un bouton pour revenir à l'accueil.
- **Pagination :** Si aucun article supplémentaire n'existe, désactiver le bouton de page suivante.

---

## 5. Notions Essentielles

- **User Flow :** Représentation des étapes et actions d'un utilisateur dans une application.
- **Acteur :** Personne qui utilise le système avec un objectif précis.
- **CTA (Call To Action) :** Bouton qui encourage l'utilisateur à réaliser une action.
- **Filtre :** Permet d'afficher uniquement les éléments correspondant à un critère.
- **Modale :** Fenêtre qui s'ouvre au-dessus de la page sans changer de route.
- **Empty State :** État affiché lorsqu'aucun résultat n'est disponible.
- **Edge Case :** Situation particulière ou inhabituelle à prendre en compte.
- **Pagination :** Division des résultats en plusieurs pages.
- **Mermaid :** Outil permettant de créer des diagrammes avec du texte.