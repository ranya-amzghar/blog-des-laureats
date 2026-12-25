# Cas d'utilisation par acteur — Visiteur (Itération 1)

- **Projet :** Blog des Lauréats
- **Phase :** Analyse
- **Itération :** 1
- **Acteur :** Visiteur / Apprenant (Youssef)
- **Sprint de référence :** Sprint 1

## Objectif

Ce diagramme présente les actions que le Visiteur peut réaliser dans le Blog des Lauréats pendant l'Itération 1.

## Diagramme Mermaid

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Cas d'utilisation (Visiteur)"
    UC1_1 ( "UC1.1 : Consulter la liste des articles publiés")
    UC1_2 ( "UC1.2 : Lire un article publié complet")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
UC1_2 ..> : extend UC1_1

```