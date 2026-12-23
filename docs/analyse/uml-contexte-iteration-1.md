# Diagramme de Contexte Système — Itération 1

- **Phase :** Analyse
- **Itération du diagramme :** Itération 1
- **Sources :** `docs/analyse/personas.md`, `scrum/product-backlog.md`

## Diagramme

```mermaid
usecase-beta
direction LR

actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Laureat("Lauréat Auteur (Sara)")
actor Moderateur("Modérateur / Admin (Karim)")

Blog[Blog des Lauréats]

Visiteur -- "Consulte les articles" -- Blog
Laureat -- "Rédige et suit ses articles" -- Blog
Moderateur -- "Modère les articles et catégories" -- Blog
```
