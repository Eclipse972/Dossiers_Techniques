# JavaScript

## Principes
- Vanilla JS uniquement (ES6+)
- Modules ES6 si nécessaire (import/export)
- Code organisé par responsabilité
- Pas de minification pour conserver un code lisible

## Stratégie de rendu côté client
Deux mécanismes complémentaires sont utilisés pour construire l'affichage :

1. **Texte à trous (DOM Binding déclaratif)** : le template Twig produit une structure
   HTML avec des balises `<span>`, `<p>`, etc. portant des identifiants explicites.
   JS lit le JSON embarqué et injecte les valeurs dans ces emplacements réservés.
   Exemple : `<span id="titre-support"></span>` → rempli par JS via `textContent`.

2. **Clonage de templates natifs (HTMLTemplateElement)** : pour les structures répétées
   ou complexes (listes, cartes, lignes de tableau), on privilégie la balise `<template>`
   côté HTML. JS clone son contenu via `template.content.cloneNode(true)`, le remplit,
   puis l'insère dans le DOM. Cela évite de construire du HTML complexe en JS.

Ces deux approches constituent une **hydratation légère** : le HTML est pré-structuré
par Twig, JS se charge uniquement de l'enrichir avec les données.

## Règles d'usage
- Préférer `<template>` dès qu'un bloc HTML est répété (nomenclature, liste de fichiers…)
- Utiliser les identifiants `id` pour les emplacements uniques, les classes pour les
  emplacements répétés à l'intérieur d'un clone de `<template>`
- Ne jamais construire de HTML complexe par concaténation de chaînes en JS
- Injection de texte via `textContent` (jamais `innerHTML` avec des données utilisateur)

## Gestion des données
- Lecture du JSON depuis le DOM au chargement
- Validation basique des données reçues (vérifier présence des clés attendues)
- Gestion des erreurs si données manquantes/incorrectes

## Manipulation du DOM
- Création d'éléments via `createElement()` uniquement pour les cas simples (1-2 noeuds)
- Ajout dans des emplacements identifiés sur la page. Exemple : `<span id="nom"></span>`
- Clonage via `template.content.cloneNode(true)` pour les structures répétées
- Pas de `innerHTML` avec des données utilisateur
- Classes CSS via `classList`
- Événements via `addEventListener()`

## Performance
- Pas de manipulation DOM dans des boucles si évitable
- Event delegation pour les listes d'éléments
- Lazy loading des images si nécessaire
