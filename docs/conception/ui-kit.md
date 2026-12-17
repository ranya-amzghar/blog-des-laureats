# UI Kit — Blog des Lauréats

## 1. Identité visuelle

Le design utilise Tailwind CSS, une couleur principale indigo et des tons neutres slate. L'objectif est d'obtenir une interface claire, cohérente et responsive.

### Palette de couleurs

| Usage | Classes Tailwind | Couleur |
|---|---|---|
| Action principale / lien actif | `bg-indigo-600`, `text-indigo-600` | `#4f46e5` |
| Survol principal | `hover:bg-indigo-700` | `#4338ca` |
| Fond de sélection | `bg-indigo-50` | `#eef2ff` |
| Conseils Carrière | `bg-emerald-50 text-emerald-700 border-emerald-200` | Vert |
| Tutoriels Laravel | `bg-amber-50 text-amber-700 border-amber-200` | Ambre |
| Insertion Professionnelle | `bg-violet-50 text-violet-700 border-violet-200` | Violet |
| Architecture & Bonnes Pratiques | `bg-sky-50 text-sky-700 border-sky-200` | Bleu ciel |
| Fond de page | `bg-slate-50` | `#f8fafc` |
| Surface des composants | `bg-white` | `#ffffff` |
| Bordures | `border-slate-200` | `#e2e8f0` |
| Titres | `text-slate-900` | `#0f172a` |
| Texte secondaire | `text-slate-600` | `#475569` |
| Texte discret | `text-slate-400` | `#94a3b8` |

## 2. Typographie & formes

- **Police :** `font-sans` (sans-serif).
- **Titre Hero :** `text-4xl md:text-5xl font-extrabold tracking-tight`.
- **Titre de section :** `text-2xl md:text-3xl font-bold`.
- **Titre de carte :** `text-lg font-bold`.
- **Texte courant :** `text-base text-slate-600`.
- **Navigation et boutons :** `text-sm font-semibold`.
- **Badges et métadonnées :** `text-xs font-semibold`.
- **Rayons :** `rounded-lg` pour les boutons et champs, `rounded-xl` pour les cartes, `rounded-full` pour les badges et avatars.
- **Ombres :** `shadow-sm`, puis `hover:shadow-md` sur les cartes.

## 3. Composants réutilisables

### Boutons

- **Primaire :** `inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition`
- **Secondaire :** `inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 focus:ring-2 focus:ring-indigo-500 transition`
- **Discret :** `inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-indigo-600 transition`

### Badges & filtres

- **Filtre actif :** `px-4 py-2 rounded-full bg-indigo-600 text-white text-sm font-semibold shadow-sm`
- **Filtre inactif :** `px-4 py-2 rounded-full bg-white border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-100 transition`
- **Badge de catégorie :** `inline-flex items-center px-2.5 py-1 rounded-full border text-xs font-semibold` avec la couleur de sa catégorie.

### Champ de recherche

```text
w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition
```

Une icône de recherche est placée à gauche avec `absolute left-3 top-1/2 -translate-y-1/2`.

### Carte d'article

- **Conteneur :** `flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm hover:-translate-y-1 hover:shadow-md transition`
- **Titre :** `text-lg font-bold text-slate-900`
- **Extrait :** `text-sm leading-6 text-slate-600`
- **Auteur :** `text-sm font-semibold text-slate-800`
- **Métadonnées :** `text-xs text-slate-400`
- **Interaction :** toute la carte est cliquable et ouvre la modale de lecture rapide.

## 4. Navigation & pied de page

### Header / Navbar

- **Conteneur :** `sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur`
- **Disposition :** logo à gauche, liens et recherche au centre, bouton « Espace Lauréat » à droite.
- **Mobile :** liens et recherche dans un menu tiroir commandé par un bouton hamburger (`md:hidden`).

### Footer

- **Fond :** `bg-slate-900 text-slate-300`
- **Disposition :** présentation du blog, liens utiles et informations Solicode.
- **Bas de page :** `border-t border-slate-800` avec le copyright.

## 5. Responsive & accessibilité

- **Grille :** `grid-cols-1 sm:grid-cols-2 lg:grid-cols-3`
- **Conteneur :** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`
- Les filtres restent accessibles avec un défilement horizontal sur petit écran (`overflow-x-auto`).
- Les boutons et champs possèdent un `focus:ring` visible, des libellés accessibles et des zones cliquables suffisamment grandes.
- Les modales peuvent être fermées avec le bouton de fermeture ou la touche `Escape`.