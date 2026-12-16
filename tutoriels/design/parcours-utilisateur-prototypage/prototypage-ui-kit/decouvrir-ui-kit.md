# UI Kit — News App

## 1. Objectif

Créer une identité visuelle **Editorial & Classic**, inspirée des journaux et magazines : fond ivoire, titres élégants, texte foncé et accent bordeaux.

## 2. Notions essentielles

| Notion | Définition |
|---|---|
| **Maquette** | Représentation visuelle de l'application avant son développement. |
| **UI Kit** | Ensemble des règles visuelles : couleurs, textes et composants. |
| **Tailwind CSS** | Framework CSS utilisant des classes prêtes à l'emploi pour styliser HTML. |
| **Preline UI** | Bibliothèque de composants prêts à l'emploi basée sur Tailwind CSS. |
| **Composant** | Élément réutilisable : bouton, carte, navigation... |
| **Responsive** | Adaptation de l'interface au mobile, à la tablette et à l'ordinateur. |
| **Breakpoint** | Largeur d'écran à partir de laquelle un style responsive s'applique. |

## 3. Couleurs et typographie

### Palette de couleurs

| Élément | Couleur | Classes Tailwind |
|---|---|---|
| Principal | Bordeaux `#6B2737` | `bg-[#6B2737]`, `text-[#6B2737]` |
| Survol | `#531E2B` | `hover:bg-[#531E2B]` |
| Fond général | Ivoire `#F7F3EA` | `bg-[#F7F3EA]` |
| Fond des cartes | `#FFFEFA` | `bg-[#FFFEFA]` |
| Texte principal | `#242321` | `text-[#242321]` |
| Texte secondaire | `#68645D` | `text-[#68645D]` |
| Bordures | `#DED8CC` | `border-[#DED8CC]` |

### Couleurs des catégories

- Politique : `bg-[#F3E5E7] text-[#843B4A]`
- Technologie : `bg-[#E5ECEC] text-[#47636C]`
- Sport : `bg-[#E9EDDF] text-[#596B3D]`
- Économie : `bg-[#F3E9DA] text-[#91602E]`

### Tailles et styles de texte

| Élément | Mobile | Grand écran |
|---|---|---|
| Grand titre | `text-3xl` | `md:text-5xl` |
| Titre d'article | `text-lg` | `md:text-xl` |
| Texte normal | `text-sm` | `md:text-base` |
| Date / catégorie | `text-xs` | `md:text-sm` |

- `font-serif` : titres avec empattements (style journal).
- `font-sans` : paragraphes et navigation.
- `rounded-lg` : coins arrondis.
- `shadow-sm` : petite ombre.
- `border` : bordure fine.

## 4. Les quatre composants

### A. Header / Navbar
**Rôle :** afficher le logo et les liens de navigation.

- Mobile : logo et bouton menu (`md:hidden`).
- Grand écran : logo et liens sur une ligne (`hidden md:flex`).
- Classes : `sticky top-0 z-50 flex items-center justify-between border-b border-[#DED8CC] bg-[#F7F3EA] px-4 py-3 md:px-8 md:py-4`.

### B. Hero Section
**Rôle :** présenter l'application et les actualités principales avec une recherche.

- Mobile : contenu sur une colonne.
- Grand écran : texte et actualité sur deux colonnes.
- Classes : `mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-10 md:grid-cols-2 md:px-8 md:py-16`.
- Titre : `font-serif text-3xl font-bold text-[#242321] md:text-5xl`.
- Bouton : `rounded-md bg-[#6B2737] px-5 py-3 text-white hover:bg-[#531E2B]`.

### C. Card / Carte d'article
**Rôle :** présenter une actualité avec image, catégorie, titre, résumé et date.

- Mobile : une carte par ligne.
- Grand écran : deux ou trois cartes par ligne.
- Grille : `grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3`.
- Carte : `overflow-hidden rounded-lg border border-[#DED8CC] bg-[#FFFEFA] shadow-sm`.
- Titre : `font-serif text-lg font-bold text-[#242321] md:text-xl`.

### D. Footer
**Rôle :** afficher les liens utiles, catégories et mentions légales.

- Mobile : une seule colonne.
- Grand écran : plusieurs colonnes.
- Conteneur : `bg-[#242321] px-4 py-8 text-[#F7F3EA] md:px-8 md:py-12`.
- Grille : `grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4`.

## 5. Responsive

Les préfixes Tailwind adaptent le design à la taille de l'écran :

- Sans préfixe : style par défaut (mobile).
- `sm:` : petit écran.
- `md:` : écran moyen.
- `lg:` : grand écran.