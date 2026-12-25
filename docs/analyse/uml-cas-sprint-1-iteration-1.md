# Cas d'utilisation par Sprint — Sprint 1 (Itération 1)

- **Projet :** Blog des Lauréats
- **Phase :** Analyse
- **Sprint :** 1
- **Itération du diagramme :** 1

## Objectif

Ce diagramme représente uniquement les fonctionnalités prévues dans le périmètre du Sprint 1 pour le Blog des Lauréats.

## Diagramme Mermaid

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Périmètre : Sprint 1"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
UC1_2 ..> : extend UC1_1
```
